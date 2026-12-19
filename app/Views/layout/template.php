<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Kedai Kopi Kita') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --espresso: #241610;
            --roast: #3b2419;
            --mocha: #5c3a28;
            --caramel: #b67e4a;
            --caramel-hover: #9c6838;
            --cream: #faf6f1;
            --surface: #ffffff;
            --surface-soft: #f5eee6;
            --border: #e6dad0;
            --text: #2a1d17;
            --muted: #786256;
            --success-bg: #ecfdf3;
            --success-text: #027a48;
            --success-border: #abefc6;
            --danger: #d92d20;
            --danger-hover: #b42318;
            --danger-bg: #fef3f2;
            --danger-border: #fecdca;
            --shadow-sm: 0 2px 8px rgba(36, 22, 16, 0.05);
            --shadow-md: 0 12px 32px rgba(36, 22, 16, 0.08);
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(circle at top right, rgba(182, 126, 74, 0.14), transparent 36%),
                radial-gradient(circle at bottom left, rgba(59, 36, 25, 0.08), transparent 40%),
                var(--cream);
            color: var(--text);
            line-height: 1.55;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, var(--espresso) 0%, var(--roast) 65%, #523222 100%);
            color: #fff;
            padding: 20px 28px;
            position: relative;
            overflow: hidden;
        }

        header::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -80px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(182, 126, 74, 0.28), transparent 70%);
            pointer-events: none;
        }

        header h2 {
            max-width: 1120px;
            margin: 0 auto;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Sticky Modern Navbar */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 12px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: var(--shadow-sm);
        }

        nav > div {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        nav a {
            color: var(--text);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 14px;
            border-radius: 999px;
            transition: all 0.2s ease;
        }

        nav a:hover {
            background: var(--surface-soft);
            color: var(--mocha);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            color: var(--muted);
        }

        .nav-right span {
            background: var(--surface-soft);
            border: 1px solid var(--border);
            color: var(--roast);
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 500;
        }

        /* Main Container Card */
        main {
            flex: 1;
            width: calc(100% - 32px);
            max-width: 1120px;
            margin: 28px auto;
            background: var(--surface);
            padding: 32px;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
        }

        main h1 {
            margin: 0 0 18px;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--espresso);
        }

        main h3 {
            margin: 24px 0 10px;
            font-size: 18px;
            font-weight: 700;
            color: var(--roast);
        }

        /* Modern Tables */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            font-size: 14px;
        }

        th, td {
            padding: 13px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        th {
            background: var(--surface-soft);
            color: var(--roast);
            font-weight: 700;
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        tbody tr {
            transition: background 0.15s ease;
        }

        tbody tr:hover {
            background: #fcf9f5;
        }

        td img {
            border-radius: 8px;
            object-fit: cover;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.15s ease, box-shadow 0.2s ease, background 0.2s ease;
            box-shadow: var(--shadow-sm);
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(36, 22, 16, 0.14);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--roast), var(--mocha));
            color: #fff;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--espresso), var(--roast));
        }

        .btn-warning {
            background: var(--caramel);
            color: #fff;
        }

        .btn-warning:hover {
            background: var(--caramel-hover);
        }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background: var(--danger-hover);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12.5px;
            border-radius: 8px;
        }

        /* Alerts */
        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-hover);
            border: 1px solid var(--danger-border);
        }

        /* Forms */
        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: inline-block;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--roast);
            margin-bottom: 4px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            max-width: 440px;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            margin-top: 4px;
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            background: #fff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--caramel);
            box-shadow: 0 0 0 3px rgba(182, 126, 74, 0.18);
        }

        /* Pagination */
        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            gap: 6px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination li a,
        .pagination li span {
            display: inline-block;
            padding: 8px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            color: var(--roast);
            font-weight: 600;
            font-size: 13.5px;
            background: #fff;
            transition: all 0.2s ease;
        }

        .pagination li a:hover {
            background: var(--surface-soft);
            border-color: var(--caramel);
        }

        .pagination li.active a,
        .pagination li.active span {
            background: var(--roast);
            border-color: var(--roast);
            color: #fff;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 18px 20px;
            background: var(--espresso);
            color: #d7c7ba;
            font-size: 13px;
            letter-spacing: 0.01em;
            margin-top: auto;
        }

        @media (max-width: 720px) {
            nav { padding: 12px 16px; }
            main { padding: 20px; margin: 16px auto; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
        }

        @media print {
            header, nav, footer, .btn { display: none !important; }
            body { background: #fff; }
            main { border: none; box-shadow: none; margin: 0; padding: 0; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>
<header>
    <h2>☕ Kedai Kopi Kita <span style="font-weight:400;opacity:0.75;font-size:15px;">| Sistem Informasi Manajemen</span></h2>
</header>
<nav>
    <div>
        <a href="<?= base_url('/') ?>">Beranda</a>
        <a href="<?= base_url('tentang') ?>">Tentang</a>
        <?php if (session('isLoggedIn')): ?>
            <a href="<?= base_url('menu') ?>">Menu Kopi</a>
            <a href="<?= base_url('transaksi') ?>">Transaksi</a>
            <?php if (session('role') === 'admin'): ?>
                <a href="<?= base_url('laporan') ?>">Laporan</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="nav-right">
        <?php if (session('isLoggedIn')): ?>
            <span>Halo, <strong><?= esc(session('nama')) ?></strong> (<?= esc(strtoupper(session('role'))) ?>)</span>
            <form action="<?= base_url('logout') ?>" method="post" style="display:inline;margin:0;">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= base_url('login') ?>">Login</a>
            <a href="<?= base_url('register') ?>" class="btn btn-primary btn-sm" style="color:#fff;">Registrasi</a>
        <?php endif; ?>
    </div>
</nav>
<main>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-error">
            <ul style="margin:0;padding-left:18px;">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>
<footer>
    &copy; 2026 Kedai Kopi Kita — Pemrograman Web II (CodeIgniter 4) &bull; Syam Fatonah Jamaluddin (202515011)
</footer>
</body>
</html>