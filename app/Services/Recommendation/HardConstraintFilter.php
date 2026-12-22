<?php

namespace App\Services\Recommendation;

/**
 * Tahap 4: Hard Constraint Filtering untuk tema katalog resmi (T01-T07).
 * C3 Anggaran tetap sebagai hard eligibility filter (bobot SAW 0%).
 */
class HardConstraintFilter
{
    public function filterCatalogThemes(
        array $themes,
        array $profilesByThemeId,
        array $costsByThemeId,
        array $metaByThemeId,
        array $styleCodeById,
        array $fnCodeById,
        array $input,
        array $envContext,
        CompatibilityEvaluator $compatEvaluator
    ): array {
        $luas         = (float) $input['area_m2'];
        $budget       = $input['budget_max'];
        $orientation  = $input['orientation'];
        $primaryFn    = $input['primary_function_code'];
        $preferredSty = $input['preferred_style_code'];

        $eligible    = [];
        $filteredOut = [];
        $estimates   = [];
        $compatMap   = [];

        $cheapestMaxPerM2   = null;
        $cheapestThemeName  = null;
        $anyFunctionMatch   = false;
        $anyStyleMatch      = ($preferredSty === null);

        foreach ($themes as $theme) {
            $tid     = (int) $theme['id'];
            $profile = $profilesByThemeId[$tid] ?? null;
            $cost    = $costsByThemeId[$tid] ?? null;
            if (!$profile || !$cost) {
                continue;
            }

            $metaRows = $metaByThemeId[$tid] ?? [];
            $est = $this->calculateCostEstimate($cost, $luas);
            $estimates[$tid] = $est;

            // Cek orientasi bidang
            if ($theme['orientation'] !== $orientation) {
                $filteredOut[] = $this->filteredRow($theme, $est, 'Tidak Layak (Beda Orientasi Bidang)', "Tema {$theme['theme_code']} untuk bidang {$theme['orientation']}, sedangkan pilihan Anda {$orientation}.");
                continue;
            }

            // Cek kompatibilitas lingkungan
            $compat = $compatEvaluator->evaluateTheme($theme, $profile, $metaRows, $input, $envContext);
            $compatMap[$tid] = $compat;
            if ($compat['status'] === 'not_recommended') {
                $filteredOut[] = $this->filteredRow($theme, $est, 'Tidak Direkomendasikan (Kompatibilitas Lingkungan)', implode(' ', $compat['blockers']));
                continue;
            }

            // Catat biaya/m² termurah untuk saran pengerjaan bertahap (Kasus 2 & 9)
            if ($cheapestMaxPerM2 === null || $est['cost_per_m2']['max'] < $cheapestMaxPerM2) {
                $cheapestMaxPerM2  = $est['cost_per_m2']['max'];
                $cheapestThemeName = $theme['theme_name'];
            }

            // Cek kecocokan fungsi & gaya di katalog
            $themeFnCodes    = [];
            $themeStyleCodes = [];
            foreach ($metaRows as $m) {
                if (!empty($m['function_id']) && isset($fnCodeById[(int) $m['function_id']])) {
                    $themeFnCodes[] = $fnCodeById[(int) $m['function_id']];
                }
                if (!empty($m['style_id']) && isset($styleCodeById[(int) $m['style_id']])) {
                    $themeStyleCodes[] = $styleCodeById[(int) $m['style_id']];
                }
            }
            if (in_array($primaryFn, $themeFnCodes, true)) {
                $anyFunctionMatch = true;
            }
            if ($preferredSty !== null && in_array($preferredSty, $themeStyleCodes, true)) {
                $anyStyleMatch = true;
            }

            // Cek Hard Filter Anggaran (C3)
            if ($budget !== null && $budget > 0 && $est['estimated_rab_max'] > $budget) {
                $filteredOut[] = $this->filteredRow(
                    $theme,
                    $est,
                    'Tidak Layak (Melebihi Anggaran)',
                    sprintf(
                        'Estimasi RAB maksimal (Rp %s) melebihi anggaran Anda (Rp %s).',
                        number_format($est['estimated_rab_max'], 0, ',', '.'),
                        number_format($budget, 0, ',', '.')
                    )
                );
                continue;
            }

            $theme['_fn_codes']    = $themeFnCodes;
            $theme['_style_codes'] = $themeStyleCodes;
            $eligible[] = $theme;
        }

        // Jika pengguna memilih gaya/fungsi khusus di luar 7 tema katalog (mis. Zen Garden, Area Bermain, Hemat Air, atau Multifungsi),
        // tandai agar Adaptive Composition dapat berjalan alih-alih memaksa tema katalog yang kurang relevan.
        $catalogMatchesDemand = true;
        $catalogMismatchReason = null;

        if (!$anyFunctionMatch) {
            $catalogMatchesDemand  = false;
            $catalogMismatchReason = "Fungsi utama yang dipilih ({$primaryFn}) belum terakomodasi secara langsung oleh 7 tema katalog resmi.";
        } elseif ($preferredSty !== null && !$anyStyleMatch) {
            $catalogMatchesDemand  = false;
            $catalogMismatchReason = "Gaya desain yang dipilih ({$preferredSty}) belum tersedia sebagai tema katalog resmi.";
        } elseif ($primaryFn === 'FN_MULTIFUNGSI' || count($input['all_function_codes']) >= 2) {
            // Cek apakah ada 1 tema yang mencakup minimal 2 fungsi diminta
            $coveredMulti = false;
            foreach ($eligible as $e) {
                $overlap = array_intersect($input['all_function_codes'], $e['_fn_codes'] ?? []);
                if (count($overlap) >= 2) {
                    $coveredMulti = true;
                    break;
                }
            }
            if (!$coveredMulti) {
                $catalogMatchesDemand  = false;
                $catalogMismatchReason = 'Kombinasi multifungsi yang Anda minta lebih tepat dibentuk melalui komposisi zona adaptif daripada 1 tema katalog tunggal.';
            }
        }

        // Hitung saran alternatif bila anggaran di bawah minimum seluruh kandidat
        $budgetGuidance = null;
        if (empty($eligible) && $budget !== null && $cheapestMaxPerM2 !== null && $cheapestMaxPerM2 > 0) {
            $minBudgetNeeded = round($cheapestMaxPerM2 * $luas);
            $feasibleArea    = floor($budget / $cheapestMaxPerM2);
            $budgetGuidance  = [
                'min_required_budget_for_area' => $minBudgetNeeded,
                'cheapest_theme_reference'     => $cheapestThemeName,
                'cheapest_max_per_m2'          => $cheapestMaxPerM2,
                'feasible_phased_area_m2'      => $feasibleArea >= 2 ? $feasibleArea : null,
                'suggestion'                   => $feasibleArea >= 2
                    ? sprintf(
                        'Dengan anggaran Rp %s, Anda dapat mempertimbangkan pengerjaan bertahap seluas ~%d m² terlebih dahulu (dari total %.1f m²), atau menaikkan anggaran minimal ke Rp %s.',
                        number_format($budget, 0, ',', '.'),
                        (int) $feasibleArea,
                        $luas,
                        number_format($minBudgetNeeded, 0, ',', '.')
                    )
                    : sprintf(
                        'Anggaran Rp %s masih di bawah biaya minimum seluruh kandidat katalog untuk %.1f m² (estimasi minimal Rp %s). Silakan ajukan konsultasi khusus untuk opsi bertahap atau paket tanaman pot.',
                        number_format($budget, 0, ',', '.'),
                        $luas,
                        number_format($minBudgetNeeded, 0, ',', '.')
                    ),
            ];
        }

        return [
            'eligible'                => $eligible,
            'filtered_out'            => $filteredOut,
            'estimates'               => $estimates,
            'compatibility_map'       => $compatMap,
            'catalog_matches_demand'  => $catalogMatchesDemand,
            'catalog_mismatch_reason' => $catalogMismatchReason,
            'budget_guidance'         => $budgetGuidance,
        ];
    }

    public function calculateCostEstimate(array $cost, float $luas): array
    {
        $minPerM2 = (float) $cost['total_cost_min'];
        $maxPerM2 = (float) $cost['total_cost_max'];

        return [
            'estimated_rab_min' => round($minPerM2 * $luas),
            'estimated_rab_max' => round($maxPerM2 * $luas),
            'cost_per_m2'       => ['min' => $minPerM2, 'max' => $maxPerM2],
            'cost_breakdown'    => [
                ['komponen' => 'Media Tanam & Tanah', 'min' => round((float) $cost['soil_cost_min'] * $luas), 'max' => round((float) $cost['soil_cost_max'] * $luas)],
                ['komponen' => 'Bibit & Tanaman', 'min' => round((float) $cost['plant_cost_min'] * $luas), 'max' => round((float) $cost['plant_cost_max'] * $luas)],
                ['komponen' => 'Hardscape & Drainase', 'min' => round((float) $cost['hardscape_cost_min'] * $luas), 'max' => round((float) $cost['hardscape_cost_max'] * $luas)],
                ['komponen' => 'Jasa Pengerjaan', 'min' => round((float) $cost['labor_cost_min'] * $luas), 'max' => round((float) $cost['labor_cost_max'] * $luas)],
            ],
            'price_source'     => $cost['price_source'] ?? null,
            'price_updated_at' => $cost['price_updated_at'] ?? null,
        ];
    }

    private function filteredRow(array $theme, array $est, string $status, string $reason): array
    {
        return [
            'theme_id'          => (int) $theme['id'],
            'theme_code'        => $theme['theme_code'],
            'theme_name'        => $theme['theme_name'],
            'orientation'       => $theme['orientation'],
            'estimated_rab_min' => $est['estimated_rab_min'],
            'estimated_rab_max' => $est['estimated_rab_max'],
            'status'            => $status,
            'alasan_filter'     => $reason,
            // Non-breaking Flutter aliases
            'kode'              => $theme['theme_code'],
            'tema'              => $theme['theme_name'],
            'estimasi_rab'      => $est['estimated_rab_max'],
        ];
    }
}
