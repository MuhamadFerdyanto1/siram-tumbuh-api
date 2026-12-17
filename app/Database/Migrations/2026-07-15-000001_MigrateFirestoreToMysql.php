<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MigrateFirestoreToMysql extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // 1. Create packages table (Modul Paket Layanan B2C)
        if (!$db->tableExists('packages')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'category' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'price' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '15,2',
                    'default'    => 0.00,
                ],
                'image_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'description' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'included_items' => [
                    'type' => 'JSON',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('category');
            $this->forge->createTable('packages', true);
        }

        // 2. Create promos table (Modul Banner Promo B2C)
        if (!$db->tableExists('promos')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'title' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                ],
                'image_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'description' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'content' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'cta_label' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'cta_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'sort_order' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('sort_order');
            $this->forge->createTable('promos', true);
        }

        // 3. Alter users table: support role 'client', nullable email/password_hash for clients, add address & position
        $userFields = $db->getFieldNames('users');
        $db->query("ALTER TABLE `users` MODIFY COLUMN `email` VARCHAR(100) NULL");
        $db->query("ALTER TABLE `users` MODIFY COLUMN `password_hash` VARCHAR(255) NULL");
        $db->query("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('worker','supervisor','admin','client') NOT NULL DEFAULT 'client'");

        if (!in_array('address', $userFields)) {
            $this->forge->addColumn('users', [
                'address' => [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'phone',
                ],
            ]);
        }
        if (!in_array('position', $userFields)) {
            $this->forge->addColumn('users', [
                'position' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'role',
                ],
            ]);
        }

        // 4. Alter projects table: ensure bukti_pembayaran exists
        $projectFields = $db->getFieldNames('projects');
        if (!in_array('bukti_pembayaran', $projectFields)) {
            $this->forge->addColumn('projects', [
                'bukti_pembayaran' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'is_archived',
                ],
            ]);
        }

        // 5. Alter assignments table (Modul Jadwal Lapangan & Penugasan)
        $assignmentFields = $db->getFieldNames('assignments');
        $db->query("ALTER TABLE `assignments` MODIFY COLUMN `worker_id` INT UNSIGNED NULL");
        $db->query("ALTER TABLE `assignments` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'Belum Mulai'");

        if (!in_array('nama_proyek', $assignmentFields)) {
            $this->forge->addColumn('assignments', [
                'nama_proyek' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                    'after'      => 'project_id',
                ],
            ]);
        }
        if (!in_array('tugas', $assignmentFields)) {
            $this->forge->addColumn('assignments', [
                'tugas' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'assigned_date',
                ],
            ]);
        }
        if (!in_array('tim', $assignmentFields)) {
            $this->forge->addColumn('assignments', [
                'tim' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'tugas',
                ],
            ]);
        }

        // 6. Alter progress_updates table (Modul Laporan Harian & BHP)
        $progressFields = $db->getFieldNames('progress_updates');
        if (!in_array('assignment_id', $progressFields)) {
            $this->forge->addColumn('progress_updates', [
                'assignment_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'project_id',
                ],
            ]);
        }
        if (!in_array('nama_klien', $progressFields)) {
            $this->forge->addColumn('progress_updates', [
                'nama_klien' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                    'after'      => 'project_id',
                ],
            ]);
        }
        if (!in_array('workers_count', $progressFields)) {
            $this->forge->addColumn('progress_updates', [
                'workers_count' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 1,
                    'after'      => 'progress_percentage',
                ],
            ]);
        }
        if (!in_array('materials', $progressFields)) {
            $this->forge->addColumn('progress_updates', [
                'materials' => [
                    'type'  => 'JSON',
                    'null'  => true,
                    'after' => 'photos',
                ],
            ]);
        }
        if (!in_array('status', $progressFields)) {
            $this->forge->addColumn('progress_updates', [
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Pending', 'Disetujui'],
                    'default'    => 'Pending',
                    'after'      => 'materials',
                ],
            ]);
        }
        if (!in_array('approved_at', $progressFields)) {
            $this->forge->addColumn('progress_updates', [
                'approved_at' => [
                    'type'  => 'DATETIME',
                    'null'  => true,
                    'after' => 'status',
                ],
            ]);
        }
        if (!in_array('created_by', $progressFields)) {
            $this->forge->addColumn('progress_updates', [
                'created_by' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'approved_at',
                ],
            ]);
        }

        // 7. Create inventory_movements table (Riwayat Perubahan Stok BHP)
        if (!$db->tableExists('inventory_movements')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'inventory_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'project_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'progress_update_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'type' => [
                    'type'       => 'ENUM',
                    'constraint' => ['in', 'out', 'adjustment'],
                    'default'    => 'out',
                ],
                'qty' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'stock_before' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'stock_after' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'notes' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('inventory_id');
            $this->forge->addKey('progress_update_id');
            $this->forge->createTable('inventory_movements', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('inventory_movements', true);
        $this->forge->dropTable('promos', true);
        $this->forge->dropTable('packages', true);
    }
}
