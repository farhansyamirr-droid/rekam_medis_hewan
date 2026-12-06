<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PemilikModel;

class Pemilik extends BaseController
{
    protected $pemilikModel;

    public function __construct()
    {
        $this->pemilikModel = new PemilikModel();
    }

    public function index()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'   => 'Data Pemilik - Rekam Medis Hewan',
            'pemilik' => $this->pemilikModel->findAll(),
        ];

        return view('pemilik/index', $data);
    }

    public function create()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        return view('pemilik/tambah', ['title' => 'Tambah Data Pemilik']);
    }

    public function store()
    {
        $this->pemilikModel->save([
            'nama_pemilik' => $this->request->getPost('nama_pemilik'),
            'alamat'       => $this->request->getPost('alamat'),
            'no_telp'      => $this->request->getPost('no_telp'),
            'email'        => $this->request->getPost('email'),
        ]);

        session()->setFlashdata('pesan', 'Data pemilik berhasil ditambahkan.');
        return redirect()->to('/pemilik');
    }

    public function edit($id)
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'   => 'Edit Data Pemilik',
            'pemilik' => $this->pemilikModel->find($id),
        ];

        return view('pemilik/ubah', $data);
    }

    public function update($id)
    {
        $this->pemilikModel->update($id, [
            'nama_pemilik' => $this->request->getPost('nama_pemilik'),
            'alamat'       => $this->request->getPost('alamat'),
            'no_telp'      => $this->request->getPost('no_telp'),
            'email'        => $this->request->getPost('email'),
        ]);

        session()->setFlashdata('pesan', 'Data pemilik berhasil diperbarui.');
        return redirect()->to('/pemilik');
    }

    public function delete($id)
    {
        $this->pemilikModel->delete($id);
        session()->setFlashdata('pesan', 'Data pemilik berhasil dihapus.');
        return redirect()->to('/pemilik');
    }
}