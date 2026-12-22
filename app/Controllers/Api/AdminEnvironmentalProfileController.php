<?php

namespace App\Controllers\Api;

use App\Models\AuditLogModel;
use App\Models\EnvironmentalProfileModel;
use App\Models\EnvironmentalProfileRegionModel;

class AdminEnvironmentalProfileController extends BaseApiController
{
    public function index()
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak: hanya admin yang diizinkan.', 403);
        }

        $profiles = (new EnvironmentalProfileModel())->orderBy('id', 'DESC')->findAll();
        $regions  = (new EnvironmentalProfileRegionModel())->orderBy('match_priority', 'DESC')->findAll();

        $regByProfile = [];
        foreach ($regions as $r) {
            $regByProfile[(int) $r['environmental_profile_id']][] = $r;
        }

        foreach ($profiles as &$p) {
            $p['regions'] = $regByProfile[(int) $p['id']] ?? [];
        }

        return $this->sendResponse($profiles, 'Daftar profil lingkungan berhasil diambil', 200);
    }

    public function create()
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak: hanya admin yang diizinkan.', 403);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        $code = strtoupper(trim((string) ($data['profile_code'] ?? '')));
        $name = trim((string) ($data['profile_name'] ?? ''));

        if ($code === '' || $name === '') {
            return $this->sendError('profile_code dan profile_name wajib diisi.', 422);
        }

        $model = new EnvironmentalProfileModel();
        if ($model->withDeleted()->where('profile_code', $code)->first()) {
            return $this->sendError('profile_code sudah terdaftar.', 422);
        }

        $status = in_array(($data['validation_status'] ?? ''), ['draft', 'needs_review', 'verified', 'deprecated'], true)
            ? $data['validation_status']
            : 'draft';

        $id = $model->insert([
            'profile_code'           => $code,
            'profile_name'           => $name,
            'climate_zone'           => trim((string) ($data['climate_zone'] ?? '')) ?: null,
            'avg_temp_min_c'         => isset($data['avg_temp_min_c']) && $data['avg_temp_min_c'] !== '' ? (float) $data['avg_temp_min_c'] : null,
            'avg_temp_max_c'         => isset($data['avg_temp_max_c']) && $data['avg_temp_max_c'] !== '' ? (float) $data['avg_temp_max_c'] : null,
            'avg_humidity_pct'       => isset($data['avg_humidity_pct']) && $data['avg_humidity_pct'] !== '' ? (int) $data['avg_humidity_pct'] : null,
            'annual_rainfall_mm'     => isset($data['annual_rainfall_mm']) && $data['annual_rainfall_mm'] !== '' ? (int) $data['annual_rainfall_mm'] : null,
            'dominant_soil_type'     => trim((string) ($data['dominant_soil_type'] ?? '')) ?: null,
            'typical_drainage'       => in_array(($data['typical_drainage'] ?? ''), ['baik', 'sedang', 'buruk', 'bervariasi'], true) ? $data['typical_drainage'] : null,
            'water_availability'     => in_array(($data['water_availability'] ?? ''), ['melimpah', 'cukup', 'terbatas', 'bervariasi'], true) ? $data['water_availability'] : null,
            'flood_risk'             => in_array(($data['flood_risk'] ?? ''), ['rendah', 'sedang', 'tinggi', 'bervariasi'], true) ? $data['flood_risk'] : null,
            'default_sunlight_level' => isset($data['default_sunlight_level']) && $data['default_sunlight_level'] !== '' ? max(1, min(5, (int) $data['default_sunlight_level'])) : null,
            'soil_ph_note'           => trim((string) ($data['soil_ph_note'] ?? '')) ?: null,
            'adaptation_guidelines'  => trim((string) ($data['adaptation_guidelines'] ?? '')) ?: null,
            'data_source'            => trim((string) ($data['data_source'] ?? '')) ?: null,
            'source_reference_url'   => trim((string) ($data['source_reference_url'] ?? '')) ?: null,
            'validation_status'      => $status,
            'uncertainty_notes'      => trim((string) ($data['uncertainty_notes'] ?? '')) ?: null,
            'verified_by'            => $status === 'verified' ? (int) $admin['id'] : null,
            'verified_at'            => $status === 'verified' ? date('Y-m-d H:i:s') : null,
        ]);

        // Opsional tambah wilayah pemetaan langsung
        $city = trim((string) ($data['city_regency'] ?? ''));
        $prov = trim((string) ($data['province'] ?? ''));
        if ($city !== '' && $prov !== '') {
            (new EnvironmentalProfileRegionModel())->insert([
                'environmental_profile_id' => $id,
                'country'                  => trim((string) ($data['country'] ?? 'Indonesia')) ?: 'Indonesia',
                'province'                 => $prov,
                'city_regency'             => $city,
                'district'                 => trim((string) ($data['district'] ?? '')) ?: null,
                'match_priority'           => !empty($data['district']) ? 30 : 20,
                'is_active'                => 1,
            ]);
        }

        AuditLogModel::record('env_profile.create', 'environmental_profile', (string) $id, $admin, ['profile_code' => $code, 'status' => $status]);

        return $this->sendResponse($model->find($id), 'Profil lingkungan berhasil ditambahkan', 201);
    }

    public function update($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak: hanya admin yang diizinkan.', 403);
        }

        $model = new EnvironmentalProfileModel();
        $existing = $model->find((int) $id);
        if (!$existing) {
            return $this->sendError('Profil lingkungan tidak ditemukan.', 404);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $allowed = [
            'profile_name', 'climate_zone', 'avg_temp_min_c', 'avg_temp_max_c',
            'avg_humidity_pct', 'annual_rainfall_mm', 'dominant_soil_type',
            'typical_drainage', 'water_availability', 'flood_risk',
            'default_sunlight_level', 'soil_ph_note', 'adaptation_guidelines',
            'data_source', 'source_reference_url', 'validation_status', 'uncertainty_notes',
        ];
        $update = [];
        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $update[$field] = ($data[$field] === '') ? null : $data[$field];
            }
        }
        if (($update['validation_status'] ?? '') === 'verified' && $existing['validation_status'] !== 'verified') {
            $update['verified_by'] = (int) $admin['id'];
            $update['verified_at'] = date('Y-m-d H:i:s');
        }

        if (!empty($update)) {
            $model->update((int) $id, $update);
        }

        // Tambah wilayah baru jika dikirim
        $city = trim((string) ($data['add_city_regency'] ?? ''));
        $prov = trim((string) ($data['add_province'] ?? ''));
        if ($city !== '' && $prov !== '') {
            (new EnvironmentalProfileRegionModel())->insert([
                'environmental_profile_id' => (int) $id,
                'country'                  => trim((string) ($data['add_country'] ?? 'Indonesia')) ?: 'Indonesia',
                'province'                 => $prov,
                'city_regency'             => $city,
                'district'                 => trim((string) ($data['add_district'] ?? '')) ?: null,
                'match_priority'           => !empty($data['add_district']) ? 30 : 20,
                'is_active'                => 1,
            ]);
        }

        AuditLogModel::record('env_profile.update', 'environmental_profile', (string) $id, $admin, ['fields' => array_keys($update)]);

        return $this->sendResponse($model->find((int) $id), 'Profil lingkungan berhasil diperbarui', 200);
    }

    public function verify($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak: hanya admin yang diizinkan.', 403);
        }

        $model = new EnvironmentalProfileModel();
        $existing = $model->find((int) $id);
        if (!$existing) {
            return $this->sendError('Profil lingkungan tidak ditemukan.', 404);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        $dataSource = trim((string) ($data['data_source'] ?? $existing['data_source'] ?? ''));
        if ($dataSource === '') {
            return $this->sendError('Sumber informasi (data_source) wajib diisi sebelum memverifikasi profil lingkungan.', 422);
        }

        $model->update((int) $id, [
            'data_source'       => $dataSource,
            'validation_status' => 'verified',
            'verified_by'       => (int) $admin['id'],
            'verified_at'       => date('Y-m-d H:i:s'),
        ]);

        AuditLogModel::record('env_profile.verify', 'environmental_profile', (string) $id, $admin, ['data_source' => $dataSource]);

        return $this->sendResponse($model->find((int) $id), 'Profil lingkungan berhasil diverifikasi', 200);
    }

    public function delete($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak: hanya admin yang diizinkan.', 403);
        }

        $model = new EnvironmentalProfileModel();
        if (!$model->find((int) $id)) {
            return $this->sendError('Profil lingkungan tidak ditemukan.', 404);
        }

        $model->delete((int) $id);
        AuditLogModel::record('env_profile.delete', 'environmental_profile', (string) $id, $admin);

        return $this->sendResponse(null, 'Profil lingkungan berhasil dihapus', 200);
    }
}
