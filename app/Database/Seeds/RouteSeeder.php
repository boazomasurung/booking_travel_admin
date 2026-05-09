<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RouteSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'origin' => 'Jakarta',
                'destination' => 'Bandung',
                'distance_km' => 150,
                'base_price' => 150000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'origin' => 'Surabaya',
                'destination' => 'Malang',
                'distance_km' => 90,
                'base_price' => 75000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'origin' => 'Yogyakarta',
                'destination' => 'Semarang',
                'distance_km' => 120,
                'base_price' => 100000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'origin' => 'Jakarta',
                'destination' => 'Semarang',
                'distance_km' => 450,
                'base_price' => 300000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'origin' => 'Bandung',
                'destination' => 'Garut',
                'distance_km' => 65,
                'base_price' => 50000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('routes')->insertBatch($data);
    }
}
