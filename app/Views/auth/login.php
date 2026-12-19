<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Login Pengguna</h1>
<form action="<?= base_url('login') ?>" method="post">
    <?= csrf_field() ?>
    <div class="form-group">
        <label>Email</label><br>
        <input type="email" name="email" value="<?= old('email') ?>" required>
    </div>
    <div class="form-group">
        <label>Password</label><br>
        <input type="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary">Login</button>
</form>
<p style="margin-top:16px;font-size:13px;color:#5d4037;">
    Akun demo:<br>
    • Admin: <strong>admin@kopikita.com</strong> / <strong>admin123</strong><br>
    • Kasir: <strong>kasir@kopikita.com</strong> / <strong>kasir123</strong>
</p>
<?= $this->endSection() ?>