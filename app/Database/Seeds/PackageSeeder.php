<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $packages = [
            [
                'name'        => 'Paket Taman Minimalis & Landscape',
                'category'    => 'Pembuatan & Perawatan Taman',
                'price'       => 6200000.00,
                'image_url'   => 'https://images.unsplash.com/photo-1558904541-efa843a96f0f?q=80&w=600&auto=format&fit=crop',
                'description' => 'Pembuatan taman landscape minimalis modern untuk halaman rumah dan bangunan di Pontianak. Termasuk perataan tanah merah subur, penanaman rumput, tanaman hias pilihan, serta batu pijakan (stepping stone). [Estimasi Harga Awal - Dapat Disesuaikan Luas Lahan]',
                'included_items' => json_encode([
                    ['nama' => 'Rumput Gajah Mini', 'qty' => 20, 'satuan' => 'm2', 'harga' => 30000],
                    ['nama' => 'Pucuk Merah', 'qty' => 10, 'satuan' => 'polybag', 'harga' => 25000],
                    ['nama' => 'Stepping Stone', 'qty' => 8, 'satuan' => 'pcs', 'harga' => 45000],
                    ['nama' => 'Tanah Merah Subur', 'qty' => 2, 'satuan' => 'm3', 'harga' => 220000],
                    ['nama' => 'Jasa Pembuatan Taman', 'qty' => 20, 'satuan' => 'm2', 'harga' => 75000],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'        => 'Paket Taman Kering & Indoor/Outdoor',
                'category'    => 'Pembuatan & Perawatan Taman',
                'price'       => 4500000.00,
                'image_url'   => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=600&auto=format&fit=crop',
                'description' => 'Desain dan pembuatan taman kering estetik yang bersih dan hemat perawatan (low maintenance) untuk area indoor, void dalam rumah, maupun semi-outdoor dengan perpaduan batu koral hias, bromelia, agave, dan sansevieria. [Estimasi Harga Awal - Dapat Disesuaikan]',
                'included_items' => json_encode([
                    ['nama' => 'Batu Koral Putih', 'qty' => 6, 'satuan' => 'karung', 'harga' => 100000],
                    ['nama' => 'Batu Koral Hitam', 'qty' => 4, 'satuan' => 'karung', 'harga' => 110000],
                    ['nama' => 'Agave', 'qty' => 3, 'satuan' => 'pohon', 'harga' => 75000],
                    ['nama' => 'Bromelia', 'qty' => 5, 'satuan' => 'pot', 'harga' => 45000],
                    ['nama' => 'Sansevieria', 'qty' => 6, 'satuan' => 'pot', 'harga' => 35000],
                    ['nama' => 'Jasa Pembuatan Taman', 'qty' => 10, 'satuan' => 'm2', 'harga' => 75000],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'        => 'Paket Perawatan Taman Berkala',
                'category'    => 'Pembuatan & Perawatan Taman',
                'price'       => 850000.00,
                'image_url'   => 'https://images.unsplash.com/photo-1598902108854-10e335adac99?q=80&w=600&auto=format&fit=crop',
                'description' => 'Layanan perawatan dan pemeliharaan taman rutin oleh tim Mitra Rizki meliputi pemangkasan rumput, pembentukan tajuk tanaman hias, pembersihan gulma, pemupukan organik/NPK, dan pengecekan kesehatan tanaman. [Estimasi Tarif Awal per Kunjungan/Bulanan]',
                'included_items' => json_encode([
                    ['nama' => 'Pupuk Kompos', 'qty' => 4, 'satuan' => 'karung', 'harga' => 25000],
                    ['nama' => 'Pupuk NPK', 'qty' => 2, 'satuan' => 'Kg', 'harga' => 22000],
                    ['nama' => 'Jasa Perawatan Taman', 'qty' => 1, 'satuan' => 'kunjungan', 'harga' => 500000],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'        => 'Paket Vertical Garden (Taman Dinding)',
                'category'    => 'Vertical Garden',
                'price'       => 5500000.00,
                'image_url'   => 'https://images.unsplash.com/photo-1507484467459-0c84bc222237?q=80&w=600&auto=format&fit=crop',
                'description' => 'Instalasi Vertical Garden (Taman Dinding) baik menggunakan tanaman hidup maupun sintetis berkualitas tinggi. Solusi hijau estetik untuk dinding fasad, kafe, kantor, maupun halaman sempit di Pontianak. [Estimasi Harga Awal per Paket Luas Dasar]',
                'included_items' => json_encode([
                    ['nama' => 'Karpet Geotextile Vertical Garden', 'qty' => 6, 'satuan' => 'm2', 'harga' => 185000],
                    ['nama' => 'Modul Frame Vertical Garden', 'qty' => 6, 'satuan' => 'm2', 'harga' => 220000],
                    ['nama' => 'Philodendron', 'qty' => 30, 'satuan' => 'pot', 'harga' => 30000],
                    ['nama' => 'Calathea', 'qty' => 30, 'satuan' => 'pot', 'harga' => 35000],
                    ['nama' => 'Jasa Instalasi Vertical Garden', 'qty' => 6, 'satuan' => 'm2', 'harga' => 250000],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'        => 'Paket Kolam Koi & Relief (All Variasi)',
                'category'    => 'Pembuatan Kolam',
                'price'       => 9500000.00,
                'image_url'   => 'https://images.unsplash.com/photo-1519331379826-f10be5486c6f?q=80&w=600&auto=format&fit=crop',
                'description' => 'Pembuatan kolam berbagai variasi: Kolam Ikan Koi Minimalis, Kolam Batu Alam Andesit, hingga Kolam Relief & Tebing Air Terjun lengkap dengan instalasi pompa, sistem ruang filter air jernih, dan lampu sorot waterproof. [Estimasi Harga Awal - Menyesuaikan Dimensi Kolam]',
                'included_items' => json_encode([
                    ['nama' => 'Batu Alam Andesit', 'qty' => 10, 'satuan' => 'm2', 'harga' => 165000],
                    ['nama' => 'Batu Kali Belah', 'qty' => 3, 'satuan' => 'm3', 'harga' => 230000],
                    ['nama' => 'Pompa Kolam', 'qty' => 1, 'satuan' => 'unit', 'harga' => 650000],
                    ['nama' => 'Sistem Filter Kolam', 'qty' => 1, 'satuan' => 'set', 'harga' => 1250000],
                    ['nama' => 'Lampu Sorot Taman/Kolam Waterproof', 'qty' => 2, 'satuan' => 'pcs', 'harga' => 185000],
                    ['nama' => 'Jasa Pembuatan Kolam', 'qty' => 6, 'satuan' => 'm2', 'harga' => 650000],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'        => 'Paket Dekorasi Panggung & Acara',
                'category'    => 'Dekorasi Panggung & Event',
                'price'       => 3500000.00,
                'image_url'   => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=600&auto=format&fit=crop',
                'description' => 'Jasa dekorasi mini garden panggung untuk acara pemerintahan, wisuda, seminar, pernikahan, dan event korporat di Pontianak. Sudah termasuk penataan tanaman hias segar, rumput sintetis, spotlight taman, serta bongkar pasang. [Estimasi Tarif Awal per Paket Event]',
                'included_items' => json_encode([
                    ['nama' => 'Jasa Dekorasi Panggung Taman', 'qty' => 1, 'satuan' => 'paket', 'harga' => 2500000],
                    ['nama' => 'Rumput Sintetis Landscape', 'qty' => 6, 'satuan' => 'm2', 'harga' => 145000],
                    ['nama' => 'Lampu Sorot Taman/Kolam Waterproof', 'qty' => 2, 'satuan' => 'pcs', 'harga' => 185000],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'        => 'Paket Rental & Penataan Tanaman Indoor/Outdoor',
                'category'    => 'Penataan & Rental Tanaman',
                'price'       => 1500000.00,
                'image_url'   => 'https://images.unsplash.com/photo-1463936575829-25148e1db1b8?q=80&w=600&auto=format&fit=crop',
                'description' => 'Layanan sewa (rental) dan penataan tanaman hias indoor maupun outdoor lengkap dengan pot minimalis/terakota untuk mempercantik interior kantor, bank, hotel, dan ruang komersial, termasuk pergantian dan perawatan rutin. [Estimasi Tarif Awal Sewa Bulanan]',
                'included_items' => json_encode([
                    ['nama' => 'Jasa Rental Tanaman Hias', 'qty' => 15, 'satuan' => 'pot/bulan', 'harga' => 85000],
                    ['nama' => 'Pot Minimalis', 'qty' => 5, 'satuan' => 'pcs', 'harga' => 65000],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'        => 'Paket Bundling Tanaman Hias & Bibit Buah Unggul',
                'category'    => 'Tanaman Hias & Bibit Buah',
                'price'       => 1250000.00,
                'image_url'   => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?q=80&w=600&auto=format&fit=crop',
                'description' => 'Paket penjualan aneka tanaman hias daun/bunga serta bibit pohon buah unggul siap tanam (Mangga Harumanis, Durian, Kelengkeng, Jambu Kristal, Alpukat, Jeruk Sambal/Pontianak) lengkap dengan media tanam dan pupuk. [Estimasi Harga Awal Paket Bundling]',
                'included_items' => json_encode([
                    ['nama' => 'Mangga Harumanis', 'qty' => 2, 'satuan' => 'bibit', 'harga' => 65000],
                    ['nama' => 'Jambu Kristal', 'qty' => 2, 'satuan' => 'bibit', 'harga' => 55000],
                    ['nama' => 'Jeruk Sambal/Pontianak', 'qty' => 3, 'satuan' => 'bibit', 'harga' => 45000],
                    ['nama' => 'Kelengkeng Itoh', 'qty' => 2, 'satuan' => 'bibit', 'harga' => 85000],
                    ['nama' => 'Monstera', 'qty' => 2, 'satuan' => 'pohon', 'harga' => 85000],
                    ['nama' => 'Pupuk Kompos', 'qty' => 5, 'satuan' => 'karung', 'harga' => 25000],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $table = $this->db->table('packages');
        foreach ($packages as $pkg) {
            $existing = $table->where('name', $pkg['name'])->get()->getRowArray();
            if ($existing) {
                $table->where('id', $existing['id'])->update($pkg);
            } else {
                $table->insert($pkg);
            }
        }

        // Also seed default promotional banners if promos table is empty
        $promoTable = $this->db->table('promos');
        if ($promoTable->countAllResults() === 0) {
            $promos = [
                [
                    'title'       => 'MITRA RIZKI – Tukang Taman Pontianak',
                    'image_url'   => 'https://images.unsplash.com/photo-1558904541-efa843a96f0f?q=80&w=1000&auto=format&fit=crop',
                    'description' => 'Solusi Lengkap Pembuatan Taman, Vertical Garden, Kolam Variasi, Dekorasi Panggung & Rental Tanaman di Pontianak.',
                    'content'     => 'Percayakan keindahan ruang hijau rumah, kantor, dan acara Anda kepada MITRA RIZKI – TUKANG TAMAN PONTIANAK. Melayani survei lokasi, konsultasi desain, pembuatan taman kering/landscape, kolam koi & relief, hingga penjualan tanaman hias dan bibit buah unggul.',
                    'cta_label'   => 'Konsultasi via WhatsApp',
                    'cta_url'     => 'https://wa.me/62895618164691',
                    'sort_order'  => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'title'       => 'Spesialis Vertical Garden & Kolam Variasi Pontianak',
                    'image_url'   => 'https://images.unsplash.com/photo-1507484467459-0c84bc222237?q=80&w=1000&auto=format&fit=crop',
                    'description' => 'Hadirkan dinding hijau estetik dan kolam ikan koi menenangkan di hunian maupun tempat usaha Anda.',
                    'content'     => 'Layanan pengerjaan Vertical Garden (Tanaman Hidup & Sintetis) serta pembuatan kolam berbagai variasi lengkap dengan sistem filtrasi air jernih oleh tenaga ahli berpengalaman di Kota Pontianak dan sekitarnya.',
                    'cta_label'   => 'Hubungi Mitra Rizki',
                    'cta_url'     => 'https://wa.me/62895618164691',
                    'sort_order'  => 2,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ];
            $promoTable->insertBatch($promos);
        }
    }
}
