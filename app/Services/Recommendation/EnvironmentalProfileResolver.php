<?php

namespace App\Services\Recommendation;

use CodeIgniter\Database\BaseConnection;

/**
 * Resolusi Environmental Profile berdasarkan lokasi pelanggan.
 * ATURAN KETAT: Jangan pernah mengasumsikan profil Pontianak berlaku untuk wilayah lain!
 */
class EnvironmentalProfileResolver
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    public function resolve(array $input): array
    {
        $country  = trim((string) ($input['country'] ?? 'Indonesia'));
        $province = trim((string) ($input['province'] ?? ''));
        $city     = trim((string) ($input['city_regency'] ?? ''));
        $district = trim((string) ($input['district'] ?? ''));

        $explanations = [];
        $matchedProfile = null;
        $matchedRegion  = null;

        if ($city !== '') {
            $builder = $this->db->table('environmental_profile_regions r')
                ->select('r.country, r.province, r.city_regency, r.district, r.match_priority, p.*')
                ->join('environmental_profiles p', 'p.id = r.environmental_profile_id', 'inner')
                ->where('r.is_active', 1)
                ->where('p.deleted_at', null)
                ->where('p.validation_status !=', 'deprecated')
                ->where('LOWER(r.country)', strtolower($country))
                ->where('LOWER(r.city_regency)', strtolower($city));

            if ($province !== '') {
                $builder->where('LOWER(r.province)', strtolower($province));
            }

            $rows = $builder->orderBy('r.match_priority', 'DESC')->get()->getResultArray();

            // Prioritaskan kecocokan district jika diisi
            if (!empty($rows)) {
                foreach ($rows as $row) {
                    if ($district !== '' && !empty($row['district']) && strtolower((string) $row['district']) === strtolower($district)) {
                        $matchedProfile = $row;
                        break;
                    }
                }
                if (!$matchedProfile) {
                    foreach ($rows as $row) {
                        if (empty($row['district'])) {
                            $matchedProfile = $row;
                            break;
                        }
                    }
                }
                if (!$matchedProfile) {
                    $matchedProfile = $rows[0];
                }
                $matchedRegion = [
                    'country'      => $matchedProfile['country'],
                    'province'     => $matchedProfile['province'],
                    'city_regency' => $matchedProfile['city_regency'],
                    'district'     => $matchedProfile['district'],
                ];
            }
        }

        // Tentukan status resolusi
        $profileStatus = 'unknown_region';
        $hasUserEnvOverride = false;
        if ($matchedProfile) {
            $profileStatus = ($matchedProfile['validation_status'] === 'verified')
                ? 'verified_profile'
                : 'unverified_profile';
        }

        // Gabungkan profil wilayah (jika ada) + override eksplisit dari input pelanggan
        $effectiveSoil = $input['soil_type'] ?? 'tidak_tahu';
        if ($effectiveSoil === 'tidak_tahu' && $matchedProfile && !empty($matchedProfile['dominant_soil_type'])) {
            $effectiveSoil = $matchedProfile['dominant_soil_type'];
        } elseif ($effectiveSoil !== 'tidak_tahu' && $matchedProfile && $effectiveSoil !== ($matchedProfile['dominant_soil_type'] ?? '')) {
            $hasUserEnvOverride = true;
        }

        $effectiveDrainage = $input['drainage_condition'] ?? 'tidak_tahu';
        if ($effectiveDrainage === 'tidak_tahu' && $matchedProfile && !empty($matchedProfile['typical_drainage']) && $matchedProfile['typical_drainage'] !== 'bervariasi') {
            $effectiveDrainage = $matchedProfile['typical_drainage'];
        }

        $effectiveWater = $input['water_availability'] ?? 'tidak_tahu';
        if ($effectiveWater === 'tidak_tahu' && $matchedProfile && !empty($matchedProfile['water_availability']) && $matchedProfile['water_availability'] !== 'bervariasi') {
            $effectiveWater = $matchedProfile['water_availability'];
        }

        $effectiveFlood = $input['flood_risk'] ?? 'tidak_tahu';
        if ($effectiveFlood === 'tidak_tahu' && $matchedProfile && !empty($matchedProfile['flood_risk']) && $matchedProfile['flood_risk'] !== 'bervariasi') {
            $effectiveFlood = $matchedProfile['flood_risk'];
        }

        // Untuk area indoor, media tanam selalu pot/planter bukan tanah alami setempat
        if (($input['area_type'] ?? 'outdoor') === 'indoor') {
            $effectiveSoil     = 'pot_media';
            $effectiveDrainage = ($effectiveDrainage === 'tidak_tahu') ? 'baik' : $effectiveDrainage;
            $effectiveFlood    = 'rendah';
        }

        if ($hasUserEnvOverride && $profileStatus === 'verified_profile') {
            $profileStatus = 'user_override';
        }

        // Cek kecukupan data lingkungan bila wilayah tidak dikenal
        $unknownFieldCount = 0;
        foreach ([$effectiveSoil, $effectiveDrainage, $effectiveWater] as $v) {
            if ($v === 'tidak_tahu') {
                $unknownFieldCount++;
            }
        }

        $needsMoreEnvData = ($profileStatus === 'unknown_region' && ($input['area_type'] ?? 'outdoor') !== 'indoor' && $unknownFieldCount >= 2);
        $highUncertainty  = ($profileStatus === 'unknown_region' && ($input['area_type'] ?? 'outdoor') === 'outdoor' && $unknownFieldCount === 3);

        $locationLabel = trim(implode(', ', array_filter([$district, $city, $province, $country]))) ?: 'Wilayah tidak disebutkan';

        if ($profileStatus === 'verified_profile' || $profileStatus === 'user_override') {
            $explanations[] = [
                'stage'     => 'environment',
                'severity'  => 'info',
                'rule_code' => 'ENV_PROFILE_VERIFIED',
                'title'     => 'Profil Lingkungan Terverifikasi: ' . ($matchedProfile['profile_name'] ?? $locationLabel),
                'detail'    => sprintf(
                    'Menggunakan profil lingkungan terverifikasi (%s). Sumber: %s.%s',
                    $matchedProfile['climate_zone'] ?? '-',
                    $matchedProfile['data_source'] ?? 'Admin Siram Tumbuh',
                    $hasUserEnvOverride ? ' Kondisi tanah/lahan spesifik dari input Anda diterapkan sebagai override.' : ''
                ),
            ];
        } elseif ($profileStatus === 'unverified_profile') {
            $explanations[] = [
                'stage'     => 'environment',
                'severity'  => 'warning',
                'rule_code' => 'ENV_PROFILE_NEEDS_REVIEW',
                'title'     => 'Profil Wilayah Belum Terverifikasi Penuh',
                'detail'    => sprintf(
                    'Wilayah %s memiliki profil awal (%s) yang masih berstatus needs_review. Rekomendasi bersifat sementara dan membutuhkan verifikasi survei.',
                    $locationLabel,
                    $matchedProfile['profile_name'] ?? '-'
                ),
            ];
        } else {
            $explanations[] = [
                'stage'     => 'environment',
                'severity'  => 'warning',
                'rule_code' => 'ENV_UNKNOWN_REGION_WARN',
                'title'     => 'Wilayah Belum Memiliki Profil Lingkungan: ' . $locationLabel,
                'detail'    => 'Sistem tidak menggunakan asumsi iklim/tanah Pontianak untuk wilayah ini. ' . (
                    $needsMoreEnvData
                        ? 'Data tanah, drainase, dan ketersediaan air masih minim; mohon lengkapi kondisi lingkungan lahan atau lanjutkan ke konsultasi untuk verifikasi.'
                        : 'Rekomendasi sementara disusun berdasarkan kondisi lingkungan yang Anda masukkan dan ditandai membutuhkan validasi.'
                ),
            ];
        }

        return [
            'profile_resolution_status' => $profileStatus,
            'environmental_profile_id'  => $matchedProfile ? (int) $matchedProfile['id'] : null,
            'profile'                   => $matchedProfile ? [
                'id'                    => (int) $matchedProfile['id'],
                'profile_code'          => $matchedProfile['profile_code'],
                'profile_name'          => $matchedProfile['profile_name'],
                'climate_zone'          => $matchedProfile['climate_zone'],
                'dominant_soil_type'    => $matchedProfile['dominant_soil_type'],
                'typical_drainage'      => $matchedProfile['typical_drainage'],
                'water_availability'    => $matchedProfile['water_availability'],
                'flood_risk'            => $matchedProfile['flood_risk'],
                'soil_ph_note'          => $matchedProfile['soil_ph_note'],
                'adaptation_guidelines' => $matchedProfile['adaptation_guidelines'],
                'data_source'           => $matchedProfile['data_source'],
                'validation_status'     => $matchedProfile['validation_status'],
                'uncertainty_notes'     => $matchedProfile['uncertainty_notes'],
            ] : null,
            'matched_region'            => $matchedRegion,
            'location_label'            => $locationLabel,
            'effective_environment'     => [
                'area_type'          => $input['area_type'] ?? 'outdoor',
                'light_level'        => (int) ($input['light_level'] ?? 3),
                'soil_type'          => $effectiveSoil,
                'drainage_condition' => $effectiveDrainage,
                'water_availability' => $effectiveWater,
                'flood_risk'         => $effectiveFlood,
                'soil_user_unknown'  => !empty($input['soil_user_unknown']),
            ],
            'needs_more_env_data'       => $needsMoreEnvData,
            'high_uncertainty'          => $highUncertainty,
            'explanations'              => $explanations,
        ];
    }
}
