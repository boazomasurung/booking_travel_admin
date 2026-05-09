<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_code',
        'schedule_id',
        'passenger_id',
        'user_id',
        'seat_count',
        'total_price',
        'status',
    ];

    protected $validationRules = [
        'route_id' => 'required|integer',
        'vehicle_name' => 'required',
        'departure_date' => 'required',
        'departure_time' => 'required',
        'seat_capacity' => 'required|integer',
        'status' => 'required|in_list[Active,Inactive]'
    ];


    public function getWithDetails()
    {
        return $this->select('bookings.*, passengers.name as passenger_name, schedules.departure_date, schedules.departure_time, routes.origin, routes.destination, users.username as created_by')
            ->join('passengers', 'passengers.id = bookings.passenger_id')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('routes', 'routes.id = schedules.route_id')
            ->join('users', 'users.id = bookings.user_id')
            ->orderBy('bookings.created_at', 'DESC')
            ->findAll();
    }

    public static function generateCode(): string
    {
        return 'BK-' . strtoupper(bin2hex(random_bytes(4)));
    }
}
