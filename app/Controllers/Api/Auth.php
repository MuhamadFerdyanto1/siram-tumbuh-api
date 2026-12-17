<?php

namespace App\Controllers\Api;

use App\Models\UserModel;

class Auth extends BaseApiController
{
    protected $format = 'json';
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        $throttler = \Config\Services::throttler();
        if ($throttler->check(md5('login_' . $this->request->getIPAddress()), 20, MINUTE) === false) {
            return $this->sendError('Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.', 429);
        }

        $request = $this->request->getJSON(true) ?? $this->request->getPost();

        if (empty($request['email']) || empty($request['password'])) {
            return $this->sendError('Email dan password harus diisi', 400);
        }

        $email = strtolower(trim($request['email']));
        $user  = $this->userModel->where('email', $email)->first();

        if (!$user) {
            return $this->sendError('Email atau password salah', 401);
        }

        if ($user['status'] !== 'active') {
            return $this->sendError('Akun Anda tidak aktif. Hubungi admin.', 401);
        }

        if (empty($user['password_hash']) || !password_verify($request['password'], $user['password_hash'])) {
            \App\Models\AuditLogModel::record('auth.login_failed', 'user', (string) $user['id'], ['email' => $email]);
            return $this->sendError('Email atau password salah', 401);
        }

        // Check optional required_role parameter (e.g. admin login screen)
        if (!empty($request['required_role'])) {
            $reqRoles = is_array($request['required_role']) ? $request['required_role'] : [$request['required_role']];
            if (!in_array($user['role'], $reqRoles)) {
                return $this->sendError('Akses ditolak: Akun Anda tidak memiliki hak akses ke panel ini.', 403);
            }
        }

        $token = $this->generateSignedToken($user);
        \App\Models\AuditLogModel::record('auth.login_success', 'user', (string) $user['id'], $user);

        unset($user['password_hash']);

        return $this->sendResponse([
            'user'  => $user,
            'token' => $token,
        ], 'Login berhasil', 200);
    }

    public function register()
    {
        $request = $this->request->getJSON(true) ?? $this->request->getPost();

        $name     = trim((string) ($request['name'] ?? $request['nama'] ?? ''));
        $email    = strtolower(trim((string) ($request['email'] ?? '')));
        $password = (string) ($request['password'] ?? '');
        $phone    = trim((string) ($request['phone'] ?? $request['wa'] ?? ''));
        $address  = trim((string) ($request['address'] ?? $request['alamat'] ?? ''));

        if (empty($name) || empty($email) || empty($password)) {
            return $this->sendError('Nama, email, dan password wajib diisi', 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->sendError('Format email tidak valid', 400);
        }

        $existing = $this->userModel->where('email', $email)->first();
        if ($existing) {
            return $this->sendError('Email sudah terdaftar', 400);
        }

        $data = [
            'name'          => $name,
            'email'         => $email,
            'phone'         => $phone,
            'address'       => $address,
            'role'          => 'client',
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'status'        => 'active',
        ];

        if ($this->userModel->insert($data)) {
            $user = $this->userModel->find($this->userModel->getInsertID());
            $token = $this->generateSignedToken($user);
            unset($user['password_hash']);

            return $this->sendResponse([
                'user'  => $user,
                'token' => $token,
            ], 'Registrasi berhasil', 201);
        }

        return $this->sendError('Gagal mendaftarkan akun', 500);
    }

    public function me()
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Sesi tidak valid atau telah berakhir', 401);
        }

        unset($user['password_hash']);
        return $this->sendResponse(['user' => $user], 'Sesi aktif', 200);
    }

    public function profile()
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        unset($user['password_hash']);
        return $this->sendResponse(['user' => $user], 'Profil berhasil diambil', 200);
    }

    public function updateProfile()
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        $request = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $update  = [];

        if (array_key_exists('name', $request)) {
            $name = trim((string) $request['name']);
            if (mb_strlen($name) < 2) {
                return $this->sendError('Nama minimal 2 karakter', 400);
            }
            $update['name'] = $name;
        }

        if (array_key_exists('email', $request)) {
            $email = strtolower(trim((string) $request['email']));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->sendError('Format email tidak valid', 400);
            }
            $dup = $this->userModel->where('email', $email)->where('id !=', $user['id'])->first();
            if ($dup) {
                return $this->sendError('Email sudah digunakan akun lain', 400);
            }
            $update['email'] = $email;
        }

        if (array_key_exists('phone', $request)) {
            $update['phone'] = trim((string) $request['phone']);
        }

        if (array_key_exists('address', $request)) {
            $update['address'] = trim((string) $request['address']);
        }

        if (empty($update)) {
            unset($user['password_hash']);
            return $this->sendResponse(['user' => $user], 'Tidak ada perubahan profil', 200);
        }

        $oldEmail = strtolower(trim((string) ($user['email'] ?? '')));
        $this->userModel->update($user['id'], $update);

        // Keep projects linked when customer updates their email
        if (!empty($update['email']) && $oldEmail !== '' && $update['email'] !== $oldEmail) {
            $db = \Config\Database::connect();
            $db->table('projects')->where('klien_email', $oldEmail)->update(['klien_email' => $update['email']]);
        }

        $updated = $this->userModel->find($user['id']);
        unset($updated['password_hash']);

        return $this->sendResponse(['user' => $updated], 'Profil berhasil diperbarui', 200);
    }

    public function uploadAvatar()
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        $file = $this->request->getFile('avatar');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->sendError('File foto profil tidak valid', 400);
        }

        if ($file->getSize() > 3 * 1024 * 1024) {
            return $this->sendError('Ukuran foto profil maksimal 3 MB', 400);
        }

        $ext  = strtolower($file->guessExtension() ?: $file->getClientExtension());
        $mime = strtolower((string) $file->getMimeType());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $this->sendError('Foto profil harus berupa JPG, PNG, atau WebP', 400);
        }

        $dir = FCPATH . 'uploads/avatars';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($dir, $newName);
        $avatarPath = 'uploads/avatars/' . $newName;

        $this->userModel->update($user['id'], ['avatar' => $avatarPath]);
        $updated = $this->userModel->find($user['id']);
        unset($updated['password_hash']);

        return $this->sendResponse(['user' => $updated, 'avatar' => $avatarPath], 'Foto profil berhasil diperbarui', 200);
    }

    public function changePassword()
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        $request         = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $currentPassword = (string) ($request['current_password'] ?? '');
        $newPassword     = (string) ($request['new_password'] ?? '');

        if ($currentPassword === '' || strlen($newPassword) < 6) {
            return $this->sendError('Password lama wajib diisi dan password baru minimal 6 karakter', 400);
        }

        if (empty($user['password_hash']) || !password_verify($currentPassword, $user['password_hash'])) {
            return $this->sendError('Password lama tidak sesuai', 400);
        }

        $this->userModel->update($user['id'], [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);
        \App\Models\AuditLogModel::record('auth.password_changed', 'user', (string) $user['id'], $user);

        return $this->sendResponse(null, 'Password berhasil diperbarui', 200);
    }

    public function logout()
    {
        return $this->sendResponse(null, 'Logout berhasil', 200);
    }

    public function register_worker()
    {
        $request = $this->request->getJSON(true) ?? $this->request->getPost();

        if (empty($request['email']) || empty($request['name']) || empty($request['phone'])) {
            return $this->sendError('Nama, Email, dan No. HP wajib diisi', 400);
        }

        $email    = strtolower(trim($request['email']));
        $position = trim((string) ($request['position'] ?? $request['posisi'] ?? 'Tukang Taman'));
        $existing = $this->userModel->where('email', $email)->first();

        if ($existing) {
            $updateData = [
                'name'     => trim($request['name']),
                'phone'    => trim($request['phone']),
                'position' => $position,
                'role'     => 'worker',
            ];
            if (!empty($request['password'])) {
                $updateData['password_hash'] = password_hash($request['password'], PASSWORD_DEFAULT);
            }
            $this->userModel->update($existing['id'], $updateData);
            $updated = $this->userModel->find($existing['id']);
            unset($updated['password_hash']);
            return $this->sendResponse($updated, 'Worker diperbarui', 200);
        }

        if (empty($request['password'])) {
            return $this->sendError('Password wajib diisi untuk pekerja baru', 400);
        }

        $data = [
            'name'          => trim($request['name']),
            'email'         => $email,
            'phone'         => trim($request['phone']),
            'role'          => 'worker',
            'position'      => $position,
            'password_hash' => password_hash($request['password'], PASSWORD_DEFAULT),
            'status'        => 'active',
        ];

        if ($this->userModel->insert($data)) {
            $created = $this->userModel->find($this->userModel->getInsertID());
            unset($created['password_hash']);
            return $this->sendResponse($created, 'Worker berhasil didaftarkan', 201);
        }
        return $this->sendError('Gagal mendaftar worker', 500);
    }

    public function loginWithGoogle()
    {
        $request = $this->request->getJSON(true) ?? $this->request->getPost();
        $idToken = trim((string) ($request['id_token'] ?? ''));

        $email = '';
        $name  = '';

        if ($idToken !== '') {
            $ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($idToken));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $info = json_decode((string) $resp, true);
            if ($code !== 200 || empty($info['email']) || ($info['email_verified'] ?? '') !== 'true') {
                \App\Models\AuditLogModel::record('auth.google_invalid_token', 'auth', null, null);
                return $this->sendError('Google ID Token tidak valid atau email belum terverifikasi', 401);
            }
            $email = strtolower(trim((string) $info['email']));
            $name  = trim((string) ($info['name'] ?? $request['name'] ?? explode('@', $email)[0]));
        } elseif (filter_var(env('ALLOW_LEGACY_GOOGLE_LOGIN', false), FILTER_VALIDATE_BOOLEAN)) {
            if (empty($request['email']) || empty($request['name'])) {
                return $this->sendError('Email dan Nama wajib dikirim dari Google', 400);
            }
            $email = strtolower(trim((string) $request['email']));
            $name  = trim((string) $request['name']);
        } else {
            return $this->sendError('Google ID Token wajib disertakan untuk verifikasi keamanan', 400);
        }

        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            $data = [
                'name'          => $name,
                'email'         => $email,
                'phone'         => '',
                'role'          => 'client',
                'password_hash' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
                'status'        => 'active',
            ];

            if (!$this->userModel->insert($data)) {
                return $this->sendError('Gagal membuat akun otomatis via Google', 500);
            }

            $user = $this->userModel->find($this->userModel->getInsertID());
        }

        if ($user['status'] !== 'active') {
            return $this->sendError('Akun Anda tidak aktif. Hubungi admin.', 401);
        }

        $token = $this->generateSignedToken($user);
        unset($user['password_hash']);

        return $this->sendResponse([
            'user'  => $user,
            'token' => $token,
        ], 'Login Google berhasil', 200);
    }

}
