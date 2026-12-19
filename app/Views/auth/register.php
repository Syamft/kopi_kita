<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Registrasi Akun Kasir</h1>
<form action="<?= base_url('register') ?>" method="post">
    <?= csrf_field() ?>
    <div class="form-group">
        <label>Nama Lengkap</label><br>
        <input type="text" name="nama" value="<?= old('nama') ?>" required>
    </div>
    <div class="form-group">
        <label>Email</label><br>
        <input type="email" name="email" value="<?= old('email') ?>" required>
    </div>
    <div class="form-group">
        <label>Password (min. 6 karakter)</label><br>
        <input type="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary">Daftar</button>
</form>
<?= $this->endSection() ?>