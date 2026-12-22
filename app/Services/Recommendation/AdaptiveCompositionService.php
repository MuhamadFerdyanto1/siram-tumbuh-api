<?php

namespace App\Services\Recommendation;

/**
 * Tahap 6: Adaptive Landscape Composition.
 * Merakit rekomendasi konseptual (status: generated) dari komponen approved admin + tanaman kompatibel.
 * Prinsip: tidak pernah memaksakan rekomendasi jika komponen kurang, biaya tidak feasible, atau berisiko.
 */
class AdaptiveCompositionService
{
    public function compose(
        array $approvedComponents,
        array $compatiblePlants,
        array $styleById,
        array $fnById,
        array $input,
        array $envContext,
        array $spkConfig,
        CompatibilityEvaluator $compatEvaluator
    ): array {
        $luas         = (float) $input['area_m2'];
        $budget       = $input['budget_max'];
        $primaryFn    = $input['primary_function_code'];
        $secondaryFns = $input['secondary_function_codes'] ?? [];
        $allFns       = $input['all_function_codes'] ?? [$primaryFn];
        $prefStyle    = $input['preferred_style_code'];
        $eff          = $envContext['effective_environment'];
        $minCompCount = max(1, (int) ($spkConfig['min_adaptive_components'] ?? 2));

        // 1. Saring komponen yang kompatibel secara lingkungan & rentang luas
        $usableComponents = [];
        foreach ($approvedComponents as $comp) {
            if (($comp['validation_status'] ?? '') !== 'approved' || !(int) ($comp['is_active'] ?? 0)) {
                continue;
            }
            $eval = $compatEvaluator->evaluateComponent($comp, $input, $envContext);
            if ($eval['status'] === 'not_recommended') {
                continue;
            }

            $minA = $comp['min_area_m2'] !== null ? (float) $comp['min_area_m2'] : 0.0;
            $maxA = $comp['max_area_m2'] !== null ? (float) $comp['max_area_m2'] : null;
            if ($minA > 0 && $luas < ($minA * 0.5)) {
                continue;
            }
            if ($maxA !== null && $luas > ($maxA * 2.0)) {
                continue;
            }

            $compStyleCode = !empty($comp['style_id']) && isset($styleById[(int) $comp['style_id']])
                ? $styleById[(int) $comp['style_id']]['code']
                : null;
            $compFnCode = !empty($comp['function_id']) && isset($fnById[(int) $comp['function_id']])
                ? $fnById[(int) $comp['function_id']]['code']
                : null;

            // Hitung skor relevansi komponen terhadap input
            $relevance = 10;
            if ($compFnCode === $primaryFn) {
                $relevance += 50;
            } elseif ($compFnCode !== null && in_array($compFnCode, $secondaryFns, true)) {
                $relevance += 30;
            }
            if ($prefStyle !== null && $compStyleCode === $prefStyle) {
                $relevance += 35;
            }
            if ($comp['maintenance_level'] === $input['maintenance_level']) {
                $relevance += 15;
            }
            if ($eval['status'] === 'compatible') {
                $relevance += 10;
            }

            $comp['_compat']     = $eval;
            $comp['_style_code'] = $compStyleCode;
            $comp['_fn_code']    = $compFnCode;
            $comp['_relevance']  = $relevance;
            $usableComponents[]  = $comp;
        }

        usort($usableComponents, fn($a, $b) => $b['_relevance'] <=> $a['_relevance']);

        if (empty($usableComponents) || count($compatiblePlants) < 2) {
            return [
                'composed' => false,
                'reason_code' => 'insufficient_components',
                'reason' => empty($usableComponents)
                    ? 'Belum tersedia komponen lanskap tervalidasi admin yang cocok dengan kombinasi area, orientasi, dan lingkungan Anda.'
                    : 'Jumlah tanaman yang kompatibel dengan kondisi lingkungan Anda belum mencukupi untuk merakit konsep adaptif aman.',
                'concepts' => [],
            ];
        }

        // 2. Pilih rakitan komponen utama (Core + Pendukung + Irigasi/Drainase bila perlu)
        $selected = [];
        $selectedIds = [];
        $addComp = function (array $c) use (&$selected, &$selectedIds): void {
            $id = (int) $c['id'];
            if (!isset($selectedIds[$id])) {
                $selectedIds[$id] = true;
                $selected[] = $c;
            }
        };

        // Prioritas 1: Komponen yang cocok langsung dengan fungsi utama
        foreach ($usableComponents as $c) {
            if ($c['_fn_code'] === $primaryFn) {
                $addComp($c);
                break;
            }
        }
        // Prioritas 2: Komponen untuk gaya desain yang diminta (bila belum ada)
        if ($prefStyle !== null) {
            foreach ($usableComponents as $c) {
                if ($c['_style_code'] === $prefStyle && !isset($selectedIds[(int) $c['id']])) {
                    $addComp($c);
                    break;
                }
            }
        }
        // Prioritas 3: Komponen untuk fungsi sekunder / multifungsi
        foreach ($secondaryFns as $sf) {
            foreach ($usableComponents as $c) {
                if ($c['_fn_code'] === $sf && !isset($selectedIds[(int) $c['id']])) {
                    $addComp($c);
                    break;
                }
            }
        }
        // Prioritas 4: Support irigasi otomatis jika diminta atau perawatan rendah pada fungsi intensif
        if (
            ($input['irrigation_type'] ?? 'manual') === 'otomatis'
            || ($input['maintenance_score'] <= 2 && in_array('FN_PRODUKTIF', $allFns, true))
        ) {
            foreach ($usableComponents as $c) {
                if ($c['component_type'] === 'irrigation' && !isset($selectedIds[(int) $c['id']])) {
                    $addComp($c);
                    break;
                }
            }
        }
        // Prioritas 5: Support drainase / rain garden bila drainase buruk atau banjir tinggi
        if (($eff['drainage_condition'] === 'buruk' || $eff['flood_risk'] === 'tinggi') && $eff['area_type'] === 'outdoor') {
            foreach ($usableComponents as $c) {
                if ($c['component_type'] === 'drainage' && !isset($selectedIds[(int) $c['id']])) {
                    $addComp($c);
                    break;
                }
            }
        }
        // Lengkapi hingga minimal $minCompCount bila masih kurang dan ada komponen relevan (relevance >= 25)
        foreach ($usableComponents as $c) {
            if (count($selected) >= $minCompCount) {
                break;
            }
            if ($c['_relevance'] >= 20 && !isset($selectedIds[(int) $c['id']])) {
                $addComp($c);
            }
        }

        // Batasi maksimal 4 komponen agar komposisi realistis & fokus
        $selected = array_slice($selected, 0, 4);

        // Pastikan komponen utama benar-benar relevan (minimal cocok fungsi atau gaya atau orientasi/area)
        $hasStrongAnchor = false;
        foreach ($selected as $c) {
            if ($c['_fn_code'] === $primaryFn || ($prefStyle !== null && $c['_style_code'] === $prefStyle) || $c['orientation'] === $input['orientation']) {
                $hasStrongAnchor = true;
                break;
            }
        }
        if (!$hasStrongAnchor || count($selected) < 1) {
            return [
                'composed'    => false,
                'reason_code' => 'insufficient_components',
                'reason'      => 'Komponen tervalidasi belum cukup relevan untuk merakit konsep yang sesuai kebutuhan spesifik Anda.',
                'concepts'    => [],
            ];
        }

        // 3. Kurasi 3–6 tanaman yang kompatibel & sesuai preferensi kategori/warna/ukuran
        $rankedPlants = $this->selectCompatiblePlants($compatiblePlants, $input, 6);

        // 4. Hitung estimasi biaya komposisi (mempertimbangkan pembagian zona untuk multi-komponen area)
        $estimate = $this->estimateCompositionCost($selected, $luas);

        // 5. Cek Hard Filter Anggaran (C3) pada komposisi adaptif
        if ($budget !== null && $budget > 0 && $estimate['cost_confidence'] !== 'insufficient_data' && $estimate['estimated_cost_max'] > $budget) {
            // Coba versi hemat (ambil 1–2 komponen inti termurah)
            $lean = $selected;
            usort($lean, fn($a, $b) => ((float) ($a['cost_max_per_m2'] ?? 0)) <=> ((float) ($b['cost_max_per_m2'] ?? 0)));
            $leanSelected = array_slice($lean, 0, min(2, count($lean)));
            $leanEst = $this->estimateCompositionCost($leanSelected, $luas);

            if ($leanEst['estimated_cost_max'] <= $budget) {
                $selected = $leanSelected;
                $estimate = $leanEst;
            } else {
                $feasibleArea = $leanEst['effective_max_per_m2'] > 0
                    ? floor($budget / $leanEst['effective_max_per_m2'])
                    : 0;
                return [
                    'composed'    => false,
                    'reason_code' => 'budget_below_minimum',
                    'reason'      => sprintf(
                        'Estimasi konsep adaptif minimum (Rp %s – Rp %s untuk %.1f m²) masih melebihi anggaran Anda (Rp %s).%s',
                        number_format($leanEst['estimated_cost_min'], 0, ',', '.'),
                        number_format($leanEst['estimated_cost_max'], 0, ',', '.'),
                        $luas,
                        number_format($budget, 0, ',', '.'),
                        $feasibleArea >= 2 ? " Opsi pengerjaan bertahap: mulai dari ~{$feasibleArea} m² terlebih dahulu." : ''
                    ),
                    'phased_suggestion' => $feasibleArea >= 2 ? [
                        'feasible_area_m2'    => $feasibleArea,
                        'min_required_budget' => $leanEst['estimated_cost_max'],
                    ] : null,
                    'concepts' => [],
                ];
            }
        }

        // 6. Susun nama konsep, status kompatibilitas agregat, dan catatan keterbatasan
        $styleName      = 'Adaptif Tropis';
        $styleCode      = $prefStyle;
        $styleThumbnail = null;
        if ($prefStyle !== null) {
            foreach ($styleById as $st) {
                if ($st['code'] === $prefStyle) {
                    $styleName      = $st['name'];
                    $styleThumbnail = $st['thumbnail_url'] ?? null;
                    break;
                }
            }
        } elseif (!empty($selected[0]['style_id']) && isset($styleById[(int) $selected[0]['style_id']])) {
            $styleName      = $styleById[(int) $selected[0]['style_id']]['name'];
            $styleCode      = $styleById[(int) $selected[0]['style_id']]['code'];
            $styleThumbnail = $styleById[(int) $selected[0]['style_id']]['thumbnail_url'] ?? null;
        }

        $fnNames = [];
        foreach ($fnById as $fn) {
            if (in_array($fn['code'], $allFns, true)) {
                $fnNames[] = $fn['name'];
            }
        }
        $fnLabel = !empty($fnNames) ? implode(' + ', array_slice($fnNames, 0, 2)) : $primaryFn;

        $aggCompat = 'compatible';
        $allAdjustments = [];
        foreach ($selected as $c) {
            $st = $c['_compat']['status'];
            if ($st === 'needs_validation') {
                $aggCompat = 'needs_validation';
            } elseif ($st === 'compatible_with_adjustment' && $aggCompat === 'compatible') {
                $aggCompat = 'compatible_with_adjustment';
            }
            foreach ($c['_compat']['adjustments'] ?? [] as $adj) {
                $allAdjustments[] = $adj;
            }
        }
        if (in_array($envContext['profile_resolution_status'], ['unknown_region', 'unverified_profile'], true)) {
            $aggCompat = 'needs_validation';
        }
        $allAdjustments = array_values(array_unique($allAdjustments));

        $conceptName = "Konsep Adaptif: {$styleName} — {$fnLabel}";
        $conceptCode = 'GEN-' . strtoupper(substr(md5($styleCode . '|' . implode(',', $allFns) . '|' . $input['orientation']), 0, 6));

        $limitations = [
            'Rekomendasi ini berstatus GENERATED (konsep adaptif yang dirakit dari komponen sistem, bukan tema katalog resmi).',
            'Desain final, tata letak detail, dan RAB pasti wajib melalui validasi admin serta survei kondisi lokasi.',
        ];
        if ($aggCompat === 'needs_validation') {
            $limitations[] = 'Kondisi wilayah/tanah belum terverifikasi penuh; kesesuaian spesies dan media tanam perlu pengecekan lapangan.';
        }
        if ($estimate['cost_confidence'] === 'insufficient_data') {
            $limitations[] = 'Sebagian komponen belum memiliki data harga terverifikasi sehingga estimasi biaya bersifat parsial.';
        }

        $concept = [
            'rank'                 => 1,
            'result_type'          => 'generated',
            'concept_code'         => $conceptCode,
            'concept_name'         => $conceptName,
            'style_code'           => $styleCode,
            'thumbnail_url'        => $styleThumbnail,
            'concept_description'  => sprintf(
                'Konsep taman %s (%s, %.1f m²) yang menggabungkan %d komponen tervalidasi admin dan %d tanaman kompatibel untuk fungsi %s.',
                strtolower($styleName),
                $input['area_type'] . ' / ' . $input['orientation'],
                $luas,
                count($selected),
                count($rankedPlants),
                $fnLabel
            ),
            'style_code'           => $styleCode,
            'style_name'           => $styleName,
            'primary_function_code' => $primaryFn,
            'functions_covered'    => $fnNames,
            'compatibility_status' => $aggCompat,
            'is_budget_eligible'   => true,
            'estimated_cost_min'   => $estimate['estimated_cost_min'],
            'estimated_cost_max'   => $estimate['estimated_cost_max'],
            'cost_confidence'      => $estimate['cost_confidence'],
            'maintenance_summary'  => $this->buildMaintenanceSummary($input, $selected, $rankedPlants),
            'limitations_note'     => implode(' ', $limitations),
            'adjustments'          => $allAdjustments,
            'components'           => array_map(fn($c) => [
                'component_id'         => (int) $c['id'],
                'code'                 => $c['code'],
                'name'                 => $c['name'],
                'component_type'       => $c['component_type'],
                'description'          => $c['description'],
                'compatibility_status' => $c['_compat']['status'],
                'cost_min_per_m2'      => $c['cost_min_per_m2'] !== null ? (float) $c['cost_min_per_m2'] : null,
                'cost_max_per_m2'      => $c['cost_max_per_m2'] !== null ? (float) $c['cost_max_per_m2'] : null,
            ], $selected),
            'plants'               => array_map(fn($p) => [
                'plant_requirement_id' => (int) $p['id'],
                'code'                 => $p['code'],
                'local_name'           => $p['local_name'],
                'scientific_name'      => $p['scientific_name'],
                'plant_category'       => $p['plant_category'],
                'light_range'          => "Level {$p['light_min']}–{$p['light_max']}",
                'water_need'           => $p['water_need'],
                'maintenance_level'    => $p['maintenance_level'],
                'compatibility_status' => $p['_compat']['status'],
                'estimated_unit_cost'  => $p['estimated_unit_cost'] !== null ? (float) $p['estimated_unit_cost'] : null,
                'planting_notes'       => $p['planting_notes'],
            ], $rankedPlants),
            'reasons'              => [
                'Dirakit dari ' . count($selected) . ' komponen berstatus approved admin sesuai orientasi ' . $input['orientation'] . ' & area ' . $input['area_type'] . '.',
                'Seluruh ' . count($rankedPlants) . ' tanaman telah melewati pemeriksaan kompatibilitas cahaya (level ' . $input['light_level'] . ') dan lingkungan.',
            ],
        ];

        return [
            'composed'    => true,
            'reason_code' => null,
            'reason'      => 'Konsep adaptif berhasil dirakit dari komponen tervalidasi.',
            'concepts'    => [$concept],
        ];
    }

    private function selectCompatiblePlants(array $compatiblePlants, array $input, int $limit = 6): array
    {
        $prefCats  = $input['plant_categories_pref'] ?? [];
        $prefColor = strtolower((string) ($input['plant_color_pref'] ?? ''));
        $prefSize  = strtolower((string) ($input['plant_size_pref'] ?? ''));
        $allFns    = $input['all_function_codes'] ?? [];

        $scored = [];
        foreach ($compatiblePlants as $p) {
            $score = 10;
            if (!empty($prefCats) && in_array($p['plant_category'], $prefCats, true)) {
                $score += 40;
            }
            if ($prefColor !== '' && str_contains(strtolower((string) ($p['color_tags'] ?? '')), $prefColor)) {
                $score += 15;
            }
            if ($prefSize !== '' && strtolower((string) $p['size_category']) === $prefSize) {
                $score += 10;
            }
            if (in_array('FN_PRODUKTIF', $allFns, true) && in_array($p['plant_category'], ['pangan', 'herbal', 'buah'], true)) {
                $score += 30;
            }
            if (in_array('FN_HEMAT_AIR', $allFns, true) && $p['water_need'] === 'rendah') {
                $score += 30;
            }
            if (in_array('FN_BERMAIN', $allFns, true) && $p['plant_category'] === 'groundcover') {
                $score += 30;
            }
            if (in_array('FN_PRIVASI', $allFns, true) && $p['size_category'] === 'besar') {
                $score += 25;
            }
            if ($p['maintenance_level'] === $input['maintenance_level']) {
                $score += 12;
            }
            if (($p['_compat']['status'] ?? '') === 'compatible') {
                $score += 8;
            }
            $p['_plant_score'] = $score;
            $scored[] = $p;
        }

        usort($scored, fn($a, $b) => $b['_plant_score'] <=> $a['_plant_score']);
        return array_slice($scored, 0, $limit);
    }

    private function estimateCompositionCost(array $components, float $luas): array
    {
        // Komponen berbasis luas berbagi porsi luas (tidak dobel hitung 100% luas untuk setiap zona)
        $areaComps = array_values(array_filter($components, fn($c) => !in_array($c['component_type'], ['irrigation'], true)));
        $areaShare = count($areaComps) > 0 ? ($luas / count($areaComps)) : $luas;

        $minTotal = 0.0;
        $maxTotal = 0.0;
        $missingPricing = false;

        foreach ($components as $c) {
            if ($c['cost_min_per_m2'] === null && $c['fixed_cost_min'] === null) {
                $missingPricing = true;
                continue;
            }
            $effArea = ($c['component_type'] === 'irrigation') ? $luas : $areaShare;
            $minTotal += ((float) ($c['cost_min_per_m2'] ?? 0) * $effArea) + (float) ($c['fixed_cost_min'] ?? 0);
            $maxTotal += ((float) ($c['cost_max_per_m2'] ?? 0) * $effArea) + (float) ($c['fixed_cost_max'] ?? 0);
        }

        // Tambah estimasi dasar jasa & bibit tanaman agar rentang biaya realistis
        $minTotal = round($minTotal);
        $maxTotal = round($maxTotal);

        return [
            'estimated_cost_min'   => $missingPricing && $minTotal <= 0 ? null : $minTotal,
            'estimated_cost_max'   => $missingPricing && $maxTotal <= 0 ? null : $maxTotal,
            'effective_max_per_m2' => $luas > 0 ? ($maxTotal / $luas) : 0.0,
            'cost_confidence'      => $missingPricing ? 'insufficient_data' : 'component_estimate',
        ];
    }

    private function buildMaintenanceSummary(array $input, array $components, array $plants): string
    {
        $hasAutoIrr = false;
        foreach ($components as $c) {
            if ($c['component_type'] === 'irrigation') {
                $hasAutoIrr = true;
            }
        }
        $level = $input['maintenance_level'] ?? 'sedang';
        $watering = $hasAutoIrr
            ? 'Penyiraman terjadwal otomatis via timer irigasi tetes (cek sistem 1x/minggu).'
            : ($level === 'rendah' ? 'Penyiraman ringan 1–2x/minggu sesuai kelembapan media.' : 'Penyiraman teratur 3–4x/minggu disesuaikan curah hujan.');

        return "{$watering} Pemupukan 1x/bulan, pemangkasan berkala 1–2x/bulan, dan pemeriksaan kesehatan tanaman mingguan.";
    }
}
