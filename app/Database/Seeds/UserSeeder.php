<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $users = [
            // 1. Default Admin Accounts
            [
                'name'          => 'Admin Mitra Rizki',
                'email'         => 'admin@mitrarizki.com',
                'phone'         => '0895618164691',
                'address'       => 'Jl. Parit Demang, Parit Tokaya, Kec. Pontianak Selatan, Kota Pontianak, Kalimantan Barat 78115',
                'role'          => 'admin',
                'position'      => 'Pemilik & Administrator',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Owner Mitra Rizki',
                'email'         => 'admin@siramtumbuh.com',
                'phone'         => '0895618164691',
                'address'       => 'Jl. Parit Demang, Parit Tokaya, Pontianak Selatan',
                'role'          => 'admin',
                'position'      => 'Administrator',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            // 2. Demo Workers (Tim Lapangan Pontianak)
            [
                'name'          => 'Hendra Saputra',
                'email'         => 'hendra.mandor@mitrarizki.com',
                'phone'         => '081256789011',
                'address'       => 'Jl. Purnama, Pontianak Selatan',
                'role'          => 'worker',
                'position'      => 'Mandor Lapangan & Spesialis Kolam',
                'password_hash' => password_hash('worker123', PASSWORD_DEFAULT),
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Rizky Pratama',
                'email'         => 'rizky.taman@mitrarizki.com',
                'phone'         => '081345678922',
                'address'       => 'Jl. Tanjung Raya II, Pontianak Timur',
                'role'          => 'worker',
                'position'      => 'Spesialis Vertical Garden & Landscape',
                'password_hash' => password_hash('worker123', PASSWORD_DEFAULT),
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Dedi Kurniawan',
                'email'         => 'dedi.rawat@mitrarizki.com',
                'phone'         => '085245678933',
                'address'       => 'Jl. Sungai Raya Dalam, Kubu Raya',
                'role'          => 'worker',
                'position'      => 'Tim Perawatan & Rental Tanaman',
                'password_hash' => password_hash('worker123', PASSWORD_DEFAULT),
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            // 3. Demo Clients (Wilayah Pontianak & Kubu Raya - Data Demonstrasi)
            [
                'name'          => 'Bpk. H. Syarif Abdullah (Demo)',
                'email'         => 'syarif.ptk@example.com',
                'phone'         => '081256001122',
                'address'       => 'Jl. Ahmad Yani II, Sungai Raya, Kab. Kubu Raya, Kalimantan Barat',
                'role'          => 'client',
                'position'      => null,
                'password_hash' => password_hash('client123', PASSWORD_DEFAULT),
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Ibu Drg. Ratna Sari (Demo)',
                'email'         => 'ratna.pontianak@example.com',
                'phone'         => '081356003344',
                'address'       => 'Jl. Sultan Abdurrahman, Kec. Pontianak Kota, Kota Pontianak',
                'role'          => 'client',
                'position'      => null,
                'password_hash' => password_hash('client123', PASSWORD_DEFAULT),
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Manajemen Kopi Khatulistiwa (Demo)',
                'email'         => 'kopikhatulistiwa.ptk@example.com',
                'phone'         => '085256005566',
                'address'       => 'Jl. Gajah Mada, Kec. Pontianak Selatan, Kota Pontianak',
                'role'          => 'client',
                'position'      => null,
                'password_hash' => password_hash('client123', PASSWORD_DEFAULT),
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $table = $this->db->table('users');
        foreach ($users as $u) {
            $existing = $table->where('email', $u['email'])->get()->getRowArray();
            if ($existing) {
                $table->where('id', $existing['id'])->update($u);
            } else {
                $table->insert($u);
            }
        }
    }
}
