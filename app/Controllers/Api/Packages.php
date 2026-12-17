<?php

namespace App\Controllers\Api;

use App\Models\PackageModel;

class Packages extends BaseApiController
{
    protected $modelName = 'App\Models\PackageModel';
    protected $format    = 'json';

    public function __construct()
    {
        $this->model = new PackageModel();
    }

    public function index()
    {
        $category = $this->request->getGet('category');
        $search   = $this->request->getGet('search');
        $page     = (int) ($this->request->getGet('page') ?? 0);
        $perPage  = (int) ($this->request->getGet('per_page') ?? 50);

        $builder = $this->model;

        if (!empty($category) && $category !== 'Semua Kategori') {
            $builder = $builder->where('category', trim($category));
        }

        if (!empty($search)) {
            $builder = $builder->groupStart()
                ->like('name', trim($search))
                ->orLike('description', trim($search))
                ->groupEnd();
        }

        $builder = $builder->orderBy('id', 'ASC');

        if ($page > 0) {
            $items = $builder->paginate($perPage, 'default', $page);
        } else {
            $items = $builder->findAll();
        }

        foreach ($items as &$item) {
            $item = $this->formatPackageItem($item);
        }

        return $this->sendResponse($items, 'Daftar paket layanan berhasil diambil', 200);
    }

    public function show($id = null)
    {
        $item = $this->model->find($id);
        if (!$item) {
            return $this->sendError('Paket layanan tidak ditemukan', 404);
        }

        return $this->sendResponse($this->formatPackageItem($item), 'Detail paket layanan berhasil diambil', 200);
    }

    public function create()
    {
        $raw = $this->request->getJSON(true) ?? $this->request->getPost();
        $data = $this->normalizePayload($raw);

        if ($this->model->insert($data)) {
            $newId = $this->model->getInsertID();
            $created = $this->model->find($newId);
            return $this->sendResponse($this->formatPackageItem($created), 'Paket layanan berhasil ditambahkan', 201);
        }

        return $this->sendError('Gagal menyimpan paket layanan', 400, $this->model->errors());
    }

    public function update($id = null)
    {
        if (!$id || !$this->model->find($id)) {
            return $this->sendError('Paket layanan tidak ditemukan', 404);
        }

        $raw = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $data = $this->normalizePayload($raw);

        if ($this->model->update($id, $data)) {
            $updated = $this->model->find($id);
            return $this->sendResponse($this->formatPackageItem($updated), 'Paket layanan berhasil diperbarui', 200);
        }

        return $this->sendError('Gagal memperbarui paket layanan', 400, $this->model->errors());
    }

    public function delete($id = null)
    {
        if (!$id || !$this->model->find($id)) {
            return $this->sendError('Paket layanan tidak ditemukan', 404);
        }

        if ($this->model->delete($id)) {
            return $this->sendResponse(['id' => $id], 'Paket layanan berhasil dihapus', 200);
        }

        return $this->sendError('Gagal menghapus paket layanan', 500);
    }

    private function normalizePayload(array $raw): array
    {
        $included = $raw['included_items'] ?? $raw['includedItems'] ?? [];
        if (is_string($included)) {
            $included = json_decode($included, true) ?? [];
        }

        return [
            'name'           => trim((string) ($raw['name'] ?? $raw['nama'] ?? '')),
            'category'       => trim((string) ($raw['category'] ?? $raw['kategori'] ?? '')),
            'price'          => (float) ($raw['price'] ?? $raw['harga'] ?? 0),
            'image_url'      => trim((string) ($raw['image_url'] ?? $raw['imageUrl'] ?? $raw['gambar'] ?? '')),
            'description'    => trim((string) ($raw['description'] ?? $raw['deskripsi'] ?? '')),
            'included_items' => is_array($included) ? $included : [],
        ];
    }

    private function formatPackageItem(array $item): array
    {
        $included = $item['included_items'] ?? [];
        if (is_string($included)) {
            $included = json_decode($included, true) ?? [];
        }

        $item['price']          = (float) $item['price'];
        $item['imageUrl']       = $item['image_url'] ?? '';
        $item['included_items'] = $included;
        $item['includedItems']  = $included;

        return $item;
    }
}
