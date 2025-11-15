-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Nov 2025 pada 08.54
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
-- Database: `db_pmr`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

CREATE TABLE `anggota` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `kelas` int(11) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat_rumah` varchar(255) NOT NULL,
  `nomor_telpon` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id`, `nama`, `jenis_kelamin`, `kelas`, `tanggal_lahir`, `alamat_rumah`, `nomor_telpon`) VALUES
(1, 'Aldiansyah', 'L', 10, '2006-03-18', 'JL Bukit Sari No. 07', '083147283445'),
(2, 'Irwansyah', 'L', 10, '2006-09-28', 'JL Bulus Raya No. 17', '083847992436'),
(3, 'Gina', 'P', 10, '2006-04-27', 'JL Kemayoran No. 06', '082137843558'),
(4, 'Syakira', 'P', 11, '2005-08-23', 'JL Bukit Sari No. 10', '087723467892'),
(5, 'Ridwan', 'L', 10, '2006-05-17', 'JL Siliwangi No. 08', '081837645832'),
(6, 'Xavier', 'L', 12, '2004-02-15', 'JL Kertasari No. 03', '089307374822'),
(7, 'Julian', 'L', 11, '2005-11-27', 'JL Kertasari No. 04', '083277645382'),
(8, 'Melisa', 'P', 12, '2004-10-07', 'JL Kertasar No. 05', '082376483724'),
(9, 'Indra', 'L', 10, '2006-08-09', 'JL Harum Mekar No. 04', '081347284672'),
(10, 'Susi', 'P', 11, '2005-05-11', 'JL Kemayoran No. 12', '087286645377'),
(11, 'Lupita', 'P', 12, '2004-07-16', 'JL Siliwangi No. 08', '083837463782');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kompetisi`
--

CREATE TABLE `kompetisi` (
  `id` int(11) NOT NULL,
  `nama_anggota` varchar(100) NOT NULL,
  `nama_kompetisi` varchar(255) NOT NULL,
  `tahun_kompetisi` int(11) NOT NULL,
  `prestasi_yang_digapai` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kompetisi`
--

INSERT INTO `kompetisi` (`id`, `nama_anggota`, `nama_kompetisi`, `tahun_kompetisi`, `prestasi_yang_digapai`) VALUES
(1, 'Irwansyah', 'PMR Fest 2022', 2022, 'Juara 1 Tandu darurat'),
(2, 'Gina', 'PMR Fest 2022', 2022, 'Juara 3 Lomba Pertolongan Pertama'),
(3, 'Ridwan', 'PMR Fest 2022', 2022, 'Juara 1 Lomba Pertolongan Keluarga'),
(4, 'Xavier', 'PMR Fest 2022', 2022, 'Juara 1 Tandu darurat'),
(5, 'Melisa', 'PMR Fest 2022', 2022, 'Juara 3 Lomba Pertolongan Pertama'),
(6, 'Lupita', 'PMR Fest 2022', 2022, 'Juara 1 Lomba Pertolongan Keluarga'),
(7, 'Gina', 'PMR Fest 2022', 2022, 'Juara 1 Lomba Pertolongan Pertama'),
(8, 'Melisa', 'PMR Fest 2022', 2022, 'Juara 1 Lomba Pertolongan Pertama'),
(9, 'Julian', 'PMR Fest 2022', 2022, 'Juara 3 Lomba Asyncan'),
(10, 'Susi', 'PMR Fest 2022', 2022, 'Juara 2 Lomba Doras');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelatihan_sertifikasi`
--

CREATE TABLE `pelatihan_sertifikasi` (
  `id` int(11) NOT NULL,
  `nama_anggota` varchar(100) NOT NULL,
  `jenis_pelatihan` varchar(255) NOT NULL,
  `tahun_pelatihan` int(11) NOT NULL,
  `jenis_sertifikasi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelatihan_sertifikasi`
--

INSERT INTO `pelatihan_sertifikasi` (`id`, `nama_anggota`, `jenis_pelatihan`, `tahun_pelatihan`, `jenis_sertifikasi`) VALUES
(1, 'Lupita', 'PMR Dasar', 2020, 'Sertifikat PMR Dasar'),
(2, 'Melisa', 'PMR Dasar', 2020, 'Sertifikat PMR Dasar'),
(3, 'Xavier', 'PMR Dasar', 2020, 'Sertifikat PMR Dasar'),
(4, 'Xavier', 'Pertolongan Pertama Tingkat Lanjut', 2021, 'Sertifikat Pertolongan Pertama Lanjutan'),
(5, 'Julian', 'Siaga Bencana', 2021, 'Sertifikat Siaga Bencana'),
(6, 'Syakira', 'Kebersihan dan Kesehatan', 2022, 'Sertifikat Kebersihan dan Kesehatan'),
(7, 'Susi', 'Donor Darah', 2022, 'Sertifikat Donor Darah'),
(8, 'Lupita', 'Kesehatan Remaja', 2022, 'Sertifikat Kesehatan Remaja'),
(9, 'Aldiansyah', 'PMR Dasar', 2023, 'Sertifikat PMR Dasar'),
(10, 'Irwansyah', 'Pertolongan pertama', 2023, 'Sertifikat Pertolongan Pertama'),
(11, 'Gina', 'Donor Darah', 2023, 'Sertifikat Donor Darah'),
(12, 'Ridwan', 'Kesehatan Remaja', 2023, 'Sertifikat Kesehatan Remaja'),
(13, 'Melisa', 'Perawatan Keluarga', 2023, 'Sertifikat Perawatan Keluarga'),
(14, 'Indra', 'Pertolongan Pertama', 2023, 'Sertifikat Pertolongan Pertama');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') NOT NULL DEFAULT 'petugas',
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin', '$2y$10$A9RxubQiJetqmccF.OpiGeQ6ofjv9Gxh/8.bjeydnp7.XoEj3lvEy', 'admin', 'Administrator', '2025-11-15 06:59:17'),
(2, 'petugas', '$2y$10$Noo5QD43pp3aDdcZGEKqK.GYrdvTi2QGuLWEurw2NEl4Ltl4iKnlq', 'petugas', 'petugas', '2025-11-15 07:22:18');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kompetisi`
--
ALTER TABLE `kompetisi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pelatihan_sertifikasi`
--
ALTER TABLE `pelatihan_sertifikasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `kompetisi`
--
ALTER TABLE `kompetisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `pelatihan_sertifikasi`
--
ALTER TABLE `pelatihan_sertifikasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
