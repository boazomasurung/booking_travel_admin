<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PassengerSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'email' => 'budi@email.com',
                'id_number' => '3201234567890001',
                'gender' => 'L',
                'address' => 'Jl. Merdeka No. 10, Jakarta',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Siti Nurhaliza',
                'phone' => '082345678901',
                'email' => 'siti@email.com',
                'id_number' => '3201234567890002',
                'gender' => 'P',
                'address' => 'Jl. Sudirman No. 25, Bandung',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Ahmad Fauzi',
                'phone' => '083456789012',
                'email' => 'ahmad@email.com',
                'id_number' => '3201234567890003',
                'gender' => 'L',
                'address' => 'Jl. Diponegoro No. 5, Surabaya',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Dewi Lestari',
                'phone' => '084567890123',
                'email' => 'dewi@email.com',
                'id_number' => '3201234567890004',
                'gender' => 'P',
                'address' => 'Jl. Malioboro No. 15, Yogyakarta',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Rizky Pratama',
                'phone' => '085678901234',
                'email' => 'rizky@email.com',
                'id_number' => '3201234567890005',
                'gender' => 'L',
                'address' => 'Jl. Ahmad Yani No. 30, Semarang',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('passengers')->insertBatch($data);
    }
}
