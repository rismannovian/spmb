-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 12 Bulan Mei 2026 pada 08.07
-- Versi server: 10.6.25-MariaDB-cll-lve
-- Versi PHP: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smak5943_spmb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `informasi`
--

CREATE TABLE `informasi` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `informasi`
--

INSERT INTO `informasi` (`id`, `kategori_id`, `judul`, `penulis`, `slug`, `isi`, `gambar`, `created_at`) VALUES
(5, 9, 'Persiapan SPMB Tahun Ajaran 2026/2027 Mulai Dilaksanakan', 'Humas', 'persiapan-spmb-tahun-ajaran-2026/2027-mulai-dilaksanakan', '<p>Dalam rangka menyambut Sistem Penerimaan Murid Baru (SPMB) Tahun Ajaran 2026/2027, pihak SMA Negeri 1 Cigombong mulai melakukan berbagai persiapan guna memastikan pelaksanaan SPMB berjalan lancar, tertib, dan transparan.</p><p>Beberapa persiapan yang dilakukan meliputi pembentukan panitia SPMB, penyusunan jadwal kegiatan, pengecekan sistem pendaftaran online, hingga sosialisasi kepada masyarakat dan calon peserta didik. Selain itu, sekolah juga melakukan koordinasi dengan seluruh guru dan tenaga kependidikan terkait mekanisme pelaksanaan SPMB tahun ini.</p><p>Kepala sekolah menyampaikan bahwa persiapan sejak dini sangat penting agar proses penerimaan siswa baru dapat berjalan lebih maksimal dan memberikan pelayanan terbaik kepada masyarakat.<br>“Kami terus berupaya mempersiapkan seluruh kebutuhan SPMB, baik dari sisi administrasi maupun teknis, agar nantinya proses pendaftaran dapat berjalan dengan baik dan mudah diakses oleh calon peserta didik,” ujar Kepala Sekolah.</p><p>Pihak sekolah juga akan menyediakan layanan informasi dan bantuan bagi calon peserta didik maupun orang tua yang membutuhkan pendampingan selama proses pendaftaran berlangsung.<br>Dengan adanya persiapan yang matang, diharapkan pelaksanaan SPMB Tahun Ajaran 2026/2027 dapat berjalan sukses serta mampu menjaring peserta didik yang berprestasi dan siap mengikuti kegiatan pembelajaran di lingkungan sekolah.</p>', '1778468891_IMG-20260511-WA0002.jpg', '2026-05-10 01:39:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `slug`, `created_at`) VALUES
(2, 'Nasional', 'nasional', '2026-05-08 07:51:51'),
(7, 'Internasional', 'internasional', '2026-05-09 08:26:23'),
(8, 'PPDB', 'ppdb', '2026-05-10 03:10:47'),
(9, 'Sekolah', 'sekolah', '2026-05-11 03:02:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `file_pdf` varchar(255) DEFAULT NULL,
  `penulis` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `role` enum('admin','guru','walikelas','bk','siswa') DEFAULT NULL,
  `siswa_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `role`, `siswa_id`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'admin1', '$2y$10$ruAnryB0fvWlWIvaY6m0mO2qXW4.KxF81JYsO2WFnWfR02WeGUM26', 'Admin Utama', 'admin', NULL, '2025-07-25 07:11:01', NULL, '2026-05-12 07:41:03');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `informasi`
--
ALTER TABLE `informasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1335;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `informasi`
--
ALTER TABLE `informasi`
  ADD CONSTRAINT `informasi_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
