<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UserSeeder');
        $this->call('CatalogSeeder');
        $this->call('PackageSeeder');
        $this->call('SpkSawSeeder');
        if ($this->db->tableExists('spk_themes')) {
            $this->call('SpkTropicalThemesSeeder');
        }

        $now = date('Y-m-d H:i:s');

        // 1. Seed Demo Testimonials (Konteks Pontianak & Kalimantan Barat)
        $testiTable = $this->db->table('testimonials');
        $testiTable->truncate();
        $testimonials = [
            [
                'title'         => 'Pembuatan Taman & Kolam Koi – Pontianak Selatan (Demo)',
                'ig_url'        => 'https://www.instagram.com/p/C8aMvHCkrXN/',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1519331379826-f10be5486c6f?q=80&w=600&auto=format&fit=crop',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'title'         => 'Vertical Garden Cafe – Pontianak Kota (Demo)',
                'ig_url'        => 'https://www.instagram.com/p/C6dYwEGasN2/',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1507484467459-0c84bc222237?q=80&w=600&auto=format&fit=crop',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'title'         => 'Dekorasi Panggung & Rental Tanaman – Kubu Raya (Demo)',
                'ig_url'        => 'https://www.instagram.com/p/C7cZwDFbsM1/',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=600&auto=format&fit=crop',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'title'         => 'Taman Kering Minimalis – Pontianak Tenggara (Demo)',
                'ig_url'        => 'https://www.instagram.com/p/C9bXyCDasL9/',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=600&auto=format&fit=crop',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];
        $testiTable->insertBatch($testimonials);

        // 2. Seed Initial Inventory (Stok Gudang & Alat Kerja Mitra Rizki)
        $invTable = $this->db->table('inventory');
        if ($invTable->countAllResults() === 0) {
            $inventoryItems = [
                ['nama' => 'Mesin Potong Rumput Gendong', 'kategori' => 'Alat Kerja', 'jumlah' => 4, 'harga' => 1850000, 'satuan' => 'unit', 'kondisi' => 'Bagus', 'lokasi' => 'Gudang Utama', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Gunting Pangkas Tanaman & Dahan', 'kategori' => 'Alat Kerja', 'jumlah' => 10, 'harga' => 120000, 'satuan' => 'pcs', 'kondisi' => 'Bagus', 'lokasi' => 'Gudang Utama', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Cangkul & Sekop Taman', 'kategori' => 'Alat Kerja', 'jumlah' => 12, 'harga' => 95000, 'satuan' => 'pcs', 'kondisi' => 'Bagus', 'lokasi' => 'Gudang Utama', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Gerobak Sorong (Artco)', 'kategori' => 'Alat Kerja', 'jumlah' => 3, 'harga' => 550000, 'satuan' => 'unit', 'kondisi' => 'Bagus', 'lokasi' => 'Gudang Utama', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Pupuk Kompos Organik (Karung)', 'kategori' => 'Material BHP', 'jumlah' => 45, 'harga' => 25000, 'satuan' => 'karung', 'kondisi' => 'Bagus', 'lokasi' => 'Gudang Utama', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Pupuk NPK Mutiara (Kg)', 'kategori' => 'Material BHP', 'jumlah' => 30, 'harga' => 22000, 'satuan' => 'Kg', 'kondisi' => 'Bagus', 'lokasi' => 'Gudang Utama', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Batu Koral Putih Hias (Karung)', 'kategori' => 'Material BHP', 'jumlah' => 25, 'harga' => 100000, 'satuan' => 'karung', 'kondisi' => 'Bagus', 'lokasi' => 'Gudang Utama', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Karpet Geotextile Vertical Garden (m2)', 'kategori' => 'Material BHP', 'jumlah' => 40, 'harga' => 185000, 'satuan' => 'm2', 'kondisi' => 'Bagus', 'lokasi' => 'Gudang Utama', 'created_at' => $now, 'updated_at' => $now],
                ['nama' => 'Pot Terakota & Minimalis', 'kategori' => 'Material BHP', 'jumlah' => 50, 'harga' => 55000, 'satuan' => 'pcs', 'kondisi' => 'Bagus', 'lokasi' => 'Gudang Utama', 'created_at' => $now, 'updated_at' => $now],
            ];
            $invTable->insertBatch($inventoryItems);
        }

        // 3. Seed Initial Demo Projects & Schedules (Konteks Pontianak) if projects table is empty
        $projTable = $this->db->table('projects');
        if ($projTable->countAllResults() === 0) {
            $demoProjects = [
                [
                    'nama_klien'  => 'Bpk. H. Syarif Abdullah (Demo)',
                    'alamat'      => 'Jl. Ahmad Yani II, Sungai Raya, Kab. Kubu Raya, Kalimantan Barat',
                    'telepon'     => '081256001122',
                    'klien_email' => 'syarif.ptk@example.com',
                    'progress'    => 50.00,
                    'status'      => 'Sedang Dikerjakan',
                    'is_archived' => 0,
                    'survey'      => json_encode(['p' => 5, 'l' => 4, 'desain_2d_status' => 'approved']),
                    'timeline'    => json_encode(['survei' => date('Y-m-d', strtotime('-5 days')), 'desain' => date('Y-m-d', strtotime('-3 days')), 'lahan' => date('Y-m-d', strtotime('-1 day'))]),
                    'rabItems'    => json_encode([
                        ['kategori' => 'Tanaman & Rumput', 'nama' => 'Rumput Gajah Mini', 'sub_kategori' => 'Hijau, Tebal, Siap Tanam', 'qty' => 20, 'satuan' => 'm2', 'harga' => 30000, 'detail_qty' => 'Halaman Depan', 'keterangan' => ''],
                        ['kategori' => 'Tanaman & Rumput', 'nama' => 'Kamboja Fosil', 'sub_kategori' => 'Tinggi 2-3m', 'qty' => 1, 'satuan' => 'pohon', 'harga' => 1800000, 'detail_qty' => 'Focal Point Sudut', 'keterangan' => ''],
                        ['kategori' => 'Material (Hardscape)', 'nama' => 'Batu Alam Andesit', 'sub_kategori' => 'Kolam Koi Minimalis', 'qty' => 6, 'satuan' => 'm2', 'harga' => 165000, 'detail_qty' => 'Dinding Kolam', 'keterangan' => ''],
                        ['kategori' => 'Jasa & Operasional', 'nama' => 'Jasa Pembuatan Kolam', 'sub_kategori' => 'Kolam Koi Minimalis', 'qty' => 4, 'satuan' => 'm2', 'harga' => 650000, 'detail_qty' => '2x2m', 'keterangan' => ''],
                        ['kategori' => 'Jasa & Operasional', 'nama' => 'Jasa Pembuatan Taman', 'sub_kategori' => 'Penataan Landscape', 'qty' => 20, 'satuan' => 'm2', 'harga' => 75000, 'detail_qty' => 'Full Area', 'keterangan' => ''],
                    ]),
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'nama_klien'  => 'Manajemen Kopi Khatulistiwa (Demo)',
                    'alamat'      => 'Jl. Gajah Mada, Kec. Pontianak Selatan, Kota Pontianak',
                    'telepon'     => '085256005566',
                    'klien_email' => 'kopikhatulistiwa.ptk@example.com',
                    'progress'    => 0.00,
                    'status'      => 'Menunggu Survei',
                    'is_archived' => 0,
                    'survey'      => json_encode(['p' => 3, 'l' => 2, 'desain_2d_status' => 'pending']),
                    'timeline'    => json_encode([]),
                    'rabItems'    => json_encode([
                        ['kategori' => 'Material (Hardscape)', 'nama' => 'Karpet Geotextile Vertical Garden', 'sub_kategori' => 'Dinding Indoor Cafe', 'qty' => 6, 'satuan' => 'm2', 'harga' => 185000, 'detail_qty' => 'Dinding Utama 3x2m', 'keterangan' => ''],
                        ['kategori' => 'Material (Hardscape)', 'nama' => 'Modul Frame Vertical Garden', 'sub_kategori' => 'Rangka Besi', 'qty' => 6, 'satuan' => 'm2', 'harga' => 220000, 'detail_qty' => '3x2m', 'keterangan' => ''],
                        ['kategori' => 'Tanaman & Rumput', 'nama' => 'Philodendron', 'sub_kategori' => 'Tanaman Vertical Garden', 'qty' => 36, 'satuan' => 'pot', 'harga' => 30000, 'detail_qty' => '6 pot/m2', 'keterangan' => ''],
                        ['kategori' => 'Jasa & Operasional', 'nama' => 'Jasa Instalasi Vertical Garden', 'sub_kategori' => 'Pemasangan Lengkap', 'qty' => 6, 'satuan' => 'm2', 'harga' => 250000, 'detail_qty' => '', 'keterangan' => ''],
                    ]),
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ];
            $projTable->insertBatch($demoProjects);

            $firstProj = $projTable->orderBy('id', 'ASC')->get()->getRowArray();
            if ($firstProj) {
                $this->db->table('assignments')->insert([
                    'worker_id'     => null,
                    'project_id'    => $firstProj['id'],
                    'nama_proyek'   => $firstProj['nama_klien'],
                    'assigned_date' => date('Y-m-d', strtotime('+1 day')),
                    'tugas'         => 'Pemasangan Batu Andesit Kolam Koi & Penanaman Rumput Gajah Mini',
                    'tim'           => 'Tim Mandor A',
                    'status'        => 'Berjalan',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }
    }
}
