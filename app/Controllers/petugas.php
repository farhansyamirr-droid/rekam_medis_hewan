<?php

namespace App\Controllers;

use App\Models\AntrianModel;
use App\Models\RekamMedisModel;
use App\Models\HewanModel;

class PetugasController extends BaseController
{
    protected $antrian;
    protected $rekam;
    protected $hewan;

    public function __construct()
    {
        $this->antrian = new antrianModel();
        $this->rekam   = new RekamMedisModel();
        $this->hewan   = new HewanModel();
    }

    // ===============================
    // 1. DASHBOARD PETUGAS
    // ===============================
    public function dashboard()
    {
        // Nomor antrian aktif (yang sedang dipanggil)
        $nomor_antrian = $this->antrian
            ->where('status', 'dipanggil')
            ->orderBy('id_antrian', 'DESC')
            ->first();

        // Jika belum ada, kosongkan
        $nomor = $nomor_antrian ? $nomor_antrian->nomor : '-';

        // Hewan yang menunggu
        $jumlah_menunggu = $this->antrian
            ->where('status', 'menunggu')
            ->countAllResults();

        // Rekam medis hari ini
        $rekam_hari_ini = $this->rekam
            ->where('DATE(tanggal_periksa)', date('Y-m-d'))
            ->countAllResults();

        return view('petugas/dashboard', [
            'nomor_antrian'    => $nomor,
            'jumlah_menunggu'  => $jumlah_menunggu,
            'rekam_hari_ini'   => $rekam_hari_ini
        ]);
    }

    // ===============================
    // 2. HALAMAN ANTRIAN HEWAN
    // ===============================
    public function antrian()
    {
        $data['antrian'] = $this->antrian
            ->orderBy('id_antrian', 'ASC')
            ->findAll();

        return view('petugas/antrian', $data);
    }

    // ===============================
    // 3. TOMBOL PANGGIL ANTRIAN
    // ===============================
    public function panggilAntrian()
    {
        // Cari antrian pertama yang statusnya 'menunggu'
        $antrian = $this->antrian
            ->where('status', 'menunggu')
            ->orderBy('id_antrian', 'ASC')
            ->first();

        if (!$antrian) {
            return redirect()->back()->with('error', 'Tidak ada antrian menunggu.');
        }

        // Update menjadi DIPANGGIL
        $this->antrian->update($antrian->id_antrian, [
            'status' => 'dipanggil'
        ]);

        return redirect()->back()->with('success', 'Memanggil nomor antrian: ' . $antrian->nomor);
    }

    // ===============================
    // 4. RIWAYAT HEWAN
    // ===============================
    public function riwayat()
    {
        $data['riwayat'] = $this->rekam
            ->select('rekam_medis.*, hewan.nama_hewan')
            ->join('hewan', 'hewan.id_hewan = rekam_medis.id_hewan')
            ->orderBy('rekam_medis.tanggal_periksa', 'DESC')
            ->findAll();

        return view('petugas/riwayat', $data);
    }
}