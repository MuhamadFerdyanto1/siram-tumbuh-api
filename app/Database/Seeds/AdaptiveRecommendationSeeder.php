<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Idempotent seeder for Adaptive Landscape Recommendation System.
 *
 * Prinsip integritas data:
 * - Tidak mengarang profil iklim/tanah wilayah lain di luar sumber operasional existing.
 * - Profil lingkungan awal hanya untuk Kota Pontianak & Kab. Kubu Raya (berdasarkan
 *   referensi operasional Mitra Rizki & Perwali Pontianak No. 27/2025 yang sudah ada di spk_themes).
 * - Harga komponen dan tanaman ditautkan langsung ke data operasional tabel `catalogs` & `theme_plants`.
 */
class AdaptiveRecommendationSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->seedSpkConfigurations($now);
        $this->seedEnvironmentalProfiles($now);
        $styleIds    = $this->seedLandscapeStyles($now);
        $functionIds = $this->seedLandscapeFunctions($now);
        $this->seedThemeStyleFunctionMap($styleIds, $functionIds, $now);
        $plantIds    = $this->seedPlantEnvironmentRequirements($now);
        $this->seedLandscapeComponents($styleIds, $functionIds, $plantIds, $now);
        $this->seedCompatibilityRules($now);
    }

    private function upsertByKey(string $table, string $keyCol, $keyVal, array $data): int
    {
        $existing = $this->db->table($table)->where($keyCol, $keyVal)->get()->getRowArray();
        if ($existing) {
            $update = $data;
            unset($update['created_at']);
            $this->db->table($table)->where('id', $existing['id'])->update($update);
            return (int) $existing['id'];
        }
        $this->db->table($table)->insert($data);
        return (int) $this->db->insertID();
    }

    private function seedSpkConfigurations(string $now): void
    {
        $this->upsertByKey('spk_configurations', 'version_code', 'v1.0-saw-7themes', [
            'version_code'             => 'v1.0-saw-7themes',
            'name'                     => 'SPK SAW 7 Tema Tropis (Legacy Baseline)',
            'description'              => 'Konfigurasi awal SPK SAW 2-Tahap untuk 7 tema tropis Pontianak (C1 25%, C2 30%, C3 Hard Filter, C4 20%, C5 25%).',
            'c1_weight'                => 25.00,
            'c2_weight'                => 30.00,
            'c3_hard_filter_enabled'   => 1,
            'c4_weight'                => 20.00,
            'c5_weight'                => 25.00,
            'large_scale_threshold_m2' => 500.00,
            'max_auto_area_m2'         => 2000.00,
            'min_adaptive_components'  => 2,
            'is_active'                => 0,
            'activated_at'             => '2026-12-16 00:00:00',
            'created_at'               => $now,
            'updated_at'               => $now,
        ]);

        $this->upsertByKey('spk_configurations', 'version_code', 'v2.0-adaptive-hybrid', [
            'version_code'             => 'v2.0-adaptive-hybrid',
            'name'                     => 'Adaptive Landscape Recommendation Hybrid v2.0',
            'description'              => 'Mempertahankan bobot SAW tervalidasi (C1 25%, C2 30%, C4 20%, C5 25%, C3 Hard Filter) dengan tambahan kompatibilitas lingkungan, komposisi adaptif, dan custom request fallback.',
            'c1_weight'                => 25.00,
            'c2_weight'                => 30.00,
            'c3_hard_filter_enabled'   => 1,
            'c4_weight'                => 20.00,
            'c5_weight'                => 25.00,
            'large_scale_threshold_m2' => 500.00,
            'max_auto_area_m2'         => 2000.00,
            'min_adaptive_components'  => 2,
            'is_active'                => 1,
            'activated_at'             => $now,
            'created_at'               => $now,
            'updated_at'               => $now,
        ]);
    }

    private function seedEnvironmentalProfiles(string $now): void
    {
        // Profil terverifikasi HANYA untuk wilayah operasional Mitra Rizki (Kota Pontianak & sekitarnya)
        // berdasarkan data operasional existing di spk_themes & theme_plants (kelembapan 84-87%, gambut, hujan tinggi).
        $ptkId = $this->upsertByKey('environmental_profiles', 'profile_code', 'ENV-ID-KB-PTK', [
            'profile_code'           => 'ENV-ID-KB-PTK',
            'profile_name'           => 'Kota Pontianak — Tropis Khatulistiwa (Lahan Gambut / Aluvial)',
            'climate_zone'           => 'Tropis Khatulistiwa (Af)',
            'avg_temp_min_c'         => 24.0,
            'avg_temp_max_c'         => 33.0,
            'avg_humidity_pct'       => 85,
            'annual_rainfall_mm'     => 3200,
            'dominant_soil_type'     => 'gambut',
            'typical_drainage'       => 'sedang',
            'water_availability'     => 'melimpah',
            'flood_risk'             => 'sedang',
            'default_sunlight_level' => 5,
            'soil_ph_note'           => 'Cenderung asam pada area gambut; disarankan raised bed + media terkontrol / dolomit.',
            'adaptation_guidelines'  => 'Gunakan bedengan terangkat (raised bed 30-50 cm) pada tanah gambut, saluran drainase terkendali (1-2%), hindari penggalian dalam di lahan gambut, dan perhatikan sirkulasi udara untuk mencegah jamur pada kelembapan tinggi.',
            'data_source'            => 'Data Operasional Mitra Rizki Pontianak & Referensi Perwali Pontianak No. 27 Tahun 2025 (tercatat di katalog SPK existing)',
            'source_reference_url'   => null,
            'validation_status'      => 'verified',
            'uncertainty_notes'      => 'Kondisi tapak mikro (pH aktual, kedalaman gambut, dan risiko genangan lokal) tetap wajib diverifikasi saat survei lokasi.',
            'verified_by'            => 1,
            'verified_at'            => $now,
            'created_at'             => $now,
            'updated_at'             => $now,
        ]);

        // Wilayah Pontianak (Verified)
        $regions = [
            ['country' => 'Indonesia', 'province' => 'Kalimantan Barat', 'city_regency' => 'Kota Pontianak', 'district' => null, 'match_priority' => 20],
            ['country' => 'Indonesia', 'province' => 'Kalimantan Barat', 'city_regency' => 'Pontianak', 'district' => null, 'match_priority' => 15],
        ];
        foreach ($regions as $r) {
            $exists = $this->db->table('environmental_profile_regions')
                ->where('environmental_profile_id', $ptkId)
                ->where('country', $r['country'])
                ->where('province', $r['province'])
                ->where('city_regency', $r['city_regency'])
                ->get()->getRowArray();
            if (!$exists) {
                $this->db->table('environmental_profile_regions')->insert([
                    'environmental_profile_id' => $ptkId,
                    'country'                  => $r['country'],
                    'province'                 => $r['province'],
                    'city_regency'             => $r['city_regency'],
                    'district'                 => $r['district'],
                    'match_priority'           => $r['match_priority'],
                    'is_active'                => 1,
                    'created_at'               => $now,
                    'updated_at'               => $now,
                ]);
            }
        }

        // Contoh profil berstatus needs_review untuk Kab. Kubu Raya (wilayah layanan tetangga Mitra Rizki)
        // agar jelas perbedaannya antara verified vs needs_review.
        $kkrId = $this->upsertByKey('environmental_profiles', 'profile_code', 'ENV-ID-KB-KKR', [
            'profile_code'           => 'ENV-ID-KB-KKR',
            'profile_name'           => 'Kabupaten Kubu Raya — Tropis Lembap (Perlu Verifikasi Tapak)',
            'climate_zone'           => 'Tropis Khatulistiwa',
            'avg_temp_min_c'         => null,
            'avg_temp_max_c'         => null,
            'avg_humidity_pct'       => null,
            'annual_rainfall_mm'     => null,
            'dominant_soil_type'     => 'gambut',
            'typical_drainage'       => 'bervariasi',
            'water_availability'     => 'cukup',
            'flood_risk'             => 'bervariasi',
            'default_sunlight_level' => 4,
            'soil_ph_note'           => 'Bervariasi antara gambut dan aluvial; memerlukan cek pH saat survei.',
            'adaptation_guidelines'  => 'Gunakan pendekatan media tanam terangkat dan drainase terukur hingga survei tapak memastikan jenis tanah aktual.',
            'data_source'            => 'Catatan Proyek Mitra Rizki Sungai Raya (belum tervalidasi data stasiun iklim per kecamatan)',
            'source_reference_url'   => null,
            'validation_status'      => 'needs_review',
            'uncertainty_notes'      => 'Data iklim/tanah detail per kecamatan di Kubu Raya belum terverifikasi penuh; rekomendasi ditandai membutuhkan verifikasi.',
            'verified_by'            => null,
            'verified_at'            => null,
            'created_at'             => $now,
            'updated_at'             => $now,
        ]);

        $kkrRegions = [
            ['country' => 'Indonesia', 'province' => 'Kalimantan Barat', 'city_regency' => 'Kabupaten Kubu Raya', 'match_priority' => 20],
            ['country' => 'Indonesia', 'province' => 'Kalimantan Barat', 'city_regency' => 'Kubu Raya', 'match_priority' => 15],
        ];
        foreach ($kkrRegions as $r) {
            $exists = $this->db->table('environmental_profile_regions')
                ->where('environmental_profile_id', $kkrId)
                ->where('city_regency', $r['city_regency'])
                ->get()->getRowArray();
            if (!$exists) {
                $this->db->table('environmental_profile_regions')->insert([
                    'environmental_profile_id' => $kkrId,
                    'country'                  => $r['country'],
                    'province'                 => $r['province'],
                    'city_regency'             => $r['city_regency'],
                    'district'                 => null,
                    'match_priority'           => $r['match_priority'],
                    'is_active'                => 1,
                    'created_at'               => $now,
                    'updated_at'               => $now,
                ]);
            }
        }
    }

    private function seedLandscapeStyles(string $now): array
    {
        $styles = [
            ['S01', 'Minimalis Modern', 'minimalis-modern', 'Garis geometris bersih, komposisi tanaman terukur, stepping stone dan batu koral rapi dengan perawatan efisien.', 'both', 5.00, 'rendah', 1],
            ['S02', 'Tropical Natural', 'tropical-natural', 'Vegetasi tropis berlapis alami yang rimbun, kaya warna dan tekstur daun untuk iklim tropis.', 'both', 10.00, 'sedang', 2],
            ['S03', 'Tropical Resort', 'tropical-resort', 'Nuansa tenang ala resor dengan elemen air, batu alam andesit, pencahayaan hangat, dan tanaman tropis eksotis.', 'horizontal', 15.00, 'tinggi', 3],
            ['S04', 'Zen Garden', 'zen-garden', 'Taman kering kontemplatif dengan hamparan batu koral, aksen batu alam, dan vegetasi minimalis hemat air.', 'horizontal', 6.00, 'rendah', 4],
            ['S05', 'Rustic Garden', 'rustic-garden', 'Material bertekstur alami seperti pot terakota, batu kali, dan tanaman tropis kasual yang hangat.', 'horizontal', 10.00, 'sedang', 5],
            ['S06', 'Contemporary Garden', 'contemporary-garden', 'Kombinasi arsitektur modern, planter geometris, pencahayaan fokus, dan tanaman berstruktur tegas.', 'both', 8.00, 'sedang', 6],
            ['S07', 'Edible Garden', 'edible-garden', 'Taman produktif terstruktur dengan raised bed sayuran, herbal, bumbu dapur, dan tanaman buah.', 'horizontal', 8.00, 'tinggi', 7],
            ['S08', 'Urban Jungle', 'urban-jungle', 'Optimalisasi ruang sempit/dinding dan area teduh dengan tanaman daun lebat indoor/semi-outdoor.', 'both', 4.00, 'sedang', 8],
            ['S09', 'Rain Garden', 'rain-garden', 'Taman resapan adaptif curah hujan tinggi dan lahan lembap dengan tanaman toleran basah & drainase terkendali.', 'horizontal', 12.00, 'rendah', 9],
            ['S10', 'Multifunctional Garden', 'multifunctional-garden', 'Penataan zonasi fleksibel yang memadukan dua atau lebih kebutuhan seperti relaksasi, estetika, dan produktif.', 'horizontal', 15.00, 'sedang', 10],
        ];

        $ids = [];
        foreach ($styles as [$code, $name, $slug, $desc, $orient, $minArea, $maint, $sort]) {
            $ids[$code] = $this->upsertByKey('landscape_styles', 'code', $code, [
                'code'                  => $code,
                'name'                  => $name,
                'slug'                  => $slug,
                'description'           => $desc,
                'suitable_orientations' => $orient,
                'min_recommended_area'  => $minArea,
                'typical_maintenance'   => $maint,
                'is_active'             => 1,
                'sort_order'            => $sort,
                'created_at'            => $now,
                'updated_at'            => $now,
            ]);
        }

        return $ids;
    }

    private function seedLandscapeFunctions(string $now): array
    {
        $functions = [
            ['FN_ESTETIKA', 'Estetika & Dekorasi', 'estetika', 'F1', 'Memperindah fasad, halaman, dan daya tarik visual bangunan dengan komposisi tanaman hias/bunga.', 0, 4.00, 1],
            ['FN_RELAKSASI', 'Area Relaksasi', 'area-relaksasi', 'F4', 'Ruang tenang untuk melepas penat dengan suasana sejuk, tempat duduk, atau elemen suara air.', 0, 8.00, 2],
            ['FN_BERKUMPUL', 'Area Berkumpul', 'area-berkumpul', 'F2', 'Area sosial keluarga atau tamu yang nyaman dengan perkerasan rapi dan naungan teduh.', 0, 12.00, 3],
            ['FN_PRODUKTIF', 'Taman Produktif / Pangan', 'taman-produktif', 'F3', 'Menghasilkan sayuran, bumbu dapur, herbal, atau tanaman buah konsumsi keluarga.', 0, 6.00, 4],
            ['FN_BERMAIN', 'Area Bermain', 'area-bermain', null, 'Ruang terbuka aman dengan hamparan rumput empuk dan bebas tanaman berduri/kolam terbuka.', 0, 12.00, 5],
            ['FN_TEDUH', 'Area Teduh & Kesejukan', 'area-teduh', 'F2', 'Menurunkan panas mikroklimat rumah dengan tajuk rindang dan tanaman daun lebar.', 0, 6.00, 6],
            ['FN_PRIVASI', 'Privasi & Pembatas Visual', 'privasi', null, 'Menyaring pandangan dari luar menggunakan pagar hidup, tanaman tinggi, atau dinding hijau.', 0, 4.00, 7],
            ['FN_PENGHIJAUAN', 'Penghijauan & Dinding Hijau', 'penghijauan', 'F5', 'Menambah tutupan hijau pada lahan terbatas, dinding vertikal, atau ruang perkotaan.', 0, 3.00, 8],
            ['FN_HEMAT_AIR', 'Penghematan Air (Taman Kering)', 'penghematan-air', null, 'Taman minim penyiraman dengan dominasi batu koral, mulsa, dan tanaman tahan kering.', 0, 4.00, 9],
            ['FN_MULTIFUNGSI', 'Fungsi Multifungsi (Zonasi)', 'multifungsi', 'F1', 'Menggabungkan dua kebutuhan berbeda melalui pembagian zona taman yang terstruktur.', 0, 15.00, 10],
        ];

        $ids = [];
        foreach ($functions as [$code, $name, $slug, $legacyC5, $desc, $waterFeat, $minArea, $sort]) {
            $ids[$code] = $this->upsertByKey('landscape_functions', 'code', $code, [
                'code'                   => $code,
                'name'                   => $name,
                'slug'                   => $slug,
                'legacy_c5_code'         => $legacyC5,
                'description'            => $desc,
                'requires_water_feature' => $waterFeat,
                'min_recommended_area'   => $minArea,
                'is_active'              => 1,
                'sort_order'             => $sort,
                'created_at'             => $now,
                'updated_at'             => $now,
            ]);
        }

        return $ids;
    }

    private function seedThemeStyleFunctionMap(array $styleIds, array $functionIds, string $now): void
    {
        $themes = $this->db->table('spk_themes')->get()->getResultArray();
        $byCode = [];
        foreach ($themes as $t) {
            $byCode[$t['theme_code']] = (int) $t['id'];
        }

        $mappings = [
            // [theme_code, style_code, fn_code, role, supported_area_types, requires_peatland, peatland_adaptable, requires_good_drainage, water_need]
            ['T01', 'S02', 'FN_ESTETIKA', 'primary', 'outdoor', 0, 1, 1, 'sedang'],
            ['T02', 'S02', 'FN_TEDUH', 'primary', 'outdoor,semi_outdoor', 0, 1, 1, 'sedang'],
            ['T02', 'S08', 'FN_RELAKSASI', 'secondary', 'outdoor,semi_outdoor', 0, 1, 1, 'sedang'],
            ['T03', 'S07', 'FN_PRODUKTIF', 'primary', 'outdoor', 0, 1, 1, 'tinggi'],
            ['T04', 'S03', 'FN_RELAKSASI', 'primary', 'outdoor', 0, 1, 1, 'akuatik'],
            ['T05', 'S08', 'FN_PENGHIJAUAN', 'primary', 'indoor,semi_outdoor,outdoor', 0, 1, 1, 'sedang'],
            ['T05', 'S01', 'FN_PRIVASI', 'secondary', 'semi_outdoor,outdoor', 0, 1, 1, 'sedang'],
            ['T06', 'S09', 'FN_ESTETIKA', 'primary', 'outdoor', 1, 1, 0, 'tinggi'],
            ['T06', 'S09', 'FN_PENGHIJAUAN', 'secondary', 'outdoor', 1, 1, 0, 'tinggi'],
            ['T07', 'S02', 'FN_ESTETIKA', 'primary', 'outdoor', 0, 1, 1, 'sedang'],
        ];

        foreach ($mappings as [$tCode, $sCode, $fCode, $role, $areaTypes, $reqPeat, $peatAdapt, $reqDrain, $water]) {
            if (!isset($byCode[$tCode])) {
                continue;
            }
            $tid = $byCode[$tCode];
            $sid = $styleIds[$sCode] ?? null;
            $fid = $functionIds[$fCode] ?? null;

            $exists = $this->db->table('theme_style_function_map')
                ->where('theme_id', $tid)
                ->where('style_id', $sid)
                ->where('function_id', $fid)
                ->get()->getRowArray();

            if (!$exists) {
                $this->db->table('theme_style_function_map')->insert([
                    'theme_id'               => $tid,
                    'style_id'               => $sid,
                    'function_id'            => $fid,
                    'relation_role'          => $role,
                    'supported_area_types'   => $areaTypes,
                    'requires_peatland'      => $reqPeat,
                    'peatland_adaptable'     => $peatAdapt,
                    'requires_good_drainage' => $reqDrain,
                    'water_need'             => $water,
                    'created_at'             => $now,
                    'updated_at'             => $now,
                ]);
            }
        }
    }

    private function seedPlantEnvironmentRequirements(string $now): array
    {
        // Cari ID katalog eksisting berdasarkan nama agar tertaut ke harga operasional
        $catalogs = $this->db->table('catalogs')->get()->getResultArray();
        $catalogIdByName = [];
        foreach ($catalogs as $c) {
            $catalogIdByName[strtolower(trim((string) $c['nama']))] = [
                'id'    => (int) $c['id'],
                'harga' => (float) $c['harga'],
            ];
        }

        $themePlants = $this->db->table('theme_plants')->orderBy('id', 'ASC')->get()->getResultArray();
        $themePlantBySci = [];
        foreach ($themePlants as $tp) {
            $sci = strtolower(trim((string) $tp['scientific_name']));
            if (!isset($themePlantBySci[$sci])) {
                $themePlantBySci[$sci] = $tp;
            }
        }

        // Daftar tanaman terstruktur yang bersumber langsung dari theme_plants & catalogs eksisting
        $plants = [
            // [code, local, sci, category, colors, size, area_type, orient, lMin, lMax, drain, flood, water, maint, soil, catalog_match, unit_cost, status, source]
            ['PLT-001', 'Bunga Kertas', 'Bougainvillea glabra', 'berbunga', 'magenta,oranye,putih', 'besar', 'outdoor', 'horizontal', 4, 5, 'baik', 'rendah', 'rendah', 'sedang', 'tanah_merah,lempung,berpasir,pot_media', null, 45000, 'verified', 'theme_plants T01'],
            ['PLT-002', 'Bunga Soka', 'Ixora coccinea', 'berbunga', 'merah,oranye,kuning', 'sedang', 'outdoor', 'horizontal', 4, 5, 'baik', 'sedang', 'sedang', 'rendah', 'gambut,tanah_merah,lempung', null, 20000, 'verified', 'theme_plants T01/T06/T07'],
            ['PLT-003', 'Helikonia', 'Heliconia psittacorum', 'hias', 'kuning,merah,hijau', 'sedang', 'outdoor', 'horizontal', 3, 5, 'sedang', 'sedang', 'tinggi', 'sedang', 'gambut,tanah_merah,lempung', null, 25000, 'verified', 'theme_plants T01'],
            ['PLT-004', 'Bunga Kana', 'Canna indica', 'berbunga', 'merah,kuning,oranye', 'sedang', 'outdoor', 'horizontal', 4, 5, 'sedang', 'tinggi', 'tinggi', 'rendah', 'gambut,tanah_merah,lempung', null, 18000, 'verified', 'theme_plants T01/T06'],
            ['PLT-005', 'Sri Rezeki', 'Aglaonema commutatum', 'hias', 'hijau,perak', 'kecil', 'any', 'horizontal', 1, 3, 'baik', 'rendah', 'sedang', 'rendah', 'pot_media,tanah_merah,lempung', null, 40000, 'verified', 'theme_plants T02'],
            ['PLT-006', 'Philodendron Hati', 'Philodendron hederaceum', 'hias', 'hijau', 'kecil', 'any', 'both', 1, 3, 'baik', 'rendah', 'sedang', 'rendah', 'pot_media,tanah_merah,lempung', 'philodendron', 25000, 'verified', 'theme_plants T02/T05 & catalogs'],
            ['PLT-007', 'Pakis Boston', 'Nephrolepis exaltata', 'peneduh', 'hijau', 'sedang', 'semi_outdoor', 'both', 1, 3, 'baik', 'sedang', 'tinggi', 'rendah', 'pot_media,gambut,lempung', null, 22000, 'verified', 'theme_plants T02/T05'],
            ['PLT-008', 'Lili Perdamaian', 'Spathiphyllum wallisii', 'berbunga', 'putih,hijau', 'kecil', 'any', 'horizontal', 1, 3, 'baik', 'rendah', 'sedang', 'rendah', 'pot_media,tanah_merah,lempung', null, 30000, 'verified', 'theme_plants T02'],
            ['PLT-009', 'Calathea', 'Goeppertia makoyana', 'hias', 'hijau,corak', 'kecil', 'any', 'both', 1, 2, 'baik', 'rendah', 'sedang', 'sedang', 'pot_media,lempung', 'calathea', 35000, 'verified', 'theme_plants T02 & catalogs'],
            ['PLT-010', 'Cabai Rawit', 'Capsicum frutescens', 'pangan', 'hijau,merah', 'kecil', 'outdoor', 'horizontal', 4, 5, 'baik', 'rendah', 'sedang', 'tinggi', 'tanah_merah,lempung,pot_media', null, 15000, 'verified', 'theme_plants T03'],
            ['PLT-011', 'Serai Dapur', 'Cymbopogon citratus', 'herbal', 'hijau', 'sedang', 'outdoor', 'horizontal', 4, 5, 'baik', 'sedang', 'sedang', 'rendah', 'gambut,tanah_merah,lempung', null, 12000, 'verified', 'theme_plants T03'],
            ['PLT-012', 'Pandan Wangi', 'Pandanus amaryllifolius', 'herbal', 'hijau', 'sedang', 'semi_outdoor', 'horizontal', 2, 4, 'sedang', 'sedang', 'tinggi', 'rendah', 'gambut,tanah_merah,lempung', null, 15000, 'verified', 'theme_plants T03'],
            ['PLT-013', 'Jahe', 'Zingiber officinale', 'herbal', 'hijau', 'kecil', 'semi_outdoor', 'horizontal', 2, 4, 'baik', 'rendah', 'sedang', 'sedang', 'tanah_merah,lempung,pot_media', null, 15000, 'verified', 'theme_plants T03'],
            ['PLT-014', 'Sirih Gading', 'Epipremnum aureum', 'hias', 'hijau,kuning', 'kecil', 'any', 'both', 1, 3, 'baik', 'rendah', 'sedang', 'rendah', 'pot_media,lempung', null, 18000, 'verified', 'theme_plants T05'],
            ['PLT-015', 'Lili Paris', 'Chlorophytum comosum', 'groundcover', 'hijau,putih', 'mini', 'any', 'both', 2, 4, 'baik', 'rendah', 'sedang', 'rendah', 'pot_media,tanah_merah,lempung', null, 12000, 'verified', 'theme_plants T05'],
            ['PLT-016', 'Pakis Sarang Burung', 'Asplenium nidus', 'peneduh', 'hijau', 'sedang', 'semi_outdoor', 'horizontal', 1, 3, 'sedang', 'tinggi', 'tinggi', 'rendah', 'gambut,lempung,pot_media', null, 35000, 'verified', 'theme_plants T06'],
            ['PLT-017', 'Melati Air', 'Echinodorus palaefolius', 'akuatik', 'putih,hijau', 'sedang', 'outdoor', 'horizontal', 3, 5, 'tahan_basah', 'tinggi', 'tinggi', 'rendah', 'gambut,lempung', null, 22000, 'verified', 'theme_plants T06'],
            ['PLT-018', 'Teratai Air', 'Nymphaea spp.', 'akuatik', 'pink,putih,merah', 'sedang', 'outdoor', 'horizontal', 4, 5, 'akuatik', 'tinggi', 'akuatik', 'sedang', 'pot_media', null, 55000, 'verified', 'theme_plants T04'],
            ['PLT-019', 'Sansevieria (Lidah Mertua)', 'Dracaena trifasciata', 'tahan_kondisi', 'hijau,kuning', 'kecil', 'any', 'horizontal', 1, 5, 'baik', 'rendah', 'rendah', 'rendah', 'berpasir,pot_media,tanah_merah,lempung', 'sansevieria', 35000, 'verified', 'catalogs Mitra Rizki'],
            ['PLT-020', 'Agave', 'Agave americana', 'tahan_kondisi', 'hijau,perak', 'sedang', 'outdoor', 'horizontal', 4, 5, 'baik', 'rendah', 'rendah', 'rendah', 'berpasir,pot_media,tanah_merah', 'agave', 75000, 'verified', 'catalogs Mitra Rizki'],
            ['PLT-021', 'Bromelia', 'Bromeliaceae spp.', 'tahan_kondisi', 'merah,hijau,oranye', 'kecil', 'any', 'horizontal', 2, 5, 'baik', 'rendah', 'rendah', 'rendah', 'pot_media,berpasir,lempung', 'bromelia', 45000, 'verified', 'catalogs Mitra Rizki'],
            ['PLT-022', 'Rumput Gajah Mini', 'Axonopus compressus', 'groundcover', 'hijau', 'mini', 'outdoor', 'horizontal', 4, 5, 'baik', 'sedang', 'sedang', 'sedang', 'tanah_merah,lempung,gambut', 'rumput gajah mini', 30000, 'verified', 'catalogs Mitra Rizki'],
            ['PLT-023', 'Pucuk Merah', 'Syzygium myrtifolium', 'peneduh', 'merah,hijau', 'besar', 'outdoor', 'horizontal', 4, 5, 'baik', 'sedang', 'sedang', 'sedang', 'tanah_merah,lempung,gambut', 'pucuk merah', 25000, 'verified', 'catalogs Mitra Rizki'],
            ['PLT-024', 'Kamboja Fosil', 'Plumeria rubra', 'peneduh', 'putih,kuning', 'besar', 'outdoor', 'horizontal', 4, 5, 'baik', 'rendah', 'rendah', 'rendah', 'tanah_merah,berpasir,lempung', 'kamboja fosil', 1800000, 'verified', 'catalogs Mitra Rizki'],
            ['PLT-025', 'Jambu Kristal', 'Psidium guajava', 'buah', 'hijau', 'besar', 'outdoor', 'horizontal', 5, 5, 'baik', 'rendah', 'sedang', 'sedang', 'tanah_merah,lempung', 'jambu kristal', 55000, 'needs_review', 'catalogs Mitra Rizki'],
            ['PLT-026', 'Jeruk Sambal Pontianak', 'Citrus microcarpa', 'buah', 'hijau,oranye', 'sedang', 'outdoor', 'horizontal', 4, 5, 'baik', 'sedang', 'sedang', 'sedang', 'gambut,tanah_merah,lempung', 'jeruk sambal/pontianak', 45000, 'needs_review', 'catalogs Mitra Rizki'],
            ['PLT-027', 'Monstera Deliciosa', 'Monstera deliciosa', 'hias', 'hijau', 'sedang', 'any', 'horizontal', 1, 3, 'baik', 'rendah', 'sedang', 'sedang', 'pot_media,lempung', 'monstera', 85000, 'verified', 'catalogs Mitra Rizki'],
            ['PLT-028', 'Kaktus & Sukulen Mini', 'Cactaceae spp.', 'tahan_kondisi', 'hijau', 'mini', 'any', 'horizontal', 2, 5, 'baik', 'rendah', 'rendah', 'rendah', 'berpasir,pot_media', 'kaktus mini', 25000, 'verified', 'catalogs Mitra Rizki'],
        ];

        $ids = [];
        foreach ($plants as $p) {
            [$code, $local, $sci, $cat, $colors, $size, $areaType, $orient, $lMin, $lMax, $drain, $flood, $water, $maint, $soil, $catMatch, $unitCost, $status, $src] = $p;
            $catInfo = $catMatch ? ($catalogIdByName[$catMatch] ?? null) : null;
            $tpMatch = $themePlantBySci[strtolower($sci)] ?? null;

            $ids[$code] = $this->upsertByKey('plant_environment_requirements', 'code', $code, [
                'code'                  => $code,
                'local_name'            => $local,
                'scientific_name'       => $sci,
                'plant_category'        => $cat,
                'color_tags'            => $colors,
                'size_category'         => $size,
                'area_type'             => $areaType,
                'orientation'           => $orient,
                'light_min'             => $lMin,
                'light_max'             => $lMax,
                'temp_min_c'            => 20.0,
                'temp_max_c'            => 35.0,
                'humidity_min_pct'      => $cat === 'tahan_kondisi' ? 35 : 55,
                'humidity_max_pct'      => 95,
                'rainfall_tolerance'    => $water === 'rendah' ? 'sedang' : 'tinggi',
                'soil_types'            => $soil,
                'drainage_need'         => $drain,
                'flood_tolerance'       => $flood,
                'water_need'            => $water,
                'maintenance_level'     => $maint,
                'watering_frequency'    => $water === 'rendah' ? '1-2x/minggu' : ($water === 'tinggi' ? '4-6x/minggu' : '3-4x/minggu'),
                'pruning_frequency'     => $maint === 'rendah' ? '1x/bulan' : '2x/bulan',
                'fertilizing_frequency' => '1x/bulan',
                'catalog_id'            => $catInfo['id'] ?? null,
                'legacy_theme_plant_id' => $tpMatch ? (int) $tpMatch['id'] : null,
                'estimated_unit_cost'   => $catInfo['harga'] ?? $unitCost,
                'planting_notes'        => $tpMatch['planting_treatment'] ?? 'Sesuaikan media tanam dan drainase dengan kondisi tapak.',
                'validation_status'     => $status,
                'data_source'           => $src,
                'is_active'             => 1,
                'created_at'            => $now,
                'updated_at'            => $now,
            ]);
        }

        return $ids;
    }

    private function seedLandscapeComponents(array $styleIds, array $functionIds, array $plantIds, string $now): void
    {
        $catalogs = $this->db->table('catalogs')->get()->getResultArray();
        $catByName = [];
        foreach ($catalogs as $c) {
            $catByName[strtolower(trim((string) $c['nama']))] = $c;
        }

        $components = [
            [
                'code' => 'CMP-LYT-MINIMAL', 'name' => 'Layout Taman Minimalis & Stepping Stone', 'type' => 'layout',
                'style' => 'S01', 'fn' => 'FN_ESTETIKA', 'orient' => 'horizontal', 'area_type' => 'any',
                'min_area' => 4, 'max_area' => 200, 'lMin' => 2, 'lMax' => 5, 'maint' => 'rendah', 'mScore' => 2,
                'water' => 'rendah', 'soil' => 'semua', 'drain' => 'baik',
                'cMin' => 180000, 'cMax' => 280000, 'fMin' => 250000, 'fMax' => 450000,
                'desc' => 'Tata letak geometris rapi dengan batu pijakan (stepping stone), pembatas bersih, dan media tanam terukur.',
                'plants' => [['PLT-019', 'primary'], ['PLT-021', 'accent']],
                'materials' => [['stepping stone', 1.2, 0], ['jasa pembuatan taman', 1.0, 0]],
            ],
            [
                'code' => 'CMP-HS-DRY-ZEN', 'name' => 'Hamparan Batu Koral Kering & Pot Terakota (Hemat Air)', 'type' => 'hardscape',
                'style' => 'S04', 'fn' => 'FN_HEMAT_AIR', 'orient' => 'horizontal', 'area_type' => 'any',
                'min_area' => 3, 'max_area' => 150, 'lMin' => 1, 'lMax' => 5, 'maint' => 'rendah', 'mScore' => 1,
                'water' => 'rendah', 'soil' => 'semua', 'drain' => 'baik',
                'cMin' => 160000, 'cMax' => 260000, 'fMin' => 250000, 'fMax' => 400000,
                'desc' => 'Komposisi taman kering berbasis batu koral putih/hitam dan pot terakota untuk perawatan minimal dan hemat air.',
                'plants' => [['PLT-019', 'primary'], ['PLT-020', 'accent'], ['PLT-028', 'border']],
                'materials' => [['batu koral putih', 0.6, 0], ['pot terakota', 0.5, 0]],
            ],
            [
                'code' => 'CMP-SF-PLAY-LAWN', 'name' => 'Hamparan Rumput Aman Area Bermain', 'type' => 'softscape',
                'style' => 'S10', 'fn' => 'FN_BERMAIN', 'orient' => 'horizontal', 'area_type' => 'outdoor',
                'min_area' => 10, 'max_area' => 500, 'lMin' => 4, 'lMax' => 5, 'maint' => 'sedang', 'mScore' => 3,
                'water' => 'sedang', 'soil' => 'tanah_merah,lempung,gambut', 'drain' => 'baik',
                'cMin' => 130000, 'cMax' => 210000, 'fMin' => 250000, 'fMax' => 400000,
                'desc' => 'Zona rumput empuk bebas tanaman berduri dengan perataan tanah merah subur dan jalur tepi yang aman untuk anak.',
                'plants' => [['PLT-022', 'primary'], ['PLT-002', 'border']],
                'materials' => [['rumput gajah mini', 1.0, 0], ['jasa tanam rumput', 1.0, 0], ['tanah merah subur', 0.15, 0]],
            ],
            [
                'code' => 'CMP-FT-LOUNGE-SHADE', 'name' => 'Zona Duduk & Naungan Area Berkumpul', 'type' => 'feature',
                'style' => 'S06', 'fn' => 'FN_BERKUMPUL', 'orient' => 'horizontal', 'area_type' => 'outdoor',
                'min_area' => 10, 'max_area' => 300, 'lMin' => 2, 'lMax' => 5, 'maint' => 'rendah', 'mScore' => 2,
                'water' => 'sedang', 'soil' => 'semua', 'drain' => 'baik',
                'cMin' => 210000, 'cMax' => 340000, 'fMin' => 500000, 'fMax' => 900000,
                'desc' => 'Perkerasan batu alam/stepping stone untuk area duduk keluarga dikelilingi tanaman peneduh dan lampu taman hangat.',
                'plants' => [['PLT-024', 'primary'], ['PLT-005', 'accent'], ['PLT-006', 'groundcover']],
                'materials' => [['batu alam andesit', 0.5, 0], ['lampu sorot taman/kolam waterproof', 0, 2]],
            ],
            [
                'code' => 'CMP-SF-PRIVACY-SCREEN', 'name' => 'Pagar Hidup & Penyaring Visual (Privasi)', 'type' => 'softscape',
                'style' => 'S01', 'fn' => 'FN_PRIVASI', 'orient' => 'horizontal', 'area_type' => 'outdoor',
                'min_area' => 4, 'max_area' => 300, 'lMin' => 3, 'lMax' => 5, 'maint' => 'sedang', 'mScore' => 3,
                'water' => 'sedang', 'soil' => 'semua', 'drain' => 'baik',
                'cMin' => 150000, 'cMax' => 240000, 'fMin' => 200000, 'fMax' => 350000,
                'desc' => 'Deretan tanaman berdaun rapat sepanjang tepi lahan sebagai penyaring pandangan dan peredam debu jalan.',
                'plants' => [['PLT-023', 'primary'], ['PLT-003', 'accent']],
                'materials' => [['pucuk merah', 2.0, 0], ['pupuk kompos', 0.5, 0]],
            ],
            [
                'code' => 'CMP-LYT-EDIBLE-RAISED', 'name' => 'Raised Bed Produktif Sayur & Herbal', 'type' => 'layout',
                'style' => 'S07', 'fn' => 'FN_PRODUKTIF', 'orient' => 'horizontal', 'area_type' => 'outdoor',
                'min_area' => 6, 'max_area' => 200, 'lMin' => 3, 'lMax' => 5, 'maint' => 'sedang', 'mScore' => 4,
                'water' => 'tinggi', 'soil' => 'semua', 'drain' => 'baik',
                'cMin' => 200000, 'cMax' => 320000, 'fMin' => 350000, 'fMax' => 600000,
                'desc' => 'Bedengan terangkat 30-50 cm bermedia subur terkontrol untuk tanaman bumbu dapur, herbal, dan buah kompak.',
                'plants' => [['PLT-010', 'primary'], ['PLT-011', 'border'], ['PLT-012', 'accent'], ['PLT-013', 'accent']],
                'materials' => [['tanah merah subur', 0.3, 0], ['pupuk kompos', 0.5, 0]],
            ],
            [
                'code' => 'CMP-SF-INDOOR-JUNGLE', 'name' => 'Penataan Pot Minimalis & Tanaman Teduh (Indoor/Semi)', 'type' => 'softscape',
                'style' => 'S08', 'fn' => 'FN_TEDUH', 'orient' => 'horizontal', 'area_type' => 'any',
                'min_area' => 2, 'max_area' => 80, 'lMin' => 1, 'lMax' => 3, 'maint' => 'rendah', 'mScore' => 2,
                'water' => 'sedang', 'soil' => 'pot_media,semua', 'drain' => 'baik',
                'cMin' => 190000, 'cMax' => 310000, 'fMin' => 250000, 'fMax' => 450000,
                'desc' => 'Kurasi tanaman tropis toleran cahaya rendah dalam pot minimalis berdrainase baik untuk teras atau ruang dalam.',
                'plants' => [['PLT-005', 'primary'], ['PLT-008', 'accent'], ['PLT-027', 'primary'], ['PLT-009', 'accent']],
                'materials' => [['pot minimalis', 1.0, 0], ['monstera', 0.5, 0]],
            ],
            [
                'code' => 'CMP-DRN-RAIN-BIOSWALE', 'name' => 'Zona Resapan & Drainase Adaptif (Rain Garden)', 'type' => 'drainage',
                'style' => 'S09', 'fn' => 'FN_PENGHIJAUAN', 'orient' => 'horizontal', 'area_type' => 'outdoor',
                'min_area' => 10, 'max_area' => 500, 'lMin' => 2, 'lMax' => 5, 'maint' => 'rendah', 'mScore' => 2,
                'water' => 'tinggi', 'soil' => 'gambut,lempung,tanah_merah', 'drain' => 'khusus_basah',
                'cMin' => 190000, 'cMax' => 300000, 'fMin' => 400000, 'fMax' => 700000,
                'desc' => 'Cekungan resapan dangkal berlapis agregat dengan vegetasi tahan basah untuk mengendalikan limpasan air hujan.',
                'plants' => [['PLT-016', 'primary'], ['PLT-017', 'primary'], ['PLT-004', 'accent']],
                'materials' => [['batu kali belah', 0.2, 0], ['jasa gali & perataan', 1.0, 0]],
            ],
            [
                'code' => 'CMP-LYT-VERTICAL-MOD', 'name' => 'Modul Dinding Hijau Geotextile & Rangka Galvanis', 'type' => 'layout',
                'style' => 'S08', 'fn' => 'FN_PENGHIJAUAN', 'orient' => 'vertikal', 'area_type' => 'any',
                'min_area' => 2, 'max_area' => 60, 'lMin' => 1, 'lMax' => 4, 'maint' => 'sedang', 'mScore' => 3,
                'water' => 'sedang', 'soil' => 'pot_media,semua', 'drain' => 'baik',
                'cMin' => 480000, 'cMax' => 780000, 'fMin' => 450000, 'fMax' => 850000,
                'desc' => 'Instalasi taman vertikal hemat ruang lengkap rangka anti-karat, karpet geotextile, dan tanaman tahan teduh.',
                'plants' => [['PLT-014', 'primary'], ['PLT-006', 'primary'], ['PLT-015', 'accent'], ['PLT-007', 'accent']],
                'materials' => [['karpet geotextile vertical garden', 1.0, 0], ['modul frame vertical garden', 1.0, 0], ['jasa instalasi vertical garden', 1.0, 0]],
            ],
            [
                'code' => 'CMP-IRR-AUTO-DRIP', 'name' => 'Sistem Irigasi Tetes Otomatis dengan Timer', 'type' => 'irrigation',
                'style' => 'S01', 'fn' => 'FN_HEMAT_AIR', 'orient' => 'both', 'area_type' => 'any',
                'min_area' => 2, 'max_area' => 500, 'lMin' => 1, 'lMax' => 5, 'maint' => 'rendah', 'mScore' => 1,
                'water' => 'rendah', 'soil' => 'semua', 'drain' => 'bebas',
                'cMin' => 35000, 'cMax' => 65000, 'fMin' => 450000, 'fMax' => 850000,
                'desc' => 'Penyiraman terjadwal otomatis untuk mengurangi beban perawatan harian dan menjaga efisiensi air.',
                'plants' => [],
                'materials' => [],
            ],
            [
                'code' => 'CMP-LYT-MULTI-ZONE', 'name' => 'Zonasi Multifungsi (Relaksasi + Produktif/Estetika)', 'type' => 'layout',
                'style' => 'S10', 'fn' => 'FN_MULTIFUNGSI', 'orient' => 'horizontal', 'area_type' => 'outdoor',
                'min_area' => 12, 'max_area' => 400, 'lMin' => 3, 'lMax' => 5, 'maint' => 'sedang', 'mScore' => 3,
                'water' => 'sedang', 'soil' => 'semua', 'drain' => 'baik',
                'cMin' => 195000, 'cMax' => 310000, 'fMin' => 350000, 'fMax' => 650000,
                'desc' => 'Pembagian ruang taman menjadi zona duduk/estetika dan zona tanam fungsional dengan batas jalur pijakan yang jelas.',
                'plants' => [['PLT-002', 'accent'], ['PLT-011', 'border'], ['PLT-005', 'accent']],
                'materials' => [['stepping stone', 0.8, 0], ['tanah merah subur', 0.2, 0]],
            ],
        ];

        foreach ($components as $c) {
            $compId = $this->upsertByKey('landscape_components', 'code', $c['code'], [
                'code'                 => $c['code'],
                'name'                 => $c['name'],
                'component_type'       => $c['type'],
                'style_id'             => $styleIds[$c['style']] ?? null,
                'function_id'          => $functionIds[$c['fn']] ?? null,
                'description'          => $c['desc'],
                'orientation'          => $c['orient'],
                'area_type'            => $c['area_type'],
                'min_area_m2'          => $c['min_area'],
                'max_area_m2'          => $c['max_area'],
                'light_min'            => $c['lMin'],
                'light_max'            => $c['lMax'],
                'maintenance_level'    => $c['maint'],
                'maintenance_score'    => $c['mScore'],
                'water_need'           => $c['water'],
                'soil_compatibility'   => $c['soil'],
                'drainage_requirement' => $c['drain'],
                'cost_min_per_m2'      => $c['cMin'],
                'cost_max_per_m2'      => $c['cMax'],
                'fixed_cost_min'       => $c['fMin'],
                'fixed_cost_max'       => $c['fMax'],
                'cost_source'          => 'Referensi Katalog Mitra Rizki & Perwali Pontianak 27/2025 (Estimasi Awal Komponen)',
                'validation_status'    => 'approved',
                'is_active'            => 1,
                'created_at'           => $now,
                'updated_at'           => $now,
            ]);

            foreach ($c['plants'] as [$pCode, $role]) {
                if (!isset($plantIds[$pCode])) {
                    continue;
                }
                $exists = $this->db->table('component_plants')
                    ->where('component_id', $compId)
                    ->where('plant_requirement_id', $plantIds[$pCode])
                    ->get()->getRowArray();
                if (!$exists) {
                    $this->db->table('component_plants')->insert([
                        'component_id'         => $compId,
                        'plant_requirement_id' => $plantIds[$pCode],
                        'role'                 => $role,
                        'density_per_m2'       => $role === 'groundcover' ? 2.00 : 1.00,
                        'is_optional'          => $role === 'accent' ? 1 : 0,
                        'created_at'           => $now,
                    ]);
                }
            }

            foreach ($c['materials'] as [$mKey, $qtyPerM2, $fixedQty]) {
                $catRow = $catByName[$mKey] ?? null;
                $matName = $catRow ? $catRow['nama'] : ucwords($mKey);
                $exists = $this->db->table('component_materials')
                    ->where('component_id', $compId)
                    ->where('material_name', $matName)
                    ->get()->getRowArray();
                if (!$exists) {
                    $this->db->table('component_materials')->insert([
                        'component_id'        => $compId,
                        'catalog_id'          => $catRow ? (int) $catRow['id'] : null,
                        'material_name'       => $matName,
                        'unit'                => $catRow['satuan'] ?? 'm2',
                        'qty_per_m2'          => $qtyPerM2,
                        'fixed_qty'           => $fixedQty,
                        'unit_price_override' => null,
                        'notes'               => $catRow ? 'Tertaut ke katalog operasional' : null,
                        'created_at'          => $now,
                    ]);
                }
            }
        }
    }

    private function seedCompatibilityRules(string $now): void
    {
        $rules = [
            [
                'CONTRA_INDOOR_FULLSUN', 'Konflik Area Indoor dengan Cahaya Matahari Penuh', 'input_contradiction',
                ['area_type' => 'indoor', 'light_min' => 5],
                'clarification_required',
                'Area indoor jarang menerima matahari langsung 5–8 jam/hari. Mohon konfirmasi apakah ruangan memiliki skylight terbuka atau sebaiknya dikategorikan semi-outdoor.',
                'Ubah jenis area menjadi semi-outdoor atau turunkan tingkat cahaya menjadi 1–3 (teduh/tidak langsung).',
                10,
            ],
            [
                'CONTRA_PLANT_LIGHT', 'Preferensi Tanaman Tidak Cocok dengan Intensitas Cahaya', 'environment_plant',
                ['plant_categories_any' => ['buah', 'pangan', 'berbunga'], 'light_max' => 2],
                'compatible_with_adjustment',
                'Sebagian tanaman buah/pangan/berbunga membutuhkan matahari langsung (>=4 jam/hari), sementara lokasi Anda teduh (level 1–2).',
                'Sistem akan mengusulkan tanaman alternatif tahan teduh (herbal/daun hias) atau pertimbangkan lampu tanam / area lebih terang.',
                20,
            ],
            [
                'CONTRA_WATER_VS_SAVER', 'Trade-Off Penghematan Air vs Elemen Air/Kolam', 'function_conflict',
                ['functions_all' => ['FN_HEMAT_AIR', 'FN_RELAKSASI'], 'requires_water' => true],
                'clarification_required',
                'Fungsi penghematan air bertentangan dengan taman air/kolam yang memerlukan pengisian dan sirkulasi air intensif.',
                'Pilih prioritas utama antara Taman Kering Hemat Air (Zen/Minimalis) atau Taman Relaksasi dengan elemen air tertutup.',
                15,
            ],
            [
                'CONTRA_LOW_MAINT_HIGH_CARE', 'Trade-Off Perawatan Rendah pada Taman Produktif/Kolam', 'input_contradiction',
                ['maintenance_max' => 2, 'functions_any' => ['FN_PRODUKTIF']],
                'compatible_with_adjustment',
                'Taman produktif/pangan umumnya memerlukan penyiraman, pemupukan, dan cek hama rutin (perawatan sedang–tinggi).',
                'Disarankan memilih tanaman herbal tahan banting (serai/pandan) dan menambahkan sistem irigasi tetes otomatis.',
                25,
            ],
            [
                'CONTRA_OVERLOADED_SMALL_AREA', 'Terlalu Banyak Fungsi pada Lahan Sempit', 'function_conflict',
                ['area_max' => 15, 'min_function_count' => 3],
                'clarification_required',
                'Lahan di bawah 15 m² sulit menampung 3 fungsi berbeda secara bersamaan tanpa mengurangi kenyamanan ruang.',
                'Tentukan 1 fungsi utama dan maksimal 1 fungsi pendukung agar tata ruang tetap fungsional.',
                12,
            ],
            [
                'ENV_PEATLAND_RAISED_BED', 'Penyesuaian Teknis Lahan Gambut', 'environment_theme',
                ['soil_type' => 'gambut'],
                'compatible_with_adjustment',
                'Lahan gambut memiliki keasaman tinggi dan daya dukung tanah lunak.',
                'Gunakan raised bed (30–50 cm), media tanam terkontrol + dolomit/kompos, dan hindari pengeringan gambut berlebihan.',
                30,
            ],
            [
                'ENV_POOR_DRAINAGE_ADJ', 'Penyesuaian Drainase Buruk / Risiko Genangan', 'environment_theme',
                ['drainage_or_flood' => ['buruk', 'tinggi']],
                'compatible_with_adjustment',
                'Kondisi drainase buruk atau risiko genangan tinggi berisiko menyebabkan busuk akar pada tanaman sensitif.',
                'Tambahkan saluran drainase perimeter (kemiringan 1–2%), lapisan agregat/geotekstil, dan prioritaskan tanaman toleran basah.',
                35,
            ],
            [
                'ENV_UNKNOWN_REGION_WARN', 'Wilayah Belum Memiliki Profil Lingkungan Terverifikasi', 'environment_theme',
                ['profile_status' => 'unknown_region'],
                'needs_validation',
                'Wilayah yang Anda masukkan belum memiliki Environmental Profile terverifikasi di sistem Siram Tumbuh. Sistem tidak menggunakan asumsi iklim Pontianak.',
                'Rekomendasi bersifat sementara berdasarkan input Anda dan memerlukan verifikasi kondisi tanah/iklim aktual saat survei.',
                40,
            ],
            [
                'SCALE_LARGE_PROJECT_WARN', 'Proyek Lanskap Skala Besar (> 500 m²)', 'scale_guard',
                ['area_min' => 500],
                'needs_validation',
                'Luas lahan melebihi 500 m² termasuk proyek lanskap skala besar yang membutuhkan perencanaan zonasi, irigasi, dan RAB teknis khusus.',
                'Disarankan mengajukan konsultasi khusus & survei tim ahli Mitra Rizki.',
                5,
            ],
        ];

        foreach ($rules as [$code, $name, $scope, $cond, $outcome, $msg, $adj, $prio]) {
            $this->upsertByKey('landscape_compatibility_rules', 'rule_code', $code, [
                'rule_code'            => $code,
                'rule_name'            => $name,
                'rule_scope'           => $scope,
                'condition_json'       => json_encode($cond, JSON_UNESCAPED_UNICODE),
                'outcome_status'       => $outcome,
                'message_template'     => $msg,
                'suggested_adjustment' => $adj,
                'priority'             => $prio,
                'is_active'            => 1,
                'created_at'           => $now,
                'updated_at'           => $now,
            ]);
        }
    }
}
