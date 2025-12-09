-- Bersihin mode dasar
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

START TRANSACTION;

-- Matikan sementara cek foreign key supaya bisa drop urutannya bebas
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `detail_servis`;
DROP TABLE IF EXISTS `servis`;
DROP TABLE IF EXISTS `kendaraan`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- =======================
-- TABEL USERS
-- =======================
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pelanggan') NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Admin Utama', 'admin@bengkel.com', 'hashpass1', 'admin'),
(2, 'Budi Santoso', 'budi@gmail.com', 'hashpass2', 'pelanggan'),
(3, 'Siti Aisyah', 'siti@gmail.com', 'hashpass3', 'pelanggan'),
(4, 'Rahmat Hidayat', 'rahmat@gmail.com', 'hashpass4', 'pelanggan'),
(5, 'Dewi Lestari', 'dewi@gmail.com', 'hashpass5', 'pelanggan'),
(6, 'sausan', 'sausanshalihah22@gmail.com', '$2y$10$ZcB8/kP0na2egHRDFhfbg.aF23w0.cEX/VLPji.D42afhbAWDT3hu', 'admin'),
(7, 'mango', 'admin@gmail.com', '$2y$10$Pr5b7YaCWg935dR6LZ1GDuS6FZ4MuQrmO/Y0Sfdtsrex3rnhOCPUq', 'admin'),
(8, 'oscar', 'oscar@gmail.com', '$2y$10$LWO4oqnkOUxGGssZgDA9jOrm6drW33UkkBadW3GOIOXPTpJT0utz.', 'admin'),
(9, 'yahya', 'yahya@gmail.com', '$2y$10$ACcPB6TQeR6sQ/p.gxmmOuqiVB/cb.Gg8VKj/FMpwgn9ydEwttzGe', 'pelanggan'),
(10, 'maryam a', 'maryam21@gmail.com', '$2y$10$atuYJzV6K47FCxQg84Z3JOfSlV2qCSPzH3Q/6WJNMo3IKrGnUGG5K', 'admin'),
(12, 'STATIK 2024', 'root@gmail.com', '$2y$10$tux2XxPRNS1J3U92M3NtjunH3yM3BNaD.zj5QaSaOK7iyPAWbUBOe', 'admin'),
(16, 'Shalihah Alfirdausi', 'aziz@gmail.com', '$2y$10$0wJ3RZ6p1dKYrzldGKXM4.tJOntDicnIH5VeD11ROpGbo3qdkQhjK', 'admin');

-- =======================
-- TABEL KENDARAAN
-- =======================
CREATE TABLE `kendaraan` (
  `kendaraan_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `nomor_plat` varchar(20) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `merk` varchar(50) NOT NULL,
  PRIMARY KEY (`kendaraan_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `kendaraan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `kendaraan` (`kendaraan_id`, `user_id`, `nomor_plat`, `jenis`, `merk`) VALUES
(1, 2, 'B 1234 ABC', 'Motor', 'Honda Beat'),
(2, 3, 'D 9876 DEF', 'Mobil', 'Toyota Avanza'),
(3, 4, 'F 4567 GHJ', 'Motor', 'Yamaha NMAX'),
(4, 5, 'B 3322 KLM', 'Mobil', 'Honda Brio'),
(5, 2, 'B 8899 XYZ', 'Mobil', 'Suzuki Ertiga'),
(6, 10, 'G 1111 YZ', 'Motor', 'Honda Scoopy'),
(7, 8, 'G 2111 YZ', 'Motor', 'Honda Mio'),
(8, 4, 'G 2311 YZ', 'Motor', 'Honda Brio'),
(9, 8, 'G 2111 YZ', 'Mobil', 'Honda Brio'),
(12, 16, 'E 3456 YZ', 'Mobil', 'Scuderia Ferrari'),
(13, 9, 'E 4567 YG', 'Mobil', 'Mercedes Benz');

-- =======================
-- TABEL SERVIS
-- =======================
CREATE TABLE `servis` (
  `servis_id` int NOT NULL AUTO_INCREMENT,
  `kendaraan_id` int NOT NULL,
  `keluhan` text NOT NULL,
  `tanggal_ajuan` date NOT NULL,
  `status` enum('menunggu','proses','selesai') DEFAULT 'menunggu',
  PRIMARY KEY (`servis_id`),
  KEY `kendaraan_id` (`kendaraan_id`),
  CONSTRAINT `servis_ibfk_1` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`kendaraan_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `servis` (`servis_id`, `kendaraan_id`, `keluhan`, `tanggal_ajuan`, `status`) VALUES
(1, 1, 'Mesin berisik saat dinyalakan', '2025-11-01', 'menunggu'),
(2, 2, 'AC mobil tidak dingin', '2025-11-02', 'proses'),
(3, 3, 'Rem kurang pakem', '2025-11-03', 'selesai'),
(4, 4, 'Ganti oli rutin', '2025-11-04', 'menunggu'),
(5, 5, 'Tenaga mesin turun', '2025-11-05', 'proses'),
(6, 1, 'Ban Bocor', '2025-11-29', 'selesai'),
(7, 5, 'Ban Kena Paku', '2025-11-29', 'selesai'),
(8, 4, 'Aki habis', '2025-11-29', 'proses'),
(9, 3, 'Bensin Habis', '2025-11-29', 'menunggu'),
(10, 4, 'Bensin Habis', '2025-11-29', 'menunggu'),
(11, 2, 'Spion Ada', '2025-11-29', 'selesai'),
(13, 12, 'Mahal takut diambil gegara gakuat pajak', '2025-11-29', 'selesai'),
(14, 13, 'Ditabrak Max Verstappen', '2025-12-01', 'menunggu');

-- =======================
-- TABEL DETAIL_SERVIS
-- =======================
CREATE TABLE `detail_servis` (
  `detail_id` int NOT NULL AUTO_INCREMENT,
  `servis_id` int NOT NULL,
  `deskripsi_tindakan` text NOT NULL,
  `biaya` int DEFAULT '0',
  `tanggal_update` date NOT NULL,
  `admin_id` int NOT NULL,
  PRIMARY KEY (`detail_id`),
  KEY `servis_id` (`servis_id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `detail_servis_ibfk_1` FOREIGN KEY (`servis_id`) REFERENCES `servis` (`servis_id`) ON DELETE CASCADE,
  CONSTRAINT `detail_servis_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `detail_servis` (`detail_id`, `servis_id`, `deskripsi_tindakan`, `biaya`, `tanggal_update`, `admin_id`) VALUES
(1, 1, 'Pengecekan awal, ditemukan masalah pada busi', 50000, '2025-11-01', 1),
(3, 3, 'rem', 300000, '2025-11-03', 1),
(4, 4, 'Ganti oli mesin dengan oli full synthetic', 100000, '2025-11-04', 1),
(5, 5, 'Pengecekan throttle body & pembersihan filter udara', 150000, '2025-11-05', 1),
(7, 1, 'Done', 10000000, '2025-11-29', 9),
(8, 2, 'B', 2000000, '2025-11-29', 8),
(10, 14, 'OK', 200000, '2025-12-01', 16),
(20, 14, 'good', 900000, '2025-12-01', 5);

COMMIT;
