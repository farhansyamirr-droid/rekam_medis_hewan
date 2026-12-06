<?php

namespace App\Models;

use CodeIgniter\Model;

class DoktorModel extends Model
{
    protected $table            = 'dokter';
    protected $primaryKey       = 'id_dokter';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_dokter', 'spesialisasi', 'no_str', 'no_telp', 'id_user'];
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
}