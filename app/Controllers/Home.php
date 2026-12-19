<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('home/index', ['title' => 'Beranda - Kedai Kopi Kita']);
    }

    public function tentang()
    {
        $data = [
            'title'       => 'Tentang Kami',
            'nama'        => 'Syam Fatonah Jamaluddin',
            'npm'         => '202515011',
            'prodi'       => 'Sistem Informasi',
            'semester'    => '3 (Kelas A)',
            'mata_kuliah' => 'Pemrograman Web II',
            'dosen'       => 'Ajenkris Yanto Kungkung, M.M.S.I.',
        ];

        return view('home/tentang', $data);
    }
}