<?php

namespace App\Controllers\Api;

use App\Models\TestimonialModel;

class Testimonials extends BaseApiController
{
    protected $modelName = 'App\Models\TestimonialModel';
    protected $format    = 'json';

    public function __construct()
    {
        $this->model = new TestimonialModel();
    }

    public function index()
    {
        return $this->sendResponse($this->model->orderBy('id', 'DESC')->findAll(), 'Daftar testimoni berhasil diambil', 200);
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if ($data) {
            return $this->sendResponse($data, 'Detail testimoni berhasil diambil', 200);
        }
        return $this->sendError('Data tidak ditemukan', 404);
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        $data = $this->enrichFromTikTokOembed(is_array($data) ? $data : []);

        if ($this->model->insert($data)) {
            $data['id'] = $this->model->getInsertID();
            return $this->sendResponse($data, 'Data berhasil disimpan', 201);
        }
        return $this->sendError('Gagal menyimpan testimoni', 400, $this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $data = $this->enrichFromTikTokOembed(is_array($data) ? $data : []);

        if ($this->model->update($id, $data)) {
            return $this->sendResponse($data, 'Data berhasil diubah', 200);
        }
        return $this->sendError('Gagal memperbarui testimoni', 400, $this->model->errors());
    }

    /**
     * Jika tautan adalah TikTok dan thumbnail/judul belum diisi manual,
     * coba ambil metadata resmi dari TikTok oEmbed API secara non-blocking.
     */
    private function enrichFromTikTokOembed(array $data): array
    {
        $url = trim((string) ($data['ig_url'] ?? ''));
        if ($url === '' || stripos($url, 'tiktok.com') === false) {
            return $data;
        }

        $needsThumb = trim((string) ($data['thumbnail_url'] ?? '')) === '';
        $needsTitle = trim((string) ($data['title'] ?? '')) === '';
        if (!$needsThumb && !$needsTitle) {
            return $data;
        }

        try {
            $ctx  = stream_context_create(['http' => ['timeout' => 3, 'ignore_errors' => true]]);
            $body = @file_get_contents('https://www.tiktok.com/oembed?url=' . rawurlencode($url), false, $ctx);
            if ($body !== false) {
                $meta = json_decode($body, true);
                if (is_array($meta)) {
                    if ($needsThumb && !empty($meta['thumbnail_url'])) {
                        $data['thumbnail_url'] = (string) $meta['thumbnail_url'];
                    }
                    if ($needsTitle && !empty($meta['title'])) {
                        $data['title'] = mb_substr(trim((string) $meta['title']), 0, 145);
                    }
                }
            }
        } catch (\Throwable) {
            // Abaikan bila offline; admin tetap bisa mengisi manual
        }

        return $data;
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->sendResponse(['id' => $id], 'Data berhasil dihapus', 200);
        }
        return $this->sendError('Data tidak ditemukan', 404);
    }
}
