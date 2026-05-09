<?php

namespace App\Models;

use CodeIgniter\Model;

class ScheduleModel extends Model
{
    protected $table = 'schedules';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'route_id',
        'departure_date',
        'departure_time',
        'vehicle_name',
        'seat_capacity',
        'available_seats',
        'status',
    ];

    protected $validationRules = [
        'route_id' => 'required|integer',
        'departure_date' => 'required|valid_date',
        'departure_time' => 'required',
        'vehicle_name' => 'required|max_length[100]',
        'seat_capacity' => 'required|integer|greater_than[0]',
        'available_seats' => 'required|integer|greater_than_equal_to[0]',
        'status' => 'required|in_list[active,cancelled,completed]',
    ];

    public function getWithRoute()
    {
        return $this->select('schedules.*, routes.origin, routes.destination, routes.base_price')
            ->join('routes', 'routes.id = schedules.route_id')
            ->findAll();
    }
}
