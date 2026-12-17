<?php

namespace App\Controllers\Api;

use CodeIgniter\Controller;
use App\Libraries\C45Algorithm;

class SpkBuilder extends BaseApiController
{
    private $attributeQuestions = [
        'lokasi' => 'Di mana lokasi lahan Anda?',
        'cahaya' => 'Bagaimana intensitas cahaya matahari di lahan tersebut?',
        'perawatan' => 'Seberapa sering Anda dapat menyiram/merawat taman?',
        'luas_lahan' => 'Bagaimana perkiraan ukuran lahan yang akan dijadikan taman?',
        'anggaran' => 'Bagaimana preferensi anggaran (budget) Anda untuk taman ini?',
        'fungsi' => 'Apa fungsi utama dari taman yang Anda inginkan?',
    ];

    public function generate()
    {
        $db = \Config\Database::connect();
        $dataset = $db->table('spk_dataset')->get()->getResultArray();

        if (empty($dataset)) {
            return $this->sendError('Dataset kosong, tidak bisa membentuk pohon.', 400);
        }

        $attributes = ['lokasi', 'cahaya', 'perawatan', 'luas_lahan', 'anggaran', 'fungsi'];
        $target = 'result_id';

        $c45 = new C45Algorithm($dataset, $attributes, $target);
        $tree = $c45->buildTree();

        if (!$tree) {
            return $this->sendError('Gagal membentuk pohon keputusan.', 500);
        }

        // Mulai transaksi untuk menimpa aturan lama
        $db->transStart();
        
        $db->table('spk_options')->truncate();
        
        // Hapus semua node dari database (menggunakan delete agar foreign key options kalau ada ikut terhapus atau kosong)
        $db->table('spk_nodes')->emptyTable();

        $this->nodesToInsert = [];
        $this->optionsToInsert = [];
        $this->nodeCounter = 1;

        $this->traverseAndSave($tree, true);

        if (!empty($this->nodesToInsert)) {
            $db->table('spk_nodes')->insertBatch($this->nodesToInsert);
        }
        if (!empty($this->optionsToInsert)) {
            $db->table('spk_options')->insertBatch($this->optionsToInsert);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->sendError('Gagal menyimpan pohon keputusan ke database.', 500);
        }

        return $this->sendResponse(['tree' => $tree], 'Pohon keputusan (C4.5) berhasil di-generate dan disimpan ke database.', 200);
    }

    private $nodesToInsert = [];
    private $optionsToInsert = [];
    private $nodeCounter = 1;

    private function traverseAndSave($treeNode, $isRoot = false)
    {
        if ($treeNode['type'] === 'result') {
            return $treeNode['value']; // Mengembalikan ID hasil akhir (misal: result_a)
        }

        // Ini adalah sebuah Node (Pertanyaan)
        $nodeId = 'n' . $this->nodeCounter++;
        $attribute = $treeNode['attribute'];
        $question = $this->attributeQuestions[$attribute] ?? "Apa $attribute Anda?";

        $this->nodesToInsert[] = [
            'id' => $nodeId,
            'question' => $question,
            'is_root' => $isRoot,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        foreach ($treeNode['children'] as $optionText => $childNode) {
            $nextNode = $this->traverseAndSave($childNode, false);
            
            $this->optionsToInsert[] = [
                'node_id' => $nodeId,
                'text' => $optionText,
                'next_node' => $nextNode
            ];
        }

        return $nodeId;
    }
}
