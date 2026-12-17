<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SpkSawSeeder extends Seeder
{
    public function run()
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('spk_criteria')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        // 5 Kriteria SPK SAW 2-Tahap (Total Bobot Aktif C1 + C2 + C4 + C5 = 100%, C3 = Filter Anggaran)
        $this->db->table('spk_criteria')->insertBatch([
            [
                'id'     => 1,
                'name'   => 'C1 - Intensitas Cahaya',
                'type'   => 'benefit',
                'weight' => 25,
            ],
            [
                'id'     => 2,
                'name'   => 'C2 - Intensitas Perawatan',
                'type'   => 'cost',
                'weight' => 30,
            ],
            [
                'id'     => 3,
                'name'   => 'C3 - Anggaran Maksimal (Filter Kelayakan)',
                'type'   => 'cost',
                'weight' => 0,
            ],
            [
                'id'     => 4,
                'name'   => 'C4 - Kapasitas Luas Pengerjaan (Skala 1-5 dari Luas m²)',
                'type'   => 'benefit',
                'weight' => 20,
            ],
            [
                'id'     => 5,
                'name'   => 'C5 - Fungsi Utama Taman',
                'type'   => 'benefit',
                'weight' => 25,
            ],
        ]);
    }
}
