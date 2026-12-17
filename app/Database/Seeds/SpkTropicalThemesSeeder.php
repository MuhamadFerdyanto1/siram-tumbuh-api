<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;
use Throwable;

/**
 * Seeder katalog 7 tema taman tropis Pontianak (T01 - T07), 42 rekomendasi tanaman,
 * komponen estimasi RAB per m2 (min - max), dan profil SPK SAW untuk Siram Tumbuh.
 */
class SpkTropicalThemesSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $priceSource = 'Perwali Pontianak Nomor 27 Tahun 2025 & Estimasi Perencanaan Awal Siram Tumbuh (Mitra Rizki)';
        $priceUpdatedAt = '2026-05-18';

        $themesData = [
            [
                'theme' => [
                    'theme_code'           => 'T01',
                    'theme_name'           => 'Tropical Color Garden',
                    'primary_function'     => 'F1',
                    'orientation'          => 'horizontal',
                    'design_character'     => 'Taman tropis penuh warna, berlapis, dan memiliki komposisi tanaman berbunga.',
                    'description'          => 'Taman tropis penuh warna dengan tanaman berbunga.',
                    'lighting_requirement' => 'Matahari langsung 5-8 jam/hari',
                    'suitability_reason'   => 'Memanfaatkan intensitas cahaya Pontianak untuk menghasilkan warna bunga dan dedaunan yang kuat. Pada tanah gambut, tanaman ditanam pada bedengan yang ditinggikan dengan media tanam terkontrol. Bougainvillea membutuhkan drainase baik dan tidak cocok dengan akar yang terus-menerus tergenang.',
                    'hardscape_drainage'   => implode("\n", [
                        '- Jalur pijakan menggunakan paving block berpori atau concrete paver bertekstur.',
                        '- Batu koral sebagai aksen dan penutup permukaan terbatas.',
                        '- Pembatas bedengan menggunakan beton pracetak atau batu alam yang tidak mudah lapuk.',
                        '- Saluran drainase perimeter dengan kemiringan sekitar 1-2%.',
                        '- Lapisan dasar planter berupa agregat dan geotekstil separator jika dibutuhkan.',
                        '- Hindari permukaan licin dan kayu tanpa perlindungan antijamur.',
                    ]),
                    'maintenance_schedule' => json_encode([
                        ['kegiatan' => 'Penyiraman', 'frekuensi' => '3-4 kali/minggu, disesuaikan hujan'],
                        ['kegiatan' => 'Pemupukan', 'frekuensi' => '1 kali/bulan'],
                        ['kegiatan' => 'Pemangkasan', 'frekuensi' => '2 kali/bulan'],
                        ['kegiatan' => 'Pembersihan bunga dan daun', 'frekuensi' => '1-2 kali/minggu'],
                        ['kegiatan' => 'Pemeriksaan hama', 'frekuensi' => '1 kali/minggu'],
                    ], JSON_UNESCAPED_UNICODE),
                    'maintenance_effort'   => '2-3 jam/minggu per 10 m2',
                    'key_advantage'        => 'Estetika dan warna bunga',
                    'key_limitation'       => 'Membutuhkan pemangkasan berkala',
                    'min_area'             => 20.00,
                    'max_area'             => 35.00,
                ],
                'profile' => [
                    'c1_score'     => 5,
                    'c2_score'     => 3,
                    'c4_reference' => 4,
                    'c5_function'  => 'F1',
                ],
                'cost' => [
                    'soil_cost_min'      => 100000,
                    'soil_cost_max'      => 150000,
                    'plant_cost_min'     => 100000,
                    'plant_cost_max'     => 160000,
                    'hardscape_cost_min' => 120000,
                    'hardscape_cost_max' => 180000,
                    'labor_cost_min'     => 70000,
                    'labor_cost_max'     => 110000,
                    'total_cost_min'     => 390000,
                    'total_cost_max'     => 600000,
                ],
                'plants' => [
                    ['local_name' => 'Bunga kertas', 'scientific_name' => 'Bougainvillea glabra', 'planting_treatment' => 'Panas tinggi, toleransi hujan baik jika drainase baik. Hindari akar tergenang.'],
                    ['local_name' => 'Bunga soka', 'scientific_name' => 'Ixora coccinea', 'planting_treatment' => 'Panas dan hujan tropis. Gunakan media subur, gembur, sedikit asam.'],
                    ['local_name' => 'Helikonia', 'scientific_name' => 'Heliconia psittacorum', 'planting_treatment' => 'Menyukai panas hingga semi-teduh, membutuhkan air cukup. Tanam di raised bed.'],
                    ['local_name' => 'Bunga kana', 'scientific_name' => 'Canna indica', 'planting_treatment' => 'Tahan panas dan hujan, tetapi perlu drainase akar yang baik.'],
                    ['local_name' => 'Bunga pukul delapan', 'scientific_name' => 'Turnera subulata', 'planting_treatment' => 'Menyukai matahari penuh, cukup adaptif pada kondisi tropis.'],
                    ['local_name' => 'Adam hawa', 'scientific_name' => 'Tradescantia spathacea', 'planting_treatment' => 'Tahan panas dan relatif mudah dirawat, gunakan sebagai pembatas rendah.'],
                ],
            ],
            [
                'theme' => [
                    'theme_code'           => 'T02',
                    'theme_name'           => 'Tropical Shade Retreat',
                    'primary_function'     => 'F2',
                    'orientation'          => 'horizontal',
                    'design_character'     => 'Taman rindang dengan lapisan vegetasi, tanaman daun lebar, dan suasana sejuk.',
                    'description'          => 'Taman rindang dengan tanaman tropis berdaun lebar.',
                    'lighting_requirement' => 'Teduh hingga cahaya tidak langsung',
                    'suitability_reason'   => 'Sesuai untuk area rumah yang panas karena paparan matahari tetapi memiliki naungan bangunan atau pohon. Kelembapan tinggi mendukung pertumbuhan tanaman tropis berdaun dengan jarak tanam yang menjaga sirkulasi udara. Pada tanah gambut, planter atau raised bed menjaga kondisi perakaran.',
                    'hardscape_drainage'   => implode("\n", [
                        '- Bangku beton finishing kasar atau batu alam bertekstur.',
                        '- Planter beton ringan atau pot fiberglass.',
                        '- Jalur stepping stone dengan nat terbuka.',
                        '- Mulsa organik untuk mempertahankan kelembapan.',
                        '- Drainase bawah planter dan saluran pembuangan terpisah.',
                        '- Hindari kolam tertutup yang tidak memiliki sirkulasi.',
                    ]),
                    'maintenance_schedule' => json_encode([
                        ['kegiatan' => 'Penyiraman', 'frekuensi' => '3-5 kali/minggu, berdasarkan kelembapan media'],
                        ['kegiatan' => 'Pemupukan', 'frekuensi' => '1 kali/6 minggu'],
                        ['kegiatan' => 'Pemangkasan daun', 'frekuensi' => '2 kali/bulan'],
                        ['kegiatan' => 'Pembersihan daun', 'frekuensi' => '1 kali/minggu'],
                        ['kegiatan' => 'Pemeriksaan jamur', 'frekuensi' => '1 kali/minggu'],
                    ], JSON_UNESCAPED_UNICODE),
                    'maintenance_effort'   => '1-2 jam/minggu per 10 m2',
                    'key_advantage'        => 'Perawatan relatif ringan',
                    'key_limitation'       => 'Tidak cocok untuk area matahari penuh',
                    'min_area'             => 10.00,
                    'max_area'             => 20.00,
                ],
                'profile' => [
                    'c1_score'     => 2,
                    'c2_score'     => 2,
                    'c4_reference' => 3,
                    'c5_function'  => 'F2',
                ],
                'cost' => [
                    'soil_cost_min'      => 120000,
                    'soil_cost_max'      => 180000,
                    'plant_cost_min'     => 140000,
                    'plant_cost_max'     => 220000,
                    'hardscape_cost_min' => 100000,
                    'hardscape_cost_max' => 160000,
                    'labor_cost_min'     => 70000,
                    'labor_cost_max'     => 100000,
                    'total_cost_min'     => 430000,
                    'total_cost_max'     => 660000,
                ],
                'plants' => [
                    ['local_name' => 'Sri rezeki', 'scientific_name' => 'Aglaonema commutatum', 'planting_treatment' => 'Menyukai teduh, hindari matahari langsung. Media porous.'],
                    ['local_name' => 'Keladi hias', 'scientific_name' => 'Caladium bicolor', 'planting_treatment' => 'Cocok semi-teduh, perlu kelembapan stabil.'],
                    ['local_name' => 'Philodendron', 'scientific_name' => 'Philodendron hederaceum', 'planting_treatment' => 'Toleran cahaya rendah, hindari media tergenang.'],
                    ['local_name' => 'Pakis boston', 'scientific_name' => 'Nephrolepis exaltata', 'planting_treatment' => 'Menyukai kelembapan dan teduh, perlu drainase baik.'],
                    ['local_name' => 'Lili perdamaian', 'scientific_name' => 'Spathiphyllum wallisii', 'planting_treatment' => 'Cocok teduh, membutuhkan air cukup.'],
                    ['local_name' => 'Calathea', 'scientific_name' => 'Goeppertia makoyana', 'planting_treatment' => 'Menyukai cahaya tidak langsung, sensitif terhadap kekeringan dan panas langsung.'],
                ],
            ],
            [
                'theme' => [
                    'theme_code'           => 'T03',
                    'theme_name'           => 'Edible Tropical Garden',
                    'primary_function'     => 'F3',
                    'orientation'          => 'horizontal',
                    'design_character'     => 'Taman produktif untuk tanaman pangan, bumbu dapur, dan tanaman konsumsi.',
                    'description'          => 'Taman produktif untuk tanaman pangan dan bumbu dapur.',
                    'lighting_requirement' => '5-7 jam matahari langsung',
                    'suitability_reason'   => 'Memberikan hasil konsumsi sekaligus meningkatkan efisiensi pemanfaatan lahan rumah. Pada tanah gambut, tanaman sayuran ditanam menggunakan raised bed atau planter dengan pemeriksaan pH karena beberapa tanaman pangan kurang optimal pada tanah sangat asam.',
                    'hardscape_drainage'   => implode("\n", [
                        '- Raised bed setinggi 30-50 cm sebagai titik awal desain.',
                        '- Material raised bed: beton pracetak, bata diplester, atau kayu tahan cuaca.',
                        '- Jalur inspeksi menggunakan paving bertekstur.',
                        '- Instalasi penyiraman tetes sederhana.',
                        '- Saluran drainase di sisi bedengan.',
                        '- Tempat kompos tertutup untuk mengurangi gangguan hama.',
                    ]),
                    'maintenance_schedule' => json_encode([
                        ['kegiatan' => 'Penyiraman', 'frekuensi' => '4-6 kali/minggu, disesuaikan hujan'],
                        ['kegiatan' => 'Pemupukan organik', 'frekuensi' => '2 kali/bulan'],
                        ['kegiatan' => 'Pemangkasan', 'frekuensi' => '1 kali/minggu'],
                        ['kegiatan' => 'Pengendalian hama', 'frekuensi' => '1-2 kali/minggu'],
                        ['kegiatan' => 'Panen', 'frekuensi' => 'Sesuai siklus tanaman'],
                    ], JSON_UNESCAPED_UNICODE),
                    'maintenance_effort'   => '3-4 jam/minggu per 10 m2',
                    'key_advantage'        => 'Menghasilkan tanaman konsumsi',
                    'key_limitation'       => 'Membutuhkan pemantauan hama lebih intensif',
                    'min_area'             => 15.00,
                    'max_area'             => 25.00,
                ],
                'profile' => [
                    'c1_score'     => 5,
                    'c2_score'     => 4,
                    'c4_reference' => 3,
                    'c5_function'  => 'F3',
                ],
                'cost' => [
                    'soil_cost_min'      => 130000,
                    'soil_cost_max'      => 190000,
                    'plant_cost_min'     => 60000,
                    'plant_cost_max'     => 110000,
                    'hardscape_cost_min' => 110000,
                    'hardscape_cost_max' => 170000,
                    'labor_cost_min'     => 70000,
                    'labor_cost_max'     => 100000,
                    'total_cost_min'     => 370000,
                    'total_cost_max'     => 570000,
                ],
                'plants' => [
                    ['local_name' => 'Cabai rawit', 'scientific_name' => 'Capsicum frutescens', 'planting_treatment' => 'Membutuhkan matahari, hindari akar tergenang. Raised bed dianjurkan.'],
                    ['local_name' => 'Serai', 'scientific_name' => 'Cymbopogon citratus', 'planting_treatment' => 'Tahan panas dan hujan, cocok sebagai tanaman pembatas.'],
                    ['local_name' => 'Pandan wangi', 'scientific_name' => 'Pandanus amaryllifolius', 'planting_treatment' => 'Cocok semi-teduh hingga matahari, menyukai media lembap tetapi tidak tergenang.'],
                    ['local_name' => 'Kunyit', 'scientific_name' => 'Curcuma longa', 'planting_treatment' => 'Cocok iklim tropis, memerlukan media gembur dan drainase baik.'],
                    ['local_name' => 'Jahe', 'scientific_name' => 'Zingiber officinale', 'planting_treatment' => 'Menyukai kelembapan dan naungan parsial, sensitif terhadap busuk rimpang.'],
                    ['local_name' => 'Kangkung', 'scientific_name' => 'Ipomoea aquatica', 'planting_treatment' => 'Cepat tumbuh, cocok kondisi basah, tetapi tetap perlu pengelolaan air dan media bersih.'],
                ],
            ],
            [
                'theme' => [
                    'theme_code'           => 'T04',
                    'theme_name'           => 'Tropical Water Garden',
                    'primary_function'     => 'F4',
                    'orientation'          => 'horizontal',
                    'design_character'     => 'Taman air dengan kolam dangkal, tanaman air, dan elemen suara air.',
                    'description'          => 'Taman air dengan kolam dan tanaman akuatik.',
                    'lighting_requirement' => '4-6 jam matahari',
                    'suitability_reason'   => 'Elemen air memperkuat karakter taman tropis dan memanfaatkan kondisi lingkungan lembap, namun memerlukan pengelolaan air ketat. Pada tanah gambut, kolam wajib menggunakan konstruksi kedap air tersendiri.',
                    'hardscape_drainage'   => implode("\n", [
                        '- Kolam menggunakan beton bertulang dengan waterproofing atau liner EPDM.',
                        '- Pompa air dengan sistem filtrasi mekanis dan biologis.',
                        '- Overflow kolam menuju saluran pembuangan.',
                        '- Bak kontrol dan akses pembersihan filter.',
                        '- Batu alam bertekstur antiselip.',
                        '- Jalur inspeksi dengan kemiringan ke saluran.',
                        '- Hindari genangan terbuka tanpa sirkulasi dan pengendalian jentik.',
                    ]),
                    'maintenance_schedule' => json_encode([
                        ['kegiatan' => 'Penyiraman tanaman tepi', 'frekuensi' => '2-3 kali/minggu sesuai cuaca'],
                        ['kegiatan' => 'Pemeriksaan pompa', 'frekuensi' => '2-3 kali/minggu'],
                        ['kegiatan' => 'Pembersihan filter', 'frekuensi' => '1 kali/minggu'],
                        ['kegiatan' => 'Pemupukan tanaman', 'frekuensi' => '1 kali/bulan'],
                        ['kegiatan' => 'Pemangkasan tanaman air', 'frekuensi' => '2 kali/bulan'],
                        ['kegiatan' => 'Pembersihan kolam', 'frekuensi' => '1 kali/bulan'],
                    ], JSON_UNESCAPED_UNICODE),
                    'maintenance_effort'   => '4-6 jam/minggu per 10 m2',
                    'key_advantage'        => 'Relaksasi dan elemen air',
                    'key_limitation'       => 'Biaya pembangunan dan perawatan tinggi',
                    'min_area'             => 20.00,
                    'max_area'             => 35.00,
                ],
                'profile' => [
                    'c1_score'     => 4,
                    'c2_score'     => 5,
                    'c4_reference' => 4,
                    'c5_function'  => 'F4',
                ],
                'cost' => [
                    'soil_cost_min'      => 100000,
                    'soil_cost_max'      => 160000,
                    'plant_cost_min'     => 90000,
                    'plant_cost_max'     => 150000,
                    'hardscape_cost_min' => 300000,
                    'hardscape_cost_max' => 500000,
                    'labor_cost_min'     => 120000,
                    'labor_cost_max'     => 180000,
                    'total_cost_min'     => 610000,
                    'total_cost_max'     => 990000,
                ],
                'plants' => [
                    ['local_name' => 'Teratai', 'scientific_name' => 'Nymphaea spp.', 'planting_treatment' => 'Menyukai matahari, ditanam dalam wadah khusus di kolam.'],
                    ['local_name' => 'Papirus', 'scientific_name' => 'Cyperus papyrus', 'planting_treatment' => 'Cocok kondisi basah, membutuhkan wadah pembatas akar.'],
                    ['local_name' => 'Iris kuning', 'scientific_name' => 'Iris pseudacorus', 'planting_treatment' => 'Tahan basah, tetapi perlu pengendalian karena berpotensi invasif. Gunakan alternatif iris lokal noninvasif jika tersedia.'],
                    ['local_name' => 'Kana air', 'scientific_name' => 'Thalia geniculata', 'planting_treatment' => 'Cocok tanah basah, memerlukan ruang tumbuh.'],
                    ['local_name' => 'Kala lili', 'scientific_name' => 'Zantedeschia aethiopica', 'planting_treatment' => 'Cocok kondisi lembap dan teduh parsial, perlu drainase media.'],
                    ['local_name' => 'Bambu air', 'scientific_name' => 'Equisetum hyemale', 'planting_treatment' => 'Cocok media lembap, ditanam dalam pot untuk mengendalikan rimpang.'],
                ],
            ],
            [
                'theme' => [
                    'theme_code'           => 'T05',
                    'theme_name'           => 'Tropical Vertical Garden',
                    'primary_function'     => 'F5',
                    'orientation'          => 'vertikal',
                    'design_character'     => 'Taman vertikal untuk mengoptimalkan ruang dinding dan lahan terbatas.',
                    'description'          => 'Taman vertikal untuk optimalisasi ruang dinding.',
                    'lighting_requirement' => 'Teduh hingga semi-teduh',
                    'suitability_reason'   => 'Cocok untuk rumah dengan keterbatasan lahan horizontal menggunakan modul planter vertikal. Di Pontianak, dinding yang terkena hujan memerlukan waterproofing dan saluran pembuangan air agar air tidak merembes ke dinding bangunan.',
                    'hardscape_drainage'   => implode("\n", [
                        '- Modul vertical planter berbahan HDPE atau fiberglass.',
                        '- Rangka aluminium antikorosi atau baja galvanis dengan perlindungan tambahan.',
                        '- Geomembran waterproofing pada bidang dinding.',
                        '- Sistem irigasi tetes dengan timer.',
                        '- Talang penampung air bawah.',
                        '- Pipa pembuangan dengan akses pembersihan.',
                        '- Pemeriksaan beban struktur dinding sebelum pemasangan.',
                    ]),
                    'maintenance_schedule' => json_encode([
                        ['kegiatan' => 'Penyiraman', 'frekuensi' => '4-6 kali/minggu atau otomatis'],
                        ['kegiatan' => 'Pemupukan cair', 'frekuensi' => '1 kali/2 minggu'],
                        ['kegiatan' => 'Pemangkasan', 'frekuensi' => '2 kali/bulan'],
                        ['kegiatan' => 'Pemeriksaan irigasi', 'frekuensi' => '1 kali/minggu'],
                        ['kegiatan' => 'Pemeriksaan akar dan modul', 'frekuensi' => '1 kali/bulan'],
                    ], JSON_UNESCAPED_UNICODE),
                    'maintenance_effort'   => '2-3 jam/minggu per 10 m2 bidang tanam',
                    'key_advantage'        => 'Efisiensi ruang horizontal',
                    'key_limitation'       => 'Membutuhkan instalasi dan pemantauan irigasi',
                    'min_area'             => 5.00,
                    'max_area'             => 10.00,
                ],
                'profile' => [
                    'c1_score'     => 2,
                    'c2_score'     => 3,
                    'c4_reference' => 2,
                    'c5_function'  => 'F5',
                ],
                'cost' => [
                    'soil_cost_min'      => 150000,
                    'soil_cost_max'      => 220000,
                    'plant_cost_min'     => 120000,
                    'plant_cost_max'     => 200000,
                    'hardscape_cost_min' => 250000,
                    'hardscape_cost_max' => 400000,
                    'labor_cost_min'     => 100000,
                    'labor_cost_max'     => 150000,
                    'total_cost_min'     => 620000,
                    'total_cost_max'     => 970000,
                ],
                'plants' => [
                    ['local_name' => 'Sirih gading', 'scientific_name' => 'Epipremnum aureum', 'planting_treatment' => 'Tahan panas tidak langsung, hujan, dan teduh.'],
                    ['local_name' => 'Philodendron hati', 'scientific_name' => 'Philodendron hederaceum', 'planting_treatment' => 'Cocok semi-teduh, gunakan media porous.'],
                    ['local_name' => 'Lili paris', 'scientific_name' => 'Chlorophytum comosum', 'planting_treatment' => 'Toleran berbagai kondisi cahaya, hindari akar tergenang.'],
                    ['local_name' => 'Pakis boston', 'scientific_name' => 'Nephrolepis exaltata', 'planting_treatment' => 'Menyukai kelembapan tinggi, perlu sirkulasi udara.'],
                    ['local_name' => 'Dischidia', 'scientific_name' => 'Dischidia ruscifolia', 'planting_treatment' => 'Cocok semi-teduh, hindari penyiraman berlebihan.'],
                    ['local_name' => 'Paku tanduk rusa', 'scientific_name' => 'Platycerium bifurcatum', 'planting_treatment' => 'Cocok ditempel pada papan/media khusus, perlu aliran udara.'],
                ],
            ],
            [
                'theme' => [
                    'theme_code'           => 'T06',
                    'theme_name'           => 'Tropical Peatland Adaptive Garden',
                    'primary_function'     => 'F1',
                    'orientation'          => 'horizontal',
                    'design_character'     => 'Taman tropis adaptif yang memanfaatkan tanaman toleran kelembapan dan media tanam terangkat.',
                    'description'          => 'Taman tropis adaptif terhadap karakter tanah gambut dan kelembapan tinggi.',
                    'lighting_requirement' => 'Semi-terbuka hingga matahari penuh',
                    'suitability_reason'   => 'Dirancang dengan pendekatan adaptasi terhadap karakter lahan gambut menggunakan bedengan, tanaman toleran kelembapan, serta drainase terkendali agar tidak mengeringkan gambut secara berlebihan (mencegah subsidensi dan risiko kebakaran).',
                    'hardscape_drainage'   => implode("\n", [
                        '- Raised bed dengan ketinggian sekitar 30-50 cm sesuai kondisi tapak.',
                        '- Boardwalk dari material komposit atau beton bertekstur.',
                        '- Drainase dangkal dengan pengendalian elevasi.',
                        '- Bak kontrol muka air.',
                        '- Geotekstil separator untuk memisahkan agregat dan tanah.',
                        '- Penggunaan material lokal yang tahan lembap.',
                        '- Hindari penggalian dalam dan pembuatan saluran yang menyebabkan pengeringan gambut.',
                    ]),
                    'maintenance_schedule' => json_encode([
                        ['kegiatan' => 'Penyiraman', 'frekuensi' => '2-3 kali/minggu sesuai hujan dan media'],
                        ['kegiatan' => 'Pemupukan', 'frekuensi' => '1 kali/2 bulan'],
                        ['kegiatan' => 'Pemangkasan', 'frekuensi' => '1 kali/bulan'],
                        ['kegiatan' => 'Pemeriksaan drainase', 'frekuensi' => '1 kali/minggu'],
                        ['kegiatan' => 'Pemeriksaan media dan pH', 'frekuensi' => '1 kali/3 bulan'],
                    ], JSON_UNESCAPED_UNICODE),
                    'maintenance_effort'   => '1-2 jam/minggu per 10 m2',
                    'key_advantage'        => 'Adaptif terhadap karakter tanah gambut',
                    'key_limitation'       => 'Perlu pengendalian muka air dan media',
                    'min_area'             => 35.00,
                    'max_area'             => null,
                ],
                'profile' => [
                    'c1_score'     => 3,
                    'c2_score'     => 2,
                    'c4_reference' => 5,
                    'c5_function'  => 'F1',
                ],
                'cost' => [
                    'soil_cost_min'      => 140000,
                    'soil_cost_max'      => 200000,
                    'plant_cost_min'     => 80000,
                    'plant_cost_max'     => 130000,
                    'hardscape_cost_min' => 140000,
                    'hardscape_cost_max' => 220000,
                    'labor_cost_min'     => 80000,
                    'labor_cost_max'     => 120000,
                    'total_cost_min'     => 440000,
                    'total_cost_max'     => 670000,
                ],
                'plants' => [
                    ['local_name' => 'Keladi hias', 'scientific_name' => 'Caladium bicolor', 'planting_treatment' => 'Menyukai kelembapan, cocok semi-teduh.'],
                    ['local_name' => 'Pakis sarang burung', 'scientific_name' => 'Asplenium nidus', 'planting_treatment' => 'Cocok kelembapan tinggi dan teduh, hindari genangan pada pangkal.'],
                    ['local_name' => 'Pandan hias', 'scientific_name' => 'Pandanus spp.', 'planting_treatment' => 'Pilih spesies sesuai ruang, toleran kondisi tropis lembap.'],
                    ['local_name' => 'Soka', 'scientific_name' => 'Ixora coccinea', 'planting_treatment' => 'Cocok untuk bedengan dengan media subur dan drainase baik.'],
                    ['local_name' => 'Melati air', 'scientific_name' => 'Echinodorus palaefolius', 'planting_treatment' => 'Cocok area basah dan tepi kolam, gunakan zona tanam terkontrol.'],
                    ['local_name' => 'Bunga kana', 'scientific_name' => 'Canna indica', 'planting_treatment' => 'Toleran hujan dan kelembapan, tetapi akar tetap memerlukan aerasi.'],
                ],
            ],
            [
                'theme' => [
                    'theme_code'           => 'T07',
                    'theme_name'           => 'Tropical Pollinator Garden',
                    'primary_function'     => 'F1',
                    'orientation'          => 'horizontal',
                    'design_character'     => 'Taman bunga tropis yang menarik kupu-kupu dan serangga penyerbuk.',
                    'description'          => 'Taman bunga tropis yang mendukung serangga penyerbuk.',
                    'lighting_requirement' => 'Matahari penuh hingga semi-terbuka',
                    'suitability_reason'   => 'Menggabungkan nilai estetika dan fungsi ekologis sebagai sumber nektar bagi serangga penyerbuk dengan spesies noninvasif dan tidak beracun. Pada tanah gambut, bedengan dan media tanam terkontrol digunakan untuk spesies yang sensitif terhadap keasaman ekstrem.',
                    'hardscape_drainage'   => implode("\n", [
                        '- Jalur taman menggunakan paving berpori.',
                        '- Batu koral sebagai elemen dekoratif.',
                        '- Area tanah terbuka untuk tanaman bunga.',
                        '- Tempat minum serangga dengan kedalaman dangkal dan batu pijakan.',
                        '- Hindari pestisida spektrum luas.',
                        '- Drainase bedengan diarahkan ke saluran resapan yang sesuai kondisi tanah.',
                    ]),
                    'maintenance_schedule' => json_encode([
                        ['kegiatan' => 'Penyiraman', 'frekuensi' => '3-4 kali/minggu'],
                        ['kegiatan' => 'Pemupukan', 'frekuensi' => '1 kali/bulan'],
                        ['kegiatan' => 'Pemangkasan bunga', 'frekuensi' => '1 kali/minggu'],
                        ['kegiatan' => 'Pengendalian gulma', 'frekuensi' => '1 kali/minggu'],
                        ['kegiatan' => 'Pemeriksaan hama', 'frekuensi' => '1 kali/minggu'],
                    ], JSON_UNESCAPED_UNICODE),
                    'maintenance_effort'   => '2-3 jam/minggu per 10 m2',
                    'key_advantage'        => 'Estetika dan mendukung penyerbuk',
                    'key_limitation'       => 'Membutuhkan pemangkasan bunga dan pengendalian gulma',
                    'min_area'             => 20.00,
                    'max_area'             => 35.00,
                ],
                'profile' => [
                    'c1_score'     => 5,
                    'c2_score'     => 3,
                    'c4_reference' => 4,
                    'c5_function'  => 'F1',
                ],
                'cost' => [
                    'soil_cost_min'      => 90000,
                    'soil_cost_max'      => 140000,
                    'plant_cost_min'     => 90000,
                    'plant_cost_max'     => 150000,
                    'hardscape_cost_min' => 100000,
                    'hardscape_cost_max' => 150000,
                    'labor_cost_min'     => 70000,
                    'labor_cost_max'     => 100000,
                    'total_cost_min'     => 350000,
                    'total_cost_max'     => 540000,
                ],
                'plants' => [
                    ['local_name' => 'Bunga pentas', 'scientific_name' => 'Pentas lanceolata', 'planting_treatment' => 'Menyukai matahari, berbunga baik pada media berdrainase baik.'],
                    ['local_name' => 'Bunga zinnia', 'scientific_name' => 'Zinnia elegans', 'planting_treatment' => 'Tahan panas, sensitif terhadap kelembapan berlebih pada daun.'],
                    ['local_name' => 'Bunga soka', 'scientific_name' => 'Ixora coccinea', 'planting_treatment' => 'Adaptif terhadap iklim tropis, media sedikit asam.'],
                    ['local_name' => 'Bunga salvia', 'scientific_name' => 'Salvia splendens', 'planting_treatment' => 'Cocok matahari hingga semi-teduh, hindari akar tergenang.'],
                    ['local_name' => 'Bunga pukul delapan', 'scientific_name' => 'Turnera subulata', 'planting_treatment' => 'Menyukai matahari, relatif mudah tumbuh.'],
                    ['local_name' => 'Kenikir', 'scientific_name' => 'Cosmos caudatus', 'planting_treatment' => 'Cocok matahari, dapat digunakan sebagai tanaman berbunga dan pangan.'],
                ],
            ],
        ];

        $this->db->transBegin();
        try {
            $themeTable   = $this->db->table('spk_themes');
            $profileTable = $this->db->table('theme_profiles');
            $costTable    = $this->db->table('theme_costs');
            $plantTable   = $this->db->table('theme_plants');

            foreach ($themesData as $entry) {
                $themeRow = $entry['theme'];
                $existing = $themeTable->where('theme_code', $themeRow['theme_code'])->get()->getRowArray();

                if ($existing) {
                    $themeId = (int) $existing['id'];
                    $themeTable->where('id', $themeId)->update(array_merge($themeRow, [
                        'updated_at' => $now,
                    ]));
                } else {
                    $themeTable->insert(array_merge($themeRow, [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                    $themeId = (int) $this->db->insertID();
                }

                // Upsert theme_profiles
                $profilePayload = array_merge($entry['profile'], [
                    'theme_id'   => $themeId,
                    'updated_at' => $now,
                ]);
                $existingProfile = $profileTable->where('theme_id', $themeId)->get()->getRowArray();
                if ($existingProfile) {
                    $profileTable->where('id', $existingProfile['id'])->update($profilePayload);
                } else {
                    $profilePayload['created_at'] = $now;
                    $profileTable->insert($profilePayload);
                }

                // Upsert theme_costs
                $costPayload = array_merge($entry['cost'], [
                    'theme_id'         => $themeId,
                    'price_source'     => $priceSource,
                    'price_updated_at' => $priceUpdatedAt,
                    'updated_at'       => $now,
                ]);
                $existingCost = $costTable->where('theme_id', $themeId)->get()->getRowArray();
                if ($existingCost) {
                    $costTable->where('id', $existingCost['id'])->update($costPayload);
                } else {
                    $costPayload['created_at'] = $now;
                    $costTable->insert($costPayload);
                }

                // Replace theme_plants for this theme cleanly
                $plantTable->where('theme_id', $themeId)->delete();
                $plantRows = [];
                foreach ($entry['plants'] as $plant) {
                    $plantRows[] = [
                        'theme_id'           => $themeId,
                        'local_name'         => $plant['local_name'],
                        'scientific_name'    => $plant['scientific_name'],
                        'planting_treatment' => $plant['planting_treatment'],
                        'created_at'         => $now,
                        'updated_at'         => $now,
                    ];
                }
                if (!empty($plantRows)) {
                    $plantTable->insertBatch($plantRows);
                }
            }

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Gagal menjalankan SpkTropicalThemesSeeder; transaksi dibatalkan.');
            }
            $this->db->transCommit();
        } catch (Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }
}
