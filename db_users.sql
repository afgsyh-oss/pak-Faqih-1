-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Agu 2026 pada 04.16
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
-- Database: `db_users`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `street` varchar(150) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `street`, `city`) VALUES
(1, 'Leanne Graham', 'Sincere@april.biz', '1-770-736-8031 x56442', 'Kulas Light', 'Gwenborough'),
(2, 'Ervin Howell', 'Shanna@melissa.tv', '010-692-6593 x09125', 'Victor Plains', 'Wisokyburgh'),
(3, 'Clementine Bauch', 'Nathan@yesenia.net', '1-463-123-4447', 'Douglas Extension', 'McKenziehaven'),
(4, 'Patricia Lebsack', 'Julianne.OConner@kory.org', '493-170-9623 x156', 'Hoeger Mall', 'South Elvis'),
(5, 'Chelsey Dietrich', 'Lucio_Hettinger@annie.ca', '(254)954-1289', 'Skiles Walks', 'Roscoeview'),
(6, 'Mrs. Dennis Schulist', 'Karley_Dach@jasper.info', '1-477-935-8478 x6430', 'Norberto Crossing', 'South Christy'),
(7, 'Kurtis Weissnat', 'Telly.Hoeger@billy.biz', '210.067.6132', 'Rex Trail', 'Howemouth'),
(8, 'Nicholas Runolfsdottir V', 'Sherwood@rosamond.me', '586.493.6943 x140', 'Ellsworth Summit', 'Aliyaview'),
(9, 'Glenna Reichert', 'Chaim_McDermott@dana.io', '(775)976-6794 x41206', 'Dayna Park', 'Bartholomebury'),
(10, 'Clementina DuBuque', 'Rey.Padberg@karina.biz', '024-648-3804', 'Kattie Turnpike', 'Lebsackbury');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
