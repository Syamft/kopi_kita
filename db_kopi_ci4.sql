-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Des 2026 pada 17.42
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kopi_ci4`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_menu` varchar(20) NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `foto` varchar(255) DEFAULT NULL,
  `created_by` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `kode_menu`, `nama_menu`, `kategori`, `harga`, `stok`, `foto`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'KP001', 'Espresso', 'Coffee', 18000, 28, '1797698154_73960b9fee756b8e8b23.jpg', 1, '2026-12-19 15:33:48', '2026-12-19 16:35:54'),
(2, 'KP002', 'Americano', 'Coffee', 20000, 25, '1797698070_644248918b85fcd40bda.jpg', 1, '2026-12-19 15:33:48', '2026-12-19 16:34:30'),
(3, 'KP003', 'Cappuccino', 'Coffee', 25000, 16, '1797698035_56c9a18031dbda6f790c.jpg', 1, '2026-12-19 15:33:48', '2026-12-19 16:33:55'),
(4, 'KP004', 'Caffe Latte', 'Coffee', 27000, 22, '1797697992_b55824391dd2bc74cd17.jpg', 1, '2026-12-19 15:33:48', '2026-12-19 16:33:12'),
(5, 'KP005', 'Kopi Susu Gula Aren', 'Signature', 22000, 40, '1797697904_4b9d2211e925d93a666f.jpg', 1, '2026-12-19 15:33:48', '2026-12-19 16:31:44'),
(6, 'KP006', 'Matcha Latte', 'Non-Coffee', 26000, 14, '1797697792_8023e8a8aa23a2e14e7a.jpg', 1, '2026-12-19 15:33:48', '2026-12-19 16:29:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-12-20-000001', 'App\\Database\\Migrations\\CreateUsers', 'default', 'App', 1797693999, 1),
(2, '2026-12-20-000002', 'App\\Database\\Migrations\\CreateMenu', 'default', 'App', 1797693999, 1),
(3, '2026-12-20-000003', 'App\\Database\\Migrations\\CreateTransaksi', 'default', 'App', 1797693999, 1),
(4, '2026-12-20-000004', 'App\\Database\\Migrations\\AddPembayaranToTransaksi', 'default', 'App', 1797697112, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(30) NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT 'Umum',
  `menu_id` int(11) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `uang_bayar` int(11) DEFAULT 0,
  `kembalian` int(11) DEFAULT 0,
  `created_by` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `nama_pelanggan`, `menu_id`, `jumlah`, `total_harga`, `uang_bayar`, `kembalian`, `created_by`, `created_at`) VALUES
(1, 'TRX-2026121916102362', 'Umum', 6, 1, 26000, 0, 0, 1, '2026-12-19 16:10:23'),
(2, 'TRX-2026121916111485', 'Umum', 3, 4, 100000, 0, 0, 2, '2026-12-19 16:11:14'),
(3, 'TRX-2026121916273419', 'andi', 1, 2, 36000, 90000, 54000, 2, '2026-12-19 16:27:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'kasir',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Syam Admin', 'admin@kopikita.com', '$2y$10$He43GcCujNIPWv419ftspeJXziLUesVJeeYR6xkd9fjoGNktdD9pK', 'admin', '2026-12-19 15:33:48', '2026-12-19 15:33:48'),
(2, 'Budi Kasir', 'kasir@kopikita.com', '$2y$10$8pglePofvZbj2qTBhfEueuZaVVv0V9ls7cX2b0dAcnWCCQ1mIC2z.', 'kasir', '2026-12-19 15:33:48', '2026-12-19 15:33:48');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_menu` (`kode_menu`),
  ADD KEY `menu_created_by_foreign` (`created_by`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `transaksi_menu_id_foreign` (`menu_id`),
  ADD KEY `transaksi_created_by_foreign` (`created_by`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  ADD CONSTRAINT `transaksi_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
