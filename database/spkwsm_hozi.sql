-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 29, 2025 at 10:50 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spkwsm_hozi`
--

-- --------------------------------------------------------

--
-- Table structure for table `alternatif`
--

CREATE TABLE `alternatif` (
  `id_alternatif` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kyu` float NOT NULL,
  `tahun` varchar(10) DEFAULT NULL,
  `semester` varchar(10) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `alternatif`
--

INSERT INTO `alternatif` (`id_alternatif`, `nama`, `kyu`, `tahun`, `semester`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`) VALUES
(53, 'M ALFATIH HERIZON', 5.5, '2024', 'Genap', 'SOLOK', '2015-03-02', 'Laki-laki'),
(54, 'MUHAMMAD BRIAN', 7, '2024', 'Genap', 'PADANG', '2013-03-21', 'Laki-laki'),
(55, 'MUHAMMAD GIBRAN', 7, '2024', 'Genap', 'SOLOK', '2014-11-12', 'Laki-laki'),
(56, 'M ZAQKI ARDHAN', 8.5, '2024', 'Genap', 'SOLOK', '2015-12-03', 'Laki-laki'),
(57, 'AGUNG HARDJUNATA', 8.5, '2024', 'Genap', 'SOLOK', '2010-06-02', 'Laki-laki'),
(58, 'NOVAL ARFINDO', 8.5, '2024', 'Genap', 'SOLOK', '2013-11-01', 'Laki-laki'),
(59, 'FERDI SEPRIWANDI', 8.5, '2024', 'Genap', 'PADANG', '2012-09-30', 'Laki-laki'),
(60, 'FAHRI VERIS ARSYA', 8.5, '2024', 'Genap', 'SOLOK', '2016-12-31', 'Laki-laki'),
(61, 'ZACKY ASEFAN', 8.5, '2024', 'Genap', 'SOLOK', '2012-07-10', 'Laki-laki'),
(62, 'ALFATIH ARWI RAMADHAN', 8.5, '2024', 'Genap', 'SOLOK', '2016-07-04', 'Laki-laki'),
(63, 'SRI MAYLANI HERISYA', 8.5, '2024', 'Genap', 'SOLOK', '2013-05-28', 'Perempuan'),
(64, 'JAVIER ALVARO', 8.5, '2024', 'Genap', 'MUARA PANAS', '2011-11-03', 'Laki-laki'),
(65, 'ARKAN NAFSSAHU', 8.5, '2024', 'Genap', 'SOLOK', '2013-01-04', 'Laki-laki'),
(66, 'DELVI YULIA HARTIKA', 8.5, '2024', 'Genap', 'SOLOK', '2012-12-22', 'Perempuan'),
(67, 'AIKO LEXIA AURORA', 8.5, '2024', 'Genap', 'SOLOK', '2015-08-20', 'Perempuan'),
(68, 'HASNA DELFI', 8.5, '2024', 'Genap', 'SOLOK', '2014-05-20', 'Perempuan'),
(69, 'HAMKA YANDES', 5.5, '2025', 'Ganjil', 'SOLOK', '2013-12-18', 'Laki-laki'),
(70, 'AZIZUL VERIS RAHMAN', 5, '2025', 'Ganjil', 'KOTO BARU', '2008-06-14', 'Laki-laki'),
(71, 'AZLAN VERIS DZAKI', 5, '2025', 'Ganjil', 'SOLOK', '2011-03-28', 'Laki-laki'),
(72, 'ALYA NOVOATO', 5.5, '2025', 'Ganjil', 'MUARA PANAS', '2012-06-09', 'Perempuan'),
(73, 'RAZIL MAULANA WILDAN', 5.5, '2025', 'Ganjil', 'MUARA PANAS', '2011-10-28', 'Laki-laki'),
(74, 'DZIKRI RAHMADTULLAH', 5.5, '2025', 'Ganjil', 'PEKANBARU', '2015-03-08', 'Laki-laki'),
(75, 'AZAMUL VERISS ISYA', 5, '2025', 'Ganjil', 'SOLOK', '2011-04-26', 'Laki-laki'),
(76, 'CELSI', 5, '2025', 'Ganjil', 'MUARA PANAS', '2008-04-08', 'Perempuan'),
(77, 'FRESKA VANIA ADRIANA', 5, '2025', 'Ganjil', 'DEPOK', '2012-05-19', 'Perempuan'),
(78, 'AHMAD ARIF MARTIN', 4, '2024', 'Genap', 'MANINJAU', '2001-07-19', 'Laki-laki'),
(79, 'ANNIFA SEPTIANA EFFENDI', 7, '2025', 'Genap', 'PADANG', '2007-07-17', 'Perempuan'),
(80, 'AISHA FARHANA DWI', 6, '2025', 'Genap', 'SOLOK', '2005-10-10', 'Perempuan');

-- --------------------------------------------------------

--
-- Table structure for table `hasil`
--

CREATE TABLE `hasil` (
  `id_hasil` int(11) NOT NULL,
  `id_alternatif` int(11) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hasil`
--

INSERT INTO `hasil` (`id_hasil`, `id_alternatif`, `nilai`) VALUES
(1, 53, 0.9125),
(2, 54, 0.6),
(3, 55, 0.5125),
(4, 56, 0.6625),
(5, 57, 0.5),
(6, 58, 1),
(7, 59, 0.425),
(8, 60, 0.75),
(9, 61, 0.8375),
(10, 62, 0.8375),
(11, 63, 0.8375),
(12, 64, 0.6875),
(13, 65, 0.3375),
(14, 66, 0.9125),
(15, 67, 0.425),
(16, 68, 0.825),
(17, 69, 0.7375),
(18, 70, 0.575),
(19, 71, 0.3375),
(20, 72, 0.925),
(21, 73, 0.9125),
(22, 74, 0.25),
(23, 75, 0.575),
(24, 76, 0.9125),
(25, 77, 0.75),
(26, 78, 0),
(27, 79, 0.7625),
(28, 80, 0.4125);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `kode_kriteria` varchar(10) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `bobot` float NOT NULL,
  `ada_pilihan` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `kode_kriteria`, `nama`, `bobot`, `ada_pilihan`) VALUES
(48, 'C1', 'KIHON', 0.35, 1),
(49, 'C2', 'KATA', 0.35, 1),
(50, 'C3', 'KUMITE', 0.3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `penandatangan`
--

CREATE TABLE `penandatangan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `dan` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penandatangan`
--

INSERT INTO `penandatangan` (`id`, `nama`, `dan`) VALUES
(1, 'Drs. EFRIADI, MM', 'V');

-- --------------------------------------------------------

--
-- Table structure for table `penilaian`
--

CREATE TABLE `penilaian` (
  `id_penilaian` int(11) NOT NULL,
  `id_alternatif` int(10) NOT NULL,
  `id_kriteria` int(10) NOT NULL,
  `nilai` float NOT NULL,
  `tahun` varchar(10) DEFAULT NULL,
  `semester` enum('Ganjil','Genap') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `penilaian`
--

INSERT INTO `penilaian` (`id_penilaian`, `id_alternatif`, `id_kriteria`, `nilai`, `tahun`, `semester`) VALUES
(244, 69, 48, 90, '2025', 'Ganjil'),
(245, 69, 49, 94, '2025', 'Ganjil'),
(246, 69, 50, 96, '2025', 'Ganjil'),
(247, 70, 48, 88, '2025', 'Ganjil'),
(248, 70, 49, 93, '2025', 'Ganjil'),
(249, 70, 50, 97, '2025', 'Ganjil'),
(250, 71, 48, 89, '2025', 'Ganjil'),
(251, 71, 49, 95, '2025', 'Ganjil'),
(252, 71, 50, 99, '2025', 'Ganjil'),
(253, 72, 48, 91, '2025', 'Ganjil'),
(254, 72, 49, 92, '2025', 'Ganjil'),
(255, 72, 50, 97, '2025', 'Ganjil'),
(256, 73, 48, 91, '2025', 'Ganjil'),
(257, 73, 49, 93, '2025', 'Ganjil'),
(258, 73, 50, 96, '2025', 'Ganjil'),
(262, 53, 48, 90, '2024', 'Genap'),
(263, 53, 49, 92, '2024', 'Genap'),
(264, 53, 50, 96, '2024', 'Genap'),
(265, 54, 48, 91, '2024', 'Genap'),
(266, 54, 49, 94, '2024', 'Genap'),
(267, 54, 50, 99, '2024', 'Genap'),
(268, 55, 48, 91, '2024', 'Genap'),
(269, 55, 49, 95, '2024', 'Genap'),
(270, 55, 50, 99, '2024', 'Genap'),
(271, 56, 48, 90, '2024', 'Genap'),
(272, 56, 49, 94, '2024', 'Genap'),
(273, 56, 50, 97, '2024', 'Genap'),
(274, 57, 48, 89, '2024', 'Genap'),
(275, 57, 49, 94, '2024', 'Genap'),
(276, 57, 50, 98, '2024', 'Genap'),
(277, 58, 48, 91, '2024', 'Genap'),
(278, 58, 49, 92, '2024', 'Genap'),
(279, 58, 50, 96, '2024', 'Genap'),
(280, 59, 48, 90, '2024', 'Genap'),
(281, 59, 49, 95, '2024', 'Genap'),
(282, 59, 50, 99, '2024', 'Genap'),
(283, 60, 48, 90, '2024', 'Genap'),
(284, 60, 49, 93, '2024', 'Genap'),
(285, 60, 50, 97, '2024', 'Genap'),
(286, 61, 48, 91, '2024', 'Genap'),
(287, 61, 49, 93, '2024', 'Genap'),
(288, 61, 50, 97, '2024', 'Genap'),
(289, 62, 48, 91, '2024', 'Genap'),
(290, 62, 49, 93, '2024', 'Genap'),
(291, 62, 50, 97, '2024', 'Genap'),
(292, 63, 48, 91, '2024', 'Genap'),
(293, 63, 49, 93, '2024', 'Genap'),
(294, 63, 50, 97, '2024', 'Genap'),
(295, 64, 48, 90, '2024', 'Genap'),
(296, 64, 49, 92, '2024', 'Genap'),
(297, 64, 50, 99, '2024', 'Genap'),
(298, 65, 48, 88, '2024', 'Genap'),
(299, 65, 49, 94, '2024', 'Genap'),
(300, 65, 50, 99, '2024', 'Genap'),
(301, 66, 48, 90, '2024', 'Genap'),
(302, 66, 49, 92, '2024', 'Genap'),
(303, 66, 50, 96, '2024', 'Genap'),
(304, 67, 48, 90, '2024', 'Genap'),
(305, 67, 49, 95, '2024', 'Genap'),
(306, 67, 50, 99, '2024', 'Genap'),
(307, 68, 48, 90, '2024', 'Genap'),
(308, 68, 49, 93, '2024', 'Genap'),
(309, 68, 50, 96, '2024', 'Genap'),
(310, 74, 48, 88, '2025', 'Ganjil'),
(311, 74, 49, 95, '2025', 'Ganjil'),
(312, 74, 50, 99, '2025', 'Ganjil'),
(313, 75, 48, 89, '2025', 'Ganjil'),
(314, 75, 49, 94, '2025', 'Ganjil'),
(315, 75, 50, 97, '2025', 'Ganjil'),
(316, 76, 48, 90, '2025', 'Ganjil'),
(317, 76, 49, 92, '2025', 'Ganjil'),
(318, 76, 50, 96, '2025', 'Ganjil'),
(319, 77, 48, 90, '2025', 'Ganjil'),
(320, 77, 49, 93, '2025', 'Ganjil'),
(321, 77, 50, 97, '2025', 'Ganjil'),
(322, 79, 48, 90, '2025', 'Genap'),
(323, 79, 49, 92, '2025', 'Genap'),
(324, 79, 50, 98, '2025', 'Genap'),
(325, 80, 48, 88, '2025', 'Genap'),
(326, 80, 49, 94, '2025', 'Genap'),
(327, 80, 50, 98, '2025', 'Genap');

-- --------------------------------------------------------

--
-- Table structure for table `sub_kriteria`
--

CREATE TABLE `sub_kriteria` (
  `id_sub_kriteria` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sub_kriteria`
--

INSERT INTO `sub_kriteria` (`id_sub_kriteria`, `id_kriteria`, `nama`, `nilai`) VALUES
(88, 48, 'KURANG', 0.25),
(89, 48, 'BAIK', 0.5),
(90, 48, 'BAIK SEKALI', 0.75),
(91, 48, 'MEMUASKAN', 1),
(92, 49, 'MEMUASKAN', 1),
(93, 49, 'BAIK SEKALI', 0.75),
(94, 49, 'BAIK', 0.5),
(95, 49, 'KURANG', 0.25),
(96, 50, 'MEMUASKAN', 1),
(97, 50, 'BAIK SEKALI', 0.75),
(98, 50, 'BAIK', 0.5),
(99, 50, 'KURANG', 0.25);

-- --------------------------------------------------------

--
-- Table structure for table `tahun`
--

CREATE TABLE `tahun` (
  `id_tahun` int(11) NOT NULL,
  `nama_tahun` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tahun`
--

INSERT INTO `tahun` (`id_tahun`, `nama_tahun`) VALUES
(1, '2023'),
(2, '2024'),
(3, '2025');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(5) NOT NULL,
  `username` varchar(16) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama` varchar(70) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `role` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama`, `email`, `role`) VALUES
(1, 'admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', 'Admin', 'admin@gmail.com', '1'),
(8, 'user', '12dea96fec20593566ab75692c9949596833adc9', 'User', 'user@gmail.com', '2'),
(10, 'DOJO 1', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'penguji 1', 'dojo1@gmail.com', '3');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alternatif`
--
ALTER TABLE `alternatif`
  ADD PRIMARY KEY (`id_alternatif`);

--
-- Indexes for table `hasil`
--
ALTER TABLE `hasil`
  ADD PRIMARY KEY (`id_hasil`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indexes for table `penandatangan`
--
ALTER TABLE `penandatangan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id_penilaian`);

--
-- Indexes for table `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  ADD PRIMARY KEY (`id_sub_kriteria`);

--
-- Indexes for table `tahun`
--
ALTER TABLE `tahun`
  ADD PRIMARY KEY (`id_tahun`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alternatif`
--
ALTER TABLE `alternatif`
  MODIFY `id_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `hasil`
--
ALTER TABLE `hasil`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `penandatangan`
--
ALTER TABLE `penandatangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `penilaian`
--
ALTER TABLE `penilaian`
  MODIFY `id_penilaian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=328;

--
-- AUTO_INCREMENT for table `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  MODIFY `id_sub_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `tahun`
--
ALTER TABLE `tahun`
  MODIFY `id_tahun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
