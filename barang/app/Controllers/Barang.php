<?php

namespace App\Controllers;
use App\Models\BarangModel;

class Barang extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new BarangModel();
    }

    // READ
    public function index()
    {
        $data['barang'] = $this->model->findAll();
        return view('barang/index', $data);
    }

    // FORM TAMBAH
    public function add()
    {
        return view('barang/add');
    }

    // INSERT
    public function store()
    {
        if (!$this->model->save($this->request->getPost())) {
            return redirect()->back()->withInput();
        }

        return redirect()->to('/');
    }

    // FORM EDIT
    public function edit($id)
    {
        $data['brg'] = $this->model->find($id);
        return view('barang/edit', $data);
    }

    // UPDATE
    public function update($id)
    {
        $this->model->update($id, $this->request->getPost());
        return redirect()->to('/');
    }

    // DELETE
    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/');
    }
}
