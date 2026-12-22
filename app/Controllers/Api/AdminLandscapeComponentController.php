<?php

namespace App\Controllers\Api;

use App\Models\AuditLogModel;
use App\Models\LandscapeCompatibilityRuleModel;
use App\Models\LandscapeComponentModel;
use App\Models\LandscapeFunctionModel;
use App\Models\LandscapeStyleModel;
use App\Models\PlantEnvironmentRequirementModel;
use App\Models\SpkThemeModel;

class AdminLandscapeComponentController extends BaseApiController
{
    /**
     * GET /api/admin/landscape-catalog
     * Mengembalikan seluruh master adaptif (gaya, fungsi, komponen, tanaman, aturan) untuk panel Admin.
     */
    public function catalog()
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak: hanya admin yang diizinkan.', 403);
        }

        return $this->sendResponse([
            'themes'     => (new SpkThemeModel())->orderBy('theme_code', 'ASC')->findAll(),
            'styles'     => (new LandscapeStyleModel())->orderBy('sort_order', 'ASC')->findAll(),
            'functions'  => (new LandscapeFunctionModel())->orderBy('sort_order', 'ASC')->findAll(),
            'components' => (new LandscapeComponentModel())->orderBy('id', 'DESC')->findAll(),
            'plants'     => (new PlantEnvironmentRequirementModel())->orderBy('id', 'DESC')->findAll(),
            'rules'      => (new LandscapeCompatibilityRuleModel())->orderBy('priority', 'ASC')->findAll(),
        ], 'Master katalog adaptif berhasil diambil', 200);
    }

    // --- STYLES ---
    public function saveStyle($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $data  = $this->request->getJSON(true) ?? $this->request->getPost();
        $model = new LandscapeStyleModel();
        $name  = trim((string) ($data['name'] ?? ''));
        $code  = strtoupper(trim((string) ($data['code'] ?? '')));

        if ($id) {
            if (!$model->find((int) $id)) {
                return $this->sendError('Gaya desain tidak ditemukan.', 404);
            }
            $payload = array_filter([
                'name'                  => $name ?: null,
                'description'           => $data['description'] ?? null,
                'suitable_orientations' => $data['suitable_orientations'] ?? null,
                'min_recommended_area'  => isset($data['min_recommended_area']) ? (float) $data['min_recommended_area'] : null,
                'typical_maintenance'   => $data['typical_maintenance'] ?? null,
                'is_active'             => isset($data['is_active']) ? (int) $data['is_active'] : null,
            ], fn($v) => $v !== null);
            $model->update((int) $id, $payload);
            AuditLogModel::record('landscape_style.update', 'landscape_style', (string) $id, $admin);
            return $this->sendResponse($model->find((int) $id), 'Gaya desain diperbarui', 200);
        }

        if ($code === '' || $name === '') {
            return $this->sendError('code dan name wajib diisi.', 422);
        }
        $slug = trim((string) ($data['slug'] ?? strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name))), '-');
        $newId = $model->insert([
            'code'                  => $code,
            'name'                  => $name,
            'slug'                  => $slug,
            'description'           => $data['description'] ?? null,
            'suitable_orientations' => $data['suitable_orientations'] ?? 'horizontal',
            'min_recommended_area'  => (float) ($data['min_recommended_area'] ?? 5),
            'typical_maintenance'   => $data['typical_maintenance'] ?? 'sedang',
            'is_active'             => isset($data['is_active']) ? (int) $data['is_active'] : 1,
            'sort_order'            => (int) ($data['sort_order'] ?? 50),
        ]);
        AuditLogModel::record('landscape_style.create', 'landscape_style', (string) $newId, $admin, ['code' => $code]);
        return $this->sendResponse($model->find($newId), 'Gaya desain ditambahkan', 201);
    }

    // --- FUNCTIONS ---
    public function saveFunction($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $data  = $this->request->getJSON(true) ?? $this->request->getPost();
        $model = new LandscapeFunctionModel();
        $name  = trim((string) ($data['name'] ?? ''));
        $code  = strtoupper(trim((string) ($data['code'] ?? '')));

        if ($id) {
            if (!$model->find((int) $id)) {
                return $this->sendError('Fungsi taman tidak ditemukan.', 404);
            }
            $payload = array_filter([
                'name'                 => $name ?: null,
                'description'          => $data['description'] ?? null,
                'legacy_c5_code'       => array_key_exists('legacy_c5_code', $data) ? ($data['legacy_c5_code'] ?: null) : null,
                'min_recommended_area' => isset($data['min_recommended_area']) ? (float) $data['min_recommended_area'] : null,
                'is_active'            => isset($data['is_active']) ? (int) $data['is_active'] : null,
            ], fn($v) => $v !== null);
            $model->update((int) $id, $payload);
            AuditLogModel::record('landscape_function.update', 'landscape_function', (string) $id, $admin);
            return $this->sendResponse($model->find((int) $id), 'Fungsi taman diperbarui', 200);
        }

        if ($code === '' || $name === '') {
            return $this->sendError('code dan name wajib diisi.', 422);
        }
        $slug = trim((string) ($data['slug'] ?? strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name))), '-');
        $newId = $model->insert([
            'code'                   => $code,
            'name'                   => $name,
            'slug'                   => $slug,
            'legacy_c5_code'         => trim((string) ($data['legacy_c5_code'] ?? '')) ?: null,
            'description'            => $data['description'] ?? null,
            'requires_water_feature' => !empty($data['requires_water_feature']) ? 1 : 0,
            'min_recommended_area'   => (float) ($data['min_recommended_area'] ?? 4),
            'is_active'              => isset($data['is_active']) ? (int) $data['is_active'] : 1,
            'sort_order'             => (int) ($data['sort_order'] ?? 50),
        ]);
        AuditLogModel::record('landscape_function.create', 'landscape_function', (string) $newId, $admin, ['code' => $code]);
        return $this->sendResponse($model->find($newId), 'Fungsi taman ditambahkan', 201);
    }

    // --- COMPONENTS ---
    public function saveComponent($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $data  = $this->request->getJSON(true) ?? $this->request->getPost();
        $model = new LandscapeComponentModel();

        $fields = [
            'name', 'component_type', 'style_id', 'function_id', 'description',
            'orientation', 'area_type', 'min_area_m2', 'max_area_m2',
            'light_min', 'light_max', 'maintenance_level', 'maintenance_score',
            'water_need', 'soil_compatibility', 'drainage_requirement',
            'cost_min_per_m2', 'cost_max_per_m2', 'fixed_cost_min', 'fixed_cost_max',
            'cost_source', 'validation_status', 'is_active',
        ];
        $payload = [];
        foreach ($fields as $f) {
            if (array_key_exists($f, $data)) {
                $payload[$f] = ($data[$f] === '') ? null : $data[$f];
            }
        }

        if ($id) {
            if (!$model->find((int) $id)) {
                return $this->sendError('Komponen lanskap tidak ditemukan.', 404);
            }
            $model->update((int) $id, $payload);
            AuditLogModel::record('landscape_component.update', 'landscape_component', (string) $id, $admin);
            return $this->sendResponse($model->find((int) $id), 'Komponen lanskap diperbarui', 200);
        }

        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        if ($code === '' || empty($payload['name'])) {
            return $this->sendError('code dan name wajib diisi.', 422);
        }
        $payload['code'] = $code;
        $payload['validation_status'] = $payload['validation_status'] ?? 'draft';
        $payload['is_active'] = isset($payload['is_active']) ? (int) $payload['is_active'] : 1;

        $newId = $model->insert($payload);
        AuditLogModel::record('landscape_component.create', 'landscape_component', (string) $newId, $admin, ['code' => $code]);
        return $this->sendResponse($model->find($newId), 'Komponen lanskap ditambahkan', 201);
    }

    public function deleteComponent($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $model = new LandscapeComponentModel();
        if (!$model->find((int) $id)) {
            return $this->sendError('Komponen tidak ditemukan.', 404);
        }
        $model->delete((int) $id);
        AuditLogModel::record('landscape_component.delete', 'landscape_component', (string) $id, $admin);
        return $this->sendResponse(null, 'Komponen berhasil dihapus', 200);
    }

    // --- PLANT ENVIRONMENT REQUIREMENTS ---
    public function savePlant($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $data  = $this->request->getJSON(true) ?? $this->request->getPost();
        $model = new PlantEnvironmentRequirementModel();

        $fields = [
            'local_name', 'scientific_name', 'plant_category', 'color_tags',
            'size_category', 'area_type', 'orientation', 'light_min', 'light_max',
            'soil_types', 'drainage_need', 'flood_tolerance', 'water_need',
            'maintenance_level', 'estimated_unit_cost', 'planting_notes',
            'validation_status', 'data_source', 'is_active',
        ];
        $payload = [];
        foreach ($fields as $f) {
            if (array_key_exists($f, $data)) {
                $payload[$f] = ($data[$f] === '') ? null : $data[$f];
            }
        }

        if ($id) {
            if (!$model->find((int) $id)) {
                return $this->sendError('Data syarat tanaman tidak ditemukan.', 404);
            }
            $model->update((int) $id, $payload);
            AuditLogModel::record('plant_requirement.update', 'plant_requirement', (string) $id, $admin);
            return $this->sendResponse($model->find((int) $id), 'Data syarat lingkungan tanaman diperbarui', 200);
        }

        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        if ($code === '' || empty($payload['local_name']) || empty($payload['scientific_name'])) {
            return $this->sendError('code, local_name, dan scientific_name wajib diisi.', 422);
        }
        $payload['code'] = $code;
        $payload['validation_status'] = $payload['validation_status'] ?? 'needs_review';
        $payload['is_active'] = isset($payload['is_active']) ? (int) $payload['is_active'] : 1;

        $newId = $model->insert($payload);
        AuditLogModel::record('plant_requirement.create', 'plant_requirement', (string) $newId, $admin, ['code' => $code]);
        return $this->sendResponse($model->find($newId), 'Data tanaman ditambahkan', 201);
    }

    // --- COMPATIBILITY RULES ---
    public function toggleRule($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $model = new LandscapeCompatibilityRuleModel();
        $rule  = $model->find((int) $id);
        if (!$rule) {
            return $this->sendError('Aturan kompatibilitas tidak ditemukan.', 404);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $newActive = array_key_exists('is_active', $data) ? (int) $data['is_active'] : ((int) $rule['is_active'] ? 0 : 1);
        $update = ['is_active' => $newActive];
        if (isset($data['message_template'])) {
            $update['message_template'] = $data['message_template'];
        }
        if (isset($data['suggested_adjustment'])) {
            $update['suggested_adjustment'] = $data['suggested_adjustment'];
        }

        $model->update((int) $id, $update);
        AuditLogModel::record('compatibility_rule.update', 'compatibility_rule', (string) $id, $admin, $update);

        return $this->sendResponse($model->find((int) $id), 'Aturan kompatibilitas diperbarui', 200);
    }

    /**
     * POST /api/admin/themes/{id}/thumbnail
     * Upload foto thumbnail resmi untuk salah satu dari 7 tema katalog (T01-T07).
     */
    public function uploadThemeThumbnail($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak: hanya admin yang diizinkan.', 403);
        }

        $model = new SpkThemeModel();
        $theme = $model->find((int) $id);
        if (!$theme) {
            return $this->sendError('Tema katalog tidak ditemukan.', 404);
        }

        $stored = $this->storeValidatedThumbnail('themes', strtolower($theme['theme_code']));
        if (!$stored['ok']) {
            return $this->sendError($stored['message'], 422);
        }

        $model->update((int) $id, ['thumbnail_url' => $stored['path']]);
        AuditLogModel::record('spk_theme.thumbnail_upload', 'spk_theme', (string) $id, $admin, [
            'theme_code'    => $theme['theme_code'],
            'thumbnail_url' => $stored['path'],
        ]);

        return $this->sendResponse($model->find((int) $id), 'Thumbnail tema berhasil diperbarui', 200);
    }

    /**
     * POST /api/admin/landscape-styles/{id}/thumbnail
     * Upload foto thumbnail untuk gaya desain adaptif (S01-S10+).
     */
    public function uploadStyleThumbnail($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak: hanya admin yang diizinkan.', 403);
        }

        $model = new LandscapeStyleModel();
        $style = $model->find((int) $id);
        if (!$style) {
            return $this->sendError('Gaya desain tidak ditemukan.', 404);
        }

        $stored = $this->storeValidatedThumbnail('styles', strtolower($style['code']));
        if (!$stored['ok']) {
            return $this->sendError($stored['message'], 422);
        }

        $model->update((int) $id, ['thumbnail_url' => $stored['path']]);
        AuditLogModel::record('landscape_style.thumbnail_upload', 'landscape_style', (string) $id, $admin, [
            'style_code'    => $style['code'],
            'thumbnail_url' => $stored['path'],
        ]);

        return $this->sendResponse($model->find((int) $id), 'Thumbnail gaya desain berhasil diperbarui', 200);
    }

    private function storeValidatedThumbnail(string $subFolder, string $prefix): array
    {
        $file = $this->request->getFile('thumbnail') ?? $this->request->getFile('file');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return ['ok' => false, 'message' => 'File gambar thumbnail wajib diunggah dan harus valid.'];
        }

        $allowedExt  = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
        $ext         = strtolower((string) $file->getExtension());
        $mime        = strtolower((string) $file->getMimeType());

        if (!in_array($ext, $allowedExt, true) || !in_array($mime, $allowedMime, true)) {
            return ['ok' => false, 'message' => 'Format file harus JPG, PNG, atau WEBP.'];
        }

        if ($file->getSize() > 4 * 1024 * 1024) {
            return ['ok' => false, 'message' => 'Ukuran file maksimal 4 MB.'];
        }

        $targetDir = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'thumbnails' . DIRECTORY_SEPARATOR . $subFolder;
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0775, true);
        }

        $safePrefix = preg_replace('/[^a-z0-9_-]/i', '', $prefix) ?: 'thumb';
        $fileName   = $safePrefix . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
        $file->move($targetDir, $fileName);

        return [
            'ok'   => true,
            'path' => "uploads/thumbnails/{$subFolder}/{$fileName}",
        ];
    }
}
