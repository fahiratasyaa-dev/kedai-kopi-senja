-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 11:34 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kedai`
--

-- --------------------------------------------------------

--
-- Table structure for table `daftar_kasir`
--

CREATE TABLE `daftar_kasir` (
  `id` int(11) NOT NULL,
  `nama_kasir` varchar(100) NOT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daftar_kasir`
--

INSERT INTO `daftar_kasir` (`id`, `nama_kasir`, `status`) VALUES
(1, 'Nadia Putri', 'Aktif'),
(2, 'Aulia Rahma', 'Aktif'),
(3, 'Dinda Safitri', 'Aktif'),
(4, 'Rizky Pratama', 'Aktif'),
(5, 'Fajar Ramadhan', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksis`
--

CREATE TABLE `detail_transaksis` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksis`
--

INSERT INTO `detail_transaksis` (`id`, `transaksi_id`, `menu_id`, `harga_satuan`, `jumlah`, `subtotal`) VALUES
(23, 12, 2, 18000, 1, 18000),
(24, 12, 19, 18000, 1, 18000),
(25, 13, 2, 18000, 1, 18000),
(26, 13, 11, 17000, 1, 17000),
(27, 14, 3, 22000, 1, 22000),
(28, 14, 9, 18000, 1, 18000),
(29, 15, 15, 22000, 1, 22000),
(30, 15, 20, 25000, 1, 25000),
(31, 16, 6, 25000, 1, 25000),
(32, 16, 10, 25000, 1, 25000),
(33, 17, 1, 15000, 1, 15000),
(34, 17, 12, 15000, 1, 15000),
(35, 18, 5, 28000, 1, 28000),
(36, 18, 19, 18000, 1, 18000),
(37, 19, 8, 23000, 1, 23000),
(38, 19, 11, 17000, 1, 17000),
(39, 20, 4, 22000, 1, 22000),
(40, 20, 9, 18000, 1, 18000),
(41, 21, 16, 25000, 1, 25000),
(42, 21, 20, 25000, 1, 25000),
(43, 22, 18, 15000, 1, 15000),
(44, 22, 10, 25000, 1, 25000),
(45, 23, 2, 18000, 1, 18000),
(46, 23, 12, 15000, 1, 15000),
(47, 24, 17, 23000, 1, 23000),
(48, 24, 19, 18000, 1, 18000),
(49, 25, 3, 22000, 1, 22000),
(50, 25, 10, 25000, 1, 25000),
(51, 26, 7, 20000, 1, 20000),
(52, 26, 11, 17000, 1, 17000),
(53, 27, 15, 22000, 1, 22000),
(54, 27, 9, 18000, 1, 18000),
(55, 28, 5, 28000, 1, 28000),
(56, 28, 20, 25000, 1, 25000);

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` enum('Kopi','Non-Kopi','Makanan') NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `nama_menu`, `gambar`, `kategori`, `harga`, `stok`) VALUES
(1, 'Espresso', 'espresso.jpg', 'Kopi', 15000, 29),
(2, 'Americano', 'americano.jpg', 'Kopi', 18000, 24),
(3, 'Cafe Latte', 'cafe_latte.jpg', 'Kopi', 22000, 12),
(4, 'Cappuccino', 'cappuccino.jpg', 'Kopi', 22000, 18),
(5, 'Caramel Macchiato', 'caramel_macchiato.jpg', 'Kopi', 28000, 15),
(6, 'Matcha Latte', 'matcha_latte.jpg', 'Non-Kopi', 25000, 18),
(7, 'Chocolate', 'chocolate.jpg', 'Non-Kopi', 20000, 16),
(8, 'Red Velvet', 'red_velvet.jpg', 'Non-Kopi', 23000, 14),
(9, 'French Fries', 'french_fries.jpg', 'Makanan', 18000, 8),
(10, 'Chicken Sandwich', 'chicken_sandwich.jpg', 'Makanan', 25000, 15),
(11, 'Croissant', 'croissant.jpg', 'Makanan', 17000, 10),
(12, 'Roti Bakar', 'roti_bakar.jpg', 'Makanan', 15000, 20),
(15, 'Kopi Susu Gula Aren', 'kopi_susu_gula_aren.jpg', 'Kopi', 22000, 20),
(16, 'Vanilla Latte', 'vanilla_latte.jpg', 'Kopi', 25000, 20),
(17, 'Taro Latte', 'taro_latte.jpg', 'Non-Kopi', 23000, 20),
(18, 'Lemon Tea', 'lemon_tea.jpg', 'Non-Kopi', 15000, 20),
(19, 'Onion Rings', 'onion_rings.jpg', 'Makanan', 18000, 14),
(20, 'Waffle', 'waffle.jpg', 'Makanan', 25000, 15);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `kode_transaksi` varchar(20) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `kasir_id` int(11) DEFAULT NULL,
  `total_bayar` int(11) NOT NULL,
  `tanggal_transaksi` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `nama_pelanggan`, `user_id`, `kasir_id`, `total_bayar`, `tanggal_transaksi`) VALUES
(12, 'TRX-20261211-001', 'Dapa', 3, 1, 36000, '2026-12-11 22:52:31'),
(13, 'TRX-20260911-001', 'Nadia', 3, 1, 35000, '2026-09-11 09:15:00'),
(14, 'TRX-20260915-001', 'Rani', 3, 2, 40000, '2026-09-15 13:20:00'),
(15, 'TRX-20260920-001', 'Dapa', 3, 3, 47000, '2026-09-20 16:45:00'),
(16, 'TRX-20260925-001', 'Fikri', 3, 4, 50000, '2026-09-25 10:30:00'),
(17, 'TRX-20261002-001', 'Alya', 3, 5, 30000, '2026-10-02 14:10:00'),
(18, 'TRX-20261008-001', 'Rizal', 3, 1, 46000, '2026-10-08 11:25:00'),
(19, 'TRX-20261014-001', 'Salsa', 3, 2, 40000, '2026-10-14 17:00:00'),
(20, 'TRX-20261020-001', 'Intan', 3, 3, 40000, '2026-10-20 12:40:00'),
(21, 'TRX-20261027-001', 'Bima', 3, 4, 50000, '2026-10-27 15:15:00'),
(22, 'TRX-20261103-001', 'Tasya', 3, 5, 40000, '2026-11-03 09:50:00'),
(23, 'TRX-20261109-001', 'Dinda', 3, 1, 33000, '2026-11-09 13:35:00'),
(24, 'TRX-20261115-001', 'Fahri', 3, 2, 41000, '2026-11-15 16:20:00'),
(25, 'TRX-20261121-001', 'Putri', 3, 3, 47000, '2026-11-21 10:05:00'),
(26, 'TRX-20261128-001', 'Kevin', 3, 4, 37000, '2026-11-28 18:10:00'),
(27, 'TRX-20261203-001', 'Aurel', 3, 5, 40000, '2026-12-03 11:45:00'),
(28, 'TRX-20261207-001', 'Naufal', 3, 1, 53000, '2026-12-07 14:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Owner','Admin','Kasir') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Owner', 'owner', '$2y$12$JJJ54XPQwUfJ9HdBNFwmN.BxKlsvGNTwFAUfgvnoiQaqtfvqAmQL6', 'Owner', '2026-12-11 13:36:58'),
(2, 'Admin', 'admin', '$2y$12$kL0VtSmmbS0tdZB6UTggYOJyDrdj/N/QAD2S25bZsexkP8knnDLdm', 'Admin', '2026-12-11 13:36:58'),
(3, 'Kasir', 'kasir', '$2y$12$ck3mhWGEs3jvJrev1S905..AGkKSMeVazty9xBLxPAJcDgVQKCQmG', 'Kasir', '2026-12-11 13:36:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `daftar_kasir`
--
ALTER TABLE `daftar_kasir`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_transaksis`
--
ALTER TABLE `detail_transaksis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `fk_transaksi_kasir` (`kasir_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `daftar_kasir`
--
ALTER TABLE `daftar_kasir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `detail_transaksis`
--
ALTER TABLE `detail_transaksis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksis`
--
ALTER TABLE `detail_transaksis`
  ADD CONSTRAINT `detail_transaksis_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_transaksis_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_kasir` FOREIGN KEY (`kasir_id`) REFERENCES `daftar_kasir` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
