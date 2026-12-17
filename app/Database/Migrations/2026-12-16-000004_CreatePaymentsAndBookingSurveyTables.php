<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsAndBookingSurveyTables extends Migration
{
    public function up()
    {
        // 1. Payments ledger (Midtrans Snap + Manual Transfer + Invoice Number)
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'project_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'invoice_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
            ],
            'order_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'method' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'midtrans_snap',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'verifying', 'paid', 'failed', 'expired', 'cancelled'],
                'default'    => 'pending',
            ],
            'proof_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'midtrans_transaction_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'midtrans_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'raw_payload' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'paid_at' => [
                'type' => 'DATETIME',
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
        $this->forge->addUniqueKey('invoice_number');
        $this->forge->addUniqueKey('order_id');
        $this->forge->addKey(['project_id', 'status']);
        $this->forge->addKey(['user_id', 'created_at']);
        $this->forge->addKey('paid_at');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('payments', true);

        // 2. Booking confirmation & Survey scheduling table
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'project_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'booking_status' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'confirmed', 'survey_scheduled', 'survey_completed', 'converted', 'cancelled'],
                'default'    => 'pending',
            ],
            'survey_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'surveyor_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'surveyor_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
            ],
            'survey_notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'documentation_photos' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'confirmed_at' => [
                'type' => 'DATETIME',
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
        $this->forge->addUniqueKey('project_id');
        $this->forge->addKey('booking_status');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('surveyor_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('booking_surveys', true);
    }

    public function down()
    {
        $this->forge->dropTable('booking_surveys', true);
        $this->forge->dropTable('payments', true);
    }
}
