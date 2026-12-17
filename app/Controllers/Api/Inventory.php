<?php

namespace App\Controllers\Api;

use App\Models\InventoryModel;

class Inventory extends BaseApiController
{
    protected $modelName = 'App\Models\InventoryModel';
    protected $format    = 'json';

    public function __construct()
    {
        $this->model = new InventoryModel();
    }

    public function index()
    {
        $items = $this->model->findAll();
        $db = \Config\Database::connect();

        $builder = $db->table('project_tools pt')
                      ->select('pt.inventory_id, pt.qty, p.nama_klien')
                      ->join('projects p', 'p.id = pt.project_id')
                      ->where('p.status !=', 'Selesai')
                      ->where('p.is_archived', 0);
        $borrowings = $builder->get()->getResultArray();

        $breakdownMap = [];
        foreach ($borrowings as $b) {
            $invId = $b['inventory_id'];
            if (!isset($breakdownMap[$invId])) {
                $breakdownMap[$invId] = ['borrowed_total' => 0, 'details' => []];
            }
            $breakdownMap[$invId]['borrowed_total'] += $b['qty'];
            $breakdownMap[$invId]['details'][] = [
                'project_name' => $b['nama_klien'],
                'qty'          => $b['qty'],
            ];
        }

        foreach ($items as &$item) {
            $invId = $item['id'];
            $borrowed = isset($breakdownMap[$invId]) ? $breakdownMap[$invId]['borrowed_total'] : 0;
            $item['sisa'] = max(0, $item['jumlah'] - $borrowed);
            $item['breakdown'] = isset($breakdownMap[$invId]) ? $breakdownMap[$invId]['details'] : [];
        }

        return $this->sendResponse($items, 'Daftar inventaris berhasil diambil', 200);
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if ($data) {
            return $this->sendResponse($data, 'Detail inventaris berhasil diambil', 200);
        }
        return $this->sendError('Data tidak ditemukan', 404);
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        if ($this->model->insert($data)) {
            $data['id'] = $this->model->getInsertID();
            return $this->sendResponse($data, 'Data berhasil disimpan', 201);
        }
        return $this->sendError('Gagal menyimpan inventaris', 400, $this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        if ($this->model->update($id, $data)) {
            return $this->sendResponse($data, 'Data berhasil diupdate', 200);
        }
        return $this->sendError('Gagal memperbarui inventaris', 400, $this->model->errors());
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->sendResponse(['id' => $id], 'Data berhasil dihapus', 200);
        }
        return $this->sendError('Data tidak ditemukan', 404);
    }
}
