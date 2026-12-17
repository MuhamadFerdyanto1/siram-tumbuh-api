<?php

namespace App\Controllers\Api;

use App\Models\SpkThemeModel;
use App\Models\ThemeCostModel;
use App\Models\WishlistModel;

class Wishlists extends BaseApiController
{
    public function index()
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        $rows = (new WishlistModel())
            ->where('user_id', (int) $user['id'])
            ->orderBy('id', 'DESC')
            ->findAll();

        if (empty($rows)) {
            return $this->sendResponse([], 'Daftar tema favorit kosong', 200);
        }

        $themeIds = array_map(fn($r) => (int) $r['theme_id'], $rows);
        $themes   = (new SpkThemeModel())->whereIn('id', $themeIds)->findAll();
        $costs    = (new ThemeCostModel())->whereIn('theme_id', $themeIds)->findAll();

        $themesById = [];
        foreach ($themes as $t) {
            $themesById[(int) $t['id']] = $t;
        }
        $costsByTheme = [];
        foreach ($costs as $c) {
            $costsByTheme[(int) $c['theme_id']] = $c;
        }

        $result = [];
        foreach ($rows as $row) {
            $tid = (int) $row['theme_id'];
            if (!isset($themesById[$tid])) {
                continue;
            }
            $t = $themesById[$tid];
            $t['id']          = $tid;
            $t['wishlist_id'] = (int) $row['id'];
            $t['saved_at']    = $row['created_at'];
            $t['cost']        = $costsByTheme[$tid] ?? null;
            $result[]         = $t;
        }

        return $this->sendResponse($result, 'Daftar tema favorit berhasil diambil', 200);
    }

    public function create()
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        $data  = $this->request->getJSON(true) ?? $this->request->getPost();
        $theme = $this->findTheme($data['theme_id'] ?? $data['theme_code'] ?? null);
        if (!$theme) {
            return $this->sendError('Tema taman tropis tidak ditemukan', 404);
        }

        $model    = new WishlistModel();
        $userId   = (int) $user['id'];
        $themeId  = (int) $theme['id'];
        $existing = $model->where('user_id', $userId)->where('theme_id', $themeId)->first();

        if ($existing) {
            return $this->sendResponse([
                'wishlist_id' => (int) $existing['id'],
                'theme_id'    => $themeId,
                'theme_code'  => $theme['theme_code'],
            ], 'Tema sudah ada di daftar favorit', 200);
        }

        $id = $model->insert([
            'user_id'    => $userId,
            'theme_id'   => $themeId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->sendResponse([
            'wishlist_id' => (int) $id,
            'theme_id'    => $themeId,
            'theme_code'  => $theme['theme_code'],
        ], 'Tema ditambahkan ke favorit', 201);
    }

    public function delete($themeKey = null)
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        $theme = $this->findTheme($themeKey);
        if (!$theme) {
            return $this->sendError('Tema tidak ditemukan', 404);
        }

        (new WishlistModel())
            ->where('user_id', (int) $user['id'])
            ->where('theme_id', (int) $theme['id'])
            ->delete();

        return $this->sendResponse(['theme_id' => (int) $theme['id']], 'Tema dihapus dari favorit', 200);
    }

    private function findTheme($key): ?array
    {
        if (empty($key)) {
            return null;
        }
        $themeModel = new SpkThemeModel();
        return is_numeric($key)
            ? $themeModel->find((int) $key)
            : $themeModel->where('theme_code', strtoupper(trim((string) $key)))->first();
    }
}
