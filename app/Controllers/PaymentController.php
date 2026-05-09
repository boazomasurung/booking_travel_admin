<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\BookingModel;

class PaymentController extends BaseController
{
    protected $paymentModel;
    protected $bookingModel;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->bookingModel = new BookingModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Pembayaran',
            'payments' => $this->paymentModel->getWithBooking(),
        ];
        return view('payments/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Pembayaran',
            'bookings' => $this->bookingModel->select('bookings.*, passengers.name as passenger_name')
                ->join('passengers', 'passengers.id = bookings.passenger_id')
                ->where('bookings.status !=', 'cancelled')
                ->findAll(),
        ];
        return view('payments/create', $data);
    }

    public function store()
    {
        $rules = [
            'booking_id' => 'required|integer',
            'payment_method' => 'required|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $booking = $this->bookingModel->find($this->request->getPost('booking_id'));

        $this->paymentModel->save([
            'booking_id' => $booking['id'],
            'amount' => $booking['total_price'],
            'payment_method' => $this->request->getPost('payment_method'),
            'reference_number' => $this->request->getPost('reference_number'),
            'status' => 'paid',
            'paid_at' => date('Y-m-d H:i:s'),
        ]);

        // Update booking status to confirmed
        $this->bookingModel->update($booking['id'], ['status' => 'confirmed']);

        return redirect()->to('/payments')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function edit($id)
    {
        $payment = $this->paymentModel->find($id);
        if (!$payment) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Pembayaran',
            'payment' => $payment,
            'bookings' => $this->bookingModel->select('bookings.*, passengers.name as passenger_name')
                ->join('passengers', 'passengers.id = bookings.passenger_id')
                ->findAll(),
        ];
        return view('payments/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'status' => 'required|in_list[pending,paid,failed,refunded]',
            'payment_method' => 'required|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'payment_method' => $this->request->getPost('payment_method'),
            'reference_number' => $this->request->getPost('reference_number'),
            'status' => $this->request->getPost('status'),
        ];

        if ($this->request->getPost('status') === 'paid') {
            $data['paid_at'] = date('Y-m-d H:i:s');
        }

        $this->paymentModel->update($id, $data);
        return redirect()->to('/payments')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->paymentModel->delete($id);
        return redirect()->to('/payments')->with('success', 'Pembayaran berhasil dihapus.');
    }
}
