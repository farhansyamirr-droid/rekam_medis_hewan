<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DoktorModel; // KOREKSI: Menggunakan DoktorModel sesuai ralat
use App\Models\UsersModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class Pengguna extends BaseController
{
    protected $model; // Tetap gunakan properti $dokterModel untuk konsistensi di dalam class
    protected $session;

    public function __construct()
    {
        // KOREKSI DITERAPKAN: Menggunakan DoktorModel
        $this->model = new UsersModel();
        $this->session = Services::session();
        helper(['form']);
    }

    // --- Fungsionalitas Login Dokter ---

    public function index()
    {
        // Tambahkan proteksi login di sini jika Anda ingin halaman ini hanya diakses oleh Admin atau Dokter
        $data['model'] = $this->model->findAll();
        $data['title'] = "Pengguna";
        return view('pengguna/index', $data);
    }

    public function tambah()
    {
        if ($this->request->getMethod() == 'POST') {
            $postData = $this->request->getPost();
            $postData['password']=password_hash($postData['password'], PASSWORD_DEFAULT);
            $this->model->save($postData);
            return redirect()->to(base_url('pengguna'));
        }
        $data['title'] = "Tambah Pengguna";
        return view('pengguna/tambah', $data);
    }
    public function ubah($id)


    {
        // Ambil data dokter berdasarkan ID
        $dokter = $this->model->find($id);

        if (!$dokter) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Dokter tidak ditemukan");
        } {
            $data = [
                'dokter' => (object)$dokter
            ];
            $data['title'] = "Ubah Dokter";
            return view('dokter/ubah', $data);
        }
        $data['model'] = $this->dokterModel->where('id_dokter', $id)->first();
        return view('dokter/ubah', $data);
    }

    public function hapus($id = null)
    {
        $this->model->delete($id);
        return redirect()->to(base_url('dokter'));
    }


    public function update($id)
    {
        $data = [
            'nama_dokter'   => $this->request->getPost('nama_dokter'),
            'spesialisasi'  => $this->request->getPost('spesialisasi'),
            'no_str'     => $this->request->getPost('no_str'),
            'no_telp' => $this->request->getPost('no_telp'),
        ];

        $this->penggunaModel->update($id, $data);

        return redirect()->to(base_url('dokter'))->with('success', 'Data berhasil diupdate');
    }
}
