<?php

namespace App\Services\Recommendation;

/**
 * Tahap 5: SAW Ranking transparan & reproducible dengan bobot tervalidasi dari spk_configurations.
 * C1 Cahaya (25%), C2 Perawatan (30%), C4 Luas (20%), C5 Fungsi (25%). C3 Anggaran = Hard Filter (0%).
 */
class SawRankingService
{
    public function calculateAreaScale(float $area): int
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

    /**
     * Meranking kandidat tema katalog yang lolos Tahap 4.
     */
    public function rankCatalogThemes(
        array $eligibleThemes,
        array $profilesByThemeId,
        array $input,
        array $spkConfig
    ): array {
        $userC1        = (int) $input['light_level'];
        $userC2        = (int) $input['maintenance_score'];
        $userAreaScale = $this->calculateAreaScale((float) $input['area_m2']);
        $userC5Legacy  = (string) ($input['legacy_c5_code'] ?? 'F1');
        $userPrimaryFn = (string) ($input['primary_function_code'] ?? 'FN_ESTETIKA');
        $userAllFns    = $input['all_function_codes'] ?? [$userPrimaryFn];

        $criteriaDefs = [
            ['id' => 1, 'code' => 'C1', 'name' => 'C1 - Intensitas Cahaya', 'type' => 'benefit', 'weight' => (float) ($spkConfig['c1_weight'] ?? 25)],
            ['id' => 2, 'code' => 'C2', 'name' => 'C2 - Intensitas Perawatan', 'type' => 'cost_match', 'weight' => (float) ($spkConfig['c2_weight'] ?? 30)],
            ['id' => 4, 'code' => 'C4', 'name' => 'C4 - Kapasitas Luas Pengerjaan', 'type' => 'benefit', 'weight' => (float) ($spkConfig['c4_weight'] ?? 20)],
            ['id' => 5, 'code' => 'C5', 'name' => 'C5 - Fungsi Utama Taman', 'type' => 'benefit', 'weight' => (float) ($spkConfig['c5_weight'] ?? 25)],
        ];
        $sumWeights = array_sum(array_column($criteriaDefs, 'weight')) ?: 100.0;

        $rawMatrix      = [];
        $maxPerCriteria = [1 => 0.0, 2 => 0.0, 4 => 0.0, 5 => 0.0];

        foreach ($eligibleThemes as $theme) {
            $tid     = (int) $theme['id'];
            $profile = $profilesByThemeId[$tid];
            $fnCodes = $theme['_fn_codes'] ?? [];

            $s1 = (float) max(1, 5 - abs($userC1 - (int) $profile['c1_score']));
            $s2 = (float) max(1, 5 - abs($userC2 - (int) $profile['c2_score']));
            $s4 = (float) max(1, 5 - abs($userAreaScale - (int) $profile['c4_reference']));

            // C5: cocok persis fungsi utama = 5, cocok fungsi sekunder = 3, lainnya = 1
            if ($profile['c5_function'] === $userC5Legacy || in_array($userPrimaryFn, $fnCodes, true)) {
                $s5 = 5.0;
            } elseif (!empty(array_intersect($userAllFns, $fnCodes))) {
                $s5 = 3.0;
            } else {
                $s5 = 1.0;
            }

            $rawMatrix[$tid] = [1 => $s1, 2 => $s2, 4 => $s4, 5 => $s5];
            foreach ([1, 2, 4, 5] as $cid) {
                if ($rawMatrix[$tid][$cid] > $maxPerCriteria[$cid]) {
                    $maxPerCriteria[$cid] = $rawMatrix[$tid][$cid];
                }
            }
        }

        $finalScores      = [];
        $normalizedMatrix = [];
        $weightedMatrix   = [];

        foreach ($rawMatrix as $tid => $scores) {
            $sum = 0.0;
            $normalizedMatrix[$tid] = [];
            $weightedMatrix[$tid]   = [];
            foreach ($criteriaDefs as $c) {
                $cid    = $c['id'];
                $maxVal = $maxPerCriteria[$cid];
                $norm   = $maxVal > 0 ? ($scores[$cid] / $maxVal) : 0.0;
                $ratio  = $c['weight'] / $sumWeights;
                $wScore = $norm * $ratio;

                $normalizedMatrix[$tid][$cid] = round($norm, 4);
                $weightedMatrix[$tid][$cid]   = round($wScore, 4);
                $sum += $wScore;
            }
            $finalScores[$tid] = round($sum, 4);
        }

        arsort($finalScores);

        $themesById = [];
        foreach ($eligibleThemes as $t) {
            $themesById[(int) $t['id']] = $t;
        }

        $eligibleMatrix = [];
        $rank = 1;
        foreach ($finalScores as $tid => $prefScore) {
            $theme = $themesById[$tid];
            $eligibleMatrix[] = [
                'rank'              => $rank++,
                'theme_id'          => $tid,
                'theme_code'        => $theme['theme_code'],
                'theme_name'        => $theme['theme_name'],
                'raw_scores'        => $rawMatrix[$tid],
                'normalized_scores' => $normalizedMatrix[$tid],
                'weighted_scores'   => $weightedMatrix[$tid],
                'preference_score'  => $prefScore,
                'match_percentage'  => round($prefScore * 100, 1),
            ];
        }

        return [
            'area_scale_c4'    => $userAreaScale,
            'final_scores'     => $finalScores,
            'criteria'         => array_map(fn($c) => [
                'id'           => $c['id'],
                'code'         => $c['code'],
                'name'         => $c['name'],
                'type'         => $c['type'],
                'weight'       => $c['weight'],
                'weight_ratio' => round($c['weight'] / $sumWeights, 4),
            ], $criteriaDefs),
            'max_per_criteria' => $maxPerCriteria,
            'eligible_matrix'  => $eligibleMatrix,
            'raw_matrix'       => $rawMatrix,
            'normalized_matrix' => $normalizedMatrix,
            'weighted_matrix'  => $weightedMatrix,
        ];
    }
}
