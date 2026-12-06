<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AntrianModel;

class Antrian extends BaseController
{
    protected $AntrianModel;

    public function __construct()
    {
        $this->AntrianModel = new AntrianModel();
    }

    public function index()
    {
        $role = session()->get('role');
        $idDokter = session()->get('id_user');

        // Jika dokter → hanya tampilkan pasien yang dia panggil
        if ($role == 'dokter') {
            $data = [
                'title'     => 'Antrian Pasien',
                'menunggu'  => $this->AntrianModel->where('status', 'menunggu')->findAll(),
                'dipanggil' => $this->AntrianModel->where('status', 'dipanggil')
                                                  ->where('id_dokter', $idDokter)
                                                  ->findAll(),
            ];
        } else {
            // Admin & petugas bisa lihat semua
            $data = [
                'title'     => 'Antrian Pasien',
                'menunggu'  => $this->AntrianModel->where('status', 'menunggu')->findAll(),
                'dipanggil' => $this->AntrianModel->where('status', 'dipanggil')->findAll(),
            ];
        }

        return view('antrian/index', $data);
    }

    // Dokter ambil 3 pasien
    public function ambil()
    {
        $idDokter = session()->get('id_user');

        $sql = "
            UPDATE antrian 
            SET id_dokter = $idDokter, status = 'dipanggil'
            WHERE status = 'menunggu'
            ORDER BY id_antrian ASC
            LIMIT 3
        ";

        $db = \Config\Database::connect();
        $db->query($sql);

        return redirect()->to('/antrian')->with('msg', 'Berhasil ambil 3 pasien.');
    }
    //$dd($menunggu);

    // Dokter selesaikan pasien
    public function selesai($id)
    {
        $this->AntrianModel->update($id, [
            'status' => 'selesai'
        ]);

        return redirect()->to('/antrian')->with('msg', 'Pasien telah selesai diperiksa.');
    }
}