<?php

namespace App\Controllers\Api;

use App\Models\PromoModel;

class Promos extends BaseApiController
{
    protected $modelName = 'App\Models\PromoModel';
    protected $format    = 'json';

    public function __construct()
    {
        $this->model = new PromoModel();
    }

    public function index()
    {
        $items = $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        foreach ($items as &$item) {
            $item = $this->formatPromoItem($item);
        }

        return $this->sendResponse($items, 'Daftar banner promo berhasil diambil', 200);
    }

    public function show($id = null)
    {
        $item = $this->model->find($id);
        if (!$item) {
            return $this->sendError('Banner promo tidak ditemukan', 404);
        }

        return $this->sendResponse($this->formatPromoItem($item), 'Detail banner promo berhasil diambil', 200);
    }

    public function create()
    {
        $raw = $this->request->getJSON(true) ?? $this->request->getPost();
        $data = $this->normalizePayload($raw);

        if ($this->model->insert($data)) {
            $newId = $this->model->getInsertID();
            $created = $this->model->find($newId);
            return $this->sendResponse($this->formatPromoItem($created), 'Banner promo berhasil ditambahkan', 201);
        }

        return $this->sendError('Gagal menyimpan banner promo', 400, $this->model->errors());
    }

    public function update($id = null)
    {
        if (!$id || !$this->model->find($id)) {
            return $this->sendError('Banner promo tidak ditemukan', 404);
        }

        $raw = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $data = $this->normalizePayload($raw);

        if ($this->model->update($id, $data)) {
            $updated = $this->model->find($id);
            return $this->sendResponse($this->formatPromoItem($updated), 'Banner promo berhasil diperbarui', 200);
        }

        return $this->sendError('Gagal memperbarui banner promo', 400, $this->model->errors());
    }

    public function delete($id = null)
    {
        if (!$id || !$this->model->find($id)) {
            return $this->sendError('Banner promo tidak ditemukan', 404);
        }

        if ($this->model->delete($id)) {
            return $this->sendResponse(['id' => $id], 'Banner promo berhasil dihapus', 200);
        }

        return $this->sendError('Gagal menghapus banner promo', 500);
    }

    private function normalizePayload(array $raw): array
    {
        return [
            'title'       => trim((string) ($raw['title'] ?? $raw['judul'] ?? '')),
            'image_url'   => trim((string) ($raw['image_url'] ?? $raw['imageUrl'] ?? $raw['gambar'] ?? '')),
            'description' => trim((string) ($raw['description'] ?? $raw['deskripsi'] ?? '')),
            'content'     => trim((string) ($raw['content'] ?? '')),
            'cta_label'   => trim((string) ($raw['cta_label'] ?? $raw['ctaLabel'] ?? '')),
            'cta_url'     => trim((string) ($raw['cta_url'] ?? $raw['ctaUrl'] ?? '')),
            'sort_order'  => (int) ($raw['sort_order'] ?? $raw['order'] ?? 0),
        ];
    }

    private function formatPromoItem(array $item): array
    {
        $item['sort_order'] = (int) ($item['sort_order'] ?? 0);
        $item['order']      = $item['sort_order'];
        $item['imageUrl']   = $item['image_url'] ?? '';
        $item['ctaLabel']   = $item['cta_label'] ?? '';
        $item['ctaUrl']     = $item['cta_url'] ?? '';

        return $item;
    }
}
