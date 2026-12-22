<?php

namespace App\Services\Recommendation;

use App\Models\CustomLandscapeRequestModel;
use App\Models\CustomRequestStatusHistoryModel;
use App\Models\LandscapeComponentModel;
use App\Models\LandscapeFunctionModel;
use App\Models\LandscapeStyleModel;
use App\Models\NotificationModel;
use App\Models\PlantEnvironmentRequirementModel;
use App\Models\RecommendationExplanationModel;
use App\Models\RecommendationInputModel;
use App\Models\RecommendationResultItemModel;
use App\Models\RecommendationResultModel;
use App\Models\RecommendationSessionModel;
use App\Models\SpkConfigurationModel;
use App\Models\SpkThemeModel;
use App\Models\ThemeCostModel;
use App\Models\ThemePlantModel;
use App\Models\ThemeProfileModel;
use CodeIgniter\Database\BaseConnection;

/**
 * Orkestrator Utama Adaptive Landscape Recommendation System (Pipeline 6 Tahap).
 * Satu sumber kebenaran untuk Customer Web (Laravel), Flutter, dan Admin CI4.
 */
class RecommendationOrchestrator
{
    private BaseConnection $db;
    private InputValidatorService $validator;
    private EnvironmentalProfileResolver $envResolver;
    private CompatibilityEvaluator $compatEvaluator;
    private HardConstraintFilter $hardFilter;
    private SawRankingService $sawService;
    private AdaptiveCompositionService $composer;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db              = $db ?? \Config\Database::connect();
        $this->validator       = new InputValidatorService();
        $this->envResolver     = new EnvironmentalProfileResolver($this->db);
        $this->compatEvaluator = new CompatibilityEvaluator();
        $this->hardFilter      = new HardConstraintFilter();
        $this->sawService      = new SawRankingService();
        $this->composer        = new AdaptiveCompositionService();
    }

    /**
     * Menjalankan seluruh pipeline rekomendasi (Tahap 1-6) dan menyimpan sesi secara terstruktur.
     */
    public function evaluate(array $rawInput, ?array $authUser = null, bool $persist = true): array
    {
        $spkConfig = (new SpkConfigurationModel($this->db))->getActiveConfig();

        // TAHAP 1 & 2: Validasi & Deteksi Kontradiksi
        $val = $this->validator->validateAndNormalize($rawInput, $spkConfig);
        if (!$val['valid']) {
            return [
                'ok'     => false,
                'status' => 422,
                'errors' => $val['errors'],
                'message' => 'Mohon perbaiki data input yang belum valid.',
            ];
        }

        $input          = $val['normalized'];
        $clarifications = $val['clarifications'];
        $explanations   = $val['explanations'];

        // TAHAP 3: Resolusi Environmental Profile & Evaluasi Preferensi Tanaman
        $envContext = $this->envResolver->resolve($input);
        $explanations = array_merge($explanations, $envContext['explanations']);

        $allPlants = (new PlantEnvironmentRequirementModel($this->db))->where('is_active', 1)->findAll();
        $plantAudit = $this->compatEvaluator->auditUserPlantPreferences($allPlants, $input, $envContext);
        $explanations = array_merge($explanations, $plantAudit['warnings']);

        // Jika ada kontradiksi berat yang belum diklarifikasi -> hentikan dengan panduan klarifikasi
        if ($val['has_blocking_contradiction']) {
            $payload = [
                'ok'                      => true,
                'status'                  => 200,
                'session_uuid'            => $this->generateUuid(),
                'spk_version'             => $spkConfig['version_code'],
                'outcome_type'            => 'clarification_needed',
                'validation_status'       => 'needs_validation',
                'summary_reason'          => 'Terdapat kombinasi kebutuhan yang saling bertentangan. Mohon pilih prioritas atau sesuaikan input Anda.',
                'inputs'                  => $input,
                'environmental_context'   => $envContext,
                'clarifications'          => $clarifications,
                'recommendations'         => [],
                'filtered_out'            => [],
                'alternatives'            => [],
                'calculation_detail'      => null,
                'explanations'            => $explanations,
                'custom_request_eligible' => true,
            ];
            if ($persist) {
                $this->persistSession($payload, $spkConfig, $authUser);
            }
            return $payload;
        }

        // Guard Skala Ekstrem (> 2000 m²) -> langsung ke custom_request konsultasi proyek besar
        if ($val['is_extreme_scale']) {
            $payload = [
                'ok'                      => true,
                'status'                  => 200,
                'session_uuid'            => $this->generateUuid(),
                'spk_version'             => $spkConfig['version_code'],
                'outcome_type'            => 'custom_request',
                'validation_status'       => 'pending_consultation',
                'unmet_reason_code'       => 'large_scale_project',
                'summary_reason'          => sprintf('Luas lahan %.1f m² termasuk proyek lanskap skala sangat besar dan membutuhkan survei serta perencanaan masterplan khusus dari tim ahli.', $input['area_m2']),
                'inputs'                  => $input,
                'environmental_context'   => $envContext,
                'clarifications'          => $clarifications,
                'recommendations'         => [],
                'filtered_out'            => [],
                'alternatives'            => [],
                'calculation_detail'      => null,
                'explanations'            => $explanations,
                'custom_request_eligible' => true,
            ];
            if ($persist) {
                $this->persistSession($payload, $spkConfig, $authUser);
            }
            return $payload;
        }

        // Load master data sekali (hindari N+1 query!)
        $themes         = (new SpkThemeModel($this->db))->orderBy('theme_code', 'ASC')->findAll();
        $profilesByTid  = $this->indexBy((new ThemeProfileModel($this->db))->findAll(), 'theme_id');
        $costsByTid     = $this->indexBy((new ThemeCostModel($this->db))->findAll(), 'theme_id');
        $plantsByTid    = $this->groupBy((new ThemePlantModel($this->db))->orderBy('id', 'ASC')->findAll(), 'theme_id');
        $metaByTid      = $this->groupBy($this->db->table('theme_style_function_map')->get()->getResultArray(), 'theme_id');
        $styles         = (new LandscapeStyleModel($this->db))->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
        $functions      = (new LandscapeFunctionModel($this->db))->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
        $styleById      = $this->indexBy($styles, 'id');
        $fnById         = $this->indexBy($functions, 'id');
        $styleCodeById  = array_map(fn($s) => $s['code'], $styleById);
        $fnCodeById     = array_map(fn($f) => $f['code'], $fnById);

        // TAHAP 4: Hard Constraint Filter pada 7 Tema Katalog Resmi
        $filterRes = $this->hardFilter->filterCatalogThemes(
            $themes,
            $profilesByTid,
            $costsByTid,
            $metaByTid,
            $styleCodeById,
            $fnCodeById,
            $input,
            $envContext,
            $this->compatEvaluator
        );

        $eligibleThemes = $filterRes['eligible'];
        $filteredOut    = $filterRes['filtered_out'];
        $estimates      = $filterRes['estimates'];
        $compatMap      = $filterRes['compatibility_map'];

        // Jika ketidakpastian wilayah terlalu ekstrem (unknown_region + outdoor + 0 data lingkungan), sarankan input tambahan/konsultasi
        if ($envContext['high_uncertainty']) {
            $explanations[] = [
                'stage'     => 'environment',
                'severity'  => 'warning',
                'rule_code' => 'HIGH_ENV_UNCERTAINTY',
                'title'     => 'Ketidakpastian Lingkungan Tinggi',
                'detail'    => 'Wilayah belum memiliki profil lingkungan dan kondisi tanah, drainase, serta air semuanya belum diketahui. Rekomendasi sementara dapat dilihat, namun sangat disarankan melengkapi data lingkungan atau mengajukan konsultasi.',
            ];
        }

        $outcomeType      = 'catalog';
        $validationStatus = in_array($envContext['profile_resolution_status'], ['unknown_region', 'unverified_profile'], true)
            || !empty($input['soil_user_unknown'])
            ? 'needs_validation'
            : 'validated';
        $recommendations   = [];
        $alternatives      = [];
        $calculationDetail = null;
        $unmetReasonCode   = null;
        $summaryReason     = '';

        // TAHAP 5: Jika ada tema katalog lolos DAN katalog sesuai kebutuhan gaya/fungsi
        if (!empty($eligibleThemes) && $filterRes['catalog_matches_demand']) {
            $saw = $this->sawService->rankCatalogThemes($eligibleThemes, $profilesByTid, $input, $spkConfig);
            $themesById = $this->indexBy($eligibleThemes, 'id');
            $topIds     = array_slice(array_keys($saw['final_scores']), 0, 3);

            foreach ($topIds as $idx => $tid) {
                $theme   = $themesById[$tid];
                $profile = $profilesByTid[$tid];
                $est     = $estimates[$tid];
                $compat  = $compatMap[$tid] ?? ['status' => 'compatible', 'adjustments' => [], 'notes' => []];
                $score   = $saw['final_scores'][$tid];

                $schedule = json_decode((string) ($theme['maintenance_schedule'] ?? '[]'), true);
                if (!is_array($schedule)) {
                    $schedule = [];
                }

                $minArea = (float) $theme['min_area'];
                $maxArea = $theme['max_area'] !== null ? (float) $theme['max_area'] : null;
                $catatanTeknis = null;
                if ($input['area_m2'] < $minArea) {
                    $catatanTeknis = "Luas lahan ({$input['area_m2']} m²) di bawah rentang ideal tema ({$minArea} m²). Komposisi tanaman akan disesuaikan saat survei.";
                } elseif ($maxArea !== null && $input['area_m2'] > $maxArea) {
                    $catatanTeknis = "Luas lahan ({$input['area_m2']} m²) melebihi rentang standar tema ({$minArea}-{$maxArea} m²). Zona tanam dapat diperluas saat survei.";
                }

                $recommendations[] = [
                    'rank'                 => $idx + 1,
                    'result_type'          => 'catalog',
                    'theme_id'             => $tid,
                    'theme_code'           => $theme['theme_code'],
                    'theme_name'           => $theme['theme_name'],
                    'thumbnail_url'        => $theme['thumbnail_url'] ?? null,
                    'concept_code'         => $theme['theme_code'],
                    'concept_name'         => $theme['theme_name'],
                    'concept_description'  => $theme['design_character'] ?: $theme['description'],
                    'orientation'          => $theme['orientation'],
                    'primary_function'     => $theme['primary_function'],
                    'compatibility_status' => $compat['status'],
                    'adjustments'          => $compat['adjustments'] ?? [],
                    'saw_score'            => $score,
                    'match_percentage'     => round($score * 100, 1),
                    'estimated_rab_min'    => $est['estimated_rab_min'],
                    'estimated_rab_max'    => $est['estimated_rab_max'],
                    'estimated_cost_min'   => $est['estimated_rab_min'],
                    'estimated_cost_max'   => $est['estimated_rab_max'],
                    'cost_confidence'      => 'catalog_reference',
                    'cost_per_m2'          => $est['cost_per_m2'],
                    'cost_breakdown'       => $est['cost_breakdown'],
                    'price_source'         => $est['price_source'],
                    'maintenance_effort'   => $theme['maintenance_effort'],
                    'maintenance_schedule' => $schedule,
                    'lighting_requirement' => $theme['lighting_requirement'],
                    'suitability_reason'   => $theme['suitability_reason'],
                    'hardscape_drainage'   => $theme['hardscape_drainage'],
                    'key_advantage'        => $theme['key_advantage'],
                    'key_limitation'       => $theme['key_limitation'],
                    'catatan_teknis'       => $catatanTeknis,
                    'plants'               => $plantsByTid[$tid] ?? [],
                    'profile'              => [
                        'c1_score'     => (int) $profile['c1_score'],
                        'c2_score'     => (int) $profile['c2_score'],
                        'c4_reference' => (int) $profile['c4_reference'],
                        'c5_function'  => $profile['c5_function'],
                    ],
                ];
            }

            $calculationDetail = [
                'spk_version'      => $spkConfig['version_code'],
                'inputs'           => [
                    'luas_m2'           => $input['area_m2'],
                    'bidang'            => $input['orientation'],
                    'anggaran_maksimal' => $input['budget_max'],
                    'c1'                => $input['light_level'],
                    'c2'                => $input['maintenance_score'],
                    'c4_dynamic_score'  => $saw['area_scale_c4'],
                    'c5'                => $input['legacy_c5_code'],
                ],
                'criteria'         => $saw['criteria'],
                'max_per_criteria' => $saw['max_per_criteria'],
                'eligible_matrix'  => $saw['eligible_matrix'],
            ];

            $summaryReason = sprintf(
                'Ditemukan %d tema katalog resmi yang lolos filter kelayakan lingkungan & anggaran, diperingkat dengan metode SAW (%s).',
                count($eligibleThemes),
                $spkConfig['version_code']
            );
            $explanations[] = [
                'stage'     => 'saw',
                'severity'  => 'info',
                'rule_code' => 'CATALOG_SAW_SUCCESS',
                'title'     => 'Rekomendasi Tema Katalog Resmi (SAW)',
                'detail'    => $summaryReason,
            ];
        } else {
            // TAHAP 6: Adaptive Landscape Composition (Status: generated)
            if (!$filterRes['catalog_matches_demand'] && !empty($filterRes['catalog_mismatch_reason'])) {
                $explanations[] = [
                    'stage'     => 'hard_filter',
                    'severity'  => 'info',
                    'rule_code' => 'CATALOG_EXTENDED_TO_ADAPTIVE',
                    'title'     => 'Mengaktifkan Komposisi Adaptif',
                    'detail'    => $filterRes['catalog_mismatch_reason'],
                ];
            }

            // Bila masih ada tema katalog yang lolos anggaran/lingkungan sebagai alternatif pembanding
            if (!empty($eligibleThemes)) {
                $sawAlt = $this->sawService->rankCatalogThemes($eligibleThemes, $profilesByTid, $input, $spkConfig);
                $themesById = $this->indexBy($eligibleThemes, 'id');
                foreach (array_slice(array_keys($sawAlt['final_scores']), 0, 2) as $tid) {
                    $t = $themesById[$tid];
                    $alternatives[] = [
                        'type'              => 'catalog_reference',
                        'theme_code'        => $t['theme_code'],
                        'theme_name'        => $t['theme_name'],
                        'match_percentage'  => round($sawAlt['final_scores'][$tid] * 100, 1),
                        'estimated_rab_min' => $estimates[$tid]['estimated_rab_min'],
                        'estimated_rab_max' => $estimates[$tid]['estimated_rab_max'],
                        'note'              => 'Tema katalog terdekat yang masih sesuai anggaran & lingkungan sebagai pembanding.',
                    ];
                }
            }

            $approvedComponents = (new LandscapeComponentModel($this->db))
                ->where('validation_status', 'approved')
                ->where('is_active', 1)
                ->findAll();

            $compRes = $this->composer->compose(
                $approvedComponents,
                $plantAudit['compatible_plants'],
                $styleById,
                $fnById,
                $input,
                $envContext,
                $spkConfig,
                $this->compatEvaluator
            );

            if ($compRes['composed']) {
                $outcomeType      = 'generated';
                $validationStatus = 'unvalidated_concept';
                $recommendations  = $compRes['concepts'];
                $summaryReason    = 'Tidak ada tema katalog tunggal yang cocok langsung, sehingga sistem merakit konsep adaptif (status: generated) dari komponen tervalidasi admin dan tanaman kompatibel.';
                $explanations[]   = [
                    'stage'     => 'composition',
                    'severity'  => 'adjustment',
                    'rule_code' => 'ADAPTIVE_COMPOSITION_GENERATED',
                    'title'     => 'Konsep Adaptif Berhasil Dirakit (Memerlukan Validasi)',
                    'detail'    => $summaryReason,
                ];
            } else {
                // FALLBACK: Custom Landscape Request (tidak memaksakan rekomendasi yang tidak feasible!)
                $outcomeType      = 'custom_request';
                $validationStatus = 'pending_consultation';
                $unmetReasonCode  = $compRes['reason_code'] ?? 'no_catalog_match';
                $summaryReason    = $compRes['reason'] ?? 'Kebutuhan Anda belum dapat dipenuhi secara otomatis oleh katalog maupun komposisi adaptif.';

                if (!empty($filterRes['budget_guidance'])) {
                    $alternatives[] = [
                        'type'   => 'budget_adjustment',
                        'title'  => 'Opsi Pengerjaan Bertahap / Penyesuaian Anggaran',
                        'detail' => $filterRes['budget_guidance']['suggestion'],
                        'data'   => $filterRes['budget_guidance'],
                    ];
                }
                if (!empty($compRes['phased_suggestion'])) {
                    $alternatives[] = [
                        'type'   => 'phased_adaptive',
                        'title'  => 'Alternatif Bertahap Komposisi Adaptif',
                        'detail' => sprintf(
                            'Pertimbangkan pengerjaan bertahap seluas ~%d m² terlebih dahulu atau tingkatkan anggaran ke kisaran Rp %s.',
                            (int) $compRes['phased_suggestion']['feasible_area_m2'],
                            number_format((float) $compRes['phased_suggestion']['min_required_budget'], 0, ',', '.')
                        ),
                        'data'   => $compRes['phased_suggestion'],
                    ];
                }

                $explanations[] = [
                    'stage'     => 'fallback',
                    'severity'  => 'blocker',
                    'rule_code' => strtoupper((string) $unmetReasonCode),
                    'title'     => 'Diarahkan ke Permintaan Konsultasi Khusus (Custom Request)',
                    'detail'    => $summaryReason,
                ];
            }
        }

        $payload = [
            'ok'                      => true,
            'status'                  => 200,
            'session_uuid'            => $this->generateUuid(),
            'spk_version'             => $spkConfig['version_code'],
            'outcome_type'            => $outcomeType,
            'validation_status'       => $validationStatus,
            'unmet_reason_code'       => $unmetReasonCode,
            'summary_reason'          => $summaryReason,
            'inputs'                  => $input,
            'environmental_context'   => $envContext,
            'clarifications'          => $clarifications,
            'recommendations'         => $recommendations,
            'filtered_out'            => $filteredOut,
            'alternatives'            => $alternatives,
            'calculation_detail'      => $calculationDetail,
            'explanations'            => $explanations,
            'custom_request_eligible' => true,
        ];

        if ($persist) {
            $this->persistSession($payload, $spkConfig, $authUser);
        }

        return $payload;
    }

    /**
     * Simpan Custom Landscape Request secara aman + histori status awal + notifikasi admin.
     */
    public function createCustomRequest(array $data, ?array $authUser = null): array
    {
        $sessionId = null;
        $sessionUuid = trim((string) ($data['session_uuid'] ?? ''));
        if ($sessionUuid !== '') {
            $sess = (new RecommendationSessionModel($this->db))->where('session_uuid', $sessionUuid)->first();
            if ($sess) {
                $sessionId = (int) $sess['id'];
            }
        }

        $name  = trim((string) ($data['customer_name'] ?? ($authUser['name'] ?? '')));
        $email = trim((string) ($authUser['email'] ?? ($data['customer_email'] ?? '')));
        $phone = trim((string) ($data['customer_phone'] ?? ($authUser['phone'] ?? '')));

        if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'status' => 422, 'message' => 'Nama dan email valid wajib diisi untuk mengajukan konsultasi khusus.'];
        }

        $reqModel = new CustomLandscapeRequestModel($this->db);
        $code     = CustomLandscapeRequestModel::generateRequestCode();

        $secondary = $data['secondary_function_codes'] ?? null;
        if (is_array($secondary)) {
            $secondary = implode(',', $secondary);
        }
        $envSummary = $data['environmental_summary'] ?? null;
        if (is_array($envSummary)) {
            $envSummary = json_encode($envSummary, JSON_UNESCAPED_UNICODE);
        }

        $reqId = $reqModel->insert([
            'request_code'             => $code,
            'session_id'               => $sessionId,
            'user_id'                  => $authUser ? (int) $authUser['id'] : null,
            'customer_name'            => $name,
            'customer_email'           => $email,
            'customer_phone'           => $phone ?: null,
            'location_country'         => trim((string) ($data['location_country'] ?? $data['country'] ?? 'Indonesia')),
            'location_province'        => trim((string) ($data['location_province'] ?? $data['province'] ?? '')) ?: null,
            'location_city'            => trim((string) ($data['location_city'] ?? $data['city_regency'] ?? '')) ?: null,
            'area_type'                => in_array(($data['area_type'] ?? ''), ['indoor', 'semi_outdoor', 'outdoor'], true) ? $data['area_type'] : 'outdoor',
            'orientation'              => in_array(($data['orientation'] ?? ''), ['horizontal', 'vertikal'], true) ? $data['orientation'] : 'horizontal',
            'area_m2'                  => isset($data['area_m2']) && is_numeric($data['area_m2']) ? (float) $data['area_m2'] : null,
            'budget_max'               => isset($data['budget_max']) && is_numeric($data['budget_max']) ? (float) $data['budget_max'] : null,
            'primary_function_code'    => trim((string) ($data['primary_function_code'] ?? '')) ?: null,
            'secondary_function_codes' => $secondary ?: null,
            'preferred_style_code'     => trim((string) ($data['preferred_style_code'] ?? '')) ?: null,
            'environmental_summary'    => $envSummary,
            'desired_plants_text'      => trim((string) ($data['desired_plants_text'] ?? $data['requested_plant_names'] ?? '')) ?: null,
            'unmet_reason_code'        => trim((string) ($data['unmet_reason_code'] ?? 'customer_manual_request')),
            'unmet_reason_detail'      => trim((string) ($data['unmet_reason_detail'] ?? '')) ?: null,
            'customer_notes'           => trim((string) ($data['customer_notes'] ?? $data['special_notes'] ?? '')) ?: null,
            'status'                   => 'submitted',
        ]);

        (new CustomRequestStatusHistoryModel($this->db))->insert([
            'custom_request_id' => $reqId,
            'old_status'        => null,
            'new_status'        => 'submitted',
            'actor_id'          => $authUser ? (int) $authUser['id'] : null,
            'actor_role'        => $authUser ? 'client' : 'system',
            'public_message'    => 'Permintaan konsultasi taman khusus telah diterima dan menunggu peninjauan tim Mitra Rizki.',
            'internal_note'     => 'Dibuat dari alur Adaptive Recommendation.',
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        if ($authUser) {
            NotificationModel::notifyByEmail(
                $email,
                'custom_request_submitted',
                'Permintaan Khusus Diterima (' . $code . ')',
                'Pengajuan konsultasi taman khusus Anda telah masuk antrean peninjauan admin Mitra Rizki.',
                null,
                '/permintaan-khusus'
            );
        }

        return [
            'ok'      => true,
            'status'  => 201,
            'request' => $reqModel->find($reqId),
        ];
    }

    private function persistSession(array $payload, array $spkConfig, ?array $authUser): void
    {
        if (empty($spkConfig['id'])) {
            return;
        }
        $now = date('Y-m-d H:i:s');
        $inp = $payload['inputs'];
        $env = $payload['environmental_context'];

        $this->db->transStart();

        $sessionId = (new RecommendationSessionModel($this->db))->insert([
            'session_uuid'              => $payload['session_uuid'],
            'user_id'                   => $authUser ? (int) $authUser['id'] : null,
            'customer_email'            => $authUser['email'] ?? null,
            'spk_configuration_id'      => (int) $spkConfig['id'],
            'environmental_profile_id'  => $env['environmental_profile_id'] ?? null,
            'profile_resolution_status' => $env['profile_resolution_status'],
            'outcome_type'              => $payload['outcome_type'],
            'validation_status'         => $payload['validation_status'],
            'has_contradictions'        => !empty($payload['clarifications']) ? 1 : 0,
            'needs_more_env_data'       => !empty($env['needs_more_env_data']) ? 1 : 0,
            'summary_reason'            => $payload['summary_reason'],
            'input_snapshot_json'       => json_encode($inp, JSON_UNESCAPED_UNICODE),
        ]);

        (new RecommendationInputModel($this->db))->insert([
            'session_id'               => $sessionId,
            'country'                  => $inp['country'],
            'province'                 => $inp['province'] ?: null,
            'city_regency'             => $inp['city_regency'] ?: null,
            'district'                 => $inp['district'] ?: null,
            'area_type'                => $inp['area_type'],
            'orientation'              => $inp['orientation'],
            'area_m2'                  => $inp['area_m2'],
            'budget_max'               => $inp['budget_max'],
            'primary_function_code'    => $inp['primary_function_code'],
            'secondary_function_codes' => !empty($inp['secondary_function_codes']) ? implode(',', $inp['secondary_function_codes']) : null,
            'preferred_style_code'     => $inp['preferred_style_code'],
            'light_level'              => $inp['light_level'],
            'maintenance_level'        => $inp['maintenance_level'],
            'maintenance_score'        => $inp['maintenance_score'],
            'irrigation_type'          => $inp['irrigation_type'],
            'soil_type'                => $inp['soil_type'],
            'drainage_condition'       => $inp['drainage_condition'],
            'water_availability'       => $inp['water_availability'],
            'flood_risk'               => $inp['flood_risk'],
            'plant_categories_pref'    => !empty($inp['plant_categories_pref']) ? implode(',', $inp['plant_categories_pref']) : null,
            'plant_color_pref'         => $inp['plant_color_pref'] ?: null,
            'plant_size_pref'          => $inp['plant_size_pref'] ?: null,
            'requested_plant_names'    => $inp['requested_plant_names'] ?: null,
            'special_notes'            => $inp['special_notes'] ?: null,
            'created_at'               => $now,
        ]);

        $resModel  = new RecommendationResultModel($this->db);
        $itemModel = new RecommendationResultItemModel($this->db);
        $expModel  = new RecommendationExplanationModel($this->db);

        foreach ($payload['recommendations'] as $rec) {
            $resultId = $resModel->insert([
                'session_id'               => $sessionId,
                'result_type'              => $rec['result_type'],
                'rank_order'               => (int) ($rec['rank'] ?? 1),
                'theme_id'                 => $rec['theme_id'] ?? null,
                'concept_code'             => $rec['concept_code'] ?? ($rec['theme_code'] ?? null),
                'concept_name'             => $rec['concept_name'] ?? ($rec['theme_name'] ?? 'Konsep Taman'),
                'concept_description'      => $rec['concept_description'] ?? null,
                'style_code'               => $rec['style_code'] ?? null,
                'primary_function_code'    => $rec['primary_function_code'] ?? ($rec['primary_function'] ?? null),
                'compatibility_status'     => $rec['compatibility_status'] ?? 'compatible',
                'is_budget_eligible'       => 1,
                'saw_preference_score'     => $rec['saw_score'] ?? null,
                'match_percentage'         => $rec['match_percentage'] ?? null,
                'estimated_cost_min'       => $rec['estimated_cost_min'] ?? ($rec['estimated_rab_min'] ?? null),
                'estimated_cost_max'       => $rec['estimated_cost_max'] ?? ($rec['estimated_rab_max'] ?? null),
                'cost_confidence'          => $rec['cost_confidence'] ?? 'catalog_reference',
                'maintenance_summary'      => $rec['maintenance_summary'] ?? ($rec['maintenance_effort'] ?? null),
                'limitations_note'         => $rec['limitations_note'] ?? ($rec['key_limitation'] ?? null),
                'saw_matrix_snapshot_json' => !empty($payload['calculation_detail']) ? json_encode($payload['calculation_detail'], JSON_UNESCAPED_UNICODE) : null,
            ]);

            foreach ($rec['components'] ?? [] as $comp) {
                $itemModel->insert([
                    'result_id'            => $resultId,
                    'item_type'            => 'component',
                    'component_id'         => $comp['component_id'] ?? null,
                    'item_name'            => $comp['name'],
                    'role_label'           => $comp['component_type'],
                    'compatibility_status' => $comp['compatibility_status'] ?? 'compatible',
                    'estimated_cost_min'   => $comp['cost_min_per_m2'] ?? null,
                    'estimated_cost_max'   => $comp['cost_max_per_m2'] ?? null,
                    'reason'               => $comp['description'] ?? null,
                    'created_at'           => $now,
                ]);
            }
            foreach ($rec['plants'] ?? [] as $pl) {
                $itemModel->insert([
                    'result_id'            => $resultId,
                    'item_type'            => 'plant',
                    'plant_requirement_id' => $pl['plant_requirement_id'] ?? null,
                    'item_name'            => $pl['local_name'] . (!empty($pl['scientific_name']) ? " ({$pl['scientific_name']})" : ''),
                    'role_label'           => $pl['plant_category'] ?? 'tanaman',
                    'compatibility_status' => $pl['compatibility_status'] ?? 'compatible',
                    'estimated_cost_min'   => $pl['estimated_unit_cost'] ?? ($pl['estimated_price'] ?? null),
                    'estimated_cost_max'   => $pl['estimated_unit_cost'] ?? ($pl['estimated_price'] ?? null),
                    'reason'               => $pl['planting_notes'] ?? ($pl['planting_treatment'] ?? null),
                    'created_at'           => $now,
                ]);
            }
            foreach ($rec['adjustments'] ?? [] as $adj) {
                $itemModel->insert([
                    'result_id'            => $resultId,
                    'item_type'            => 'adjustment',
                    'item_name'            => 'Penyesuaian Teknis Lingkungan',
                    'role_label'           => 'adjustment',
                    'compatibility_status' => 'compatible_with_adjustment',
                    'reason'               => $adj,
                    'created_at'           => $now,
                ]);
            }
        }

        foreach ($payload['explanations'] as $exp) {
            $expModel->insert([
                'session_id' => $sessionId,
                'result_id'  => null,
                'stage'      => $exp['stage'] ?? 'validation',
                'severity'   => $exp['severity'] ?? 'info',
                'rule_code'  => $exp['rule_code'] ?? null,
                'title'      => $exp['title'] ?? 'Catatan Sistem',
                'detail'     => $exp['detail'] ?? '',
                'created_at' => $now,
            ]);
        }

        $this->db->transComplete();
    }

    private function generateUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    private function indexBy(array $rows, string $col): array
    {
        $out = [];
        foreach ($rows as $r) {
            $out[(int) $r[$col]] = $r;
        }
        return $out;
    }

    private function groupBy(array $rows, string $col): array
    {
        $out = [];
        foreach ($rows as $r) {
            $out[(int) $r[$col]][] = $r;
        }
        return $out;
    }
}
