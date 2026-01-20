-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 20, 2026 at 07:40 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uts_konsultasi_role`
--
CREATE DATABASE IF NOT EXISTS `uts_konsultasi_role` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `uts_konsultasi_role`;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_dosen`
--

CREATE TABLE `jadwal_dosen` (
  `id` int NOT NULL,
  `dosen_id` int NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `status` enum('Kosong','Terisi') DEFAULT 'Kosong',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jadwal_dosen`
--

INSERT INTO `jadwal_dosen` (`id`, `dosen_id`, `hari`, `jam_mulai`, `jam_selesai`, `status`, `created_at`) VALUES
(1, 3, 'Selasa', '08:30:00', '10:10:00', 'Kosong', '2026-01-12 17:14:56'),
(2, 3, 'Senin', '23:19:00', '23:23:00', 'Kosong', '2026-01-16 14:17:19');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_konsultasi`
--

CREATE TABLE `jadwal_konsultasi` (
  `id` int NOT NULL,
  `mahasiswa_id` int NOT NULL,
  `dosen_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `keperluan` text,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jadwal_konsultasi`
--

INSERT INTO `jadwal_konsultasi` (`id`, `mahasiswa_id`, `dosen_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `keperluan`, `status`) VALUES
(1, 1, 3, '2026-01-15', '10:00:00', '10:30:00', 'Konsultasi Tugas Akhir', 'Approved'),
(2, 2, 4, '2026-01-16', '11:00:00', '11:30:00', 'Diskusi Proposal', 'Rejected'),
(3, 1, 4, '2026-01-12', '10:00:00', '11:00:00', 'keterangan', 'Rejected'),
(4, 1, 3, '2026-01-13', '02:39:00', '03:40:00', 'ewfq', 'Approved'),
(5, 2, 3, '2026-01-13', '05:44:00', '06:44:00', 'tt', 'Approved'),
(6, 2, 3, '2026-01-23', '23:19:00', '23:23:00', 'jjj', 'Approved'),
(7, 1, 3, '2026-01-16', '22:26:00', '22:27:00', 'asdfghjklppp', 'Rejected');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `nama`, `role`) VALUES
(1, 'mhs01', 'eb67db6839be4d7309b3a070101dc9756e443291a945df9d0b8afa433678cb44', 'jabir', 'mahasiswa'),
(2, 'mhs02', 'eb67db6839be4d7309b3a070101dc9756e443291a945df9d0b8afa433678cb44', 'Takanori Iwata', 'mahasiswa'),
(3, 'dosen1', '6a43336baf50915c0042ba1ccecc7c75072763569bf8ad735bd7f6b4419ceb67', 'Dr. Budi Hartono', 'dosen'),
(4, 'dosen2', '6a43336baf50915c0042ba1ccecc7c75072763569bf8ad735bd7f6b4419ceb67', 'Dr. Ratna Dewi', 'dosen'),
(7, 'iwata', '5612e89f00c57e86a1e60d9be54477515afe966034a06975b0fc7d1a64aa3825', 'iwata', 'mahasiswa'),
(8, 'admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 'admin', 'admin'),
(9, 'takanori', '1496bf17affb6855291e468edec2e2ef46f4e1cea79e50bc23c064cfc91df49a', 'takanori', 'mahasiswa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jadwal_dosen`
--
ALTER TABLE `jadwal_dosen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dosen_id` (`dosen_id`);

--
-- Indexes for table `jadwal_konsultasi`
--
ALTER TABLE `jadwal_konsultasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mahasiswa_id` (`mahasiswa_id`),
  ADD KEY `dosen_id` (`dosen_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jadwal_dosen`
--
ALTER TABLE `jadwal_dosen`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jadwal_konsultasi`
--
ALTER TABLE `jadwal_konsultasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal_dosen`
--
ALTER TABLE `jadwal_dosen`
  ADD CONSTRAINT `jadwal_dosen_ibfk_1` FOREIGN KEY (`dosen_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jadwal_konsultasi`
--
ALTER TABLE `jadwal_konsultasi`
  ADD CONSTRAINT `jadwal_konsultasi_ibfk_1` FOREIGN KEY (`mahasiswa_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_konsultasi_ibfk_2` FOREIGN KEY (`dosen_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
