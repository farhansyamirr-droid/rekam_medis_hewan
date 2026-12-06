<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DetailObatModel;

class DetailObat extends BaseController
{
    protected $detailObatModel;

    public function __construct()
    {
        $this->detailObatModel = new DetailObatModel();
    }

    // Halaman utama: tampilkan semua detail obat
    public function index()
    {
        $data['model'] = $this->detailObatModel->findAll();
           $data['title'] = "Deteail Obat";
        return view('detailobat/index', $data);
    }

    public function tambah()
    {
        if ($this->request->getMethod() == 'POST') {
            $this->detailObatModel->save($this->request->getPost());
            return redirect()->to(base_url('detailobat'));
        }
        $data['title'] = "Tambah Obat";
        return view('detailobat/tambah', $data);
    }

    public function ubah($id = null)
    {
        if ($this->request->getMethod() == 'POST') {
            $this->detailObatModel->save($this->request->getPost());
            return redirect()->to(base_url('detailobat'));
        }

        $data['model'] = $this->detailObatModel->where('id_detailobat', $id)->first();
        return view('detailobat/ubah', $data);
    }

    public function hapus($id = null)
    {
        $this->detailObatModel->delete($id);
        return redirect()->to(base_url('detailobat'));
    }
}
