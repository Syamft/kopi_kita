<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Tambah Menu Kopi</h1>
<form action="<?= base_url('menu') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="form-group">
        <label>Kode Menu</label><br>
        <input type="text" name="kode_menu" value="<?= old('kode_menu') ?>" placeholder="Contoh: KP007" required>
    </div>
    <div class="form-group">
        <label>Nama Menu</label><br>
        <input type="text" name="nama_menu" value="<?= old('nama_menu') ?>" required>
    </div>
    <div class="form-group">
        <label>Kategori</label><br>
        <select name="kategori" required>
            <option value="Coffee">Coffee</option>
            <option value="Signature">Signature</option>
            <option value="Non-Coffee">Non-Coffee</option>
            <option value="Snack">Snack</option>
        </select>
    </div>
    <div class="form-group">
        <label>Harga (Rp)</label><br>
        <input type="number" name="harga" value="<?= old('harga') ?>" required>
    </div>
    <div class="form-group">
        <label>Stok</label><br>
        <input type="number" name="stok" value="<?= old('stok', 10) ?>" required>
    </div>
    <div class="form-group">
        <label>Foto Menu (JPG/PNG, max 2 MB)</label><br>
        <input type="file" name="foto" accept="image/*">
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= base_url('menu') ?>" class="btn btn-warning">Kembali</a>
</form>
<?= $this->endSection() ?>