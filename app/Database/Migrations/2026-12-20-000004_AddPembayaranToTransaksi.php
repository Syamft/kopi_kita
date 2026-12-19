<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPembayaranToTransaksi extends Migration
{
    public function up()
    {
        $this->forge->addColumn('transaksi', [
            'nama_pelanggan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Umum',
                'after'      => 'kode_transaksi',
            ],
            'uang_bayar' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'total_harga',
            ],
            'kembalian' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'uang_bayar',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('transaksi', ['nama_pelanggan', 'uang_bayar', 'kembalian']);
    }
}