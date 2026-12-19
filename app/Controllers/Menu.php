<?php

namespace App\Controllers;

use App\Models\MenuModel;

class Menu extends BaseController
{
    protected $menuModel;

    public function __construct()
    {
        $this->menuModel = new MenuModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $query = $this->menuModel
            ->select('menu.*, users.nama AS nama_petugas')
            ->join('users', 'users.id = menu.created_by', 'left');

        if ($keyword) {
            $query->groupStart()
                ->like('menu.kode_menu', $keyword)
                ->orLike('menu.nama_menu', $keyword)
                ->orLike('menu.kategori', $keyword)
                ->groupEnd();
        }

        $data = [
            'title'   => 'Daftar Menu Kopi',
            'menu'    => $query->orderBy('menu.id', 'DESC')->paginate(5, 'menu'),
            'pager'   => $this->menuModel->pager,
            'keyword' => $keyword,
        ];

        return view('menu/index', $data);
    }

    public function new()
    {
        return view('menu/tambah', ['title' => 'Tambah Menu Kopi']);
    }

    public function create()
    {
        $rules = [
            'kode_menu' => 'required|min_length[3]|is_unique[menu.kode_menu]',
            'nama_menu' => 'required|min_length[3]',
            'kategori'  => 'required',
            'harga'     => 'required|numeric|greater_than[0]',
            'stok'      => 'required|integer|greater_than_equal_to[0]',
            'foto'      => 'permit_empty|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file     = $this->request->getFile('foto');
        $namaFoto = null;

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $namaFoto = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/menu', $namaFoto);
        }

        $this->menuModel->insert([
            'kode_menu'  => $this->request->getPost('kode_menu'),
            'nama_menu'  => $this->request->getPost('nama_menu'),
            'kategori'   => $this->request->getPost('kategori'),
            'harga'      => (int) $this->request->getPost('harga'),
            'stok'       => (int) $this->request->getPost('stok'),
            'foto'       => $namaFoto,
            'created_by' => session('user_id'),
        ]);

        return redirect()->to('/menu')->with('success', 'Menu kopi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = $this->menuModel->find($id);
        if (! $item) {
            return redirect()->to('/menu')->with('error', 'Menu tidak ditemukan.');
        }

        return view('menu/edit', [
            'title' => 'Edit Menu Kopi',
            'menu'  => $item,
        ]);
    }

    public function update($id)
    {
        $item = $this->menuModel->find($id);
        if (! $item) {
            return redirect()->to('/menu')->with('error', 'Menu tidak ditemukan.');
        }

        $rules = [
            'kode_menu' => "required|min_length[3]|is_unique[menu.kode_menu,id,{$id}]",
            'nama_menu' => 'required|min_length[3]',
            'kategori'  => 'required',
            'harga'     => 'required|numeric|greater_than[0]',
            'stok'      => 'required|integer|greater_than_equal_to[0]',
            'foto'      => 'permit_empty|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file     = $this->request->getFile('foto');
        $namaFoto = $item['foto'];

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $namaFoto = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/menu', $namaFoto);
            if (! empty($item['foto']) && file_exists(ROOTPATH . 'public/uploads/menu/' . $item['foto'])) {
                unlink(ROOTPATH . 'public/uploads/menu/' . $item['foto']);
            }
        }

        $this->menuModel->update($id, [
            'kode_menu' => $this->request->getPost('kode_menu'),
            'nama_menu' => $this->request->getPost('nama_menu'),
            'kategori'  => $this->request->getPost('kategori'),
            'harga'     => (int) $this->request->getPost('harga'),
            'stok'      => (int) $this->request->getPost('stok'),
            'foto'      => $namaFoto,
        ]);

        return redirect()->to('/menu')->with('success', 'Menu kopi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $item = $this->menuModel->find($id);
        if ($item) {
            if (! empty($item['foto']) && file_exists(ROOTPATH . 'public/uploads/menu/' . $item['foto'])) {
                unlink(ROOTPATH . 'public/uploads/menu/' . $item['foto']);
            }
            $this->menuModel->delete($id);
            return redirect()->to('/menu')->with('success', 'Menu kopi berhasil dihapus.');
        }

        return redirect()->to('/menu')->with('error', 'Menu tidak ditemukan.');
    }
}