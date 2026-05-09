<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'route_id' => 1,
                'departure_date' => '2026-03-01',
                'departure_time' => '07:00:00',
                'vehicle_name' => 'Bus Eksekutif A1',
                'seat_capacity' => 40,
                'required|integer' => 38,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'route_id' => 1,
                'departure_date' => '2026-03-01',
                'departure_time' => '14:00:00',
                'vehicle_name' => 'Bus Eksekutif A2',
                'seat_capacity' => 40,
                'required|integer' => 40,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'route_id' => 2,
                'departure_date' => '2026-03-02',
                'departure_time' => '08:30:00',
                'vehicle_name' => 'Minibus B1',
                'seat_capacity' => 15,
                'required|integer' => 13,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'route_id' => 3,
                'departure_date' => '2026-03-03',
                'departure_time' => '06:00:00',
                'vehicle_name' => 'Bus VIP C1',
                'seat_capacity' => 30,
                'required|integer' => 28,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'route_id' => 4,
                'departure_date' => '2026-03-01',
                'departure_time' => '20:00:00',
                'vehicle_name' => 'Bus Sleeper D1',
                'seat_capacity' => 25,
                'required|integer' => 25,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('schedules')->insertBatch($data);
    }
}
