<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table = 'item';
    protected $primaryKey = 'id_item';
    protected $allowedFields = ['nama_item', 'jenis_item', 'detail_item', 'foto'];

    public function getUsersByNamaItem($nama_item)
    {
        return $this->where('nama_item', $nama_item)->first();
    }
}
