<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProjectIdToProgressUpdates extends Migration
{
    public function up()
    {
        $this->forge->addColumn('progress_updates', [
            'project_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id'
            ]
        ]);
        
        // Coba drop foreign key jika ada, abaikan jika tidak ada (untuk keamanan)
        try {
            $this->forge->dropForeignKey('progress_updates', 'progress_updates_assignment_id_foreign');
        } catch (\Exception $e) {
            // Abaikan error jika FK tidak ada
        }
        
        $this->forge->dropColumn('progress_updates', 'assignment_id');
    }

    public function down()
    {
        $this->forge->addColumn('progress_updates', [
            'assignment_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ]
        ]);
        $this->forge->dropColumn('progress_updates', 'project_id');
    }
}
