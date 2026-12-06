<?php

namespace App\Models;
use CodeIgniter\Model;

class AuthModel extends Model
{
    public function loginDokter($email)
    {
        return $this->db->table('dokter')
            ->where('email', $email)
            ->get()
            ->getRow();
    }

    public function loginPemilik($email)
    {
        return $this->db->table('pemilik')
            ->where('email', $email)
            ->get()
            ->getRow();
    }
}
