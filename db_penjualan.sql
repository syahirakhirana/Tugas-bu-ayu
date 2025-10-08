-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Okt 2025 pada 05.17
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
-- Database: `db_penjualan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id_detail_penjualan` int(11) NOT NULL,
  `id_penjualan` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `harga_satuan` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id_detail_penjualan`, `id_penjualan`, `id_produk`, `jumlah`, `subtotal`, `harga_satuan`) VALUES
(1, 1, 3, 1666, 0.00, 3000000.00),
(2, 3, 3, 2, 60.00, 0.00),
(3, 4, 6, 120, 240000.00, 0.00),
(4, 5, 5, 10, 100000.00, 0.00),
(5, 7, 1, 3, 9000.00, 0.00),
(6, 7, 7, 2, 8000.00, 0.00),
(7, 7, 7, 3, 12000.00, 0.00),
(8, 8, 3, 1234, 37020000.00, 0.00),
(9, 8, 4, 5, 75000.00, 0.00),
(10, 8, 6, 1, 4000.00, 0.00),
(11, 8, 3, 1, 30000.00, 0.00),
(12, 9, 6, 1, 4000.00, 0.00),
(13, 9, 5, 1, 10000.00, 0.00),
(14, 10, 6, 1, 4000.00, 0.00),
(15, 11, 6, 1, 4000.00, 0.00),
(16, 11, 2, 1, 2000.00, 0.00),
(17, 12, 6, 2, 8000.00, 0.00),
(18, 13, 4, 2, 30000.00, 0.00),
(19, 13, 2, 3, 6000.00, 0.00),
(20, 13, 3, 2, 60000.00, 0.00),
(21, 13, 2, 6, 12000.00, 0.00),
(22, 14, 5, 20, 200000.00, 0.00),
(23, 14, 6, 10, 40000.00, 0.00),
(24, 15, 6, 8, 16000.00, 0.00),
(25, 16, 3, 9, 270000.00, 0.00),
(26, 16, 3, 1, 30000.00, 0.00),
(27, 17, 4, 1, 15000.00, 0.00),
(28, 17, 6, 1, 2000.00, 0.00),
(29, 18, 2, 1, 2000.00, 0.00),
(30, 18, 3, 3, 90000.00, 0.00),
(31, 19, 7, 1, 4000.00, 0.00),
(32, 20, 4, 1, 15000.00, 0.00),
(33, 20, 7, 1, 4000.00, 0.00),
(34, 21, 1, 11, 33000.00, 0.00),
(35, 21, 2, 12, 24000.00, 0.00),
(36, 21, 3, 10, 300000.00, 0.00),
(37, 21, 5, 1, 10000.00, 0.00),
(38, 21, 6, 1, 2000.00, 0.00),
(39, 22, 4, 1, 15000.00, 0.00),
(40, 22, 5, 1, 10000.00, 0.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `alamat`, `telepon`, `email`) VALUES
(1, 'nana', 'jalan amba', '09988652112345', 'lovnaynayla@gmail.com'),
(2, 'arya', 'arya', '01', 'asdwasda@gmail.com'),
(3, 'abi', 'jl.backburner', '12345678', 'redflag@gmail.com'),
(4, 'Arista', 'bojong', '081212121212', 'azw@gmail.com'),
(5, 'dewi', 'jl.durian', '9875432', 'redflag@gmail.com');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `tanggal_penjualan` date NOT NULL,
  `total_harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `id_pelanggan`, `tanggal_penjualan`, `total_harga`) VALUES
(1, 2, '2025-10-01', 99999999.99),
(2, 2, '2025-10-01', 200000.00),
(3, 2, '2025-10-02', 60.00),
(4, 2, '2025-10-02', 240000.00),
(5, 3, '2025-10-02', 100000.00),
(6, 4, '2025-10-02', 0.00),
(7, 3, '2025-10-02', 29000.00),
(8, 4, '2025-10-02', 37129000.00),
(9, 4, '2025-10-02', 14000.00),
(10, 4, '2025-10-02', 4000.00),
(11, 4, '2025-10-02', 6000.00),
(12, 4, '2025-10-02', 8000.00),
(13, 4, '2025-10-02', 108000.00),
(14, 4, '2025-10-07', 240000.00),
(15, 1, '2025-10-07', 16000.00),
(16, 5, '2025-10-07', 300000.00),
(17, 4, '2025-10-07', 17000.00),
(18, 2, '2025-10-08', 92000.00),
(19, 4, '2025-10-08', 4000.00),
(20, 4, '2025-10-08', 19000.00),
(21, 5, '2025-10-08', 369000.00),
(22, 4, '2025-10-08', 25000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga`, `stok`) VALUES
(1, 'milku', 3000.00, 3),
(2, 'nabati', 2000.00, 1),
(3, 'mie samyang', 30000.00, 10),
(4, 'japota ', 15000.00, 0),
(5, 'choki - choki', 10000.00, 0),
(6, 'chitato', 2000.00, 0),
(7, 'dilan', 4000.00, 0),
(8, 'susu', 10000.00, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `registrasi`
--

CREATE TABLE `registrasi` (
  `id_registrasi` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `level` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `registrasi`
--

INSERT INTO `registrasi` (`id_registrasi`, `username`, `password`, `level`) VALUES
(2, 'rae', 'rae', 'user'),
(3, 'abi', 'abi', 'user'),
(5, 'bian', 'bian', 'user'),
(7, 'imaa', '2703', 'user'),
(8, 'sipa', '2010', 'user'),
(9, 'udin', '12345', 'user'),
(10, 'noe', 'noestabilizer', 'user'),
(11, 'ayu', '1234', 'user'),
(12, 'noeyy', 'noeyy', 'user'),
(13, 'erina', 'erina', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id_detail_penjualan`),
  ADD KEY `id_penjualan` (`id_penjualan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `registrasi`
--
ALTER TABLE `registrasi`
  ADD PRIMARY KEY (`id_registrasi`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  MODIFY `id_detail_penjualan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `registrasi`
--
ALTER TABLE `registrasi`
  MODIFY `id_registrasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `detail_penjualan_ibfk_1` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`),
  ADD CONSTRAINT `detail_penjualan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Ketidakleluasaan untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
