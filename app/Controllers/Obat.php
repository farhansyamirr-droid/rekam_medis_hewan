<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ObatModel;

class Obat extends BaseController
{
    protected $obatModel;

    public function __construct()
    {
        $this->obatModel = new ObatModel();
    }

    public function index()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Data Obat - Rekam Medis Hewan',
            'obat'  => $this->obatModel->findAll(),
        ];

        return view('obat/index', $data);
    }

    public function create()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        return view('obat/create', ['title' => 'Tambah Data Obat']);
    }

    public function store()
    {
        $this->obatModel->save([
            'nama_obat' => $this->request->getPost('nama_obat'),
            'satuan'    => $this->request->getPost('satuan'),
            'harga'     => $this->request->getPost('harga'),
            'stok'      => $this->request->getPost('stok'),
        ]);

        session()->setFlashdata('pesan', 'Data obat berhasil ditambahkan.');
        return redirect()->to('/obat');
    }

    public function edit($id)
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Edit Data Obat',
            'obat'  => $this->obatModel->find($id),
        ];

        return view('obat/edit', $data);
    }

    public function update($id)
    {
        $this->obatModel->update($id, [
            'nama_obat' => $this->request->getPost('nama_obat'),
            'satuan'    => $this->request->getPost('satuan'),
            'harga'     => $this->request->getPost('harga'),
            'stok'      => $this->request->getPost('stok'),
        ]);

        session()->setFlashdata('pesan', 'Data obat berhasil diperbarui.');
        return redirect()->to('/obat');
    }

    public function delete($id)
    {
        $this->obatModel->delete($id);
        session()->setFlashdata('pesan', 'Data obat berhasil dihapus.');
        return redirect()->to('/obat');
    }
}