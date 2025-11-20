-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 20, 2025 at 08:00 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_cv_pribadi`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text,
  `foto_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama_lengkap`, `role`, `deskripsi`, `email`, `telepon`, `alamat`, `foto_url`, `linkedin_url`, `github_url`) VALUES
(1, 'Try Dymaz Prayoga', 'Web Programmer Pemula', 'Seorang Web Programmer pemula lulusan tahun 2023 yang antusias mendalami backend dengan PHP (CodeIgniter 4) dan frontend modern menggunakan Tailwind CSS. Memiliki latar belakang pendidikan teknik di SMK Negeri 4 Kota Sukabumi. Selain coding, saya memiliki jiwa kompetitif melalui pengalaman di dunia balap motor resmi (Road Race & Drag Race), yang melatih fokus dan kedisiplinan saya.', 'samidkece07@gmail.com', '085724766534', 'Kota Sukabumi, Jawa Barat', 'images/dimdim.JPEG', 'https://linkedin.com/in/trydymaz', 'https://github.com/Brayen077');

-- --------------------------------------------------------

--
-- Table structure for table `education`
--

CREATE TABLE `education` (
  `id` int NOT NULL,
  `biodata_id` int DEFAULT NULL,
  `institusi` varchar(100) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `tahun_masuk` year DEFAULT NULL,
  `tahun_lulus` year DEFAULT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `education`
--

INSERT INTO `education` (`id`, `biodata_id`, `institusi`, `jurusan`, `tahun_masuk`, `tahun_lulus`, `deskripsi`) VALUES
(1, 1, 'SMK Negeri 4 Kota Sukabumi', 'Teknik Bisnis Sepeda Motor', 2020, 2023, 'Mempelajari dasar logika pemrograman, PHP native, database, dan dasar-dasar web development.'),
(2, 1, 'SMP Negeri 7 Kota Sukabumi', '-', 2017, 2020, 'Aktif dalam kegiatan sekolah.'),
(3, 1, 'SD Negeri Benteng 3 Kota Sukabumi', '-', 2011, 2017, 'Pendidikan dasar.');

-- --------------------------------------------------------

--
-- Table structure for table `experience`
--

CREATE TABLE `experience` (
  `id` int NOT NULL,
  `biodata_id` int DEFAULT NULL,
  `posisi` varchar(100) DEFAULT NULL,
  `perusahaan` varchar(100) DEFAULT NULL,
  `tahun_mulai` date DEFAULT NULL,
  `tahun_selesai` date DEFAULT NULL,
  `deskripsi` text,
  `tipe` enum('Pekerjaan','Magang','Organisasi','Lainnya') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `experience`
--

INSERT INTO `experience` (`id`, `biodata_id`, `posisi`, `perusahaan`, `tahun_mulai`, `tahun_selesai`, `deskripsi`, `tipe`) VALUES
(1, 1, 'Mekanik Magang / Admin Bengkel', 'Dealer Yamaha Arista Sukabumi', '2022-01-01', '2022-06-01', 'Praktik Kerja Lapangan (PKL) selama 6 bulan. Membantu operasional bengkel, administrasi data servis, serta menerapkan kedisiplinan kerja sesuai standar dealer resmi.', 'Magang'),
(2, 1, 'Racer & Tim Teknis', 'Komunitas Balap Resmi Sukabumi', '2019-01-01', NULL, 'Aktif mengikuti event Road Race dan Drag Race Resmi sejak masa sekolah. Mengembangkan kemampuan teknis mesin dan kerja sama tim (pit crew) dalam situasi kompetisi.', 'Organisasi');

-- --------------------------------------------------------

--
-- Table structure for table `portfolios`
--

CREATE TABLE `portfolios` (
  `id` int NOT NULL,
  `biodata_id` int DEFAULT NULL,
  `judul_proyek` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `gambar_url` varchar(255) DEFAULT NULL,
  `link_proyek` varchar(255) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `portfolios`
--

INSERT INTO `portfolios` (`id`, `biodata_id`, `judul_proyek`, `deskripsi`, `gambar_url`, `link_proyek`, `kategori`) VALUES
(1, 1, 'Web CV Pribadi', 'Aplikasi Curriculum Vitae dinamis menggunakan CodeIgniter 4 dan Tailwind CSS.', '', '#', 'Web Development'),
(2, 1, 'Landing Page Sederhana', 'Project latihan slicing design menggunakan Tailwind CSS.', '', '#', 'Frontend');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int NOT NULL,
  `biodata_id` int DEFAULT NULL,
  `nama_skill` varchar(50) DEFAULT NULL,
  `level` int DEFAULT NULL COMMENT '1-100',
  `kategori` enum('Hard Skill','Soft Skill','Tools') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `biodata_id`, `nama_skill`, `level`, `kategori`) VALUES
(1, 1, 'PHP (CodeIgniter 4)', 75, 'Hard Skill'),
(2, 1, 'JavaScript', 65, 'Hard Skill'),
(3, 1, 'Tailwind CSS', 80, 'Hard Skill'),
(4, 1, 'MySQL / MariaDB', 70, 'Hard Skill'),
(5, 1, 'Teknisi Otomotif', 85, 'Soft Skill'),
(6, 1, 'Disiplin & Fokus', 90, 'Soft Skill'),
(7, 1, 'VS Code', 85, 'Tools'),
(8, 1, 'Git / GitHub', 60, 'Tools');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `experience`
--
ALTER TABLE `experience`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `portfolios`
--
ALTER TABLE `portfolios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `education`
--
ALTER TABLE `education`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `experience`
--
ALTER TABLE `experience`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `portfolios`
--
ALTER TABLE `portfolios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `education`
--
ALTER TABLE `education`
  ADD CONSTRAINT `education_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `experience`
--
ALTER TABLE `experience`
  ADD CONSTRAINT `experience_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portfolios`
--
ALTER TABLE `portfolios`
  ADD CONSTRAINT `portfolios_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `skills_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
