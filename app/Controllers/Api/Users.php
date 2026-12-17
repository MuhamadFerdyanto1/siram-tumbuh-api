<?php

namespace App\Controllers\Api;

use App\Models\UserModel;

class Users extends BaseApiController
{
    protected $modelName = 'App\Models\UserModel';
    protected $format    = 'json';
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * GET /api/users
     * Supports ?role=client or ?role=worker
     */
    public function index()
    {
        $role   = $this->request->getGet('role');
        $search = $this->request->getGet('search');

        $builder = $this->userModel;

        if (!empty($role)) {
            $builder = $builder->where('role', strtolower(trim($role)));
        }

        if (!empty($search)) {
            $builder = $builder->groupStart()
                ->like('name', trim($search))
                ->orLike('email', trim($search))
                ->orLike('phone', trim($search))
                ->groupEnd();
        }

        $users = $builder->orderBy('name', 'ASC')->findAll();

        foreach ($users as &$u) {
            $u = $this->formatUser($u);
        }

        return $this->sendResponse($users, 'Daftar pengguna berhasil diambil', 200);
    }

    /**
     * GET /api/users/{id}
     */
    public function show($id = null)
    {
        if (!$id) {
            return $this->sendError('ID pengguna wajib diisi', 400);
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->sendError('Pengguna tidak ditemukan', 404);
        }

        return $this->sendResponse($this->formatUser($user), 'Detail pengguna berhasil diambil', 200);
    }

    /**
     * POST /api/users
     */
    public function create()
    {
        $raw = $this->request->getJSON(true) ?? $this->request->getPost();

        $name     = trim((string) ($raw['name'] ?? $raw['nama'] ?? ''));
        $phone    = trim((string) ($raw['phone'] ?? $raw['wa'] ?? $raw['hp'] ?? ''));
        $email    = strtolower(trim((string) ($raw['email'] ?? '')));
        $address  = trim((string) ($raw['address'] ?? $raw['alamat'] ?? ''));
        $role     = strtolower(trim((string) ($raw['role'] ?? 'client')));
        $position = trim((string) ($raw['position'] ?? $raw['posisi'] ?? ''));
        $password = (string) ($raw['password'] ?? '');

        if (empty($name)) {
            return $this->sendError('Nama pengguna wajib diisi', 400);
        }

        if (!in_array($role, ['admin', 'worker', 'supervisor', 'client'])) {
            $role = 'client';
        }

        if (in_array($role, ['admin', 'worker', 'supervisor']) && empty($email)) {
            return $this->sendError('Email wajib diisi untuk akun pekerja/admin', 400);
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->sendError('Format email tidak valid', 400);
        }

        // Check duplicate email if provided
        if (!empty($email)) {
            $existing = $this->userModel->where('email', $email)->first();
            if ($existing) {
                return $this->sendError('Email sudah terdaftar pada sistem', 400);
            }
        }

        $passwordHash = !empty($password)
            ? password_hash($password, PASSWORD_DEFAULT)
            : password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);

        $data = [
            'name'          => $name,
            'email'         => !empty($email) ? $email : null,
            'phone'         => $phone,
            'address'       => $address,
            'role'          => $role,
            'position'      => !empty($position) ? $position : ($role === 'worker' ? 'Tukang Taman' : null),
            'password_hash' => $passwordHash,
            'status'        => $raw['status'] ?? 'active',
        ];

        if ($this->userModel->insert($data)) {
            $newId = $this->userModel->getInsertID();
            $created = $this->userModel->find($newId);
            return $this->sendResponse($this->formatUser($created), 'Data pengguna berhasil ditambahkan', 201);
        }

        return $this->sendError('Gagal menyimpan data pengguna', 400, $this->userModel->errors());
    }

    /**
     * PUT /api/users/{id}
     */
    public function update($id = null)
    {
        if (!$id) {
            return $this->sendError('ID pengguna wajib diisi', 400);
        }

        $existing = $this->userModel->find($id);
        if (!$existing) {
            return $this->sendError('Pengguna tidak ditemukan', 404);
        }

        $raw = $this->request->getJSON(true) ?? $this->request->getRawInput();

        $updateData = [];

        if (isset($raw['name']) || isset($raw['nama'])) {
            $updateData['name'] = trim((string) ($raw['name'] ?? $raw['nama']));
        }
        if (isset($raw['phone']) || isset($raw['wa']) || isset($raw['hp'])) {
            $updateData['phone'] = trim((string) ($raw['phone'] ?? $raw['wa'] ?? $raw['hp']));
        }
        if (array_key_exists('email', $raw)) {
            $email = strtolower(trim((string) $raw['email']));
            if (!empty($email)) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return $this->sendError('Format email tidak valid', 400);
                }
                $dup = $this->userModel->where('email', $email)->where('id !=', $id)->first();
                if ($dup) {
                    return $this->sendError('Email sudah digunakan pengguna lain', 400);
                }
                $updateData['email'] = $email;
            } else {
                $updateData['email'] = null;
            }
        }
        if (isset($raw['address']) || isset($raw['alamat'])) {
            $updateData['address'] = trim((string) ($raw['address'] ?? $raw['alamat']));
        }
        if (isset($raw['position']) || isset($raw['posisi'])) {
            $updateData['position'] = trim((string) ($raw['position'] ?? $raw['posisi']));
        }
        if (isset($raw['role']) && in_array($raw['role'], ['admin', 'worker', 'supervisor', 'client'])) {
            $updateData['role'] = $raw['role'];
        }
        if (isset($raw['status']) && in_array($raw['status'], ['active', 'inactive'])) {
            $updateData['status'] = $raw['status'];
        }
        if (!empty($raw['password'])) {
            $updateData['password_hash'] = password_hash((string) $raw['password'], PASSWORD_DEFAULT);
        }

        if (empty($updateData)) {
            return $this->sendResponse($this->formatUser($existing), 'Tidak ada perubahan data', 200);
        }

        if ($this->userModel->update($id, $updateData)) {
            $updated = $this->userModel->find($id);
            return $this->sendResponse($this->formatUser($updated), 'Data pengguna berhasil diperbarui', 200);
        }

        return $this->sendError('Gagal memperbarui pengguna', 400, $this->userModel->errors());
    }

    /**
     * DELETE /api/users/{id}
     */
    public function delete($id = null)
    {
        if ($id === null) {
            return $this->sendError('ID pengguna tidak diberikan', 400);
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->sendError('Pengguna tidak ditemukan', 404);
        }

        if ($this->userModel->delete($id)) {
            return $this->sendResponse(['id' => $id], 'Pengguna berhasil dihapus secara permanen', 200);
        }

        return $this->sendError('Gagal menghapus pengguna dari database', 500);
    }

    private function formatUser(array $user): array
    {
        unset($user['password_hash']);

        // Alias fields for frontend compatibility (klien & pekerja table in Admin Panel)
        $user['nama']   = $user['name'] ?? '';
        $user['wa']     = $user['phone'] ?? '';
        $user['hp']     = $user['phone'] ?? '';
        $user['alamat'] = $user['address'] ?? '';
        $user['posisi'] = $user['position'] ?? ($user['role'] === 'worker' ? 'Tukang Taman' : '');

        return $user;
    }
}
