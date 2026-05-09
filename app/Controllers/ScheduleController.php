<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ScheduleModel;
use App\Models\RouteModel;

class ScheduleController extends BaseController
{
    protected $scheduleModel;
    protected $routeModel;

    public function __construct()
    {
        $this->scheduleModel = new ScheduleModel();
        $this->routeModel = new RouteModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Jadwal',
            'schedules' => $this->scheduleModel->getWithRoute(),
        ];

        return view('schedules/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Jadwal',
            'routes' => $this->routeModel->findAll(),
        ];

        return view('schedules/create', $data);
    }

    public function store()
    {
        $rules = $this->scheduleModel->getValidationRules();

        // Jangan validasi available_seats
        if (isset($rules['available_seats'])) {
            unset($rules['available_seats']);
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $post = $this->request->getPost();

        // Otomatis set available_seats = seat_capacity
        $post['available_seats'] = $post['seat_capacity'];

        $this->scheduleModel->save($post);

        return redirect()->to('/schedules')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $schedule = $this->scheduleModel->find($id);

        if (!$schedule) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Jadwal',
            'schedule' => $schedule,
            'routes' => $this->routeModel->findAll(),
        ];

        return view('schedules/edit', $data);
    }

    public function update($id)
    {
        $schedule = $this->scheduleModel->find($id);

        if (!$schedule) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = $this->scheduleModel->getValidationRules();

        if (isset($rules['available_seats'])) {
            unset($rules['available_seats']);
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $post = $this->request->getPost();

        // Jika kapasitas berubah → reset available_seats
        if ($post['seat_capacity'] != $schedule['seat_capacity']) {
            $post['available_seats'] = $post['seat_capacity'];
        }

        $this->scheduleModel->update($id, $post);

        return redirect()->to('/schedules')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function delete($id)
    {
        $schedule = $this->scheduleModel->find($id);

        if (!$schedule) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->scheduleModel->delete($id);

        return redirect()->to('/schedules')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}
