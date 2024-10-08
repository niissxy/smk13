-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2024 at 02:58 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smkn13`
--

-- --------------------------------------------------------

--
-- Table structure for table `xtb_barang`
--

CREATE TABLE `xtb_barang` (
  `kode_barang` varchar(255) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `satuan` varchar(255) NOT NULL,
  `stok` varchar(255) NOT NULL,
  `harga_jual` varchar(255) NOT NULL,
  `id_jenis` varchar(255) NOT NULL,
  `user_id` bigint(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `created_id` varchar(50) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `xtb_barang`
--

INSERT INTO `xtb_barang` (`kode_barang`, `nama_barang`, `satuan`, `stok`, `harga_jual`, `id_jenis`, `user_id`, `created_at`, `created_id`, `updated_at`, `updated_id`) VALUES
('001', 'Wipol', 'pcs', '12', '120000', '001', 1, '2024-10-07 18:36:17', 'aJ', '2024-10-07 18:36:17', 'aJ'),
('003', 'Daia', 'pcs', '14', '14000', '001', 1, '2024-10-07 01:59:56', 'aJ', '2024-10-07 01:59:56', 'aJ'),
('004', 'Jazone', 'pcs', '15', '15000', '001', 1, '2024-10-07 18:35:12', 'aJ', '2024-10-07 18:35:12', 'aJ'),
('006', 'Pepsodent', 'pcs', '16', '120000', '001', 1, '2024-10-08 01:51:18', NULL, '2024-10-08 01:51:18', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `xtb_barang`
--
ALTER TABLE `xtb_barang`
  ADD UNIQUE KEY `xtb_barang_kode_barang_unique` (`kode_barang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
