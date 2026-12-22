<?php

namespace App\Services\Recommendation;

/**
 * Tahap 3: Rule-Based Environmental Compatibility Evaluator.
 * Menghasilkan 4 status tegas: compatible | compatible_with_adjustment | needs_validation | not_recommended.
 */
class CompatibilityEvaluator
{
    public function evaluateTheme(array $theme, array $profile, array $metaRows, array $input, array $envContext): array
    {
        $eff = $envContext['effective_environment'];
        $resStatus = $envContext['profile_resolution_status'];

        $status      = 'compatible';
        $adjustments = [];
        $blockers    = [];
        $notes       = [];

        // 1. Cek dukungan area_type (indoor / semi_outdoor / outdoor)
        $supportedAreas = ['outdoor', 'semi_outdoor'];
        $requiresPeat   = false;
        $waterNeed      = 'sedang';
        $requiresGoodDrain = true;

        if (!empty($metaRows)) {
            $supportedAreas = [];
            foreach ($metaRows as $m) {
                foreach (explode(',', (string) ($m['supported_area_types'] ?? 'outdoor')) as $a) {
                    $a = trim($a);
                    if ($a !== '') {
                        $supportedAreas[] = $a;
                    }
                }
                if (!empty($m['requires_peatland'])) {
                    $requiresPeat = true;
                }
                if (!empty($m['water_need'])) {
                    $waterNeed = $m['water_need'];
                }
                if (isset($m['requires_good_drainage']) && !(int) $m['requires_good_drainage']) {
                    $requiresGoodDrain = false;
                }
            }
            $supportedAreas = array_values(array_unique($supportedAreas));
        }

        if (!in_array($eff['area_type'], $supportedAreas, true)) {
            $blockers[] = sprintf(
                'Tema %s (%s) dirancang untuk area %s, tidak kompatibel dengan kondisi %s.',
                $theme['theme_code'],
                $theme['theme_name'],
                implode('/', $supportedAreas),
                $eff['area_type']
            );
        }

        // 2. Cek kesesuaian cahaya ekstrem (selisih >= 3 pada indoor/teduh vs matahari penuh)
        $themeLight = (int) ($profile['c1_score'] ?? 3);
        $userLight  = (int) ($eff['light_level'] ?? 3);
        if ($themeLight >= 5 && $userLight <= 1) {
            $blockers[] = "Tema {$theme['theme_code']} membutuhkan matahari langsung penuh (C1={$themeLight}), berisiko gagal tumbuh pada lokasi sangat teduh (C1={$userLight}).";
        } elseif ($themeLight <= 2 && $userLight >= 5 && $eff['area_type'] === 'outdoor') {
            $adjustments[] = "Lokasi terik (C1={$userLight}) sedangkan tema {$theme['theme_code']} optimal di teduh (C1={$themeLight}): diperlukan peneduh/paranet atau pohon penaung.";
        }

        // 3. Cek khusus T06 (Peatland Adaptive) di tanah kering & air terbatas
        if ($requiresPeat && $eff['soil_type'] === 'berpasir' && $eff['water_availability'] === 'terbatas') {
            $blockers[] = "Tema {$theme['theme_code']} (Peatland Adaptive) dirancang untuk lahan lembap/gambut dan tidak cocok pada lahan berpasir kering dengan air terbatas.";
        }

        // 4. Cek kebutuhan air akuatik/tinggi saat air terbatas
        if ($waterNeed === 'akuatik' && $eff['water_availability'] === 'terbatas') {
            $blockers[] = "Tema {$theme['theme_code']} membutuhkan pasokan air kontinu untuk kolam, tidak direkomendasikan saat ketersediaan air terbatas.";
        }

        // 5. Penyesuaian lahan gambut atau drainase buruk / banjir tinggi
        if ($eff['soil_type'] === 'gambut' && !$requiresPeat && $eff['area_type'] !== 'indoor') {
            $adjustments[] = 'Tanah gambut terdeteksi: gunakan bedengan terangkat (raised bed 30–50 cm) dengan media tanam terkontrol + kapur dolomit/kompos.';
        }
        if ($requiresGoodDrain && ($eff['drainage_condition'] === 'buruk' || $eff['flood_risk'] === 'tinggi') && $eff['area_type'] !== 'indoor') {
            $adjustments[] = 'Drainase buruk/risiko genangan tinggi: wajib tambahkan saluran drainase perimeter (kemiringan 1–2%) dan lapisan agregat/geotekstil.';
        }

        // 6. Penanda validasi untuk wilayah tidak dikenal / unverified / tanah tidak diketahui
        $needsValidation = false;
        if (in_array($resStatus, ['unknown_region', 'unverified_profile'], true)) {
            $needsValidation = true;
            $notes[] = 'Wilayah di luar profil lingkungan terverifikasi — memerlukan verifikasi iklim/tanah aktual.';
        }
        if (!empty($eff['soil_user_unknown']) && $eff['area_type'] !== 'indoor' && $resStatus === 'unknown_region') {
            $needsValidation = true;
            $notes[] = 'Jenis tanah belum diketahui — verifikasi tekstur & pH diperlukan saat survei.';
        }

        if (!empty($blockers)) {
            $status = 'not_recommended';
        } elseif ($needsValidation) {
            $status = 'needs_validation';
        } elseif (!empty($adjustments)) {
            $status = 'compatible_with_adjustment';
        }

        return [
            'status'      => $status,
            'blockers'    => $blockers,
            'adjustments' => $adjustments,
            'notes'       => $notes,
        ];
    }

    public function evaluateComponent(array $component, array $input, array $envContext): array
    {
        $eff = $envContext['effective_environment'];
        $resStatus = $envContext['profile_resolution_status'];

        $blockers    = [];
        $adjustments = [];

        if ($component['orientation'] !== 'both' && $component['orientation'] !== $input['orientation']) {
            $blockers[] = "Orientasi komponen ({$component['orientation']}) tidak sesuai dengan {$input['orientation']}.";
        }
        if ($component['area_type'] !== 'any' && $component['area_type'] !== $eff['area_type']) {
            $blockers[] = "Area komponen ({$component['area_type']}) tidak sesuai dengan {$eff['area_type']}.";
        }

        $userLight = (int) $eff['light_level'];
        if ($userLight < (int) $component['light_min'] || $userLight > (int) $component['light_max']) {
            if (abs($userLight - (int) $component['light_min']) >= 2 || abs($userLight - (int) $component['light_max']) >= 2) {
                $blockers[] = "Intensitas cahaya lokasi ({$userLight}) jauh di luar rentang komponen ({$component['light_min']}-{$component['light_max']}).";
            } else {
                $adjustments[] = "Cahaya lokasi ({$userLight}) sedikit di luar rentang ideal komponen ({$component['light_min']}-{$component['light_max']}): sesuaikan penempatan tanaman.";
            }
        }

        if ($component['water_need'] === 'akuatik' && $eff['water_availability'] === 'terbatas') {
            $blockers[] = 'Komponen berbasis elemen air tidak direkomendasikan pada ketersediaan air terbatas.';
        }

        $soils = array_map('trim', explode(',', strtolower((string) $component['soil_compatibility'])));
        if (
            $eff['soil_type'] !== 'tidak_tahu'
            && !in_array('semua', $soils, true)
            && !in_array($eff['soil_type'], $soils, true)
        ) {
            $adjustments[] = "Tanah {$eff['soil_type']} memerlukan media tanam pengganti / raised bed untuk komponen {$component['name']}.";
        }

        if ($component['drainage_requirement'] === 'baik' && ($eff['drainage_condition'] === 'buruk' || $eff['flood_risk'] === 'tinggi')) {
            $adjustments[] = "Tambahkan drainase bawah/perimeter untuk komponen {$component['name']} karena kondisi drainase/genangan.";
        }

        if (!empty($blockers)) {
            $status = 'not_recommended';
        } elseif (in_array($resStatus, ['unknown_region', 'unverified_profile'], true)) {
            $status = 'needs_validation';
        } elseif (!empty($adjustments)) {
            $status = 'compatible_with_adjustment';
        } else {
            $status = 'compatible';
        }

        return [
            'status'      => $status,
            'blockers'    => $blockers,
            'adjustments' => $adjustments,
        ];
    }

    public function evaluatePlant(array $plant, array $input, array $envContext): array
    {
        $eff = $envContext['effective_environment'];
        $resStatus = $envContext['profile_resolution_status'];

        $blockers    = [];
        $adjustments = [];

        if ($plant['orientation'] !== 'both' && $plant['orientation'] !== $input['orientation']) {
            $blockers[] = "Tidak cocok untuk orientasi {$input['orientation']}.";
        }
        if ($plant['area_type'] !== 'any' && $plant['area_type'] !== $eff['area_type']) {
            // semi_outdoor dapat menerima beberapa tanaman indoor/outdoor bila cahaya pas, tapi indoor ketat
            if ($eff['area_type'] === 'indoor' || ($eff['area_type'] === 'outdoor' && $plant['area_type'] === 'indoor')) {
                $blockers[] = "Tanaman {$plant['local_name']} cocok untuk area {$plant['area_type']}, tidak sesuai untuk {$eff['area_type']}.";
            }
        }

        $userLight = (int) $eff['light_level'];
        if ($userLight < (int) $plant['light_min'] || $userLight > (int) $plant['light_max']) {
            $blockers[] = "Kebutuhan cahaya {$plant['local_name']} (level {$plant['light_min']}–{$plant['light_max']}) tidak cocok dengan cahaya lokasi (level {$userLight}).";
        }

        if ($plant['water_need'] === 'akuatik' && ($eff['water_availability'] === 'terbatas' || in_array('FN_HEMAT_AIR', $input['all_function_codes'], true))) {
            $blockers[] = "Tanaman akuatik {$plant['local_name']} tidak kompatibel dengan kondisi hemat air / air terbatas.";
        }

        if ($eff['flood_risk'] === 'tinggi' && $plant['flood_tolerance'] === 'rendah' && $eff['area_type'] !== 'indoor') {
            $adjustments[] = "{$plant['local_name']} sensitif genangan: tanam pada raised bed atau pot berdrainase cepat.";
        }

        $soils = array_map('trim', explode(',', strtolower((string) $plant['soil_types'])));
        if (
            $eff['soil_type'] !== 'tidak_tahu'
            && !in_array('semua', $soils, true)
            && !in_array($eff['soil_type'], $soils, true)
        ) {
            $adjustments[] = "{$plant['local_name']} membutuhkan media tanam terkontrol/pot karena tanah lokasi ({$eff['soil_type']}) kurang optimal.";
        }

        if (!empty($blockers)) {
            $status = 'not_recommended';
        } elseif (in_array($resStatus, ['unknown_region', 'unverified_profile'], true) || ($plant['validation_status'] ?? '') !== 'verified') {
            $status = 'needs_validation';
        } elseif (!empty($adjustments)) {
            $status = 'compatible_with_adjustment';
        } else {
            $status = 'compatible';
        }

        return [
            'status'      => $status,
            'blockers'    => $blockers,
            'adjustments' => $adjustments,
        ];
    }

    /**
     * Mengecek preferensi tanaman yang diminta pelanggan terhadap kondisi cahaya & lingkungan.
     * Menghasilkan peringatan + daftar substitusi kompatibel (Kasus 4).
     */
    public function auditUserPlantPreferences(array $allPlants, array $input, array $envContext): array
    {
        $warnings     = [];
        $compatible   = [];
        $incompatible = [];

        $prefCategories = $input['plant_categories_pref'] ?? [];
        $requestedNames = strtolower(trim((string) ($input['requested_plant_names'] ?? '')));
        $requestedTokens = $requestedNames !== ''
            ? array_values(array_filter(array_map('trim', preg_split('/[,;]+/', $requestedNames))))
            : [];

        foreach ($allPlants as $plant) {
            $eval = $this->evaluatePlant($plant, $input, $envContext);
            $plant['_compat'] = $eval;

            $matchesRequestedName = false;
            foreach ($requestedTokens as $tok) {
                if (
                    $tok !== ''
                    && (str_contains(strtolower((string) $plant['local_name']), $tok)
                        || str_contains(strtolower((string) $plant['scientific_name']), $tok))
                ) {
                    $matchesRequestedName = true;
                    break;
                }
            }
            $matchesCategory = !empty($prefCategories) && in_array($plant['plant_category'], $prefCategories, true);

            if ($eval['status'] !== 'not_recommended') {
                $compatible[] = $plant;
            } elseif ($matchesRequestedName || $matchesCategory) {
                $incompatible[] = $plant;
            }
        }

        if (!empty($incompatible)) {
            $names = array_slice(array_map(fn($p) => $p['local_name'], $incompatible), 0, 4);
            $altNames = array_slice(array_map(fn($p) => $p['local_name'], $compatible), 0, 4);
            $warnings[] = [
                'stage'     => 'environment',
                'severity'  => 'warning',
                'rule_code' => 'PLANT_ENV_MISMATCH',
                'title'     => 'Sebagian Preferensi Tanaman Tidak Kompatibel dengan Lingkungan',
                'detail'    => sprintf(
                    'Tanaman yang diminta/dipilih (%s) tidak cocok dengan kondisi cahaya level %d / area %s. Sistem mengusulkan alternatif yang lebih kompatibel: %s.',
                    implode(', ', $names),
                    (int) $envContext['effective_environment']['light_level'],
                    $envContext['effective_environment']['area_type'],
                    !empty($altNames) ? implode(', ', $altNames) : 'perlu kurasi manual admin saat survei'
                ),
            ];
        }

        return [
            'compatible_plants'   => $compatible,
            'incompatible_plants' => $incompatible,
            'warnings'            => $warnings,
        ];
    }
}
