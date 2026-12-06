<?php

namespace App\Models;

use CodeIgniter\Model;

class PemilikModel extends Model
{
    protected $table            = 'pemilik';
    protected $primaryKey       = 'id_pemilik';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_pemilik', 'alamat', 'no_telp', 'email'];
}