<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Phase1CustomerExperienceTables extends Migration
{
    public function up()
    {
        // 1. Add avatar column to users table
        if (!$this->db->fieldExists('avatar', 'users')) {
            $this->forge->addColumn('users', [
                'avatar' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'address',
                ],
            ]);
        }

        // 2. Wishlists (per-user favorite tropical themes)
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'theme_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'theme_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('theme_id', 'spk_themes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('wishlists', true);

        // 3. Design revisions (preserves all versions; never deletes prior designs)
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
            'version' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 1,
            ],
            'design_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['uploaded', 'revision_requested', 'approved'],
                'default'    => 'uploaded',
            ],
            'customer_notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'admin_notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_by' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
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
        $this->forge->addKey(['project_id', 'version']);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('design_revisions', true);

        // 4. Project status history logs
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
            'old_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'null'       => true,
            ],
            'new_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'changed_by' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('project_id');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('project_status_logs', true);

        // 5. Customer Notifications
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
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
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'body' => [
                'type' => 'TEXT',
            ],
            'link_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'is_read' => [
                'type'    => 'TINYINT',
                'default' => 0,
            ],
            'read_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'is_read']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifications', true);

        // 6. Performance secondary indexes on existing hot tables
        $this->addIndexIfMissing('projects', 'idx_projects_klien_email', 'klien_email');
        $this->addIndexIfMissing('projects', 'idx_projects_status', 'status');
        $this->addIndexIfMissing('messages', 'idx_messages_project_id', 'project_id');
        $this->addIndexIfMissing('messages', 'idx_messages_customer_name', 'customer_name');
        $this->addIndexIfMissing('progress_updates', 'idx_progress_project_id', 'project_id');
        $this->addIndexIfMissing('catalogs', 'idx_catalogs_kategori', 'kategori');
    }

    public function down()
    {
        $this->dropIndexIfExists('catalogs', 'idx_catalogs_kategori');
        $this->dropIndexIfExists('progress_updates', 'idx_progress_project_id');
        $this->dropIndexIfExists('messages', 'idx_messages_customer_name');
        $this->dropIndexIfExists('messages', 'idx_messages_project_id');
        $this->dropIndexIfExists('projects', 'idx_projects_status');
        $this->dropIndexIfExists('projects', 'idx_projects_klien_email');

        $this->forge->dropTable('notifications', true);
        $this->forge->dropTable('project_status_logs', true);
        $this->forge->dropTable('design_revisions', true);
        $this->forge->dropTable('wishlists', true);

        if ($this->db->fieldExists('avatar', 'users')) {
            $this->forge->dropColumn('users', 'avatar');
        }
    }

    private function addIndexIfMissing(string $table, string $indexName, string $column): void
    {
        $exists = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName])->getNumRows() > 0;
        if (!$exists && $this->db->fieldExists($column, $table)) {
            $this->db->query("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` (`{$column}`)");
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        $exists = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName])->getNumRows() > 0;
        if ($exists) {
            $this->db->query("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }
    }
}
