<?php

namespace App\Controllers\Api;

use App\Models\SpkThemeModel;
use App\Models\ThemeCostModel;
use App\Models\ThemePlantModel;
use App\Models\ThemeProfileModel;

class SpkThemeController extends BaseApiController
{
    public function index()
    {
        $themes   = (new SpkThemeModel())->orderBy('theme_code', 'ASC')->findAll();
        $profiles = $this->indexByThemeId((new ThemeProfileModel())->findAll());
        $costs    = $this->indexByThemeId((new ThemeCostModel())->findAll());
        $plants   = $this->groupByThemeId((new ThemePlantModel())->orderBy('id', 'ASC')->findAll());

        $result = [];
        foreach ($themes as $theme) {
            $result[] = $this->hydrateTheme($theme, $profiles, $costs, $plants);
        }

        return $this->sendResponse($result, 'Berhasil mengambil katalog 7 tema taman tropis');
    }

    public function show($id = null)
    {
        if (!$id) {
            return $this->sendError('ID tema wajib diisi', 400);
        }

        $themeModel = new SpkThemeModel();
        $theme = is_numeric($id)
            ? $themeModel->find((int) $id)
            : $themeModel->where('theme_code', strtoupper(trim((string) $id)))->first();

        if (!$theme) {
            return $this->sendError('Tema taman tropis tidak ditemukan', 404);
        }

        $tid      = (int) $theme['id'];
        $profiles = $this->indexByThemeId((new ThemeProfileModel())->where('theme_id', $tid)->findAll());
        $costs    = $this->indexByThemeId((new ThemeCostModel())->where('theme_id', $tid)->findAll());
        $plants   = $this->groupByThemeId((new ThemePlantModel())->where('theme_id', $tid)->orderBy('id', 'ASC')->findAll());

        return $this->sendResponse($this->hydrateTheme($theme, $profiles, $costs, $plants), 'Detail tema taman tropis berhasil diambil');
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        if (empty($data['theme_code']) || empty($data['theme_name']) || empty($data['description'])) {
            return $this->sendError('theme_code, theme_name, dan description wajib diisi', 400);
        }

        $themeModel = new SpkThemeModel();
        $code = strtoupper(trim((string) $data['theme_code']));
        if ($themeModel->where('theme_code', $code)->first()) {
            return $this->sendError('Kode tema sudah digunakan', 400);
        }

        $themeId = $themeModel->insert([
            'theme_code'           => $code,
            'theme_name'           => trim((string) $data['theme_name']),
            'primary_function'     => strtoupper(trim((string) ($data['primary_function'] ?? 'F1'))),
            'orientation'          => in_array(($data['orientation'] ?? ''), ['horizontal', 'vertikal'], true) ? $data['orientation'] : 'horizontal',
            'design_character'     => $data['design_character'] ?? null,
            'description'          => trim((string) $data['description']),
            'lighting_requirement' => $data['lighting_requirement'] ?? null,
            'suitability_reason'   => $data['suitability_reason'] ?? null,
            'hardscape_drainage'   => $data['hardscape_drainage'] ?? null,
            'maintenance_schedule' => is_array($data['maintenance_schedule'] ?? null)
                ? json_encode($data['maintenance_schedule'], JSON_UNESCAPED_UNICODE)
                : ($data['maintenance_schedule'] ?? '[]'),
            'maintenance_effort'   => $data['maintenance_effort'] ?? null,
            'key_advantage'        => $data['key_advantage'] ?? null,
            'key_limitation'       => $data['key_limitation'] ?? null,
            'min_area'             => (float) ($data['min_area'] ?? 10),
            'max_area'             => isset($data['max_area']) && $data['max_area'] !== '' ? (float) $data['max_area'] : null,
        ]);

        (new ThemeProfileModel())->insert([
            'theme_id'     => $themeId,
            'c1_score'     => (int) ($data['c1_score'] ?? 3),
            'c2_score'     => (int) ($data['c2_score'] ?? 3),
            'c4_reference' => (int) ($data['c4_reference'] ?? 3),
            'c5_function'  => strtoupper(trim((string) ($data['primary_function'] ?? 'F1'))),
        ]);

        $soilMin = (float) ($data['soil_cost_min'] ?? 100000);
        $soilMax = (float) ($data['soil_cost_max'] ?? 150000);
        $plantMin = (float) ($data['plant_cost_min'] ?? 100000);
        $plantMax = (float) ($data['plant_cost_max'] ?? 150000);
        $hardMin = (float) ($data['hardscape_cost_min'] ?? 100000);
        $hardMax = (float) ($data['hardscape_cost_max'] ?? 150000);
        $laborMin = (float) ($data['labor_cost_min'] ?? 70000);
        $laborMax = (float) ($data['labor_cost_max'] ?? 100000);

        (new ThemeCostModel())->insert([
            'theme_id'           => $themeId,
            'soil_cost_min'      => $soilMin,
            'soil_cost_max'      => $soilMax,
            'plant_cost_min'     => $plantMin,
            'plant_cost_max'     => $plantMax,
            'hardscape_cost_min' => $hardMin,
            'hardscape_cost_max' => $hardMax,
            'labor_cost_min'     => $laborMin,
            'labor_cost_max'     => $laborMax,
            'total_cost_min'     => (float) ($data['total_cost_min'] ?? ($soilMin + $plantMin + $hardMin + $laborMin)),
            'total_cost_max'     => (float) ($data['total_cost_max'] ?? ($soilMax + $plantMax + $hardMax + $laborMax)),
            'price_source'       => $data['price_source'] ?? 'Estimasi Mitra Rizki',
            'price_updated_at'   => date('Y-m-d'),
        ]);

        return $this->sendResponse(['id' => $themeId, 'theme_code' => $code], 'Berhasil menambah tema taman tropis', 201);
    }

    public function update($id = null)
    {
        if (!$id) {
            return $this->sendError('ID tema wajib diisi', 400);
        }

        $themeModel = new SpkThemeModel();
        $existing = $themeModel->find($id);
        if (!$existing) {
            return $this->sendError('Tema tidak ditemukan', 404);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $updateFields = [];
        foreach ([
            'theme_name', 'primary_function', 'orientation', 'design_character',
            'description', 'lighting_requirement', 'suitability_reason',
            'hardscape_drainage', 'maintenance_effort', 'key_advantage',
            'key_limitation', 'min_area', 'max_area',
        ] as $field) {
            if (array_key_exists($field, $data)) {
                $updateFields[$field] = ($field === 'max_area' && $data[$field] === '') ? null : $data[$field];
            }
        }
        if (!empty($updateFields)) {
            $themeModel->update($id, $updateFields);
        }

        if (isset($data['c1_score']) || isset($data['c2_score']) || isset($data['c4_reference']) || isset($data['primary_function'])) {
            $profileModel = new ThemeProfileModel();
            $profile = $profileModel->where('theme_id', $id)->first();
            if ($profile) {
                $profileModel->update($profile['id'], [
                    'c1_score'     => (int) ($data['c1_score'] ?? $profile['c1_score']),
                    'c2_score'     => (int) ($data['c2_score'] ?? $profile['c2_score']),
                    'c4_reference' => (int) ($data['c4_reference'] ?? $profile['c4_reference']),
                    'c5_function'  => strtoupper(trim((string) ($data['primary_function'] ?? $profile['c5_function']))),
                ]);
            }
        }

        if (isset($data['total_cost_min']) || isset($data['total_cost_max'])) {
            $costModel = new ThemeCostModel();
            $cost = $costModel->where('theme_id', $id)->first();
            if ($cost) {
                $costModel->update($cost['id'], [
                    'total_cost_min'   => (float) ($data['total_cost_min'] ?? $cost['total_cost_min']),
                    'total_cost_max'   => (float) ($data['total_cost_max'] ?? $cost['total_cost_max']),
                    'price_updated_at' => date('Y-m-d'),
                ]);
            }
        }

        return $this->sendResponse(['id' => (int) $id], 'Berhasil memperbarui tema taman tropis');
    }

    public function delete($id = null)
    {
        if (!$id) {
            return $this->sendError('ID tema wajib diisi', 400);
        }

        $themeModel = new SpkThemeModel();
        if (!$themeModel->find($id)) {
            return $this->sendError('Tema tidak ditemukan', 404);
        }

        $themeModel->delete($id);
        return $this->sendResponse(null, 'Berhasil menghapus tema taman tropis');
    }

    public function addPlant()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        if (empty($data['theme_id']) || empty($data['local_name']) || empty($data['scientific_name'])) {
            return $this->sendError('theme_id, local_name, dan scientific_name wajib diisi', 400);
        }

        $plantModel = new ThemePlantModel();
        $id = $plantModel->insert([
            'theme_id'              => (int) $data['theme_id'],
            'local_name'            => trim((string) $data['local_name']),
            'scientific_name'       => trim((string) $data['scientific_name']),
            'photo_url'             => trim((string) ($data['photo_url'] ?? '')) ?: null,
            'description'           => trim((string) ($data['description'] ?? '')) ?: null,
            'light_need'            => trim((string) ($data['light_need'] ?? '')) ?: null,
            'water_need'            => trim((string) ($data['water_need'] ?? '')) ?: null,
            'maintenance_level'     => trim((string) ($data['maintenance_level'] ?? '')) ?: null,
            'estimated_price'       => isset($data['estimated_price']) && $data['estimated_price'] !== '' ? (float) $data['estimated_price'] : null,
            'growth_character'      => trim((string) ($data['growth_character'] ?? '')) ?: null,
            'pontianak_suitability' => trim((string) ($data['pontianak_suitability'] ?? '')) ?: null,
            'planting_treatment'    => trim((string) ($data['planting_treatment'] ?? '-')),
        ]);

        return $this->sendResponse($plantModel->find($id), 'Berhasil menambah rekomendasi tanaman', 201);
    }

    public function updatePlant($id = null)
    {
        if (!$id) {
            return $this->sendError('ID tanaman wajib diisi', 400);
        }

        $plantModel = new ThemePlantModel();
        if (!$plantModel->find((int) $id)) {
            return $this->sendError('Data tanaman tidak ditemukan', 404);
        }

        $data   = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $fields = [
            'local_name', 'scientific_name', 'photo_url', 'description',
            'light_need', 'water_need', 'maintenance_level', 'estimated_price',
            'growth_character', 'pontianak_suitability', 'planting_treatment',
        ];
        $update = [];
        foreach ($fields as $f) {
            if (array_key_exists($f, $data)) {
                $update[$f] = ($f === 'estimated_price' && $data[$f] === '') ? null : $data[$f];
            }
        }

        if (!empty($update)) {
            $plantModel->update((int) $id, $update);
        }

        return $this->sendResponse($plantModel->find((int) $id), 'Detail tanaman berhasil diperbarui', 200);
    }

    public function deletePlant($id = null)
    {
        if (!$id) {
            return $this->sendError('ID tanaman wajib diisi', 400);
        }

        (new ThemePlantModel())->delete($id);
        return $this->sendResponse(null, 'Berhasil menghapus tanaman');
    }

    private function hydrateTheme(array $theme, array $profiles, array $costs, array $plants): array
    {
        $tid = (int) $theme['id'];
        $schedule = json_decode((string) ($theme['maintenance_schedule'] ?? '[]'), true);

        $theme['id']                   = $tid;
        $theme['min_area']             = (float) $theme['min_area'];
        $theme['max_area']             = $theme['max_area'] !== null ? (float) $theme['max_area'] : null;
        $theme['maintenance_schedule'] = is_array($schedule) ? $schedule : [];
        $theme['profile']              = $profiles[$tid] ?? null;
        $theme['cost']                 = $costs[$tid] ?? null;
        $theme['plants']               = $plants[$tid] ?? [];

        return $theme;
    }

    private function indexByThemeId(array $rows): array
    {
        $indexed = [];
        foreach ($rows as $row) {
            $indexed[(int) $row['theme_id']] = $row;
        }
        return $indexed;
    }

    private function groupByThemeId(array $rows): array
    {
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int) $row['theme_id']][] = $row;
        }
        return $grouped;
    }
}
