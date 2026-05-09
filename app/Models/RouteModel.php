<?php

namespace App\Models;

use CodeIgniter\Model;

class RouteModel extends Model
{
    protected $table = 'routes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['origin', 'destination', 'distance_km', 'base_price'];

    protected $validationRules = [
        'origin' => 'required|max_length[100]',
        'destination' => 'required|max_length[100]',
        'distance_km' => 'required|integer|greater_than[0]',
        'base_price' => 'required|integer|greater_than[0]',
    ];

    protected $validationMessages = [
        'origin' => [
            'required' => 'Kota asal harus diisi.',
        ],
        'destination' => [
            'required' => 'Kota tujuan harus diisi.',
        ],
        'base_price' => [
            'required' => 'Harga dasar harus diisi.',
            'greater_than' => 'Harga dasar harus lebih dari 0.',
        ],
    ];
}
