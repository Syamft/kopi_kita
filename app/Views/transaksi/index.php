<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Transaksi Kasir</h1>

<!-- Ringkasan Penjualan -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:22px;">
    <div style="background:#f5eee6;border:1px solid #e6dad0;border-radius:12px;padding:16px 18px;">
        <div style="font-size:12.5px;font-weight:700;color:#786256;text-transform:uppercase;letter-spacing:0.04em;">Total Transaksi</div>
        <div style="font-size:26px;font-weight:800;color:#241610;margin-top:4px;"><?= esc($totalTransaksi) ?></div>
    </div>
    <div style="background:#f5eee6;border:1px solid #e6dad0;border-radius:12px;padding:16px 18px;">
        <div style="font-size:12.5px;font-weight:700;color:#786256;text-transform:uppercase;letter-spacing:0.04em;">Total Item Terjual</div>
        <div style="font-size:26px;font-weight:800;color:#5c3a28;margin-top:4px;"><?= esc($totalItem) ?> cup</div>
    </div>
    <div style="background:linear-gradient(135deg,#3b2419,#5c3a28);border-radius:12px;padding:16px 18px;color:#fff;">
        <div style="font-size:12.5px;font-weight:700;opacity:0.8;text-transform:uppercase;letter-spacing:0.04em;">Total Omzet</div>
        <div style="font-size:24px;font-weight:800;margin-top:4px;">Rp <?= number_format($totalOmzet, 0, ',', '.') ?></div>
    </div>
</div>

<!-- Form Input Kasir -->
<form action="<?= base_url('transaksi') ?>" method="post" style="background:#faf6f1;border:1px solid #e6dad0;padding:22px;border-radius:12px;margin-bottom:24px;">
    <?= csrf_field() ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;">
        <div class="form-group">
            <label>Nama Pelanggan</label><br>
            <input type="text" name="nama_pelanggan" value="<?= old('nama_pelanggan', 'Umum') ?>" placeholder="Contoh: Andi" required>
        </div>
        <div class="form-group">
            <label>Pilih Menu Kopi</label><br>
            <select name="menu_id" id="menu_id" required>
                <?php foreach ($menuList as $m): ?>
                    <option value="<?= $m['id'] ?>" data-harga="<?= $m['harga'] ?>" <?= old('menu_id') == $m['id'] ? 'selected' : '' ?>>
                        <?= esc($m['nama_menu']) ?> — Rp <?= number_format($m['harga'], 0, ',', '.') ?> (Stok: <?= $m['stok'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Jumlah Pesanan</label><br>
            <input type="number" name="jumlah" id="jumlah" value="<?= old('jumlah', 1) ?>" min="1" required>
        </div>
        <div class="form-group">
            <label>Uang Bayar Pelanggan (Rp)</label><br>
            <input type="number" name="uang_bayar" id="uang_bayar" value="<?= old('uang_bayar', '') ?>" min="0" placeholder="Contoh: 50000" required>
        </div>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:18px;align-items:center;margin:8px 0 16px;padding:12px 16px;background:#fff;border:1px solid #e6dad0;border-radius:10px;">
        <div><strong>Total Bayar:</strong> <span id="tampil_total" style="font-size:17px;color:#3b2419;font-weight:800;">Rp 0</span></div>
        <div><strong>Kembalian:</strong> <span id="tampil_kembalian" style="font-size:17px;color:#027a48;font-weight:800;">Rp 0</span></div>
    </div>

    <button type="submit" class="btn btn-primary">Bayar &amp; Cetak Struk</button>
</form>

<h3>Riwayat Transaksi</h3>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>Menu</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Bayar</th>
            <th>Kembalian</th>
            <th>Kasir</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($transaksi)): ?>
            <tr><td colspan="9" style="text-align:center;">Belum ada transaksi.</td></tr>
        <?php else: ?>
            <?php foreach ($transaksi as $t): ?>
                <tr>
                    <td><strong><?= esc($t['kode_transaksi']) ?></strong></td>
                    <td><?= esc($t['nama_pelanggan'] ?? 'Umum') ?></td>
                    <td><?= esc($t['nama_menu']) ?></td>
                    <td><?= esc($t['jumlah']) ?></td>
                    <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($t['uang_bayar'] ?? 0, 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($t['kembalian'] ?? 0, 0, ',', '.') ?></td>
                    <td><?= esc($t['nama_kasir'] ?? '-') ?></td>
                    <td>
                        <a href="<?= base_url('transaksi/struk/' . $t['id']) ?>" class="btn btn-warning btn-sm">Cetak Struk</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<script>
    const menuSelect = document.getElementById('menu_id');
    const qtyInput = document.getElementById('jumlah');
    const bayarInput = document.getElementById('uang_bayar');
    const tampilTotal = document.getElementById('tampil_total');
    const tampilKembalian = document.getElementById('tampil_kembalian');

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitung() {
        const selected = menuSelect.options[menuSelect.selectedIndex];
        const harga = parseInt(selected?.dataset.harga || 0);
        const qty = parseInt(qtyInput.value || 0);
        const bayar = parseInt(bayarInput.value || 0);
        const total = harga * qty;
        const kembali = bayar - total;

        tampilTotal.textContent = formatRupiah(total);
        if (bayar === 0) {
            tampilKembalian.textContent = 'Rp 0';
            tampilKembalian.style.color = '#786256';
        } else if (kembali < 0) {
            tampilKembalian.textContent = 'Kurang ' + formatRupiah(Math.abs(kembali));
            tampilKembalian.style.color = '#d92d20';
        } else {
            tampilKembalian.textContent = formatRupiah(kembali);
            tampilKembalian.style.color = '#027a48';
        }
    }

    menuSelect.addEventListener('change', hitung);
    qtyInput.addEventListener('input', hitung);
    bayarInput.addEventListener('input', hitung);
    hitung();
</script>
<?= $this->endSection() ?>