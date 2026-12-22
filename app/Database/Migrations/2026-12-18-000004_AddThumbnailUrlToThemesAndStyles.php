<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddThumbnailUrlToThemesAndStyles extends Migration
{
    public function up()
    {
        if (!$this->db->fieldExists('thumbnail_url', 'spk_themes')) {
            $this->forge->addColumn('spk_themes', [
                'thumbnail_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'max_area',
                ],
            ]);
        }

        if (!$this->db->fieldExists('thumbnail_url', 'landscape_styles')) {
            $this->forge->addColumn('landscape_styles', [
                'thumbnail_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'slug',
                ],
            ]);
        }

        // Isi default thumbnail lokal yang sesuai untuk 7 tema katalog (hanya bila masih kosong)
        foreach (['T01', 'T02', 'T03', 'T04', 'T05', 'T06', 'T07'] as $code) {
            $this->db->table('spk_themes')
                ->where('theme_code', $code)
                ->where('thumbnail_url', null)
                ->update(['thumbnail_url' => "uploads/thumbnails/themes/{$code}.jpg"]);
        }

        // Isi default thumbnail lokal yang sesuai untuk 10 gaya desain adaptif (hanya bila masih kosong)
        foreach (['S01', 'S02', 'S03', 'S04', 'S05', 'S06', 'S07', 'S08', 'S09', 'S10'] as $code) {
            $this->db->table('landscape_styles')
                ->where('code', $code)
                ->where('thumbnail_url', null)
                ->update(['thumbnail_url' => "uploads/thumbnails/styles/{$code}.jpg"]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('thumbnail_url', 'spk_themes')) {
            $this->forge->dropColumn('spk_themes', 'thumbnail_url');
        }
        if ($this->db->fieldExists('thumbnail_url', 'landscape_styles')) {
            $this->forge->dropColumn('landscape_styles', 'thumbnail_url');
        }
    }
}
