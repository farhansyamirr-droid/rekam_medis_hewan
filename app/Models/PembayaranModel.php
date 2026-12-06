<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayaran';
    protected $primaryKey       = 'id_pembayaran';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_rekam','tanggal_pembayaran','total'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    function getData($id = null) {
        $data = $this->db->table($this->table)
        ->where('id_rekam', $id)->get()->getRow();
        return $data;
    }
}
