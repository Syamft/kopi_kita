<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Akun awal: Admin & Kasir
        $this->db->table('users')->insertBatch([
            [
                'nama'       => 'Syam Admin',
                'email'      => 'admin@kopikita.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Budi Kasir',
                'email'      => 'kasir@kopikita.com',
                'password'   => password_hash('kasir123', PASSWORD_DEFAULT),
                'role'       => 'kasir',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // Data awal 6 menu kopi (supaya pagination 5/halaman langsung terlihat)
        $this->db->table('menu')->insertBatch([
            ['kode_menu' => 'KP001', 'nama_menu' => 'Espresso', 'kategori' => 'Coffee', 'harga' => 18000, 'stok' => 30, 'foto' => null, 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_menu' => 'KP002', 'nama_menu' => 'Americano', 'kategori' => 'Coffee', 'harga' => 20000, 'stok' => 25, 'foto' => null, 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_menu' => 'KP003', 'nama_menu' => 'Cappuccino', 'kategori' => 'Coffee', 'harga' => 25000, 'stok' => 20, 'foto' => null, 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_menu' => 'KP004', 'nama_menu' => 'Caffe Latte', 'kategori' => 'Coffee', 'harga' => 27000, 'stok' => 22, 'foto' => null, 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_menu' => 'KP005', 'nama_menu' => 'Kopi Susu Gula Aren', 'kategori' => 'Signature', 'harga' => 22000, 'stok' => 40, 'foto' => null, 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_menu' => 'KP006', 'nama_menu' => 'Matcha Latte', 'kategori' => 'Non-Coffee', 'harga' => 26000, 'stok' => 15, 'foto' => null, 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}