<?php

namespace App\Models;

use CodeIgniter\Model;

class PassengerModel extends Model
{
    protected $table = 'passengers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'phone', 'email', 'id_number', 'gender', 'address'];

    protected $validationRules = [
        'name' => 'required|max_length[150]',
        'phone' => 'permit_empty|max_length[20]',
        'email' => 'permit_empty|valid_email|max_length[255]',
        'gender' => 'required|in_list[L,P]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Nama penumpang harus diisi.',
        ],
    ];
}
