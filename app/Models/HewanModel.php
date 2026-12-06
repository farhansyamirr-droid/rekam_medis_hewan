<?php

namespace App\Models;

use CodeIgniter\Model;

class HewanModel extends Model
{
    protected $table            = 'hewan';
    protected $primaryKey       = 'id_hewan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_pemilik',
        'nama_hewan',
        'jenis',
        'ras',
        'jenis_kelamin',
        'tanggal_lahir'
    ];
}