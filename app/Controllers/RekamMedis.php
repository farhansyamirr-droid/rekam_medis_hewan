<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RekamMedisModel;
use App\Models\HewanModel;
use App\Models\DoktorModel;

class RekamMedis extends BaseController
{
    protected $rekamMedisModel;
    protected $hewanModel;
    protected $dokterModel;

    public function __construct()
    {
        $this->rekamMedisModel = new RekamMedisModel();
        $this->hewanModel      = new HewanModel();
        $this->dokterModel     = new DoktorModel();
    }

    public function index()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $rekamMedis = $this->rekamMedisModel
            ->select('rekam_medis.*, hewan.nama_hewan, pemilik.nama_pemilik, dokter.nama_dokter')
            ->join('hewan', 'hewan.id_hewan = rekam_medis.id_hewan', 'left')
            ->join('pemilik', 'pemilik.id_pemilik = hewan.id_pemilik', 'left')
            ->join('dokter', 'dokter.id_dokter = rekam_medis.id_dokter', 'left')
            ->findAll();

        $data = [
            'title'       => 'Rekam Medis - Rekam Medis Hewan',
            'rekam_medis' => $rekamMedis,
        ];

        return view('rekam_medis/index', $data);
    }

    public function create()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $hewan = $this->hewanModel
            ->select('hewan.*, pemilik.nama_pemilik')
            ->join('pemilik', 'pemilik.id_pemilik = hewan.id_pemilik', 'left')
            ->findAll();

        $data = [
            'title'  => 'Tambah Rekam Medis',
            'hewan'  => $hewan,
            'dokter' => $this->dokterModel->findAll(),
        ];

        return view('rekam_medis/create', $data);
    }

    public function store()
    {
        $this->rekamMedisModel->save([
            'tanggal_periksa' => $this->request->getPost('tanggal_periksa'),
            'id_hewan'        => $this->request->getPost('id_hewan'),
            'id_dokter'       => $this->request->getPost('id_dokter'),
            'keluhan'         => $this->request->getPost('keluhan'),
            'diagnosa'        => $this->request->getPost('diagnosa'),
            'tindakan'        => $this->request->getPost('tindakan'),
        ]);

        session()->setFlashdata('pesan', 'Data rekam medis berhasil ditambahkan.');
        return redirect()->to('/rekam_medis');
    }

    public function edit($id)
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $hewan = $this->hewanModel
            ->select('hewan.*, pemilik.nama_pemilik')
            ->join('pemilik', 'pemilik.id_pemilik = hewan.id_pemilik', 'left')
            ->findAll();

        $data = [
            'title'       => 'Edit Rekam Medis',
            'rekam_medis' => $this->rekamMedisModel->find($id),
            'hewan'       => $hewan,
            'dokter'      => $this->dokterModel->findAll(),
        ];

        return view('rekam_medis/edit', $data);
    }

    public function update($id)
    {
        $this->rekamMedisModel->update($id, [
            'tanggal_periksa' => $this->request->getPost('tanggal_periksa'),
            'id_hewan'        => $this->request->getPost('id_hewan'),
            'id_dokter'       => $this->request->getPost('id_dokter'),
            'keluhan'         => $this->request->getPost('keluhan'),
            'diagnosa'        => $this->request->getPost('diagnosa'),
            'tindakan'        => $this->request->getPost('tindakan'),
        ]);

        session()->setFlashdata('pesan', 'Data rekam medis berhasil diperbarui.');
        return redirect()->to('/rekam_medis');
    }

    public function delete($id)
    {
        $this->rekamMedisModel->delete($id);
        session()->setFlashdata('pesan', 'Data rekam medis berhasil dihapus.');
        return redirect()->to('/rekam_medis');
    }
}