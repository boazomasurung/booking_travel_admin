<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'booking_id' => 1,
                'amount' => 150000,
                'payment_method' => 'Transfer Bank',
                'reference_number' => 'TRF-20260225-001',
                'status' => 'paid',
                'paid_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'booking_id' => 2,
                'amount' => 150000,
                'payment_method' => 'E-Wallet',
                'reference_number' => 'EW-20260225-002',
                'status' => 'paid',
                'paid_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'booking_id' => 3,
                'amount' => 150000,
                'payment_method' => 'Cash',
                'reference_number' => null,
                'status' => 'pending',
                'paid_at' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'booking_id' => 4,
                'amount' => 200000,
                'payment_method' => 'Transfer Bank',
                'reference_number' => 'TRF-20260225-003',
                'status' => 'paid',
                'paid_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('payments')->insertBatch($data);
    }
}
