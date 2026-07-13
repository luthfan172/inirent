-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jan 2026 pada 03.52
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
-- Database: `rental`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `email`, `password`, `no_telepon`) VALUES
(1, 'admin', 'admin@gmail.com', '12345', '089765543567');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer`
--

CREATE TABLE `customer` (
  `id_customer` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(15) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `foto_ktp` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customer`
--

INSERT INTO `customer` (`id_customer`, `nama`, `username`, `email`, `password`, `no_telepon`, `alamat`, `foto_ktp`, `created_at`) VALUES
(2, 'Aja', 'aroma', 'aja@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '089746786482', 'Jakarta', 'ktp_2_1767558317.png', '2025-12-16 17:32:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `merek`
--

CREATE TABLE `merek` (
  `id_merek` int(11) NOT NULL,
  `nama_merek` varchar(20) NOT NULL,
  `logo_merek` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `merek`
--

INSERT INTO `merek` (`id_merek`, `nama_merek`, `logo_merek`) VALUES
(1, 'Toyota', 'toyota_1765888022.png'),
(2, 'Honda', 'honda_1765888016.png'),
(3, 'Mitsubishi', 'mitsubishi_1765888681.png'),
(4, 'Suzuki', 'suzuki_1767461766.png'),
(5, 'Hyundai', 'hyundai_1767461838.png'),
(6, 'Wuling', 'wuling_1767461915.png'),
(7, 'Nissan', 'nissan_1767461987.png'),
(8, 'Daihatsu', 'daihatsu_1767462465.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mobil`
--

CREATE TABLE `mobil` (
  `id_mobil` int(11) NOT NULL,
  `id_merek` int(11) NOT NULL,
  `nama_mobil` varchar(50) DEFAULT NULL,
  `plat` varchar(20) DEFAULT NULL,
  `bahan_bakar` enum('Bensin','Solar') DEFAULT NULL,
  `transmisi` enum('Manual','Automatic') DEFAULT NULL,
  `kapasitas` int(10) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `harga_sewa` decimal(10,2) DEFAULT NULL,
  `status` enum('Tersedia','Booking','Disewa') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mobil`
--

INSERT INTO `mobil` (`id_mobil`, `id_merek`, `nama_mobil`, `plat`, `bahan_bakar`, `transmisi`, `kapasitas`, `tahun`, `deskripsi`, `foto`, `harga_sewa`, `status`) VALUES
(1, 1, 'Toyota Avanza', 'B 1234 ABC', 'Bensin', 'Manual', 7, '2022', 'Mobil keluarga irit dan nyaman.', 'toyota-avanza_1767461244.png', 350000.00, 'Disewa'),
(2, 1, 'Toyota Innova Zenix', 'B 2345 DEF', 'Bensin', 'Automatic', 7, '2023', 'Kabin luas, fitur mewah.', 'toyota-innova-zenix_1767461205.jpg', 600000.00, 'Disewa'),
(3, 2, 'Honda Brio', 'L 9876 XYZ', 'Bensin', 'Automatic', 5, '2021', 'Cocok untuk penggunaan dalam kota.', 'honda-brio_1767461223.png', 250000.00, 'Disewa'),
(4, 2, 'Honda CR-V', 'L 4567 GHI', 'Bensin', 'Automatic', 7, '2022', 'SUV premium untuk perjalanan jauh.', 'honda-cr-v_1767462703.png', 750000.00, 'Tersedia'),
(5, 3, 'Mitsubishi Pajero Sport', 'F 1122 JKL', 'Solar', 'Automatic', 7, '2023', 'Tangguh di segala medan.', 'mitsubishi-pajero-sport_1767465672.png', 850000.00, 'Tersedia'),
(6, 3, 'Mitsubishi Xpander', 'F 3344 MNO', 'Bensin', 'Manual', 7, '2022', 'Desain futuristik dan suspensi empuk.', 'mitsubishi-xpander_1767465682.png', 400000.00, 'Disewa'),
(7, 4, 'Suzuki Ertiga', 'D 5566 PQR', 'Bensin', 'Manual', 7, '2020', 'Irit bahan bakar dan nyaman.', 'suzuki-ertiga_1767462385.png', 300000.00, 'Tersedia'),
(8, 4, 'Suzuki Jimny', 'D 7788 STU', 'Bensin', 'Automatic', 4, '2022', 'Ikonik off-road mungil.', 'suzuki-jimny_1767464684.jpg', 900000.00, 'Tersedia'),
(9, 5, 'Daihatsu Xenia', 'B 9900 VWX', 'Bensin', 'Manual', 7, '2021', 'Kembaran Avanza yang handal.', 'daihatsu-xenia_1767462527.png', 325000.00, 'Tersedia'),
(10, 5, 'Daihatsu Rocky', 'B 1111 AAA', 'Bensin', 'Automatic', 5, '2022', 'Compact SUV lincah.', 'daihatsu-rocky_1767462922.png', 375000.00, 'Tersedia'),
(11, 1, 'Toyota Fortuner', 'B 2222 BBB', 'Solar', 'Automatic', 7, '2023', 'Gagah dan bertenaga.', 'toyota-fortuner_1767464954.png', 850000.00, 'Tersedia'),
(12, 2, 'Honda HR-V', 'L 3333 CCC', 'Bensin', 'Automatic', 5, '2022', 'Modern dan stylish.', 'honda-hr-v_1767463233.png', 500000.00, 'Tersedia'),
(13, 5, 'Hyundai Stargazer', 'B 4444 DDD', 'Bensin', 'Automatic', 7, '2023', 'MPV dengan fitur canggih.', 'hyundai-stargazer_1767463511.jpg', 450000.00, 'Tersedia'),
(14, 5, 'Hyundai Ioniq 5', 'B 5555 EEE', 'Bensin', 'Automatic', 5, '2023', 'Mobil listrik masa depan.', 'hyundai-ioniq-5_1767463568.png', 1200000.00, 'Tersedia'),
(15, 6, 'Wuling Almaz', 'B 6666 FFF', 'Bensin', 'Automatic', 7, '2021', 'Fitur perintah suara canggih.', 'wuling-almaz_1767465350.png', 500000.00, 'Tersedia'),
(16, 6, 'Wuling Air EV', 'B 7777 GGG', 'Bensin', 'Automatic', 4, '2023', 'Mungil dan ramah lingkungan.', 'wuling-air-ev_1767463781.png', 300000.00, 'Tersedia'),
(17, 3, 'Mitsubishi Triton', 'F 8888 HHH', 'Solar', 'Manual', 2, '2021', 'Pick up tangguh untuk logistik.', 'mitsubishi-triton_1767465327.png', 600000.00, 'Tersedia'),
(18, 1, 'Toyota Alphard', 'B 9999 III', 'Bensin', 'Automatic', 7, '2022', 'Luxury MPV kelas atas.', 'toyota-alphard_1767464506.jpg', 2500000.00, 'Tersedia'),
(19, 2, 'Honda City Hatchback', 'L 1010 JJJ', 'Bensin', 'Manual', 5, '2022', 'Sporty dan lincah.', 'honda-city-hatchback_1767462853.png', 400000.00, 'Disewa'),
(20, 7, 'Nissan Terra', 'B 1212 KKK', 'Solar', 'Automatic', 7, '2022', 'SUV bongsor dengan keamanan lengkap.', 'nissan-terra_1767462104.jpg', 800000.00, 'Tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pemesanan` int(11) DEFAULT NULL,
  `id_transaksi` varchar(50) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `jumlah_bayar` decimal(10,2) DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `payment_type` varchar(50) DEFAULT NULL,
  `snap_token_fine` varchar(255) DEFAULT NULL,
  `id_transaksi_fine` varchar(50) DEFAULT NULL,
  `snap_token_extend_fine` varchar(255) DEFAULT NULL,
  `id_transaksi_extend_fine` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pemesanan`, `id_transaksi`, `snap_token`, `tanggal_bayar`, `jumlah_bayar`, `bukti_bayar`, `status`, `payment_type`, `snap_token_fine`, `id_transaksi_fine`, `snap_token_extend_fine`, `id_transaksi_extend_fine`) VALUES
(2, 3, '3-1767674507', '1b2e2f27-d0ff-4a2a-a1de-576f008d52b4', '2026-01-06 11:42:19', 200000.00, NULL, 'Success', 'bank_transfer', '869303ec-0906-4d3c-89ad-7a967c183b50', 'FINE-3-1767884915', NULL, NULL),
(3, 4, '4-1767745747', 'c675718c-8aac-45d8-a58a-3501b7a206e0', '2026-01-07 07:29:38', 1250000.00, NULL, 'Success', 'bank_transfer', 'c6b50686-8ca2-4453-8388-5a6ff07b4251', 'FINE-4-1767884953', NULL, NULL),
(4, 5, '5-1767748051', 'dc01eefa-276f-4b0e-9270-35d5b85b8560', '2026-01-07 08:08:45', 750000.00, NULL, 'Success', 'bank_transfer', '49649402-7d26-4106-bcdd-ea2061d1cd66', 'FINE-5-1767884969', NULL, NULL),
(5, 1, NULL, NULL, NULL, 13200000.00, NULL, 'Pending', NULL, '86efd38d-bb9d-4516-93ba-8cb9671a6e55', 'FINE-1-1767884876', NULL, NULL),
(6, 6, '6-1767885019', '163c4d98-16dd-4579-a871-65d02382fcf9', '2026-01-08 22:10:30', 600000.00, NULL, 'Success', 'bank_transfer', NULL, NULL, NULL, NULL),
(7, 7, '7-1767885263', 'c74a3b56-9786-4914-b35e-ff69c5068c72', '2026-01-08 22:14:38', 250000.00, NULL, 'Success', 'bank_transfer', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` int(11) NOT NULL,
  `id_customer` int(11) DEFAULT NULL,
  `id_mobil` int(11) DEFAULT NULL,
  `tanggal_pemesanan` datetime DEFAULT NULL,
  `tanggal_mulai` datetime DEFAULT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `total_harga` decimal(10,2) DEFAULT NULL,
  `paket` varchar(50) DEFAULT 'Full Day',
  `denda` int(11) DEFAULT 0,
  `status_pemesanan` varchar(50) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `lokasi_jemput` varchar(255) DEFAULT NULL,
  `metode_bayar` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `id_customer`, `id_mobil`, `tanggal_pemesanan`, `tanggal_mulai`, `tanggal_selesai`, `total_harga`, `paket`, `denda`, `status_pemesanan`, `catatan`, `lokasi_jemput`, `metode_bayar`) VALUES
(1, 2, 3, '2026-01-05 04:18:09', '2026-01-05 09:00:00', '2026-01-06 03:09:00', 375000.00, 'Full Day', 13200000, 'Selesai', '', '', 'transfer'),
(3, 2, 2, '2026-01-06 11:41:45', '2026-01-07 09:00:00', '2026-01-07 21:00:00', 300000.00, 'Setengah Hari', 5000000, 'Selesai', '', '', 'transfer'),
(4, 2, 18, '2026-01-07 07:29:05', '2026-01-07 01:00:00', '2026-01-07 19:30:00', 1250000.00, 'Setengah Hari', 5200000, 'Selesai', '', '', 'transfer'),
(5, 2, 4, '2026-01-07 08:07:07', '2026-01-07 09:00:00', '2026-01-08 09:00:00', 750000.00, 'Full Day', 2600000, 'Selesai', '', '', 'transfer'),
(6, 2, 2, '2026-01-08 22:10:18', '2026-01-08 22:12:00', '2026-01-09 22:12:00', 600000.00, 'Full Day', 0, 'Aktif', '', '', 'transfer'),
(7, 2, 3, '2026-01-08 22:14:21', '2026-01-08 22:16:00', '2026-01-09 22:16:00', 250000.00, 'Full Day', 0, 'Aktif', '', '', 'transfer');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id_customer`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `merek`
--
ALTER TABLE `merek`
  ADD PRIMARY KEY (`id_merek`),
  ADD KEY `nama_merek` (`nama_merek`);

--
-- Indeks untuk tabel `mobil`
--
ALTER TABLE `mobil`
  ADD PRIMARY KEY (`id_mobil`),
  ADD UNIQUE KEY `plat` (`plat`),
  ADD KEY `id_merek` (`id_merek`),
  ADD KEY `id_merek_2` (`id_merek`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pemesanan` (`id_pemesanan`);

--
-- Indeks untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD KEY `id_customer` (`id_customer`),
  ADD KEY `id_mobil` (`id_mobil`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `customer`
--
ALTER TABLE `customer`
  MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `merek`
--
ALTER TABLE `merek`
  MODIFY `id_merek` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `mobil`
--
ALTER TABLE `mobil`
  MODIFY `id_mobil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id_pemesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `mobil`
--
ALTER TABLE `mobil`
  ADD CONSTRAINT `mobil_ibfk_1` FOREIGN KEY (`id_merek`) REFERENCES `merek` (`id_merek`);

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pemesanan`) REFERENCES `pemesanan` (`id_pemesanan`);

--
-- Ketidakleluasaan untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id_customer`),
  ADD CONSTRAINT `pemesanan_ibfk_2` FOREIGN KEY (`id_mobil`) REFERENCES `mobil` (`id_mobil`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
