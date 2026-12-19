<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Edit Menu Kopi</h1>
<form action="<?= base_url('menu/update/' . $menu['id']) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="form-group">
        <label>Kode Menu</label><br>
        <input type="text" name="kode_menu" value="<?= old('kode_menu', $menu['kode_menu']) ?>" required>
    </div>
    <div class="form-group">
        <label>Nama Menu</label><br>
        <input type="text" name="nama_menu" value="<?= old('nama_menu', $menu['nama_menu']) ?>" required>
    </div>
    <div class="form-group">
        <label>Kategori</label><br>
        <select name="kategori" required>
            <?php foreach (['Coffee', 'Signature', 'Non-Coffee', 'Snack'] as $kat): ?>
                <option value="<?= $kat ?>" <?= ($menu['kategori'] === $kat) ? 'selected' : '' ?>><?= $kat ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Harga (Rp)</label><br>
        <input type="number" name="harga" value="<?= old('harga', $menu['harga']) ?>" required>
    </div>
    <div class="form-group">
        <label>Stok</label><br>
        <input type="number" name="stok" value="<?= old('stok', $menu['stok']) ?>" required>
    </div>
    <div class="form-group">
        <label>Ganti Foto (opsional, JPG/PNG max 2 MB)</label><br>
        <?php if (! empty($menu['foto'])): ?>
            <img src="<?= base_url('uploads/menu/' . $menu['foto']) ?>" width="80" style="margin:6px 0;border-radius:4px;"><br>
        <?php endif; ?>
        <input type="file" name="foto" accept="image/*">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="<?= base_url('menu') ?>" class="btn btn-warning">Kembali</a>
</form>
<?= $this->endSection() ?>