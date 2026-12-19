<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table         = 'menu';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['kode_menu', 'nama_menu', 'kategori', 'harga', 'stok', 'foto', 'created_by'];
    protected $useTimestamps = true;
}