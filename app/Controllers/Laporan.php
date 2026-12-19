<?php

namespace App\Controllers;

use App\Models\TransaksiModel;

class Laporan extends BaseController
{
    public function index()
    {
        $transaksiModel = new TransaksiModel();

        // Riwayat seluruh transaksi
        $riwayat = $transaksiModel
            ->select('transaksi.*, menu.nama_menu, menu.kategori, menu.harga, users.nama AS nama_kasir')
            ->join('menu', 'menu.id = transaksi.menu_id', 'left')
            ->join('users', 'users.id = transaksi.created_by', 'left')
            ->orderBy('transaksi.id', 'DESC')
            ->findAll();

        $totalTransaksi = count($riwayat);
        $totalItem      = 0;
        $totalOmzet     = 0;

        foreach ($riwayat as $row) {
            $totalItem  += (int) $row['jumlah'];
            $totalOmzet += (int) $row['total_harga'];
        }

        // Query Best Seller (diurutkan dari jumlah terjual terbanyak)
        $bestSeller = $transaksiModel
            ->select('menu.kode_menu, menu.nama_menu, menu.kategori, SUM(transaksi.jumlah) AS total_terjual, SUM(transaksi.total_harga) AS total_pendapatan')
            ->join('menu', 'menu.id = transaksi.menu_id', 'left')
            ->groupBy('transaksi.menu_id')
            ->orderBy('total_terjual', 'DESC')
            ->findAll();

        return view('laporan/index', [
            'title'          => 'Laporan Penjualan & Best Seller',
            'totalTransaksi' => $totalTransaksi,
            'totalItem'      => $totalItem,
            'totalOmzet'     => $totalOmzet,
            'bestSeller'     => $bestSeller,
            'transaksi'      => $riwayat,
        ]);
    }
}