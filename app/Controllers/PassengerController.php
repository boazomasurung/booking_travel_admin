<?php

namespace App\Controllers;

use App\Models\PassengerModel;

class PassengerController extends BaseController
{
    protected $passengerModel;

    public function __construct()
    {
        $this->passengerModel = new PassengerModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Penumpang',
            'passengers' => $this->passengerModel->orderBy('id', 'DESC')->findAll(),
        ];
        return view('passengers/index', $data);
    }

    public function create()
    {
        return view('passengers/create', ['title' => 'Tambah Penumpang']);
    }

    public function store()
    {
        if (!$this->validate($this->passengerModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->passengerModel->save($this->request->getPost());
        return redirect()->to('/passengers')->with('success', 'Penumpang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $passenger = $this->passengerModel->find($id);
        if (!$passenger) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('passengers/edit', ['title' => 'Edit Penumpang', 'passenger' => $passenger]);
    }

    public function update($id)
    {
        if (!$this->validate($this->passengerModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->passengerModel->update($id, $this->request->getPost());
        return redirect()->to('/passengers')->with('success', 'Penumpang berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->passengerModel->delete($id);
        return redirect()->to('/passengers')->with('success', 'Penumpang berhasil dihapus.');
    }
}
