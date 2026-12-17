<?php

namespace App\Controllers\Api;

class Catalogs extends BaseApiController
{
    protected $modelName = 'App\Models\CatalogModel';
    protected $format    = 'json';

    public function __construct()
    {
        $this->model = new \App\Models\CatalogModel();
    }

    public function index()
    {
        return $this->sendResponse($this->model->findAll());
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if ($data) {
            return $this->sendResponse($data);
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
        return $this->sendError('Gagal menyimpan data', 400, $this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        if ($this->model->update($id, $data)) {
            return $this->sendResponse($data, 'Data berhasil diupdate', 200);
        }
        return $this->sendError('Gagal mengupdate data', 400, $this->model->errors());
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->sendResponse(['id' => $id], 'Data berhasil dihapus', 200);
        }
        return $this->sendError('Data tidak ditemukan', 404);
    }

    public function import()
    {
        $file = $this->request->getFile('excel');
        
        if (!$file || !$file->isValid()) {
            return $this->sendError('File excel tidak ditemukan atau tidak valid', 400);
        }

        $extension = $file->getClientExtension();
        if (!in_array($extension, ['xls', 'xlsx', 'csv'])) {
            return $this->sendError('Format file harus xls, xlsx, atau csv', 400);
        }

        try {
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($file->getTempName());
            $spreadsheet = $reader->load($file->getTempName());
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();
            $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
            
            $inserted = 0;
            $updated = 0;

            // Map headers to column index (1-based)
            $headerMap = [];
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $cellValue = strtolower(trim((string)$sheet->getCellByColumnAndRow($col, 1)->getValue()));
                if (empty($cellValue)) continue;
                
                if (str_contains($cellValue, 'nama') || str_contains($cellValue, 'material') || str_contains($cellValue, 'deskripsi') || str_contains($cellValue, 'item')) {
                    $headerMap['nama'] = $col;
                } elseif (str_contains($cellValue, 'sub') || str_contains($cellValue, 'varian') || str_contains($cellValue, 'spesifikasi') || str_contains($cellValue, 'ukuran')) {
                    $headerMap['sub_kategori'] = $col;
                } elseif (str_contains($cellValue, 'kategori') || str_contains($cellValue, 'kategori_induk')) {
                    $headerMap['kategori'] = $col;
                } elseif (str_contains($cellValue, 'satuan') || str_contains($cellValue, 'unit')) {
                    $headerMap['satuan'] = $col;
                } elseif (str_contains($cellValue, 'harga') || str_contains($cellValue, 'tarif') || str_contains($cellValue, 'price')) {
                    $headerMap['harga'] = $col;
                }
            }

            // Fallback default positioning if headers are not clear
            if (empty($headerMap['nama'])) {
                $headerMap = [
                    'nama' => 1,          // A
                    'kategori' => 2,      // B
                    'sub_kategori' => 3,  // C
                    'satuan' => 4,        // D
                    'harga' => 5,         // E
                ];
            }

            for ($row = 2; $row <= $highestRow; $row++) { // Asumsi baris 1 adalah header
                $nama = isset($headerMap['nama']) ? $sheet->getCellByColumnAndRow($headerMap['nama'], $row)->getValue() : null;
                if (empty($nama)) continue;

                $kategori = !empty($headerMap['kategori']) ? $sheet->getCellByColumnAndRow($headerMap['kategori'], $row)->getValue() : 'Lainnya';
                $sub_kategori = !empty($headerMap['sub_kategori']) ? $sheet->getCellByColumnAndRow($headerMap['sub_kategori'], $row)->getValue() : null;
                $satuan = !empty($headerMap['satuan']) ? $sheet->getCellByColumnAndRow($headerMap['satuan'], $row)->getValue() : 'pcs';
                $harga = !empty($headerMap['harga']) ? $sheet->getCellByColumnAndRow($headerMap['harga'], $row)->getValue() : 0;

                $data = [
                    'nama'         => trim((string)$nama),
                    'kategori'     => $kategori ? trim((string)$kategori) : 'Lainnya',
                    'sub_kategori' => $sub_kategori ? trim((string)$sub_kategori) : null,
                    'satuan'       => $satuan ? trim((string)$satuan) : 'pcs',
                    'harga'        => (int)preg_replace('/[^0-9]/', '', (string)$harga),
                ];

                // Cek apakah sudah ada di database berdasarkan nama dan sub_kategori
                $existing = $this->model
                    ->where('nama', $data['nama'])
                    ->where('sub_kategori', $data['sub_kategori'])
                    ->first();
                
                if ($existing) {
                    $this->model->update($existing['id'], $data);
                    $updated++;
                } else {
                    $this->model->insert($data);
                    $inserted++;
                }
            }

            return $this->sendResponse([
                'inserted' => $inserted,
                'updated'  => $updated
            ], "Import berhasil. Insert: $inserted, Update: $updated", 200);

        } catch (\Exception $e) {
            return $this->sendError('Terjadi kesalahan saat memproses excel: ' . $e->getMessage(), 500);
        }
    }
}
