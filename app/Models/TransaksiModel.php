<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table         = 'transaksi';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'kode_transaksi',
        'nama_pelanggan',
        'menu_id',
        'jumlah',
        'total_harga',
        'uang_bayar',
        'kembalian',
        'created_by',
    ];
    protected $useTimestamps = true;
    protected $updatedField  = '';
}