-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 11, 2025 at 03:16 PM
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
-- Database: `latihanresponsi`
--

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `image` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `name`, `image`) VALUES
(1, 'Nasi Goreng Spesial', '1.jpg'),
(2, 'Ayam Geprek Keju', '2.jpg'),
(3, 'Mie Ayam Bakso', '3.jpg'),
(4, 'Sate Ayam Lontong', '4.jpg'),
(5, 'Tahu Telur Surabaya', '5.jpg'),
(6, 'Nasi Uduk Komplit', '6.jpg'),
(7, 'Bakso Mercon', '7.jpg'),
(8, 'Pempek Palembang', '8.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `food_id`, `rating`, `comment`) VALUES
(18, 2, 1, 4, 'Lumayan enak, cuma agak kurang pedas menurutku. Tapi tekstur nasinya oke dan ada potongan ayam yang cukup banyak.'),
(19, 3, 2, 5, 'Ayam gepreknya super crispy dan kejunya lumer banget! Kombinasi yang bikin nagih dan bikin kenyang.'),
(20, 4, 2, 4, 'Rasa ayamnya mantap, cuma kejunya agak terlalu dominan. Cocok buat pecinta keju.'),
(21, 1, 3, 3, 'Mie ayamnya biasa aja sih, tapi baksonya gede dan kenyal. Cocok buat yang suka kuah hangat.'),
(22, 2, 3, 4, 'Kuahnya gurih dan mienya lembut. Pelayanannya juga cepat meskipun pas jam makan siang.'),
(23, 3, 4, 5, 'Sate ayamnya empuk dan bumbu kacangnya kental banget. Lontongnya juga lembut dan hangat.'),
(24, 4, 4, 4, 'Satenya enak, tapi agak nunggu lama karena ramai. Worth it sih rasanya.'),
(25, 1, 5, 4, 'Tahu telurnya renyah dan sambalnya khas Surabaya banget. Porsinya cukup besar.'),
(26, 3, 5, 5, 'Enak banget! Telurnya matang sempurna dan bumbunya bikin pengen nambah.'),
(27, 2, 6, 5, 'Nasi uduknya harum dan gurih, lauknya juga lengkap banget. Worth it untuk sarapan.'),
(28, 4, 6, 4, 'Cocok buat pagi-pagi, cuma sambalnya kurang pedas menurutku.'),
(29, 1, 7, 3, 'Namanya mercon tapi menurutku kurang pedas. Tapi baksonya empuk dan isinya lumayan.'),
(30, 2, 7, 4, 'Lumayan pedas dan cocok buat penggemar bakso isi cabai. Kuahnya segar juga.'),
(31, 3, 8, 5, 'Pempeknya otentik banget, rasa ikannya berasa dan cukonya enak banget.'),
(32, 4, 8, 4, 'Pempeknya lembut dan gak amis. Tapi pengen tambah cukonya biar lebih mantap.'),
(39, 1, 4, 4, 'Terlalu manis untuk orang yang tidak terlalu suka manis, tapi masih oke sambelnya enak'),
(40, 1, 4, 5, 'sangat merekomendasikan menu ini karena bisa kenyang dengan budget mahasiswa\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'rake', '123'),
(2, 'admin', '1234'),
(3, 'putri', '123'),
(4, 'bima', '123'),
(5, 'cahya', '123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`),
  ADD KEY `fk_food` (`food_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_food` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
