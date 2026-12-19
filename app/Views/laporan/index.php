<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
    <h1 style="margin:0;">Laporan Penjualan &amp; Best Seller</h1>
    <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak Laporan</button>
</div>

<!-- Ringkasan Omzet -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:24px;">
    <div style="background:#f5eee6;border:1px solid #e6dad0;border-radius:12px;padding:16px 18px;">
        <div style="font-size:12.5px;font-weight:700;color:#786256;text-transform:uppercase;">Total Transaksi</div>
        <div style="font-size:26px;font-weight:800;color:#241610;margin-top:4px;"><?= esc($totalTransaksi) ?></div>
    </div>
    <div style="background:#f5eee6;border:1px solid #e6dad0;border-radius:12px;padding:16px 18px;">
        <div style="font-size:12.5px;font-weight:700;color:#786256;text-transform:uppercase;">Total Cup Terjual</div>
        <div style="font-size:26px;font-weight:800;color:#5c3a28;margin-top:4px;"><?= esc($totalItem) ?> cup</div>
    </div>
    <div style="background:linear-gradient(135deg,#3b2419,#5c3a28);border-radius:12px;padding:16px 18px;color:#fff;">
        <div style="font-size:12.5px;font-weight:700;opacity:0.8;text-transform:uppercase;">Total Pendapatan</div>
        <div style="font-size:24px;font-weight:800;margin-top:4px;">Rp <?= number_format($totalOmzet, 0, ',', '.') ?></div>
    </div>
</div>

<!-- Tabel Best Seller -->
<h3>🏆 Menu Best Seller (Terlaris)</h3>
<table>
    <thead>
        <tr>
            <th>Peringkat</th>
            <th>Kode</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Total Terjual</th>
            <th>Total Pendapatan</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($bestSeller)): ?>
            <tr><td colspan="6" style="text-align:center;">Belum ada data penjualan.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($bestSeller as $b): ?>
                <tr>
                    <td><strong>#<?= $no++ ?></strong></td>
                    <td><?= esc($b['kode_menu']) ?></td>
                    <td><strong><?= esc($b['nama_menu']) ?></strong></td>
                    <td><?= esc($b['kategori']) ?></td>
                    <td><?= esc($b['total_terjual']) ?> cup</td>
                    <td>Rp <?= number_format($b['total_pendapatan'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<!-- Rekap Seluruh Transaksi -->
<h3>Rekap Seluruh Transaksi</h3>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Menu</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Kasir</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($transaksi)): ?>
            <tr><td colspan="7" style="text-align:center;">Belum ada transaksi.</td></tr>
        <?php else: ?>
            <?php foreach ($transaksi as $t): ?>
                <tr>
                    <td><strong><?= esc($t['kode_transaksi']) ?></strong></td>
                    <td><?= esc($t['created_at']) ?></td>
                    <td><?= esc($t['nama_pelanggan'] ?? 'Umum') ?></td>
                    <td><?= esc($t['nama_menu']) ?></td>
                    <td><?= esc($t['jumlah']) ?></td>
                    <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                    <td><?= esc($t['nama_kasir'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?= $this->endSection() ?>