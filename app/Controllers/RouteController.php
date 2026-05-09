<?php

namespace App\Controllers;

use App\Models\RouteModel;

class RouteController extends BaseController
{
    protected $routeModel;

    public function __construct()
    {
        $this->routeModel = new RouteModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Rute',
            'routes' => $this->routeModel->orderBy('id', 'DESC')->findAll(),
        ];
        return view('routes/index', $data);
    }

    public function create()
    {
        return view('routes/create', ['title' => 'Tambah Rute']);
    }

    public function store()
    {
        if (!$this->validate($this->routeModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->routeModel->save($this->request->getPost());
        return redirect()->to('/routes')->with('success', 'Rute berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $route = $this->routeModel->find($id);
        if (!$route) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('routes/edit', ['title' => 'Edit Rute', 'route' => $route]);
    }

    public function update($id)
    {
        if (!$this->validate($this->routeModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->routeModel->update($id, $this->request->getPost());
        return redirect()->to('/routes')->with('success', 'Rute berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->routeModel->delete($id);
        return redirect()->to('/routes')->with('success', 'Rute berhasil dihapus.');
    }
}
