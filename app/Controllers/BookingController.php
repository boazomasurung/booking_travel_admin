<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ScheduleModel;
use App\Models\PassengerModel;
use App\Models\RouteModel;

class BookingController extends BaseController
{
    protected $bookingModel;
    protected $scheduleModel;
    protected $passengerModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->scheduleModel = new ScheduleModel();
        $this->passengerModel = new PassengerModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Booking',
            'bookings' => $this->bookingModel->getWithDetails(),
        ];
        return view('bookings/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Booking',
            'schedules' => $this->scheduleModel->getWithRoute(),
            'passengers' => $this->passengerModel->findAll(),
        ];
        return view('bookings/create', $data);
    }

    public function store()
    {
        $rules = [
            'schedule_id' => 'required|integer',
            'passenger_id' => 'required|integer',
            'seat_count' => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $schedule = $this->scheduleModel->find($this->request->getPost('schedule_id'));
        $route = (new RouteModel())->find($schedule['route_id']);

        $seatCount = (int) $this->request->getPost('seat_count');
        $totalPrice = $route['base_price'] * $seatCount;

        if ($schedule['available_seats'] < $seatCount) {
            return redirect()->back()->withInput()->with('error', 'Kursi tidak cukup tersedia.');
        }

        $this->bookingModel->save([
            'booking_code' => BookingModel::generateCode(),
            'schedule_id' => $this->request->getPost('schedule_id'),
            'passenger_id' => $this->request->getPost('passenger_id'),
            'user_id' => session()->get('user_id'),
            'seat_count' => $seatCount,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // Update available seats
        $this->scheduleModel->update($schedule['id'], [
            'available_seats' => $schedule['available_seats'] - $seatCount,
        ]);

        return redirect()->to('/bookings')->with('success', 'Booking berhasil dibuat.');
    }

    public function edit($id)
    {
        $booking = $this->bookingModel->find($id);
        if (!$booking) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Booking',
            'booking' => $booking,
            'schedules' => $this->scheduleModel->getWithRoute(),
            'passengers' => $this->passengerModel->findAll(),
        ];
        return view('bookings/edit', $data);
    }

    public function update($id)
    {
        $booking = $this->bookingModel->find($id);
        if (!$booking) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'status' => 'required|in_list[pending,confirmed,cancelled,completed]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $newStatus = $this->request->getPost('status');

        // If cancelling, restore seats
        if ($newStatus === 'cancelled' && $booking['status'] !== 'cancelled') {
            $schedule = $this->scheduleModel->find($booking['schedule_id']);
            $this->scheduleModel->update($schedule['id'], [
                'available_seats' => $schedule['available_seats'] + $booking['seat_count'],
            ]);
        }

        $this->bookingModel->update($id, ['status' => $newStatus]);
        return redirect()->to('/bookings')->with('success', 'Status booking berhasil diperbarui.');
    }

    public function delete($id)
    {
        $booking = $this->bookingModel->find($id);
        if ($booking && $booking['status'] !== 'cancelled') {
            $schedule = $this->scheduleModel->find($booking['schedule_id']);
            if ($schedule) {
                $this->scheduleModel->update($schedule['id'], [
                    'available_seats' => $schedule['available_seats'] + $booking['seat_count'],
                ]);
            }
        }

        $this->bookingModel->delete($id);
        return redirect()->to('/bookings')->with('success', 'Booking berhasil dihapus.');
    }
}
