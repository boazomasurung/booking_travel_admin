<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UserSeeder');
        $this->call('RouteSeeder');
        $this->call('ScheduleSeeder');
        $this->call('PassengerSeeder');
        $this->call('BookingSeeder');
        $this->call('PaymentSeeder');
    }
}
