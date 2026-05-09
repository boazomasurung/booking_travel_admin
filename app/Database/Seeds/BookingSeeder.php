<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'booking_code' => 'BK-00000001',
                'schedule_id' => 1,
                'passenger_id' => 1,
                'user_id' => 1,
                'seat_count' => 1,
                'total_price' => 150000,
                'status' => 'confirmed',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'booking_code' => 'BK-00000002',
                'schedule_id' => 1,
                'passenger_id' => 2,
                'user_id' => 1,
                'seat_count' => 1,
                'total_price' => 150000,
                'status' => 'confirmed',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'booking_code' => 'BK-00000003',
                'schedule_id' => 3,
                'passenger_id' => 3,
                'user_id' => 2,
                'seat_count' => 2,
                'total_price' => 150000,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'booking_code' => 'BK-00000004',
                'schedule_id' => 4,
                'passenger_id' => 4,
                'user_id' => 1,
                'seat_count' => 2,
                'total_price' => 200000,
                'status' => 'completed',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('bookings')->insertBatch($data);
    }
}
