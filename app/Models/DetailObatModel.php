<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailObatModel extends Model
{
    protected $table            = 'detail_obat';
    protected $primaryKey       = 'id_detail';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_rekam','id_obat','jumlah','dosis'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    function getData($id = null) {
        $data = $this->db->table($this->table)
        ->select('detail_obat.*, obat.nama_obat, obat.satuan, obat.harga')
        ->join('obat', 'obat.id_obat=detail_obat.id_obat', 'left')
        ->where('id_rekam', $id)->get()->getResult();
        return $data;
    }
}
