<?php

namespace App\Controllers\Api;

use App\Models\SpkCriteriaModel;
use App\Models\SpkSawResultModel;
use App\Models\SpkThemeModel;
use App\Models\ThemeCostModel;
use App\Models\ThemePlantModel;
use App\Models\ThemeProfileModel;

class Spk extends BaseApiController
{
    private const FUNCTION_MAP = [
        1 => 'F1',
        2 => 'F2',
        3 => 'F3',
        4 => 'F4',
        5 => 'F5',
    ];

    /**
     * GET /api/spk/criteria
     */
    public function getCriteria()
    {
        $criteria = (new SpkCriteriaModel())->orderBy('id', 'ASC')->findAll();
        if (empty($criteria)) {
            return $this->sendError('Data kriteria belum dikonfigurasi.', 404);
        }

        return $this->sendResponse(['criteria' => $criteria], 'Berhasil mengambil kriteria SAW', 200);
    }

    /**
     * POST /api/spk/calculate-saw
     * SPK SAW 2-Tahap berbasis 7 Tema Taman Tropis Pontianak (T01 - T07).
     *   Tahap 1: Filter Orientasi Bidang (horizontal/vertikal) & Kelayakan Anggaran (total_cost_max * luas <= anggaran)
     *   Tahap 2: Pemeringkatan SAW (C1: 25%, C2: 30%, C4: 20%, C5: 25%) + simpan ke spk_saw_results
     */
    public function calculateSaw()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (!isset($data['luas_m2']) || !isset($data['preferences']) || !is_array($data['preferences']) || empty($data['preferences'])) {
            return $this->sendError('luas_m2 dan preferences kriteria wajib diisi', 400);
        }

        $luas = (float) $data['luas_m2'];
        if ($luas <= 0) {
            return $this->sendError('luas_m2 harus lebih dari 0', 400);
        }

        $prefs = $data['preferences'];

        $bidang = strtolower(trim((string) ($data['bidang'] ?? $data['orientation'] ?? $prefs['bidang'] ?? '')));
        if (!in_array($bidang, ['horizontal', 'vertikal'], true)) {
            $bidang = '';
        }

        $anggaran = null;
        if (isset($data['anggaran_maksimal']) && $data['anggaran_maksimal'] !== '') {
            $anggaran = (float) $data['anggaran_maksimal'];
        } elseif (isset($data['budget']) && $data['budget'] !== '') {
            $anggaran = (float) $data['budget'];
        } elseif (isset($prefs[3]) && (float) $prefs[3] > 10000) {
            $anggaran = (float) $prefs[3];
        }

        $userC1 = max(1, min(5, (int) ($prefs[1] ?? $prefs['c1'] ?? 3)));
        $userC2 = max(1, min(5, (int) ($prefs[2] ?? $prefs['c2'] ?? 3)));
        $userC5 = $this->normalizeFunctionCode($prefs[5] ?? $prefs['c5'] ?? 'F1');
        $userAreaScale = $this->calculateAreaScale($luas);

        $criterias = (new SpkCriteriaModel())->orderBy('id', 'ASC')->findAll();
        $themes    = (new SpkThemeModel())->orderBy('theme_code', 'ASC')->findAll();
        $profiles  = $this->indexByThemeId((new ThemeProfileModel())->findAll());
        $costs     = $this->indexByThemeId((new ThemeCostModel())->findAll());
        $plantsByTheme = $this->groupByThemeId((new ThemePlantModel())->orderBy('id', 'ASC')->findAll());

        if (empty($criterias) || empty($themes)) {
            return $this->sendError('Data kriteria atau 7 tema tropis belum dikonfigurasi.', 500);
        }

        // =====================================================================
        // TAHAP 1: PENYARINGAN KELAYAKAN (ORIENTASI BIDANG & ANGGARAN)
        // =====================================================================
        $eligible = [];
        $filteredOut = [];
        $estimates = [];

        foreach ($themes as $theme) {
            $themeId = (int) $theme['id'];
            $profile = $profiles[$themeId] ?? null;
            $cost    = $costs[$themeId] ?? null;
            if (!$profile || !$cost) {
                continue;
            }

            $est = $this->calculateCostEstimate($cost, $luas);
            $estimates[$themeId] = $est;

            if ($bidang !== '' && $theme['orientation'] !== $bidang) {
                $filteredOut[] = [
                    'theme_id'          => $themeId,
                    'theme_code'        => $theme['theme_code'],
                    'theme_name'        => $theme['theme_name'],
                    'orientation'       => $theme['orientation'],
                    'estimated_rab_min' => $est['estimated_rab_min'],
                    'estimated_rab_max' => $est['estimated_rab_max'],
                    'status'            => 'Tidak Layak (Beda Orientasi Bidang)',
                    'alasan_filter'     => "Tema ini untuk bidang {$theme['orientation']}, sedangkan pilihan Anda {$bidang}.",
                    'kode'              => $theme['theme_code'],
                    'tema'              => $theme['theme_name'],
                    'estimasi_rab'      => $est['estimated_rab_max'],
                ];
                continue;
            }

            if ($anggaran !== null && $anggaran > 0 && $est['estimated_rab_max'] > $anggaran) {
                $filteredOut[] = [
                    'theme_id'          => $themeId,
                    'theme_code'        => $theme['theme_code'],
                    'theme_name'        => $theme['theme_name'],
                    'orientation'       => $theme['orientation'],
                    'estimated_rab_min' => $est['estimated_rab_min'],
                    'estimated_rab_max' => $est['estimated_rab_max'],
                    'status'            => 'Tidak Layak (Melebihi Anggaran)',
                    'alasan_filter'     => sprintf(
                        'Estimasi RAB maksimal (Rp %s) melebihi anggaran Anda (Rp %s).',
                        number_format($est['estimated_rab_max'], 0, ',', '.'),
                        number_format($anggaran, 0, ',', '.')
                    ),
                    'kode'              => $theme['theme_code'],
                    'tema'              => $theme['theme_name'],
                    'estimasi_rab'      => $est['estimated_rab_max'],
                ];
                continue;
            }

            $eligible[] = $theme;
        }

        if (empty($eligible)) {
            $emptyMessage = 'Belum ditemukan tema taman tropis yang sesuai dengan orientasi bidang dan anggaran Anda. Silakan sesuaikan anggaran atau luas lahan.';
            return $this->sendResponse([
                'luas_lahan'        => $luas,
                'skala_luas_c4'     => $userAreaScale,
                'bidang'            => $bidang ?: 'semua',
                'anggaran_maksimal' => $anggaran,
                'has_eligible'      => false,
                'notice_message'    => $emptyMessage,
                'recommendations'   => [],
                'filtered_out'      => $filteredOut,
            ], $emptyMessage, 200);
        }

        // =====================================================================
        // TAHAP 2: PERHITUNGAN SAW (C1, C2, C4, C5)
        // =====================================================================
        $activeCriterias = array_values(array_filter($criterias, fn($c) => (float) $c['weight'] > 0));
        $sumWeights = array_sum(array_column($activeCriterias, 'weight')) ?: 100.0;

        $rawMatrix = [];
        $maxPerCriteria = [];
        foreach ($activeCriterias as $c) {
            $maxPerCriteria[(int) $c['id']] = 0.0;
        }

        foreach ($eligible as $theme) {
            $themeId = (int) $theme['id'];
            $profile = $profiles[$themeId];
            $rawMatrix[$themeId] = [];

            foreach ($activeCriterias as $c) {
                $cId = (int) $c['id'];
                if ($cId === 1) {
                    $val = (float) max(1, 5 - abs($userC1 - (int) $profile['c1_score']));
                } elseif ($cId === 2) {
                    $val = (float) max(1, 5 - abs($userC2 - (int) $profile['c2_score']));
                } elseif ($cId === 4) {
                    $val = (float) max(1, 5 - abs($userAreaScale - (int) $profile['c4_reference']));
                } elseif ($cId === 5) {
                    $val = ($profile['c5_function'] === $userC5) ? 5.0 : 1.0;
                } else {
                    $val = 1.0;
                }

                $rawMatrix[$themeId][$cId] = $val;
                if ($val > $maxPerCriteria[$cId]) {
                    $maxPerCriteria[$cId] = $val;
                }
            }
        }

        $finalScores      = [];
        $normalizedMatrix = [];
        $weightedMatrix   = [];
        foreach ($rawMatrix as $themeId => $scores) {
            $weightedSum = 0.0;
            $normalizedMatrix[$themeId] = [];
            $weightedMatrix[$themeId]   = [];
            foreach ($activeCriterias as $c) {
                $cId    = (int) $c['id'];
                $maxVal = $maxPerCriteria[$cId];
                $norm   = $maxVal > 0 ? ($scores[$cId] / $maxVal) : 0.0;
                $weightRatio = (float) $c['weight'] / $sumWeights;
                $weighted    = $norm * $weightRatio;

                $normalizedMatrix[$themeId][$cId] = round($norm, 4);
                $weightedMatrix[$themeId][$cId]   = round($weighted, 4);
                $weightedSum += $weighted;
            }
            $finalScores[$themeId] = round($weightedSum, 4);
        }

        arsort($finalScores);

        // Persist ranked evaluation results to spk_saw_results
        $sawResultModel = new SpkSawResultModel();
        $rankCounter = 1;
        foreach ($finalScores as $themeId => $prefScore) {
            $est = $estimates[$themeId];
            $sawResultModel->insert([
                'theme_id'           => $themeId,
                'input_area'         => $luas,
                'input_budget'       => $anggaran,
                'input_c1'           => $userC1,
                'input_c2'           => $userC2,
                'input_c5'           => $userC5,
                'c4_dynamic_score'   => $userAreaScale,
                'estimated_rab_min'  => $est['estimated_rab_min'],
                'estimated_rab_max'  => $est['estimated_rab_max'],
                'is_budget_eligible' => true,
                'preference_score'   => $prefScore,
                'ranking'            => $rankCounter++,
            ]);
        }

        $themesById = [];
        foreach ($eligible as $t) {
            $themesById[(int) $t['id']] = $t;
        }

        // Matriks transparansi perhitungan SAW (seluruh alternatif layak terurut berdasarkan ranking)
        $eligibleMatrix = [];
        $matrixRank = 1;
        foreach ($finalScores as $themeId => $prefScore) {
            $theme = $themesById[$themeId];
            $eligibleMatrix[] = [
                'rank'              => $matrixRank++,
                'theme_id'          => $themeId,
                'theme_code'        => $theme['theme_code'],
                'theme_name'        => $theme['theme_name'],
                'raw_scores'        => $rawMatrix[$themeId],
                'normalized_scores' => $normalizedMatrix[$themeId],
                'weighted_scores'   => $weightedMatrix[$themeId],
                'preference_score'  => $prefScore,
                'match_percentage'  => round($prefScore * 100, 1),
            ];
        }

        $topIds = array_slice(array_keys($finalScores), 0, 3);
        $recommendations = [];

        foreach ($topIds as $index => $themeId) {
            $theme   = $themesById[$themeId];
            $profile = $profiles[$themeId];
            $est     = $estimates[$themeId];
            $score   = $finalScores[$themeId];

            $catatanTeknis = null;
            $minArea = (float) $theme['min_area'];
            $maxArea = $theme['max_area'] !== null ? (float) $theme['max_area'] : null;
            if ($luas < $minArea) {
                $catatanTeknis = "Luas lahan ({$luas} m²) di bawah rentang ideal tema ({$minArea} m²). Komposisi tanaman akan disesuaikan saat survei.";
            } elseif ($maxArea !== null && $luas > $maxArea) {
                $catatanTeknis = "Luas lahan ({$luas} m²) melebihi rentang standar tema ({$minArea}-{$maxArea} m²). Zona tanam dapat diperluas saat survei.";
            }

            $schedule = json_decode((string) $theme['maintenance_schedule'], true);
            if (!is_array($schedule)) {
                $schedule = [];
            }

            $recommendations[] = [
                'rank'                 => $index + 1,
                'theme_id'             => $themeId,
                'theme_code'           => $theme['theme_code'],
                'theme_name'           => $theme['theme_name'],
                'thumbnail_url'        => $theme['thumbnail_url'] ?? null,
                'orientation'          => $theme['orientation'],
                'primary_function'     => $theme['primary_function'],
                'design_character'     => $theme['design_character'],
                'description'          => $theme['description'],
                'lighting_requirement' => $theme['lighting_requirement'],
                'suitability_reason'   => $theme['suitability_reason'],
                'hardscape_drainage'   => $theme['hardscape_drainage'],
                'maintenance_schedule' => $schedule,
                'maintenance_effort'   => $theme['maintenance_effort'],
                'key_advantage'        => $theme['key_advantage'],
                'key_limitation'       => $theme['key_limitation'],
                'min_area'             => $minArea,
                'max_area'             => $maxArea,
                'profile'              => [
                    'c1_score'     => (int) $profile['c1_score'],
                    'c2_score'     => (int) $profile['c2_score'],
                    'c4_reference' => (int) $profile['c4_reference'],
                    'c5_function'  => $profile['c5_function'],
                ],
                'plants'               => $plantsByTheme[$themeId] ?? [],
                'saw_score'            => $score,
                'match_percentage'     => round($score * 100, 1),
                'catatan_teknis'       => $catatanTeknis,
                'estimated_rab_min'    => $est['estimated_rab_min'],
                'estimated_rab_max'    => $est['estimated_rab_max'],
                'cost_per_m2'          => $est['cost_per_m2'],
                'cost_breakdown'       => $est['cost_breakdown'],
                'price_source'         => $est['price_source'],
                'price_updated_at'     => $est['price_updated_at'],
                // Alias kompatibilitas aplikasi Flutter (spk_models.dart & consultation_chat_screen.dart)
                'kode_alternatif'      => $theme['theme_code'],
                'tema_rekomendasi'     => $theme['theme_name'],
                'deskripsi'            => $theme['description'],
                'estimasi_range'       => [
                    'min' => $est['estimated_rab_min'],
                    'max' => $est['estimated_rab_max'],
                ],
                'rincian_biaya'        => [
                    'biaya_per_m2'   => $est['cost_per_m2']['min'],
                    'total_estimasi' => $est['estimated_rab_min'],
                    'total_max'      => $est['estimated_rab_max'],
                ],
                'detail_material'      => array_map(fn($cb) => [
                    'nama'     => $cb['komponen'],
                    'subtotal' => $cb['min'],
                    'max'      => $cb['max'],
                ], $est['cost_breakdown']),
            ];
        }

        return $this->sendResponse([
            'luas_lahan'         => $luas,
            'skala_luas_c4'      => $userAreaScale,
            'bidang'             => $bidang ?: 'semua',
            'anggaran_maksimal'  => $anggaran,
            'total_eligible'     => count($eligible),
            'has_eligible'       => true,
            'recommendations'    => $recommendations,
            'filtered_out'       => $filteredOut,
            'calculation_detail' => [
                'inputs' => [
                    'luas_m2'           => $luas,
                    'bidang'            => $bidang ?: 'semua',
                    'anggaran_maksimal' => $anggaran,
                    'c1'                => $userC1,
                    'c2'                => $userC2,
                    'c4_dynamic_score'  => $userAreaScale,
                    'c5'                => $userC5,
                ],
                'criteria' => array_map(fn($c) => [
                    'id'           => (int) $c['id'],
                    'name'         => $c['name'],
                    'type'         => $c['type'],
                    'weight'       => (float) $c['weight'],
                    'weight_ratio' => $sumWeights > 0 ? round((float) $c['weight'] / $sumWeights, 4) : 0.0,
                ], $activeCriterias),
                'max_per_criteria' => $maxPerCriteria,
                'eligible_matrix'  => $eligibleMatrix,
            ],
        ], 'Kalkulasi SAW 7 Tema Tropis berhasil', 200);
    }

    private function calculateAreaScale(float $area): int
    {
        if ($area < 5) {
            return 1;
        }
        if ($area <= 10) {
            return 2;
        }
        if ($area <= 20) {
            return 3;
        }
        if ($area <= 35) {
            return 4;
        }
        return 5;
    }

    private function normalizeFunctionCode($value): string
    {
        if (is_numeric($value)) {
            $num = max(1, min(5, (int) $value));
            return self::FUNCTION_MAP[$num];
        }
        $code = strtoupper(trim((string) $value));
        return in_array($code, self::FUNCTION_MAP, true) ? $code : 'F1';
    }

    private function calculateCostEstimate(array $cost, float $luas): array
    {
        $minPerM2 = (float) $cost['total_cost_min'];
        $maxPerM2 = (float) $cost['total_cost_max'];

        return [
            'estimated_rab_min' => round($minPerM2 * $luas),
            'estimated_rab_max' => round($maxPerM2 * $luas),
            'cost_per_m2'       => [
                'min' => $minPerM2,
                'max' => $maxPerM2,
            ],
            'cost_breakdown'    => [
                [
                    'komponen' => 'Media Tanam & Tanah',
                    'min'      => round((float) $cost['soil_cost_min'] * $luas),
                    'max'      => round((float) $cost['soil_cost_max'] * $luas),
                ],
                [
                    'komponen' => 'Bibit & Tanaman',
                    'min'      => round((float) $cost['plant_cost_min'] * $luas),
                    'max'      => round((float) $cost['plant_cost_max'] * $luas),
                ],
                [
                    'komponen' => 'Hardscape & Drainase',
                    'min'      => round((float) $cost['hardscape_cost_min'] * $luas),
                    'max'      => round((float) $cost['hardscape_cost_max'] * $luas),
                ],
                [
                    'komponen' => 'Jasa Pengerjaan',
                    'min'      => round((float) $cost['labor_cost_min'] * $luas),
                    'max'      => round((float) $cost['labor_cost_max'] * $luas),
                ],
            ],
            'price_source'      => $cost['price_source'] ?? null,
            'price_updated_at'  => $cost['price_updated_at'] ?? null,
        ];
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
