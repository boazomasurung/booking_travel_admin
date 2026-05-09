<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PassengerModel;
use App\Models\PaymentModel;
use App\Models\RouteModel;
use App\Models\ScheduleModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $passengerModel = new PassengerModel();
        $routeModel = new RouteModel();
        $scheduleModel = new ScheduleModel();
        $paymentModel = new PaymentModel();

        $totalRevenue = $paymentModel->where('status', 'paid')->selectSum('amount')->first();

        $data = [
            'title' => 'Dashboard',
            'total_bookings' => $bookingModel->countAll(),
            'total_passengers' => $passengerModel->countAll(),
            'total_routes' => $routeModel->countAll(),
            'total_schedules' => $scheduleModel->countAll(),
            'total_revenue' => $totalRevenue['amount'] ?? 0,
            'pending_bookings' => $bookingModel->where('status', 'pending')->countAllResults(),
            'recent_bookings' => $bookingModel->select('bookings.*, passengers.name as passenger_name, routes.origin, routes.destination')
                ->join('passengers', 'passengers.id = bookings.passenger_id')
                ->join('schedules', 'schedules.id = bookings.schedule_id')
                ->join('routes', 'routes.id = schedules.route_id')
                ->orderBy('bookings.created_at', 'DESC')
                ->limit(5)
                ->findAll(),
        ];

        return view('dashboard/index', $data);
    }
}
