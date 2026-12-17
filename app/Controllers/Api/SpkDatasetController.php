<?php

namespace App\Controllers\Api;

class SpkDatasetController extends BaseApiController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('spk_dataset');
        $builder->select('spk_dataset.*, spk_themes.theme_name as result_theme');
        $builder->join('spk_themes', 'spk_themes.theme_code = spk_dataset.result_id', 'left');
        $builder->orderBy('spk_dataset.id', 'DESC');
        
        $dataset = $builder->get()->getResultArray();
        
        return $this->sendResponse($dataset, 'Berhasil mengambil dataset latih');
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        
        if (!isset($data['lokasi']) || !isset($data['cahaya']) || !isset($data['perawatan']) || !isset($data['luas_lahan']) || !isset($data['anggaran']) || !isset($data['fungsi']) || !isset($data['result_id'])) {
            return $this->sendError('Semua kolom wajib diisi', 400);
        }

        $db = \Config\Database::connect();
        
        $insertData = [
            'lokasi' => $data['lokasi'],
            'cahaya' => $data['cahaya'],
            'perawatan' => $data['perawatan'],
            'luas_lahan' => $data['luas_lahan'],
            'anggaran' => $data['anggaran'],
            'fungsi' => $data['fungsi'],
            'result_id' => $data['result_id'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        $db->table('spk_dataset')->insert($insertData);
        $insertData['id'] = $db->insertID();

        return $this->sendResponse($insertData, 'Berhasil menambah data latih', 201);
    }

    public function delete($id = null)
    {
        if (!$id) return $this->sendError('ID tidak ditemukan', 400);

        $db = \Config\Database::connect();
        $db->table('spk_dataset')->where('id', $id)->delete();

        return $this->sendResponse(['id' => $id], 'Data latih berhasil dihapus');
    }

    public function getResults()
    {
        $db = \Config\Database::connect();
        $results = $db->table('spk_themes')->select('theme_code as id, theme_name as theme')->orderBy('theme_code', 'ASC')->get()->getResultArray();
        return $this->sendResponse($results, 'Berhasil mengambil daftar tema');
    }
}
