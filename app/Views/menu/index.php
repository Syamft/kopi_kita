<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Daftar Menu Kopi</h1>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:10px;">
    <?php if (session('role') === 'admin'): ?>
        <a href="<?= base_url('menu/tambah') ?>" class="btn btn-primary">+ Tambah Menu</a>
    <?php else: ?>
        <span><em>Login sebagai Kasir (hanya lihat menu &amp; transaksi)</em></span>
    <?php endif; ?>

    <form action="<?= base_url('menu') ?>" method="get" style="display:flex;gap:6px;">
        <input type="text" name="keyword" value="<?= esc($keyword ?? '') ?>" placeholder="Cari kode, nama, kategori..." style="width:240px;margin:0;">
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>Foto</th>
            <th>Kode</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Petugas</th>
            <?php if (session('role') === 'admin'): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($menu)): ?>
            <tr><td colspan="8" style="text-align:center;">Data menu tidak ditemukan.</td></tr>
        <?php else: ?>
            <?php foreach ($menu as $m): ?>
                <tr>
                    <td style="text-align:center;">
                        <?php if (! empty($m['foto'])): ?>
                            <img src="<?= base_url('uploads/menu/' . $m['foto']) ?>" alt="<?= esc($m['nama_menu']) ?>" width="65" style="border-radius:4px;">
                        <?php else: ?>
                            <small>No Foto</small>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($m['kode_menu']) ?></td>
                    <td><?= esc($m['nama_menu']) ?></td>
                    <td><?= esc($m['kategori']) ?></td>
                    <td>Rp <?= number_format($m['harga'], 0, ',', '.') ?></td>
                    <td><?= esc($m['stok']) ?></td>
                    <td><?= esc($m['nama_petugas'] ?? '-') ?></td>
                    <?php if (session('role') === 'admin'): ?>
                        <td>
                            <a href="<?= base_url('menu/edit/' . $m['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form action="<?= base_url('menu/delete/' . $m['id']) ?>" method="post" style="display:inline;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus menu ini?')">Hapus</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?= $pager->links('menu') ?>
<?= $this->endSection() ?>