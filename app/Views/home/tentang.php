<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Tentang Aplikasi &amp; Pengembang</h1>
<table>
    <tr><th style="width:200px;">Nama Mahasiswa</th><td><?= esc($nama) ?></td></tr>
    <tr><th>NPM</th><td><?= esc($npm) ?></td></tr>
    <tr><th>Program Studi</th><td><?= esc($prodi) ?></td></tr>
    <tr><th>Semester / Kelas</th><td><?= esc($semester) ?></td></tr>
    <tr><th>Mata Kuliah</th><td><?= esc($mata_kuliah) ?></td></tr>
    <tr><th>Dosen Pengampu</th><td><?= esc($dosen) ?></td></tr>
    <tr><th>Perguruan Tinggi</th><td>Universitas Sepuluh Nopember Papua Jayapura</td></tr>
</table>
<?= $this->endSection() ?>