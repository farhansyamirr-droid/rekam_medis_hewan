<?php

namespace App\Models;

use CodeIgniter\Model;

class AntrianModel extends Model
{
    protected $table            = 'antrian';
    protected $primaryKey       = 'id_antrian';
    protected $returnType       = 'object';

    protected $allowedFields    = [
        'nomor',
        'id_hewan',
        'status',
        'id_dokter',
        'created_at'
    ];
}