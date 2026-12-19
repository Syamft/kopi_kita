<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #f5eee6;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 16px;
            color: #111;
        }
        .struk {
            width: 320px;
            background: #fff;
            padding: 20px;
            border: 1px dashed #888;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }
        .center { text-align: center; }
        .line { border-top: 1px dashed #555; margin: 10px 0; }
        .row { display: flex; justify-content: space-between; font-size: 13px; margin: 4px 0; }
        .bold { font-weight: bold; }
        .actions { margin-top: 18px; display: flex; gap: 10px; }
        .btn {
            padding: 9px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-family: sans-serif;
            font-size: 13.5px;
            font-weight: 600;
        }
        .btn-print { background: #3b2419; color: #fff; }
        .btn-back { background: #d7ccc8; color: #241610; }
        @media print {
            body { background: #fff; padding: 0; }
            .struk { border: none; box-shadow: none; width: 100%; max-width: 300px; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="center">
            <h3 style="margin:0;">KEDAI KOPI KITA</h3>
            <small>Jayapura, Papua</small>
        </div>
        <div class="line"></div>
        <div class="row"><span>Kode</span><span><?= esc($trx['kode_transaksi']) ?></span></div>
        <div class="row"><span>Tanggal</span><span><?= esc($trx['created_at']) ?></span></div>
        <div class="row"><span>Kasir</span><span><?= esc($trx['nama_kasir'] ?? '-') ?></span></div>
        <div class="row"><span>Pelanggan</span><span><?= esc($trx['nama_pelanggan'] ?? 'Umum') ?></span></div>
        <div class="line"></div>
        <div class="row bold"><span><?= esc($trx['nama_menu']) ?></span></div>
        <div class="row">
            <span><?= esc($trx['jumlah']) ?> x Rp <?= number_format($trx['harga'], 0, ',', '.') ?></span>
            <span>Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></span>
        </div>
        <div class="line"></div>
        <div class="row bold"><span>TOTAL</span><span>Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></span></div>
        <div class="row"><span>BAYAR</span><span>Rp <?= number_format($trx['uang_bayar'], 0, ',', '.') ?></span></div>
        <div class="row bold"><span>KEMBALIAN</span><span>Rp <?= number_format($trx['kembalian'], 0, ',', '.') ?></span></div>
        <div class="line"></div>
        <div class="center" style="font-size:12px;">
            Terima kasih telah berkunjung!<br>
            Selamat menikmati kopi Anda ☕
        </div>
    </div>

    <div class="actions">
        <button onclick="window.print()" class="btn btn-print">Cetak Struk</button>
        <a href="<?= base_url('transaksi') ?>" class="btn btn-back">Kembali</a>
    </div>
</body>
</html>