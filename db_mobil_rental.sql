-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 07, 2025 at 12:37 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_mobil_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `nama_kriteria` varchar(50) NOT NULL,
  `tipe` enum('benefit','cost') NOT NULL,
  `bobot` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `nama_kriteria`, `tipe`, `bobot`) VALUES
(1, 'Harga Sewa', 'cost', 20.00),
(2, 'Bahan Bakar', 'benefit', 25.00),
(3, 'Kenyamanan', 'benefit', 30.00),
(4, 'Kapasitas Muatan', 'benefit', 15.00),
(5, 'Tahun Pembuatan', 'benefit', 10.00);

-- --------------------------------------------------------

--
-- Table structure for table `mobil`
--

CREATE TABLE `mobil` (
  `id_mobil` int(11) NOT NULL,
  `nama_mobil` varchar(100) NOT NULL,
  `gambar` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobil`
--

INSERT INTO `mobil` (`id_mobil`, `nama_mobil`, `gambar`) VALUES
(1, 'YARIS 1.5 M/T', 'yaris.jpg'),
(2, 'KIJANG INOVA VA/T', 'innova.jpg'),
(3, 'ALPHARD', 'alphard.jpg'),
(4, 'AGYA 1.0 EM/T', 'agya.jpg'),
(5, 'AVANZA 1.3E M/T', 'avanza.jpg'),
(6, 'TOYOTA RUSH', 'rush.jpg'),
(7, 'TOYOTA FORTUNER', 'fortuner.jpg'),
(8, 'TOYOTA VIOS', 'vios.jpg'),
(9, 'TOYOTA CAMRY', 'camry.jpg'),
(10, 'TOYOTA HIACE', 'hiace.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `penilaian`
--

CREATE TABLE `penilaian` (
  `id_penilaian` int(11) NOT NULL,
  `id_mobil` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penilaian`
--

INSERT INTO `penilaian` (`id_penilaian`, `id_mobil`, `id_kriteria`, `nilai`) VALUES
(1, 1, 1, 5),
(2, 1, 2, 5),
(3, 1, 3, 5),
(4, 1, 4, 2),
(5, 1, 5, 5),
(6, 2, 1, 3),
(7, 2, 2, 4),
(8, 2, 3, 4),
(9, 2, 4, 3),
(10, 2, 5, 4),
(11, 3, 1, 2),
(12, 3, 2, 1),
(13, 3, 3, 3),
(14, 3, 4, 1),
(15, 3, 5, 3),
(16, 4, 1, 4),
(17, 4, 2, 3),
(18, 4, 3, 2),
(19, 4, 4, 4),
(20, 4, 5, 2),
(21, 5, 1, 1),
(22, 5, 2, 2),
(23, 5, 3, 1),
(24, 5, 4, 5),
(25, 5, 5, 1),
(26, 6, 1, 4),
(27, 6, 2, 4),
(28, 6, 3, 3),
(29, 6, 4, 4),
(30, 6, 5, 3),
(31, 7, 1, 5),
(32, 7, 2, 2),
(33, 7, 3, 5),
(34, 7, 4, 4),
(35, 7, 5, 4),
(36, 8, 1, 3),
(37, 8, 2, 5),
(38, 8, 3, 3),
(39, 8, 4, 2),
(40, 8, 5, 3),
(41, 9, 1, 5),
(42, 9, 2, 3),
(43, 9, 3, 4),
(44, 9, 4, 3),
(45, 9, 5, 4),
(46, 10, 1, 5),
(47, 10, 2, 1),
(48, 10, 3, 5),
(49, 10, 4, 5),
(50, 10, 5, 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'password123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indexes for table `mobil`
--
ALTER TABLE `mobil`
  ADD PRIMARY KEY (`id_mobil`);

--
-- Indexes for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id_penilaian`);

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
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mobil`
--
ALTER TABLE `mobil`
  MODIFY `id_mobil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `penilaian`
--
ALTER TABLE `penilaian`
  MODIFY `id_penilaian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
