<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HewanModel;
use App\Models\PemilikModel;

class Hewan extends BaseController
{
    protected $hewanModel;
    protected $pemilikModel;

    public function __construct()
    {
        $this->hewanModel   = new HewanModel();
        $this->pemilikModel = new PemilikModel();
    }

    public function index()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $hewan = $this->hewanModel
            ->select('hewan.*, pemilik.nama_pemilik')
            ->join('pemilik', 'pemilik.id_pemilik = hewan.id_pemilik', 'left')
            ->findAll();

        $data = [
            'title' => 'Data Hewan - Rekam Medis Hewan',
            'hewan' => $hewan,
        ];

        return view('hewan/index', $data);
    }

    public function create()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'   => 'Tambah Data Hewan',
            'pemilik' => $this->pemilikModel->findAll(),
        ];

        return view('hewan/create', $data);
    }

    public function store()
    {
        $this->hewanModel->save([
            'id_pemilik'    => $this->request->getPost('id_pemilik'),
            'nama_hewan'    => $this->request->getPost('nama_hewan'),
            'jenis'         => $this->request->getPost('jenis'),
            'ras'           => $this->request->getPost('ras'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
        ]);

        session()->setFlashdata('pesan', 'Data hewan berhasil ditambahkan.');
        return redirect()->to('/hewan');
    }

    public function edit($id)
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'   => 'Edit Data Hewan',
            'hewan'   => $this->hewanModel->find($id),
            'pemilik' => $this->pemilikModel->findAll(),
        ];

        return view('hewan/edit', $data);
    }

    public function update($id)
    {
        $this->hewanModel->update($id, [
            'id_pemilik'    => $this->request->getPost('id_pemilik'),
            'nama_hewan'    => $this->request->getPost('nama_hewan'),
            'jenis'         => $this->request->getPost('jenis'),
            'ras'           => $this->request->getPost('ras'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
        ]);

        session()->setFlashdata('pesan', 'Data hewan berhasil diperbarui.');
        return redirect()->to('/hewan');
    }

    public function delete($id)
    {
        $this->hewanModel->delete($id);
        session()->setFlashdata('pesan', 'Data hewan berhasil dihapus.');
        return redirect()->to('/hewan');
    }
}