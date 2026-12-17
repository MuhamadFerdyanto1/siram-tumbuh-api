<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table            = 'packages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'category',
        'price',
        'image_url',
        'description',
        'included_items',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'included_items' => '?json-array',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'name'     => 'required|min_length[3]|max_length[150]',
        'category' => 'required|max_length[100]',
        'price'    => 'required|numeric|greater_than_equal_to[0]',
    ];
    protected $validationMessages = [
        'name' => [
            'required' => 'Nama paket layanan wajib diisi.',
        ],
        'category' => [
            'required' => 'Kategori layanan wajib dipilih.',
        ],
        'price' => [
            'required' => 'Harga paket wajib diisi.',
            'numeric'  => 'Harga harus berupa angka yang valid.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
