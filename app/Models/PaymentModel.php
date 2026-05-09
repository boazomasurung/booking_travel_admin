<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_id',
        'amount',
        'payment_method',
        'reference_number',
        'status',
        'paid_at',
    ];

    protected $validationRules = [
        'booking_id' => 'required|integer',
        'amount' => 'required|integer|greater_than[0]',
        'payment_method' => 'required|max_length[50]',
        'status' => 'required|in_list[pending,paid,failed,refunded]',
    ];

    public function getWithBooking()
    {
        return $this->select('payments.*, bookings.booking_code, passengers.name as passenger_name')
            ->join('bookings', 'bookings.id = payments.booking_id')
            ->join('passengers', 'passengers.id = bookings.passenger_id')
            ->orderBy('payments.created_at', 'DESC')
            ->findAll();
    }
}
