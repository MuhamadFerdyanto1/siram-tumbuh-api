<?php

namespace App\Services\Recommendation;

/**
 * Tahap 1 & 2: Normalisasi, validasi ketat input pelanggan, dan deteksi kontradiksi/outlier.
 * Prinsip: tidak pernah crash oleh input random/tidak lengkap/ekstrem.
 */
class InputValidatorService
{
    public const LEGACY_TO_FN = [
        'F1' => 'FN_ESTETIKA',
        'F2' => 'FN_TEDUH',
        'F3' => 'FN_PRODUKTIF',
        'F4' => 'FN_RELAKSASI',
        'F5' => 'FN_PENGHIJAUAN',
    ];

    public const FN_TO_LEGACY = [
        'FN_ESTETIKA'    => 'F1',
        'FN_TEDUH'       => 'F2',
        'FN_BERKUMPUL'   => 'F2',
        'FN_PRODUKTIF'   => 'F3',
        'FN_RELAKSASI'   => 'F4',
        'FN_PENGHIJAUAN' => 'F5',
        'FN_PRIVASI'     => 'F5',
        'FN_MULTIFUNGSI' => 'F1',
    ];

    public function validateAndNormalize(array $raw, array $spkConfig): array
    {
        $errors         = [];
        $clarifications = [];
        $explanations   = [];

        // 1. Luas lahan
        $rawArea = $raw['area_m2'] ?? $raw['luas_m2'] ?? null;
        if ($rawArea === null || $rawArea === '' || !is_numeric($rawArea)) {
            $errors['area_m2'] = 'Luas lahan (m²) wajib diisi berupa angka yang valid.';
            $area = 0.0;
        } else {
            $area = (float) $rawArea;
            if ($area <= 0) {
                $errors['area_m2'] = 'Luas lahan harus lebih besar dari 0 m².';
            } elseif ($area > 100000) {
                $errors['area_m2'] = 'Nilai luas lahan melebihi batas wajar (100.000 m²). Mohon periksa kembali satuan m² Anda.';
            }
        }

        // 2. Anggaran maksimal (C3 hard filter; tidak boleh negatif)
        $rawBudget = $raw['budget_max'] ?? $raw['anggaran_maksimal'] ?? $raw['budget'] ?? null;
        $budget = null;
        if ($rawBudget !== null && $rawBudget !== '') {
            if (!is_numeric($rawBudget)) {
                $errors['budget_max'] = 'Anggaran maksimal harus berupa nominal angka (Rupiah).';
            } else {
                $budget = (float) $rawBudget;
                if ($budget < 0) {
                    $errors['budget_max'] = 'Anggaran maksimal tidak boleh bernilai negatif.';
                }
            }
        }

        // 3. Area type & orientation
        $areaType = strtolower(trim((string) ($raw['area_type'] ?? 'outdoor')));
        if (!in_array($areaType, ['indoor', 'semi_outdoor', 'outdoor'], true)) {
            $explanations[] = $this->exp('validation', 'warning', 'NORM_AREA_TYPE', 'Jenis area dinormalisasi', "Nilai area_type '{$areaType}' tidak dikenal, dinormalisasi ke 'outdoor'.");
            $areaType = 'outdoor';
        }

        $orientation = strtolower(trim((string) ($raw['orientation'] ?? $raw['bidang'] ?? 'horizontal')));
        if ($orientation === 'vertical') {
            $orientation = 'vertikal';
        }
        if (!in_array($orientation, ['horizontal', 'vertikal'], true)) {
            $explanations[] = $this->exp('validation', 'warning', 'NORM_ORIENTATION', 'Orientasi dinormalisasi', "Orientasi '{$orientation}' tidak dikenal, dinormalisasi ke 'horizontal'.");
            $orientation = 'horizontal';
        }

        // 4. Lokasi / Wilayah (JANGAN pernah default diam-diam ke Pontianak!)
        $country  = trim((string) ($raw['country'] ?? 'Indonesia')) ?: 'Indonesia';
        $province = trim((string) ($raw['province'] ?? ''));
        $city     = trim((string) ($raw['city_regency'] ?? $raw['city'] ?? ''));
        $district = trim((string) ($raw['district'] ?? ''));

        // 5. Cahaya (C1: 1-5)
        $rawLight = $raw['light_level'] ?? $raw['c1'] ?? ($raw['preferences'][1] ?? 3);
        $lightLevel = is_numeric($rawLight) ? max(1, min(5, (int) $rawLight)) : 3;

        // 6. Perawatan (C2: 1-5 & level rendah/sedang/tinggi)
        $rawMaintLevel = strtolower(trim((string) ($raw['maintenance_level'] ?? '')));
        $rawMaintScore = $raw['maintenance_score'] ?? $raw['c2'] ?? ($raw['preferences'][2] ?? null);
        if (is_numeric($rawMaintScore)) {
            $maintScore = max(1, min(5, (int) $rawMaintScore));
            $maintLevel = in_array($rawMaintLevel, ['rendah', 'sedang', 'tinggi'], true)
                ? $rawMaintLevel
                : ($maintScore <= 2 ? 'rendah' : ($maintScore === 3 ? 'sedang' : 'tinggi'));
        } else {
            $maintLevel = in_array($rawMaintLevel, ['rendah', 'sedang', 'tinggi'], true) ? $rawMaintLevel : 'sedang';
            $maintScore = $maintLevel === 'rendah' ? 2 : ($maintLevel === 'tinggi' ? 4 : 3);
        }

        $irrigationType = strtolower(trim((string) ($raw['irrigation_type'] ?? 'manual')));
        if (!in_array($irrigationType, ['manual', 'otomatis', 'belum_tahu'], true)) {
            $irrigationType = 'manual';
        }

        // 7. Fungsi utama & tambahan
        $primaryFnRaw = strtoupper(trim((string) ($raw['primary_function_code'] ?? $raw['c5'] ?? ($raw['preferences'][5] ?? 'FN_ESTETIKA'))));
        $primaryFn    = self::LEGACY_TO_FN[$primaryFnRaw] ?? ($primaryFnRaw !== '' ? $primaryFnRaw : 'FN_ESTETIKA');

        $secondaryRaw = $raw['secondary_function_codes'] ?? [];
        if (is_string($secondaryRaw)) {
            $secondaryRaw = array_filter(array_map('trim', explode(',', $secondaryRaw)));
        }
        $secondaryFns = [];
        if (is_array($secondaryRaw)) {
            foreach ($secondaryRaw as $sf) {
                $code = strtoupper(trim((string) $sf));
                $code = self::LEGACY_TO_FN[$code] ?? $code;
                if ($code !== '' && $code !== $primaryFn && !in_array($code, $secondaryFns, true)) {
                    $secondaryFns[] = $code;
                }
            }
        }
        $allFunctions = array_values(array_unique(array_merge([$primaryFn], $secondaryFns)));

        // 8. Gaya desain (opsional)
        $preferredStyle = strtoupper(trim((string) ($raw['preferred_style_code'] ?? '')));
        if ($preferredStyle === '' || $preferredStyle === 'BEBAS' || $preferredStyle === 'AUTO') {
            $preferredStyle = null;
        }

        // 9. Lingkungan tambahan (boleh 'tidak_tahu')
        $soilType = strtolower(trim((string) ($raw['soil_type'] ?? 'tidak_tahu')));
        if (!in_array($soilType, ['gambut', 'tanah_merah', 'lempung', 'berpasir', 'pot_media', 'tidak_tahu'], true)) {
            $soilType = 'tidak_tahu';
        }
        $drainage = strtolower(trim((string) ($raw['drainage_condition'] ?? 'tidak_tahu')));
        if (!in_array($drainage, ['baik', 'sedang', 'buruk', 'tidak_tahu'], true)) {
            $drainage = 'tidak_tahu';
        }
        $waterAvail = strtolower(trim((string) ($raw['water_availability'] ?? 'tidak_tahu')));
        if (!in_array($waterAvail, ['melimpah', 'cukup', 'terbatas', 'tidak_tahu'], true)) {
            $waterAvail = 'tidak_tahu';
        }
        $floodRisk = strtolower(trim((string) ($raw['flood_risk'] ?? 'tidak_tahu')));
        if (!in_array($floodRisk, ['rendah', 'sedang', 'tinggi', 'tidak_tahu'], true)) {
            $floodRisk = 'tidak_tahu';
        }

        // 10. Preferensi tanaman
        $plantCatsRaw = $raw['plant_categories_pref'] ?? [];
        if (is_string($plantCatsRaw)) {
            $plantCatsRaw = array_filter(array_map('trim', explode(',', $plantCatsRaw)));
        }
        $plantCategories = [];
        if (is_array($plantCatsRaw)) {
            foreach ($plantCatsRaw as $pc) {
                $v = strtolower(trim((string) $pc));
                if ($v !== '') {
                    $plantCategories[] = $v;
                }
            }
        }
        $plantColorPref = trim((string) ($raw['plant_color_pref'] ?? ''));
        $plantSizePref  = strtolower(trim((string) ($raw['plant_size_pref'] ?? '')));
        $requestedPlants = trim((string) ($raw['requested_plant_names'] ?? ''));
        $specialNotes    = trim((string) ($raw['special_notes'] ?? ''));

        $forceContinue = !empty($raw['force_continue']) || !empty($raw['priority_confirmed']);
        $wantsWaterFeature = !empty($raw['wants_water_feature'])
            || $primaryFnRaw === 'F4'
            || stripos($specialNotes, 'kolam') !== false
            || stripos($requestedPlants, 'teratai') !== false;

        $normalized = [
            'country'                  => $country,
            'province'                 => $province,
            'city_regency'             => $city,
            'district'                 => $district,
            'area_type'                => $areaType,
            'orientation'              => $orientation,
            'area_m2'                  => $area,
            'budget_max'               => $budget,
            'primary_function_code'    => $primaryFn,
            'legacy_c5_code'           => self::FN_TO_LEGACY[$primaryFn] ?? 'F1',
            'secondary_function_codes' => $secondaryFns,
            'all_function_codes'       => $allFunctions,
            'preferred_style_code'     => $preferredStyle,
            'light_level'              => $lightLevel,
            'maintenance_level'        => $maintLevel,
            'maintenance_score'        => $maintScore,
            'irrigation_type'          => $irrigationType,
            'soil_type'                => $soilType,
            'drainage_condition'       => $drainage,
            'water_availability'       => $waterAvail,
            'flood_risk'               => $floodRisk,
            'plant_categories_pref'    => $plantCategories,
            'plant_color_pref'         => $plantColorPref,
            'plant_size_pref'          => $plantSizePref,
            'requested_plant_names'    => $requestedPlants,
            'special_notes'            => $specialNotes,
            'wants_water_feature'      => $wantsWaterFeature,
            'force_continue'           => $forceContinue,
            'soil_user_unknown'        => ($soilType === 'tidak_tahu'),
        ];

        if (!empty($errors)) {
            return [
                'valid'          => false,
                'errors'         => $errors,
                'normalized'     => $normalized,
                'clarifications' => [],
                'explanations'   => $explanations,
                'has_blocking_contradiction' => false,
                'is_extreme_scale'           => false,
            ];
        }

        // =====================================================================
        // DETEKSI KONTRADIKSI & EDGE CASE (NON-CRASHING)
        // =====================================================================
        $hasBlocking = false;

        // C1: Indoor + Matahari penuh level 5
        if ($areaType === 'indoor' && $lightLevel >= 5) {
            $clarifications[] = [
                'rule_code' => 'CONTRA_INDOOR_FULLSUN',
                'severity'  => 'blocking',
                'title'     => 'Konflik Area Indoor dengan Matahari Penuh',
                'message'   => 'Area indoor umumnya tidak menerima matahari langsung 5–8 jam/hari (Level 5). Apakah lokasi memiliki skylight/void terbuka (semi-outdoor) atau intensitas cahaya sebenarnya teduh (Level 1–3)?',
                'options'   => [
                    ['label' => 'Ubah menjadi Semi-Outdoor', 'patch' => ['area_type' => 'semi_outdoor']],
                    ['label' => 'Turunkan cahaya ke Teduh (Level 2)', 'patch' => ['light_level' => 2]],
                    ['label' => 'Tetap lanjutkan (ruang memiliki skylight terbuka)', 'patch' => ['force_continue' => true]],
                ],
            ];
            $explanations[] = $this->exp('validation', 'blocker', 'CONTRA_INDOOR_FULLSUN', 'Konflik area indoor vs matahari penuh', 'Indoor dengan cahaya level 5 memerlukan klarifikasi sebelum menentukan rekomendasi final.');
            if (!$forceContinue) {
                $hasBlocking = true;
            }
        }

        // C2: Hemat air + Kolam/Elemen Air
        if (in_array('FN_HEMAT_AIR', $allFunctions, true) && $wantsWaterFeature) {
            $clarifications[] = [
                'rule_code' => 'CONTRA_WATER_VS_SAVER',
                'severity'  => 'blocking',
                'title'     => 'Fungsi Hemat Air Bertentangan dengan Elemen Kolam',
                'message'   => 'Anda memilih Penghematan Air sekaligus elemen kolam/air yang memerlukan pengisian dan sirkulasi air rutin. Mohon tentukan prioritas utama Anda.',
                'options'   => [
                    ['label' => 'Prioritaskan Taman Kering Hemat Air (tanpa kolam)', 'patch' => ['primary_function_code' => 'FN_HEMAT_AIR', 'wants_water_feature' => false, 'force_continue' => true]],
                    ['label' => 'Prioritaskan Relaksasi dengan Elemen Air', 'patch' => ['primary_function_code' => 'FN_RELAKSASI', 'secondary_function_codes' => [], 'force_continue' => true]],
                ],
            ];
            $explanations[] = $this->exp('validation', 'blocker', 'CONTRA_WATER_VS_SAVER', 'Kontradiksi hemat air vs elemen air', 'Memerlukan penentuan prioritas fungsi utama.');
            if (!$forceContinue) {
                $hasBlocking = true;
            }
        }

        // C3: Terlalu banyak fungsi pada lahan sempit (<15 m² dengan >=3 fungsi)
        if ($area < 15.0 && count($allFunctions) >= 3) {
            $clarifications[] = [
                'rule_code' => 'CONTRA_OVERLOADED_SMALL_AREA',
                'severity'  => 'blocking',
                'title'     => 'Terlalu Banyak Fungsi pada Lahan Sempit',
                'message'   => sprintf('Luas %.1f m² terlalu sempit untuk menampung %d fungsi sekaligus (%s). Pilih 1 fungsi utama dan maksimal 1 fungsi pendukung agar tata ruang nyaman.', $area, count($allFunctions), implode(', ', $allFunctions)),
                'options'   => [
                    ['label' => 'Fokus ke Fungsi Utama saja (' . $primaryFn . ')', 'patch' => ['secondary_function_codes' => [], 'force_continue' => true]],
                    ['label' => 'Tetap kombinasikan dengan kompromi ruang', 'patch' => ['force_continue' => true]],
                ],
            ];
            $explanations[] = $this->exp('validation', 'blocker', 'CONTRA_OVERLOADED_SMALL_AREA', 'Kepadatan fungsi melebihi kapasitas luas', 'Lahan < 15 m² dengan >= 3 fungsi membutuhkan prioritas.');
            if (!$forceContinue) {
                $hasBlocking = true;
            }
        }

        // C4: Area bermain + kolam pada lahan < 25 m² (warning keselamatan)
        if (in_array('FN_BERMAIN', $allFunctions, true) && $wantsWaterFeature && $area < 25.0) {
            $clarifications[] = [
                'rule_code' => 'CONTRA_PLAY_VS_WATER',
                'severity'  => 'warning',
                'title'     => 'Catatan Keselamatan Area Bermain & Elemen Air',
                'message'   => 'Pada lahan di bawah 25 m², menggabungkan area bermain dengan kolam terbuka memiliki risiko keselamatan. Disarankan memakai fitur air dangkal/tertutup atau fokus pada hamparan rumput aman.',
                'options'   => [],
            ];
            $explanations[] = $this->exp('validation', 'warning', 'CONTRA_PLAY_VS_WATER', 'Trade-off keselamatan area bermain & kolam', 'Kolam terbuka tidak direkomendasikan berdampingan langsung dengan zona bermain pada lahan kecil.');
        }

        // C5: Perawatan rendah + taman produktif atau kolam
        if ($maintScore <= 2 && (in_array('FN_PRODUKTIF', $allFunctions, true) || $wantsWaterFeature)) {
            $clarifications[] = [
                'rule_code' => 'CONTRA_LOW_MAINT_HIGH_CARE',
                'severity'  => 'warning',
                'title'     => 'Trade-Off Perawatan Rendah',
                'message'   => 'Taman produktif/pangan atau elemen kolam umumnya membutuhkan perawatan sedang hingga tinggi. Sistem merekomendasikan penambahan irigasi tetes otomatis atau pemilihan tanaman herbal tahan banting.',
                'options'   => [],
            ];
            $explanations[] = $this->exp('validation', 'adjustment', 'CONTRA_LOW_MAINT_HIGH_CARE', 'Trade-off perawatan rendah', 'Diperlukan penyesuaian irigasi otomatis atau pemilihan spesies rendah perawatan.');
        }

        // C6: Kombinasi multifungsi Produktif + Relaksasi (trade-off informasi)
        if (
            in_array('FN_PRODUKTIF', $allFunctions, true)
            && (in_array('FN_RELAKSASI', $allFunctions, true) || in_array('FN_BERKUMPUL', $allFunctions, true))
        ) {
            $explanations[] = $this->exp(
                'validation',
                'info',
                'MULTIFUNCTION_ZONING',
                'Kebutuhan Multifungsi Terdeteksi (Produktif + Relaksasi)',
                'Sistem akan memprioritaskan konsep zonasi multifungsi: memisahkan zona raised bed produktif dengan zona duduk/relaksasi yang bersih dan nyaman.'
            );
        }

        // C7: Skala proyek besar & ekstrem
        $largeThreshold = (float) ($spkConfig['large_scale_threshold_m2'] ?? 500);
        $maxAutoArea    = (float) ($spkConfig['max_auto_area_m2'] ?? 2000);
        $isExtremeScale = false;

        if ($area > $maxAutoArea) {
            $isExtremeScale = true;
            $explanations[] = $this->exp(
                'validation',
                'blocker',
                'SCALE_EXTREME_PROJECT',
                'Proyek Lanskap Skala Sangat Besar',
                sprintf('Luas %.1f m² melampaui batas simulasi otomatis (%.0f m²). Proyek skala kawasan/komersial memerlukan survei teknis, masterplan zonasi, dan RAB khusus oleh tim ahli.', $area, $maxAutoArea)
            );
        } elseif ($area > $largeThreshold) {
            $explanations[] = $this->exp(
                'validation',
                'warning',
                'SCALE_LARGE_PROJECT_WARN',
                'Proyek Lanskap Skala Besar (> ' . (int) $largeThreshold . ' m²)',
                sprintf('Luas %.1f m² termasuk kategori proyek skala besar. Estimasi otomatis bersifat indikatif dan sangat disarankan untuk dilanjutkan ke konsultasi perencanaan lanskap.', $area)
            );
        }

        // C8: Tanah tidak diketahui (boleh lanjut dengan catatan validasi)
        if ($soilType === 'tidak_tahu' && $areaType !== 'indoor') {
            $explanations[] = $this->exp(
                'validation',
                'warning',
                'SOIL_UNKNOWN_NOTE',
                'Jenis Tanah Belum Diketahui',
                'Anda memilih tidak mengetahui jenis tanah. Sistem tetap dapat melanjutkan rekomendasi sementara, namun verifikasi tekstur & pH tanah tetap diperlukan saat survei lokasi.'
            );
        }

        return [
            'valid'                      => true,
            'errors'                     => [],
            'normalized'                 => $normalized,
            'clarifications'             => $clarifications,
            'explanations'               => $explanations,
            'has_blocking_contradiction' => $hasBlocking,
            'is_extreme_scale'           => $isExtremeScale,
        ];
    }

    private function exp(string $stage, string $severity, string $code, string $title, string $detail): array
    {
        return [
            'stage'     => $stage,
            'severity'  => $severity,
            'rule_code' => $code,
            'title'     => $title,
            'detail'    => $detail,
        ];
    }
}
