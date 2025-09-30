-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 30, 2025 at 06:12 AM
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
-- Database: `db_film`
--

-- --------------------------------------------------------

--
-- Table structure for table `film`
--

CREATE TABLE `film` (
  `id_film` int(11) NOT NULL,
  `judul` varchar(225) NOT NULL,
  `genre` varchar(225) NOT NULL,
  `sutradara` varchar(225) NOT NULL,
  `durasi` int(5) NOT NULL,
  `poster` varchar(225) NOT NULL,
  `sinopsis` text NOT NULL,
  `status` enum('Upcoming','Now Playing') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `film`
--

INSERT INTO `film` (`id_film`, `judul`, `genre`, `sutradara`, `durasi`, `poster`, `sinopsis`, `status`) VALUES
(1, 'The Big 4', 'Komedi,Action', 'Timo Tjahjanto', 141, 'download (2).jpg', 'mengisahkan Dina, seorang detektif yang berpegang teguh pada prinsip, yang menemukan jati diri ayahnya sebagai pemimpin kelompok pembunuh bayaran setelah kematian misterius sang ayah. Petunjuk membawa Dina ke Pulau Bersi, di mana ia harus bekerja sama dengan empat mantan murid ayahnya—Topan, Jenggo, Alpha, dan Pelor—untuk mengungkap misteri kematian sang ayah dan melawan musuh lama mereka. ', 'Upcoming'),
(2, 'DEMON SLAYER -KIMETSU NO YAIBA- THE MOVIE: INFINITY CASTLE', 'Action, Shounen', 'Haruo Sotozaki', 155, '25DSIC.jpg', 'Korps pembasmi iblis dijebak menuju Infinity Castle oleh Muzan. Di markas besar para iblis itu, Tanjiro, Nezuko dan para Hashira akan menghadapi iblis-iblis bulan atas yang sangat mengerikan.', 'Upcoming'),
(3, 'Sekawan Limo', 'Horror, Komedi', 'Bayu Skak', 112, 'sekawan limo.jpg', 'bercerita tentang lima sahabat yang mendaki Gunung Madyopuro, gunung yang terkenal angker. Kelima pendaki ini mengabaikan peringatan dari penjaga pos mengenai mitos penting, seperti jumlah anggota rombongan yang harus genap dan larangan menoleh ke belakang. Akibatnya, mereka mengalami gangguan mistis, tersesat, dan menyadari bahwa satu di antara mereka ternyata bukan manusia, sehingga memicu ketegangan dan kecurigaan di antara mereka. ', 'Now Playing');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`) VALUES
(1, 'Radit', '79a91412ad3792662aaa310214572592'),
(2, '', 'd41d8cd98f00b204e9800998ecf8427e'),
(3, 'alif', '099a147c0c6bcd34009896b2cc88633c'),
(4, 'p', '83878c91171338902e0fe0fb97a8c47a');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id_film`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `film`
--
ALTER TABLE `film`
  MODIFY `id_film` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
