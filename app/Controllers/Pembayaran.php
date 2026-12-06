<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PembayaranModel;
use CodeIgniter\HTTP\ResponseInterface;

class Pembayaran extends BaseController
{
    protected $pembayaranModel;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
    }

    // Halaman utama: tampilkan semua pembayaran
    public function index()
    {
        $data['model'] = $this->pembayaranModel->findAll();
           $data['title'] = "Pembayaran";
        return view('pembayaran/index', $data);
    }

    public function tambah()
    {
        if ($this->request->getMethod() == 'POST') {
            $this->pembayaranModel->save($this->request->getPost());
            return redirect()->to(base_url('pembayaran'));
        }
        $data['title'] = "Tambah Pembayaran";
        return view('pembayaran/tambah', $data);
    }

    public function ubah($id = null)
    {
        if ($this->request->getMethod() == 'POST') {
            $this->pembayaranModel->save($this->request->getPost());
            return redirect()->to(base_url('pembayaran'));
        }

        $data['model'] = $this->pembayaranModel->where('id_pembayaran', $id)->first();
        return view('pembayaran/ubah', $data);
    }

    public function hapus($id = null)
    {
        $this->pembayaranModel->delete($id);
        return redirect()->to(base_url('pembayaran'));
    }
    public function detail($id = null)
{
    $data['model'] = $this->pembayaranModel
        ->select('pembayaran.*, 
                  rekam_medis.tanggal_periksa, rekam_medis.keluhan, rekam_medis.diagnosa, rekam_medis.tindakan,
                  hewan.nama_hewan, hewan.jenis, hewan.ras, hewan.jenis_kelamin, hewan.tanggal_lahir,
                  pemilik.nama_pemilik, pemilik.no_telp AS telp_pemilik, pemilik.alamat,
                  dokter.nama_dokter, dokter.spesialisasi, dokter.no_telp AS telp_dokter')
        ->join('rekam_medis', 'rekam_medis.id_rekam = pembayaran.id_rekam')
        ->join('hewan', 'hewan.id_hewan = rekam_medis.id_hewan')
        ->join('pemilik', 'pemilik.id_pemilik = hewan.id_pemilik')
        ->join('dokter', 'dokter.id_dokter = rekam_medis.id_dokter')
        ->where('pembayaran.id_pembayaran', $id)
        ->first();

    if (!$data['model']) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data pembayaran tidak ditemukan");
    }

    $data['title'] = "Detail Pembayaran";

    return view('pembayaran/detail', $data);
}

}
