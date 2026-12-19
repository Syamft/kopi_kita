<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Selamat Datang di Kedai Kopi Kita</h1>
<p>Aplikasi Sistem Informasi Manajemen Kedai Kopi berbasis <strong>CodeIgniter 4</strong> dengan arsitektur MVC, autentikasi, pembatasan hak akses (<strong>Admin</strong> &amp; <strong>Kasir</strong>), CRUD menu, upload foto, pencarian, pagination, serta pencatatan transaksi penjualan.</p>
<p>
    <?php if (session('isLoggedIn')): ?>
        <a href="<?= base_url('menu') ?>" class="btn btn-primary">Lihat Menu Kopi</a>
        <a href="<?= base_url('transaksi') ?>" class="btn btn-warning">Catat Transaksi</a>
    <?php else: ?>
        <a href="<?= base_url('login') ?>" class="btn btn-primary">Login Sekarang</a>
        <a href="<?= base_url('register') ?>" class="btn btn-warning">Daftar Akun Kasir</a>
    <?php endif; ?>
</p>
<?= $this->endSection() ?>