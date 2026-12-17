<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProjectToolsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'inventory_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'qty'          => ['type' => 'INT', 'constraint' => 11],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('inventory_id', 'inventory', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('project_tools');
    }

    public function down()
    {
        $this->forge->dropTable('project_tools');
    }
}
