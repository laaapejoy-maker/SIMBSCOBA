-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Nov 2025 pada 16.11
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
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `gambar`, `id_kategori`, `tanggal_input`) VALUES
(11, 'Bandung After Rain', 'Wulan Nur Amalia', 'img_69289272d74e4.jpeg', 1, '2025-11-27 18:03:30'),
(12, 'Sejarah Dunia yang Disembunyikan', 'San Francisco Gate', 'img_692892cfc7a97.jpeg', 6, '2025-11-27 18:05:03'),
(13, 'Friendsick', 'Dion Bimasakti', 'img_692892f6672b2.jpeg', 5, '2025-11-27 18:05:42'),
(16, 'Blood On The Floor', 'Bestselling Author', 'img_692893980f2c2.jpeg', 4, '2025-11-27 18:08:24'),
(24, 'Politik dan Formulasi Kebijakan Publik', 'Victorius Adventius Hamel', 'img_6929b96679213.jpeg', 7, '2025-11-28 15:01:58'),
(25, 'Tentang Kamu', 'Tere Liye', 'img_6929b99d3881c.jpeg', 1, '2025-11-28 15:02:53'),
(26, 'Lovers By The Sea', 'Mimidaisy', 'img_6929b9d6a1b44.jpeg', 1, '2025-11-28 15:03:29'),
(27, 'Hunters', 'An Amazon', 'img_6929ba1088a73.jpeg', 7, '2025-11-28 15:04:48'),
(28, 'Guilt', 'Freeform', 'img_6929ba3817277.jpeg', 4, '2025-11-28 15:05:28'),
(29, 'Komunikasi Politik', 'Prof. Hafied Cangara, M.Sc., Ph.D.', 'img_6929bab2942cb.jpeg', 7, '2025-11-28 15:07:30'),
(30, 'Spiritual Theology', 'Simon Chan', 'img_6929bae6c3d98.jpeg', 19, '2025-11-28 15:08:22'),
(31, 'Solitary', 'Naomi Wagner', 'img_6929bb166e441.jpeg', 4, '2025-11-28 15:09:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `tanggal_input`) VALUES
(1, 'Novel', '2025-11-27 14:46:23'),
(4, 'Horor', '2025-11-27 15:05:34'),
(5, 'Komedi', '2025-11-27 15:06:21'),
(6, 'Sejarah', '2025-11-27 15:06:30'),
(7, 'Politik', '2025-11-27 15:06:55'),
(11, 'Sains', '2025-11-27 15:21:13'),
(16, 'Ilmiah', '2025-11-28 13:25:25'),
(17, 'Pendidikan', '2025-11-28 13:36:41'),
(19, 'Spiritual', '2025-11-28 15:07:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`, `tanggal_input`) VALUES
(1, 'elitsnm1246', 'elitsnm@gmail.com', '$2y$10$NIHoo2cvCBJDItfca4Tda.CcyWv2LNvkhp9cjW99DIbOT0OaHCpEG', '2025-11-27 14:42:03'),
(2, 'litaa', 'litaa@gmail.com', '$2y$10$ZiBf4datGuHFkB1.fsWN4u3f0QV3P3082c1NxEYOld5lH3a5HcDzm', '2025-11-27 15:25:45');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
