<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SpkDatasetSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('spk_dataset')->truncate();

        // Data Latih Komprehensif untuk Pohon Keputusan C4.5 (6 Tema Layanan Mitra Rizki)
        // result_a: Taman Kering & Penataan Indoor
        // result_b: Taman Tropis Teduh
        // result_c: Taman Kering & Landscape Outdoor
        // result_d: Taman Landscape Hijau & Kebun Bibit Buah
        // result_e: Vertical Garden
        // result_f: Taman Landscape & Kolam Variasi

        $dataset = [
            // result_a: Taman Kering & Penataan Indoor (Sempit, Indoor, Teduh, Jarang)
            ['lokasi' => 'Indoor', 'cahaya' => 'Teduh', 'perawatan' => 'Jarang', 'luas_lahan' => 'Sempit', 'anggaran' => 'Ekonomis', 'fungsi' => 'Estetika Visual', 'result_id' => 'result_a'],
            ['lokasi' => 'Indoor', 'cahaya' => 'Teduh', 'perawatan' => 'Jarang', 'luas_lahan' => 'Sedang', 'anggaran' => 'Ekonomis', 'fungsi' => 'Estetika Visual', 'result_id' => 'result_a'],
            ['lokasi' => 'Indoor', 'cahaya' => 'Panas', 'perawatan' => 'Jarang', 'luas_lahan' => 'Sempit', 'anggaran' => 'Ekonomis', 'fungsi' => 'Estetika Visual', 'result_id' => 'result_a'],

            // result_b: Taman Tropis Teduh (Indoor/Outdoor, Sedang-Luas, Teduh, Sering)
            ['lokasi' => 'Indoor', 'cahaya' => 'Teduh', 'perawatan' => 'Sering', 'luas_lahan' => 'Sedang', 'anggaran' => 'Menengah', 'fungsi' => 'Area Bersantai Keluarga', 'result_id' => 'result_b'],
            ['lokasi' => 'Indoor', 'cahaya' => 'Teduh', 'perawatan' => 'Sering', 'luas_lahan' => 'Luas', 'anggaran' => 'Premium', 'fungsi' => 'Area Bersantai Keluarga', 'result_id' => 'result_b'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Teduh', 'perawatan' => 'Sering', 'luas_lahan' => 'Sedang', 'anggaran' => 'Menengah', 'fungsi' => 'Area Bersantai Keluarga', 'result_id' => 'result_b'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Teduh', 'perawatan' => 'Sering', 'luas_lahan' => 'Luas', 'anggaran' => 'Menengah', 'fungsi' => 'Area Bermain', 'result_id' => 'result_b'],

            // result_c: Taman Kering & Landscape Outdoor (Outdoor, Panas, Jarang)
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Jarang', 'luas_lahan' => 'Sempit', 'anggaran' => 'Ekonomis', 'fungsi' => 'Estetika Visual', 'result_id' => 'result_c'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Jarang', 'luas_lahan' => 'Sedang', 'anggaran' => 'Menengah', 'fungsi' => 'Estetika Visual', 'result_id' => 'result_c'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Jarang', 'luas_lahan' => 'Luas', 'anggaran' => 'Menengah', 'fungsi' => 'Area Bersantai Keluarga', 'result_id' => 'result_c'],

            // result_d: Taman Landscape Hijau & Kebun Bibit Buah (Outdoor, Panas, Luas, Sering)
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Sering', 'luas_lahan' => 'Luas', 'anggaran' => 'Ekonomis', 'fungsi' => 'Area Bermain', 'result_id' => 'result_d'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Sering', 'luas_lahan' => 'Luas', 'anggaran' => 'Menengah', 'fungsi' => 'Area Bermain', 'result_id' => 'result_d'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Sering', 'luas_lahan' => 'Sedang', 'anggaran' => 'Ekonomis', 'fungsi' => 'Area Bermain', 'result_id' => 'result_d'],

            // result_e: Vertical Garden (Lahan Sempit, Indoor/Outdoor, Estetika Visual, Menengah/Premium)
            ['lokasi' => 'Indoor', 'cahaya' => 'Teduh', 'perawatan' => 'Sering', 'luas_lahan' => 'Sempit', 'anggaran' => 'Menengah', 'fungsi' => 'Estetika Visual', 'result_id' => 'result_e'],
            ['lokasi' => 'Indoor', 'cahaya' => 'Teduh', 'perawatan' => 'Jarang', 'luas_lahan' => 'Sempit', 'anggaran' => 'Premium', 'fungsi' => 'Estetika Visual', 'result_id' => 'result_e'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Sering', 'luas_lahan' => 'Sempit', 'anggaran' => 'Menengah', 'fungsi' => 'Estetika Visual', 'result_id' => 'result_e'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Teduh', 'perawatan' => 'Jarang', 'luas_lahan' => 'Sempit', 'anggaran' => 'Menengah', 'fungsi' => 'Estetika Visual', 'result_id' => 'result_e'],

            // result_f: Taman Landscape & Kolam Variasi (Anggaran Menengah/Premium, Area Bersantai Keluarga)
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Sering', 'luas_lahan' => 'Sedang', 'anggaran' => 'Premium', 'fungsi' => 'Area Bersantai Keluarga', 'result_id' => 'result_f'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Sering', 'luas_lahan' => 'Luas', 'anggaran' => 'Premium', 'fungsi' => 'Area Bersantai Keluarga', 'result_id' => 'result_f'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Teduh', 'perawatan' => 'Sering', 'luas_lahan' => 'Sedang', 'anggaran' => 'Premium', 'fungsi' => 'Area Bersantai Keluarga', 'result_id' => 'result_f'],
            ['lokasi' => 'Outdoor', 'cahaya' => 'Panas', 'perawatan' => 'Sering', 'luas_lahan' => 'Sedang', 'anggaran' => 'Menengah', 'fungsi' => 'Area Bersantai Keluarga', 'result_id' => 'result_f'],
        ];

        $now = date('Y-m-d H:i:s');
        foreach ($dataset as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }

        $this->db->table('spk_dataset')->insertBatch($dataset);
    }
}
