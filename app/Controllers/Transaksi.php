<?php

namespace App\Controllers;

use App\Models\MenuModel;
use App\Models\TransaksiModel;

class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $menuModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->menuModel      = new MenuModel();
    }

    public function index()
    {
        $riwayat = $this->transaksiModel
            ->select('transaksi.*, menu.nama_menu, menu.harga, users.nama AS nama_kasir')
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

        $data = [
            'title'          => 'Transaksi Penjualan',
            'menuList'       => $this->menuModel->where('stok >', 0)->findAll(),
            'transaksi'      => $riwayat,
            'totalTransaksi' => $totalTransaksi,
            'totalItem'      => $totalItem,
            'totalOmzet'     => $totalOmzet,
        ];

        return view('transaksi/index', $data);
    }

    public function create()
    {
        $rules = [
            'nama_pelanggan' => 'required|min_length[2]|max_length[100]',
            'menu_id'        => 'required|integer',
            'jumlah'         => 'required|integer|greater_than[0]',
            'uang_bayar'     => 'required|integer|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $namaPelanggan = trim((string) $this->request->getPost('nama_pelanggan'));
        $menuId        = (int) $this->request->getPost('menu_id');
        $jumlah        = (int) $this->request->getPost('jumlah');
        $uangBayar     = (int) $this->request->getPost('uang_bayar');

        $menu = $this->menuModel->find($menuId);
        if (! $menu) {
            return redirect()->back()->withInput()->with('error', 'Menu tidak ditemukan.');
        }

        if ($menu['stok'] < $jumlah) {
            return redirect()->back()->withInput()->with('error', 'Stok tidak mencukupi. Sisa stok: ' . $menu['stok']);
        }

        $totalHarga = (int) $menu['harga'] * $jumlah;

        if ($uangBayar < $totalHarga) {
            return redirect()->back()->withInput()->with('error', 'Uang bayar kurang! Total belanja: Rp ' . number_format($totalHarga, 0, ',', '.'));
        }

        $kembalian     = $uangBayar - $totalHarga;
        $kodeTransaksi = 'TRX-' . date('YmdHis') . rand(10, 99);

        $idTransaksi = $this->transaksiModel->insert([
            'kode_transaksi' => $kodeTransaksi,
            'nama_pelanggan' => $namaPelanggan,
            'menu_id'        => $menuId,
            'jumlah'         => $jumlah,
            'total_harga'    => $totalHarga,
            'uang_bayar'     => $uangBayar,
            'kembalian'      => $kembalian,
            'created_by'     => session('user_id'),
        ]);

        $this->menuModel->update($menuId, [
            'stok' => $menu['stok'] - $jumlah,
        ]);

        return redirect()->to('/transaksi/struk/' . $idTransaksi);
    }

    public function struk($id)
    {
        $item = $this->transaksiModel
            ->select('transaksi.*, menu.nama_menu, menu.kode_menu, menu.harga, users.nama AS nama_kasir')
            ->join('menu', 'menu.id = transaksi.menu_id', 'left')
            ->join('users', 'users.id = transaksi.created_by', 'left')
            ->where('transaksi.id', $id)
            ->first();

        if (! $item) {
            return redirect()->to('/transaksi')->with('error', 'Data struk transaksi tidak ditemukan.');
        }

        return view('transaksi/struk', [
            'title' => 'Struk ' . $item['kode_transaksi'],
            'trx'   => $item,
        ]);
    }
}