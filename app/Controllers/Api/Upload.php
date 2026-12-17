<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class Upload extends ResourceController
{
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'application/pdf',
    ];
    private const MAX_BYTES = 5 * 1024 * 1024; // 5 MB

    public function index()
    {
        $file = $this->request->getFile('file');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->fail('File tidak valid atau tidak ditemukan', 400);
        }

        if ($file->getSize() > self::MAX_BYTES) {
            return $this->fail('Ukuran file maksimal 5 MB', 400);
        }

        $ext  = strtolower($file->guessExtension() ?: $file->getClientExtension());
        $mime = strtolower((string) $file->getMimeType());

        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true) || !in_array($mime, self::ALLOWED_MIMES, true)) {
            return $this->fail('Tipe file tidak diizinkan. Gunakan JPG, PNG, WebP, atau PDF.', 400);
        }

        $newName = $file->getRandomName();
        $targetDir = FCPATH . 'uploads';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        if ($file->move($targetDir, $newName)) {
            return $this->respond([
                'status'  => 200,
                'message' => 'File berhasil diunggah',
                'url'     => '/api/uploads/' . $newName,
                'type'    => $mime,
            ], 200);
        }

        return $this->fail('Gagal memindahkan file', 500);
    }

    public function serve($filename)
    {
        // Guard against path traversal: only allow clean filenames inside public/uploads
        $safeName = basename((string) $filename);
        $baseDir  = realpath(FCPATH . 'uploads');
        $path     = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $safeName) : false;

        if (!$path || !$baseDir || !str_starts_with($path, $baseDir . DIRECTORY_SEPARATOR) || !is_file($path)) {
            $this->response->setStatusCode(404);
            $this->response->setContentType('image/png');
            $this->response->setBody(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));
            $this->response->setHeader('Access-Control-Allow-Origin', '*');
            return $this->response;
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';

        $this->response->setContentType($mime);
        $this->response->setBody(file_get_contents($path));
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        $this->response->setHeader('Cross-Origin-Resource-Policy', 'cross-origin');
        return $this->response;
    }
}
