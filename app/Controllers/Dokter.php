<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DoktorModel;

class Dokter extends BaseController
{
    protected $dokterModel;

    public function __construct()
    {
        $this->dokterModel = new DoktorModel();
    }

    public function index()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'  => 'Data Dokter - Rekam Medis Hewan',
            'dokter' => $this->dokterModel->findAll(),
        ];

        return view('dokter/index', $data);
    }

    public function create()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        return view('dokter/create', ['title' => 'Tambah Data Dokter']);
    }

    public function store()
    {
        $this->dokterModel->save([
            'nama_dokter'  => $this->request->getPost('nama_dokter'),
            'spesialisasi' => $this->request->getPost('spesialisasi'),
            'no_str'       => $this->request->getPost('no_str'),
            'no_telp'      => $this->request->getPost('no_telp'),
            'id_user'      => session()->get('uid') ?? null,
        ]);

        session()->setFlashdata('pesan', 'Data dokter berhasil ditambahkan.');
        return redirect()->to('/dokter');
    }

    public function edit($id)
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'  => 'Edit Data Dokter',
            'dokter' => $this->dokterModel->find($id),
        ];

        return view('dokter/edit', $data);
    }

    public function update($id)
    {
        $this->dokterModel->update($id, [
            'nama_dokter'  => $this->request->getPost('nama_dokter'),
            'spesialisasi' => $this->request->getPost('spesialisasi'),
            'no_str'       => $this->request->getPost('no_str'),
            'no_telp'      => $this->request->getPost('no_telp'),
        ]);

        session()->setFlashdata('pesan', 'Data dokter berhasil diperbarui.');
        return redirect()->to('/dokter');
    }

    public function delete($id)
    {
        $this->dokterModel->delete($id);
        session()->setFlashdata('pesan', 'Data dokter berhasil dihapus.');
        return redirect()->to('/dokter');
    }
}