<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropLegacySixThemeSpkTables extends Migration
{
    public function up()
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');

        // Drop foreign key from spk_dataset -> spk_results if present so spk_results can be removed cleanly
        if ($this->db->tableExists('spk_dataset')) {
            $fks = $this->db->query("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'spk_dataset'
                  AND REFERENCED_TABLE_NAME = 'spk_results'
            ")->getResultArray();

            foreach ($fks as $fk) {
                $name = $fk['CONSTRAINT_NAME'];
                $this->db->query("ALTER TABLE `spk_dataset` DROP FOREIGN KEY `{$name}`");
            }
            $this->db->table('spk_dataset')->truncate();
        }

        $this->forge->dropTable('spk_theme_scores', true);
        $this->forge->dropTable('spk_recipes', true);
        $this->forge->dropTable('spk_results', true);

        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }

    public function down()
    {
        // Legacy 6-theme tables are intentionally retired in favor of the 7 tropical themes schema.
    }
}
