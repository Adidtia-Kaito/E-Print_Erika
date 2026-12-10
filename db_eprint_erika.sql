-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 04:40 PM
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
-- Database: `db_eprint_erika`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_wa` varchar(20) DEFAULT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `role` enum('OWNER','ADMIN','KASIR') NOT NULL DEFAULT 'ADMIN',
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `terakhir_login` datetime DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_lengkap`, `email`, `no_wa`, `kata_sandi`, `username`, `role`, `status_aktif`, `terakhir_login`, `dibuat_pada`) VALUES
(1, 'Erika Sari (Owner)', 'erika@percetakanerika.id', '081260000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'erika', 'OWNER', 1, NULL, '2026-12-09 15:32:26'),
(2, 'Rina Wulandari', 'rina@percetakanerika.id', '081260000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'rina.admin', 'ADMIN', 1, NULL, '2026-12-09 15:32:26'),
(3, 'Budi Santoso (Kasir)', 'kasir@percetakanerika.id', '081260000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir', 'KASIR', 1, NULL, '2026-12-09 15:32:26'),
(4, 'Joko Pratama', 'joko@percetakanerika.id', '081260000004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'joko.admin', 'ADMIN', 0, NULL, '2026-12-09 15:32:26');

-- --------------------------------------------------------

--
-- Table structure for table `antrean`
--

CREATE TABLE `antrean` (
  `id_antrean` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `tanggal_antrean` date NOT NULL,
  `nomor_antrean` varchar(20) NOT NULL,
  `jenis_antrean` enum('REGULER','BESAR') NOT NULL DEFAULT 'REGULER',
  `durasi_menit` int(11) NOT NULL DEFAULT 30,
  `estimasi_siap` datetime DEFAULT NULL,
  `status_antrean` enum('MENUNGGU','SUDAH_DIBAYAR','DIKERJAKAN','SIAP_DIAMBIL','SELESAI') NOT NULL DEFAULT 'MENUNGGU',
  `prioritas` enum('NORMAL','PRIORITAS') NOT NULL DEFAULT 'NORMAL',
  `waktu_masuk` datetime NOT NULL DEFAULT current_timestamp(),
  `waktu_mulai` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `antrean`
--

INSERT INTO `antrean` (`id_antrean`, `id_pesanan`, `tanggal_antrean`, `nomor_antrean`, `jenis_antrean`, `durasi_menit`, `estimasi_siap`, `status_antrean`, `prioritas`, `waktu_masuk`, `waktu_mulai`, `waktu_selesai`) VALUES
(1, 1, '2026-12-09', 'A-001', 'REGULER', 15, '2026-12-09 15:51:00', 'SIAP_DIAMBIL', 'NORMAL', '2026-12-09 15:36:00', '2026-12-09 15:39:28', '2026-12-09 15:39:29');

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id_bahan` int(11) NOT NULL,
  `kode_bahan` varchar(30) NOT NULL,
  `nama_bahan` varchar(120) NOT NULL,
  `jenis_bahan` varchar(60) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimum` int(11) NOT NULL DEFAULT 5,
  `satuan` varchar(30) NOT NULL DEFAULT 'lembar',
  `harga_beli_terakhir` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`id_bahan`, `kode_bahan`, `nama_bahan`, `jenis_bahan`, `stok`, `stok_minimum`, `satuan`, `harga_beli_terakhir`, `status_aktif`, `dibuat_pada`) VALUES
(1, 'BHN-A4', 'Kertas HVS A4 80 gr', 'Kertas', 2481, 300, 'lembar', 110.00, 1, '2026-12-09 15:32:27'),
(2, 'BHN-F4', 'Kertas HVS F4 / Folio 75 gr', 'Kertas', 1500, 250, 'lembar', 120.00, 1, '2026-12-09 15:32:27'),
(3, 'BHN-FLX', 'Bahan Spanduk Flexi 280 gr', 'Flexi', 120, 20, 'm2', 12000.00, 1, '2026-12-09 15:32:27'),
(4, 'BHN-UND', 'Kertas Art Carton Undangan', 'Kertas', 1000, 200, 'lembar', 600.00, 1, '2026-12-09 15:32:27'),
(5, 'BHN-BNR', 'Bahan Albatros / Banner', 'Banner', 80, 15, 'set', 22000.00, 1, '2026-12-09 15:32:27'),
(6, 'BHN-FTO', 'Kertas Foto Glossy 230 gr', 'Kertas Foto', 600, 100, 'lembar', 1200.00, 1, '2026-12-09 15:32:27'),
(7, 'BHN-BKG', 'Stok Bingkai Foto Produksi', 'Bingkai', 85, 15, 'pcs', 14000.00, 1, '2026-12-09 15:32:27'),
(8, 'BHN-TNT', 'Tinta Printer CMYK', 'Tinta', 24, 6, 'botol', 85000.00, 1, '2026-12-09 15:32:27');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pembelian`
--

CREATE TABLE `detail_pembelian` (
  `id_detail_pembelian` int(11) NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `id_bahan` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `harga_beli_satuan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sub_total` decimal(14,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan_layanan`
--

CREATE TABLE `detail_pesanan_layanan` (
  `id_detail_layanan` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `judul_pekerjaan` varchar(150) DEFAULT NULL,
  `panjang_cm` decimal(10,2) DEFAULT NULL,
  `lebar_cm` decimal(10,2) DEFAULT NULL,
  `jumlah_halaman` int(11) NOT NULL DEFAULT 1,
  `jumlah_salinan` int(11) NOT NULL DEFAULT 1,
  `kuantitas_hitung` int(11) NOT NULL DEFAULT 1,
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sub_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `spesifikasi_tambahan` text DEFAULT NULL,
  `catatan_pekerjaan` text DEFAULT NULL,
  `status_item` enum('MENUNGGU','DICETAK','SELESAI') NOT NULL DEFAULT 'MENUNGGU',
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_pesanan_layanan`
--

INSERT INTO `detail_pesanan_layanan` (`id_detail_layanan`, `id_pesanan`, `id_layanan`, `judul_pekerjaan`, `panjang_cm`, `lebar_cm`, `jumlah_halaman`, `jumlah_salinan`, `kuantitas_hitung`, `harga_satuan`, `sub_total`, `spesifikasi_tambahan`, `catatan_pekerjaan`, `status_item`, `dibuat_pada`) VALUES
(1, 1, 1, 'Print Dokumen Standar', NULL, NULL, 19, 1, 19, 500.00, 12500.00, '{\"ukuran_kertas\":\"A4 (21 x 29,7 cm)\",\"warna_cetak\":\"Hitam Putih\",\"sisi_cetak\":\"1 Sisi\"}', NULL, 'MENUNGGU', '2026-12-09 15:36:00');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan_produk`
--

CREATE TABLE `detail_pesanan_produk` (
  `id_detail_produk` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sub_total` decimal(14,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `file_pesanan`
--

CREATE TABLE `file_pesanan` (
  `id_file` int(11) NOT NULL,
  `id_detail_layanan` int(11) NOT NULL,
  `jenis_file` varchar(30) DEFAULT NULL,
  `nama_file_asli` varchar(255) NOT NULL,
  `path_penyimpanan` varchar(255) NOT NULL,
  `nama_file_tersimpan` varchar(255) NOT NULL,
  `jumlah_halaman_terdeteksi` int(11) DEFAULT NULL,
  `checksum_sha256` varchar(64) DEFAULT NULL,
  `waktu_unggah` timestamp NOT NULL DEFAULT current_timestamp(),
  `dihapus_pada` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `file_pesanan`
--

INSERT INTO `file_pesanan` (`id_file`, `id_detail_layanan`, `jenis_file`, `nama_file_asli`, `path_penyimpanan`, `nama_file_tersimpan`, `jumlah_halaman_terdeteksi`, `checksum_sha256`, `waktu_unggah`, `dihapus_pada`) VALUES
(1, 1, 'pdf', 'LAPORAN_RANDOM_FOREST_ISPU_KELOMPOK 3.pdf', 'writable/uploads/dokumen/', 'dok_6b19756143d8e2.85131039.pdf', 19, '2280042fb16426d8dbfefb1db7410ef0e7f6ffac3045b688f559a1cf933b22dd', '2026-12-09 15:36:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kategori_layanan`
--

CREATE TABLE `kategori_layanan` (
  `id_kategori_layanan` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `deskripsi` text DEFAULT NULL,
  `ikon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_layanan`
--

INSERT INTO `kategori_layanan` (`id_kategori_layanan`, `nama_kategori`, `slug`, `status_aktif`, `deskripsi`, `ikon`) VALUES
(1, 'Printing Dokumen & Jilid', 'dokumen', 1, 'Cetak dokumen A5, A4, F4/Folio, A3 hitam putih atau warna dan penjilidan.', 'printer'),
(2, 'Cetak Spanduk', 'spanduk', 1, 'Cetak spanduk outdoor & indoor bahan Flexi berbagai ukuran custom (cm/m²).', 'flag'),
(3, 'Cetak Undangan', 'undangan', 1, 'Cetak undangan pernikahan, khitanan, dan acara ukuran standar Indonesia.', 'mail'),
(4, 'Cetak Banner', 'banner', 1, 'X-Banner & Roll-Banner ukuran standar Indonesia (60x160, 80x180, 85x200 cm).', 'layout'),
(5, 'Cetak Foto & Bingkai', 'foto', 1, 'Paket cetak foto ukuran standar 2R hingga 20R langsung terpasang rapi dalam bingkai pilihan.', 'camera');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_produk`
--

CREATE TABLE `kategori_produk` (
  `id_kategori_produk` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_produk`
--

INSERT INTO `kategori_produk` (`id_kategori_produk`, `nama_kategori`, `deskripsi`, `status_aktif`) VALUES
(1, 'Kertas & Map', 'Kertas HVS dan berbagai jenis map dokumen.', 1),
(2, 'Alat Tulis', 'Pulpen, pensil, dan perlengkapan tulis harian.', 1),
(3, 'Perlengkapan Kantor', 'Stapler, klip, dan perlengkapan meja kerja.', 1),
(4, 'Bingkai Foto', 'Bingkai foto ukuran standar Indonesia (4R hingga 12R).', 1);

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(11) NOT NULL,
  `id_kategori_layanan` int(11) NOT NULL,
  `kode_layanan` varchar(30) NOT NULL,
  `nama_layanan` varchar(120) NOT NULL,
  `gambar_contoh` varchar(255) DEFAULT NULL,
  `harga_dasar` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Referensi saja; harga aktual dihitung di PricingService.php',
  `satuan_hitung` varchar(30) NOT NULL DEFAULT 'lembar',
  `deskripsi` text DEFAULT NULL,
  `butuh_file` tinyint(1) NOT NULL DEFAULT 0,
  `butuh_dimensi` tinyint(1) NOT NULL DEFAULT 0,
  `estimasi_durasi_menit` int(11) NOT NULL DEFAULT 30,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `id_kategori_layanan`, `kode_layanan`, `nama_layanan`, `gambar_contoh`, `harga_dasar`, `satuan_hitung`, `deskripsi`, `butuh_file`, `butuh_dimensi`, `estimasi_durasi_menit`, `status_aktif`, `dibuat_pada`) VALUES
(1, 1, 'PRT-DOK', 'Print Dokumen Standar', NULL, 500.00, 'lembar', 'Cetak dokumen A5, A4, F4/Folio, hingga A3 (Hitam Putih & Full Color) beserta opsi jilid. Harga otomatis menyesuaikan ukuran kertas dan warna.', 1, 0, 15, 1, '2026-12-09 15:32:26'),
(3, 2, 'SPD-001', 'Cetak Spanduk Flexi', NULL, 25000.00, 'm2', 'Cetak spanduk outdoor resolusi tinggi ukuran custom (cm), tersedia 8 template siap pakai dengan pilihan Flexi 280g, 340g, atau Korea 440g.', 0, 1, 60, 1, '2026-12-09 15:32:26'),
(4, 3, 'UND-001', 'Cetak Undangan Acara', NULL, 2500.00, 'pcs', 'Cetak undangan pernikahan, khitanan, atau syukuran ukuran A6, A5, B5, A4. Minimal order 30 pcs (mulai Rp 2.500/pcs), tersedia 8 template siap pakai.', 0, 0, 480, 1, '2026-12-09 15:32:26'),
(5, 4, 'BNR-001', 'Cetak X-Banner / Roll-Banner', NULL, 55000.00, 'set', 'Cetak banner berdiri ukuran standar Indonesia 60x160 cm, 80x180 cm, atau 85x200 cm, tersedia 8 template siap pakai.', 0, 1, 60, 1, '2026-12-09 15:32:26'),
(7, 5, 'FTO-BKG', 'Cetak Foto + Bingkai', NULL, 26000.00, 'set', 'Paket cetak foto ukuran 2R hingga 20R langsung terpasang rapi dalam bingkai minimalis, kayu estetik, atau ukir klasik.', 1, 0, 40, 1, '2026-12-09 15:32:26');

-- --------------------------------------------------------

--
-- Table structure for table `layanan_bahan`
--

CREATE TABLE `layanan_bahan` (
  `id_layanan_bahan` int(11) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `id_bahan` int(11) NOT NULL,
  `jumlah_pemakaian` decimal(10,2) NOT NULL DEFAULT 1.00,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `layanan_bahan`
--

INSERT INTO `layanan_bahan` (`id_layanan_bahan`, `id_layanan`, `id_bahan`, `jumlah_pemakaian`, `keterangan`) VALUES
(1, 1, 1, 1.00, 'Pemakaian kertas HVS A4 per lembar'),
(2, 3, 3, 1.00, 'Pemakaian Flexi 280 gr per m2'),
(3, 4, 4, 1.00, 'Pemakaian Art Carton per pcs undangan'),
(4, 5, 5, 1.00, 'Pemakaian bahan banner per set'),
(5, 7, 6, 1.00, 'Pemakaian kertas foto glossy paket bingkai'),
(6, 7, 7, 1.00, 'Pemakaian 1 bingkai produksi per set');

-- --------------------------------------------------------

--
-- Table structure for table `mutasi_stok`
--

CREATE TABLE `mutasi_stok` (
  `id_mutasi` int(11) NOT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `id_pesanan` int(11) DEFAULT NULL,
  `id_pembelian` int(11) DEFAULT NULL,
  `id_bahan` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 0,
  `jenis_mutasi` enum('TAMBAH','KURANG','KOREKSI') NOT NULL DEFAULT 'KURANG',
  `tujuan` enum('PRODUKSI','TERJUAL','RESTOK','KOREKSI') DEFAULT NULL,
  `harga_jual_satuan` decimal(12,2) DEFAULT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `stok_sebelum` int(11) NOT NULL DEFAULT 0,
  `stok_sesudah` int(11) NOT NULL DEFAULT 0,
  `waktu_mutasi` datetime NOT NULL DEFAULT current_timestamp(),
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mutasi_stok`
--

INSERT INTO `mutasi_stok` (`id_mutasi`, `id_admin`, `id_pesanan`, `id_pembelian`, `id_bahan`, `id_produk`, `jumlah`, `jenis_mutasi`, `tujuan`, `harga_jual_satuan`, `nama_pembeli`, `stok_sebelum`, `stok_sesudah`, `waktu_mutasi`, `keterangan`) VALUES
(1, NULL, 1, NULL, 1, NULL, 19, 'KURANG', 'PRODUKSI', NULL, NULL, 2500, 2481, '2026-12-09 15:36:00', 'PSN-2612-0001 - Pemakaian Kertas HVS A4 80 gr');

-- --------------------------------------------------------

--
-- Table structure for table `opsi_detail_pesanan`
--

CREATE TABLE `opsi_detail_pesanan` (
  `id_opsi_detail` int(11) NOT NULL,
  `id_detail_pesanan` int(11) NOT NULL,
  `id_opsi` int(11) NOT NULL,
  `subtotal_opsi` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `opsi_detail_pesanan`
--

INSERT INTO `opsi_detail_pesanan` (`id_opsi_detail`, `id_detail_pesanan`, `id_opsi`, `subtotal_opsi`) VALUES
(1, 1, 1, 3000.00);

-- --------------------------------------------------------

--
-- Table structure for table `opsi_layanan`
--

CREATE TABLE `opsi_layanan` (
  `id_opsi` int(11) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `grup_opsi` varchar(80) NOT NULL,
  `nama_opsi` varchar(120) NOT NULL,
  `harga_tambahan` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Referensi saja; tarif aktual dihitung di PricingService.php',
  `tipe_harga` enum('TETAP','PER_UNIT') NOT NULL DEFAULT 'TETAP',
  `wajib_dipilih` tinyint(1) NOT NULL DEFAULT 0,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `opsi_layanan`
--

INSERT INTO `opsi_layanan` (`id_opsi`, `id_layanan`, `grup_opsi`, `nama_opsi`, `harga_tambahan`, `tipe_harga`, `wajib_dipilih`, `status_aktif`) VALUES
(1, 1, 'Jilid', 'Jilid Lakban Biasa', 3000.00, 'TETAP', 0, 1),
(2, 1, 'Jilid', 'Jilid Spiral Kawat / Plastik', 10000.00, 'TETAP', 0, 1),
(3, 1, 'Jilid', 'Jilid Softcover Mika', 15000.00, 'TETAP', 0, 1),
(4, 1, 'Jilid', 'Jilid Hardcover', 30000.00, 'TETAP', 0, 1),
(7, 3, 'Bahan', 'Flexi 280 gr (Standar)', 0.00, 'PER_UNIT', 1, 1),
(8, 3, 'Bahan', 'Flexi 340 gr (Tebal)', 5000.00, 'PER_UNIT', 1, 1),
(9, 3, 'Bahan', 'Flexi Korea 440 gr (Premium)', 15000.00, 'PER_UNIT', 1, 1),
(10, 3, 'Finishing', 'Mata Ayam (Lubang Pojok)', 0.00, 'TETAP', 0, 1),
(11, 3, 'Finishing', 'Selongsong Kayu / Lipat Lem', 5000.00, 'TETAP', 0, 1),
(12, 4, 'Tambahan', 'Plastik OPP Kemasan', 200.00, 'PER_UNIT', 0, 1),
(13, 4, 'Tambahan', 'Label Nama Tamu', 300.00, 'PER_UNIT', 0, 1),
(14, 4, 'Tambahan', 'Foil Emas / Emboss', 1000.00, 'PER_UNIT', 0, 1),
(15, 5, 'Rangka', 'Rangka X-Banner', 45000.00, 'TETAP', 1, 1),
(16, 5, 'Rangka', 'Rangka Roll-Banner Aluminium', 120000.00, 'TETAP', 1, 1),
(17, 5, 'Rangka', 'Cetak Saja (Tanpa Rangka)', 0.00, 'TETAP', 1, 1),
(18, 5, 'Bahan', 'Flexi 280 gr', 0.00, 'TETAP', 0, 1),
(19, 5, 'Bahan', 'Albatros Laminating Doff', 20000.00, 'TETAP', 0, 1),
(27, 7, 'Kertas Foto', 'Kertas Glossy Premium', 0.00, 'PER_UNIT', 1, 1),
(28, 7, 'Kertas Foto', 'Kertas Silky / Doff', 1000.00, 'PER_UNIT', 1, 1),
(29, 7, 'Model Bingkai', 'Bingkai Minimalis (Hitam / Putih)', 0.00, 'TETAP', 1, 1),
(30, 7, 'Model Bingkai', 'Upgrade Bingkai Kayu Estetik', 10000.00, 'TETAP', 1, 1),
(31, 7, 'Model Bingkai', 'Upgrade Bingkai Ukir Klasik / Gold', 15000.00, 'TETAP', 1, 1),
(32, 7, 'Finishing', 'Laminating Foto Anti-Pudar', 2500.00, 'PER_UNIT', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_wa` varchar(20) DEFAULT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `foto_profile` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_lengkap`, `email`, `no_wa`, `kata_sandi`, `foto_profile`, `alamat`, `status_aktif`, `dibuat_pada`) VALUES
(1, 'Anisa Putri', 'anisa@example.com', '081260001111', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'Jl. Dr. Mansyur No. 12, Medan', 1, '2026-12-09 22:32:26'),
(2, 'Rizki Ramadhan', 'rizki@example.com', '081370002222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'Jl. Setia Budi No. 45, Medan', 1, '2026-12-09 22:32:26'),
(3, 'KOKO21', 'koko123@gmail.com', '08127339412', '$2y$10$P6XPs5imgFy3HEn0k6aiROxClOX32o/lMqx8MnpbZj7evXP7YaIPy', NULL, NULL, 1, '2026-12-09 22:35:53');

-- --------------------------------------------------------

--
-- Table structure for table `pemasok`
--

CREATE TABLE `pemasok` (
  `id_pemasok` int(11) NOT NULL,
  `nama_pemasok` varchar(120) NOT NULL,
  `jenis_pasokan` varchar(100) DEFAULT NULL,
  `kontak_pemasok` varchar(100) DEFAULT NULL,
  `no_telp` varchar(25) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemasok`
--

INSERT INTO `pemasok` (`id_pemasok`, `nama_pemasok`, `jenis_pasokan`, `kontak_pemasok`, `no_telp`, `email`, `alamat`, `status_aktif`, `dibuat_pada`) VALUES
(1, 'CV Kertas Jaya Medan', 'Kertas HVS & Art Carton', 'Hendra', '08116001234', 'sales@kertasjaya.id', 'Jl. Gatot Subroto No. 88, Medan', 1, '2026-12-09 15:32:27'),
(2, 'UD Frame & Foto Sentosa', 'Kertas Foto & Bingkai', 'Susi', '08126005678', 'order@framesentosa.id', 'Jl. Iskandar Muda No. 21, Medan', 1, '2026-12-09 15:32:27');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `order_id_gateway` varchar(100) DEFAULT NULL,
  `id_pesanan` int(11) NOT NULL,
  `nama_channel` varchar(50) DEFAULT NULL,
  `metode_pembayaran` enum('QRIS','TRANSFER_BANK','TUNAI','EWALLET') NOT NULL DEFAULT 'QRIS',
  `id_transaksi_gateway` varchar(100) DEFAULT NULL,
  `nomor_va` varchar(30) DEFAULT NULL,
  `jumlah_tagihan` decimal(14,2) NOT NULL DEFAULT 0.00,
  `jumlah_dibayar` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status_pembayaran` enum('MENUNGGU_VERIFIKASI','TERKONFIRMASI','DIBATALKAN','KEDALUWARSA') NOT NULL DEFAULT 'MENUNGGU_VERIFIKASI',
  `token_pembayaran` text DEFAULT NULL,
  `url_pembayaran` text DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `waktu_dibayar` datetime DEFAULT NULL,
  `waktu_dibuat` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` int(11) NOT NULL,
  `id_pemasok` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `nomor_faktur` varchar(50) NOT NULL,
  `tanggal_pembelian` date NOT NULL,
  `total_pembelian` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status_pembayaran` enum('LUNAS','BELUM_LUNAS') NOT NULL DEFAULT 'LUNAS',
  `catatan` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `kunci` varchar(100) NOT NULL,
  `nilai` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`kunci`, `nilai`, `keterangan`) VALUES
('batas_antrean_besar_menit', '240', 'Batas durasi pengerjaan (menit) untuk masuk jalur Antrean Besar (default 4 jam / 240 menit)');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `kode_pesanan` varchar(30) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `id_promo` int(11) DEFAULT NULL,
  `nama_pesanan` varchar(150) NOT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `tipe_pesanan` enum('ONLINE','WALKIN') NOT NULL DEFAULT 'ONLINE',
  `no_kontak` varchar(25) DEFAULT NULL,
  `status_pesanan` enum('MENUNGGU_KONFIRMASI','SUDAH_DIBAYAR','DIPROSES_DICETAK','PERLU_REVISI','SIAP_DIAMBIL','SELESAI','DIBATALKAN') NOT NULL DEFAULT 'MENUNGGU_KONFIRMASI',
  `status_pembayaran` enum('BELUM_BAYAR','MENUNGGU_VERIFIKASI','LUNAS','DIBATALKAN') NOT NULL DEFAULT 'BELUM_BAYAR',
  `subtotal_layanan` decimal(14,2) NOT NULL DEFAULT 0.00,
  `subtotal_produk` decimal(14,2) NOT NULL DEFAULT 0.00,
  `diskon` decimal(14,2) NOT NULL DEFAULT 0.00,
  `biaya_gateway` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_bayar` decimal(14,2) NOT NULL DEFAULT 0.00,
  `catatan_pelanggan` text DEFAULT NULL,
  `alasan_batal` text DEFAULT NULL,
  `waktu_pesan` datetime NOT NULL DEFAULT current_timestamp(),
  `estimasi_selesai` datetime DEFAULT NULL,
  `waktu_siap` datetime DEFAULT NULL,
  `waktu_diambil` datetime DEFAULT NULL,
  `nama_pengambil` varchar(100) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `kode_pesanan`, `id_pelanggan`, `id_admin`, `id_promo`, `nama_pesanan`, `nama_pembeli`, `tipe_pesanan`, `no_kontak`, `status_pesanan`, `status_pembayaran`, `subtotal_layanan`, `subtotal_produk`, `diskon`, `biaya_gateway`, `total_bayar`, `catatan_pelanggan`, `alasan_batal`, `waktu_pesan`, `estimasi_selesai`, `waktu_siap`, `waktu_diambil`, `nama_pengambil`, `dibuat_pada`) VALUES
(1, 'PSN-2612-0001', 3, NULL, NULL, 'Print Dokumen Standar', 'KOKO21', 'ONLINE', '08127339412', 'SIAP_DIAMBIL', 'BELUM_BAYAR', 12500.00, 0.00, 0.00, 0.00, 12500.00, NULL, NULL, '2026-12-09 15:36:00', '2026-12-09 15:51:01', '2026-12-09 15:39:29', NULL, 'KOKO21', '2026-12-09 15:36:00');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_kategori_produk` int(11) NOT NULL,
  `sku` varchar(40) NOT NULL,
  `nama_produk` varchar(120) NOT NULL,
  `merek` varchar(60) DEFAULT NULL,
  `satuan` varchar(30) NOT NULL DEFAULT 'pcs',
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Referensi saja; harga aktual dikelola di PricingService.php',
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimum` int(11) NOT NULL DEFAULT 5,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori_produk`, `sku`, `nama_produk`, `merek`, `satuan`, `deskripsi`, `gambar`, `harga_beli`, `harga_jual`, `stok`, `stok_minimum`, `status_aktif`, `dibuat_pada`) VALUES
(1, 1, 'ATK-001', 'Kertas HVS A4 80gr (1 Rim)', 'Sinar Dunia', 'rim', 'Isi 500 lembar ukuran A4 standar.', NULL, 38000.00, 48000.00, 40, 5, 1, '2026-12-09 15:32:27'),
(2, 2, 'ATK-002', 'Pulpen Gel Hitam 0.5mm', 'Joyko', 'pcs', 'Tinta hitam halus cepat kering.', NULL, 2500.00, 4000.00, 120, 15, 1, '2026-12-09 15:32:27'),
(3, 1, 'ATK-003', 'Map Kertas Snelhecter (1 Pak)', 'Bambi', 'pak', 'Isi 50 lembar map dokumen.', NULL, 50000.00, 65000.00, 25, 5, 1, '2026-12-09 15:32:27'),
(4, 3, 'ATK-004', 'Stapler Kecil HD-10 + Isi', 'Kangaro', 'set', 'Stapler praktis untuk dokumen kantor.', NULL, 10000.00, 15000.00, 35, 5, 1, '2026-12-09 15:32:27'),
(5, 4, 'BKG-4R', 'Bingkai Foto Minimalis 4R (10x15 cm)', 'Erika Frame', 'pcs', 'Bingkai minimalis hitam/putih ukuran 4R.', NULL, 13000.00, 22000.00, 30, 5, 1, '2026-12-09 15:32:27'),
(6, 4, 'BKG-5R', 'Bingkai Foto Minimalis 5R (13x18 cm)', 'Erika Frame', 'pcs', 'Bingkai minimalis hitam/putih ukuran 5R.', NULL, 17000.00, 28000.00, 25, 5, 1, '2026-12-09 15:32:27'),
(7, 4, 'BKG-8R', 'Bingkai Foto Minimalis 8R (20x25 cm)', 'Erika Frame', 'pcs', 'Bingkai minimalis elegan ukuran 8R.', NULL, 28000.00, 45000.00, 20, 4, 1, '2026-12-09 15:32:27'),
(8, 4, 'BKG-10R', 'Bingkai Foto Minimalis 10R (25x30 cm)', 'Erika Frame', 'pcs', 'Bingkai dinding & meja ukuran 10R.', NULL, 38000.00, 60000.00, 18, 4, 1, '2026-12-09 15:32:27'),
(9, 4, 'BKG-12R', 'Bingkai Foto Minimalis 12R (30x40 cm)', 'Erika Frame', 'pcs', 'Bingkai besar untuk foto wisuda/keluarga.', NULL, 58000.00, 90000.00, 12, 3, 1, '2026-12-09 15:32:27');

-- --------------------------------------------------------

--
-- Table structure for table `promo`
--

CREATE TABLE `promo` (
  `id_promo` int(11) NOT NULL,
  `kode_promo` varchar(40) NOT NULL,
  `nama_promo` varchar(120) NOT NULL,
  `id_kategori_layanan` int(11) DEFAULT NULL,
  `jenis_diskon` enum('PERSEN','NOMINAL') NOT NULL DEFAULT 'PERSEN',
  `nilai_diskon` decimal(12,2) NOT NULL DEFAULT 0.00,
  `maks_diskon` decimal(12,2) DEFAULT NULL,
  `minimal_belanja` decimal(12,2) NOT NULL DEFAULT 0.00,
  `berlaku_dari` datetime NOT NULL,
  `berlaku_sampai` datetime NOT NULL,
  `kuota` int(11) NOT NULL DEFAULT 100,
  `jumlah_terpakai` int(11) NOT NULL DEFAULT 0,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo`
--

INSERT INTO `promo` (`id_promo`, `kode_promo`, `nama_promo`, `id_kategori_layanan`, `jenis_diskon`, `nilai_diskon`, `maks_diskon`, `minimal_belanja`, `berlaku_dari`, `berlaku_sampai`, `kuota`, `jumlah_terpakai`, `status_aktif`) VALUES
(1, 'ERIKA10', 'Diskon Pelanggan Baru 10%', NULL, 'PERSEN', 10.00, 25000.00, 30000.00, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 500, 0, 1),
(2, 'FOTOBINGKAI', 'Potongan Rp 5.000 Foto+Bingkai', 5, 'NOMINAL', 5000.00, NULL, 40000.00, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 200, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `revisi_komplain`
--

CREATE TABLE `revisi_komplain` (
  `id_revisi_komplain` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `jenis` enum('REVISI','KOMPLAIN') NOT NULL DEFAULT 'KOMPLAIN',
  `pesan` text NOT NULL,
  `status` enum('DIAJUKAN','DIPROSES','SELESAI') NOT NULL DEFAULT 'DIAJUKAN',
  `balasan_admin` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `template_desain`
--

CREATE TABLE `template_desain` (
  `id_template` int(11) NOT NULL,
  `kode_template` varchar(30) NOT NULL,
  `nama_template` varchar(120) NOT NULL,
  `id_kategori_layanan` int(11) NOT NULL,
  `id_layanan` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_gambar` varchar(255) NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `id_admin` int(11) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `template_desain`
--

INSERT INTO `template_desain` (`id_template`, `kode_template`, `nama_template`, `id_kategori_layanan`, `id_layanan`, `deskripsi`, `file_gambar`, `status_aktif`, `id_admin`, `dibuat_pada`) VALUES
(1, 'TPL-SPD-01', 'Spanduk Grand Opening Toko', 2, 3, 'Desain spanduk pembukaan toko baru bernuansa biru elegan dengan aksen kuning mencolok.', 'uploads/template/tpl_spd_01.png', 1, 1, '2026-12-09 22:32:27'),
(2, 'TPL-SPD-02', 'Spanduk Promo Diskon Besar', 2, 3, 'Template promo merah-kuning kontras tinggi untuk menarik perhatian pembeli dari jauh.', 'uploads/template/tpl_spd_02.png', 1, 1, '2026-12-09 22:32:27'),
(3, 'TPL-SPD-03', 'Spanduk Warung Kuliner & Cafe', 2, 3, 'Cocok untuk usaha kuliner, rumah makan, warung kopi, dan angkringan modern.', 'uploads/template/tpl_spd_03.png', 1, 1, '2026-12-09 22:32:27'),
(4, 'TPL-SPD-04', 'Spanduk Ucapan Selamat & Sukses', 2, 3, 'Desain formal hijau-emas untuk ucapan pelantikan, wisuda, atau peresmian instansi.', 'uploads/template/tpl_spd_04.png', 1, 1, '2026-12-09 22:32:27'),
(5, 'TPL-SPD-05', 'Spanduk Event Seminar & Workshop', 2, 3, 'Layout modern untuk acara seminar kampus, pelatihan kerja, dan workshop kreatif.', 'uploads/template/tpl_spd_05.png', 1, 1, '2026-12-09 22:32:27'),
(6, 'TPL-SPD-06', 'Spanduk Penerimaan Siswa Baru PPDB', 2, 3, 'Template resmi pendaftaran sekolah PAUD, SD, SMP, SMA/SMK, dan pesantren.', 'uploads/template/tpl_spd_06.png', 1, 1, '2026-12-09 22:32:27'),
(7, 'TPL-SPD-07', 'Spanduk Pengajian & Hari Besar Islam', 2, 3, 'Nuansa hijau islami untuk tabligh akbar, Maulid Nabi, Isra Miraj, dan Ramadhan.', 'uploads/template/tpl_spd_07.png', 1, 1, '2026-12-09 22:32:27'),
(8, 'TPL-SPD-08', 'Spanduk Dirgahayu RI / Kemerdekaan', 2, 3, 'Desain merah-putih penuh semangat untuk perayaan HUT RI dan lomba 17 Agustus.', 'uploads/template/tpl_spd_08.png', 1, 1, '2026-12-09 22:32:27'),
(9, 'TPL-UND-01', 'Undangan Nikah Floral Pastel', 3, 4, 'Nuansa pink pastel romantis dengan bingkai floral lembut untuk resepsi pernikahan.', 'uploads/template/tpl_und_01.png', 1, 1, '2026-12-09 22:32:27'),
(10, 'TPL-UND-02', 'Undangan Nikah Rustic Kraft', 3, 4, 'Gaya vintage rustic cokelat hangat, cocok untuk tema pernikahan outdoor & intimate.', 'uploads/template/tpl_und_02.png', 1, 1, '2026-12-09 22:32:27'),
(11, 'TPL-UND-03', 'Undangan Nikah Gold Luxury', 3, 4, 'Desain navy gelap berpadu bingkai emas mewah untuk kesan elegan dan eksklusif.', 'uploads/template/tpl_und_03.png', 1, 1, '2026-12-09 22:32:27'),
(12, 'TPL-UND-04', 'Undangan Nikah Adat Jawa Klasik', 3, 4, 'Nuansa cokelat keemasan klasik untuk pernikahan adat Jawa, Sunda, maupun Nusantara.', 'uploads/template/tpl_und_04.png', 1, 1, '2026-12-09 22:32:27'),
(13, 'TPL-UND-05', 'Undangan Nikah Minimalis Modern', 3, 4, 'Tipografi bersih dan tata letak simpel ala undangan modern kekinian.', 'uploads/template/tpl_und_05.png', 1, 1, '2026-12-09 22:32:27'),
(14, 'TPL-UND-06', 'Undangan Nikah Islami Kaligrafi', 3, 4, 'Nuansa hijau emerald meneduhkan dengan gaya walimatul ursy yang santun dan rapi.', 'uploads/template/tpl_und_06.png', 1, 1, '2026-12-09 22:32:27'),
(15, 'TPL-UND-07', 'Undangan Walimatul Khitan Ceria', 3, 4, 'Desain biru cerah dan rapi khusus untuk acara syukuran khitanan anak.', 'uploads/template/tpl_und_07.png', 1, 1, '2026-12-09 22:32:27'),
(16, 'TPL-UND-08', 'Undangan Aqiqah & Tasyakuran', 3, 4, 'Tema hangat dan manis untuk acara aqiqah bayi, syukuran rumah baru, atau selamatan.', 'uploads/template/tpl_und_08.png', 1, 1, '2026-12-09 22:32:27'),
(17, 'TPL-BNR-01', 'X-Banner Promo Produk UMKM', 4, 5, 'Template berdiri untuk promosi produk lokal, bazar UMKM, dan stand penjualan.', 'uploads/template/tpl_bnr_01.png', 1, 1, '2026-12-09 22:32:27'),
(18, 'TPL-BNR-02', 'X-Banner Menu Minuman & Kopi', 4, 5, 'Desain hangat bernuansa kedai kopi untuk daftar menu minuman dan best seller.', 'uploads/template/tpl_bnr_02.png', 1, 1, '2026-12-09 22:32:27'),
(19, 'TPL-BNR-03', 'Roll-Banner Profil Perusahaan', 4, 5, 'Tampilan korporat biru profesional untuk lobi kantor, pameran bisnis, dan presentasi.', 'uploads/template/tpl_bnr_03.png', 1, 1, '2026-12-09 22:32:27'),
(20, 'TPL-BNR-04', 'X-Banner Salon & Klinik Kecantikan', 4, 5, 'Desain elegan magenta-pastel untuk promo perawatan wajah, salon, dan skincare.', 'uploads/template/tpl_bnr_04.png', 1, 1, '2026-12-09 22:32:27'),
(21, 'TPL-BNR-05', 'Roll-Banner Seminar & Pameran', 4, 5, 'Cocok untuk penunjuk arah, jadwal acara, dan branding panggung seminar atau expo.', 'uploads/template/tpl_bnr_05.png', 1, 1, '2026-12-09 22:32:27'),
(22, 'TPL-BNR-06', 'X-Banner Bimbingan Belajar & Kursus', 4, 5, 'Nuansa edukatif hijau-putih untuk promosi bimbel, les bahasa, dan kursus komputer.', 'uploads/template/tpl_bnr_06.png', 1, 1, '2026-12-09 22:32:27'),
(23, 'TPL-BNR-07', 'X-Banner Laundry & Jasa Harian', 4, 5, 'Desain segar biru toska untuk daftar harga kiloan laundry express dan jasa harian.', 'uploads/template/tpl_bnr_07.png', 1, 1, '2026-12-09 22:32:27'),
(24, 'TPL-BNR-08', 'Roll-Banner Properti & Perumahan', 4, 5, 'Layout mewah abu-emas untuk promosi rumah subsidi, cluster perumahan, dan ruko.', 'uploads/template/tpl_bnr_08.png', 1, 1, '2026-12-09 22:32:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `uq_admin_username` (`username`),
  ADD UNIQUE KEY `uq_admin_email` (`email`);

--
-- Indexes for table `antrean`
--
ALTER TABLE `antrean`
  ADD PRIMARY KEY (`id_antrean`),
  ADD KEY `fk_antrean_pesanan` (`id_pesanan`),
  ADD KEY `idx_antrean_jalur` (`jenis_antrean`,`status_antrean`);

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id_bahan`),
  ADD UNIQUE KEY `uq_kode_bahan` (`kode_bahan`);

--
-- Indexes for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD PRIMARY KEY (`id_detail_pembelian`),
  ADD KEY `fk_dpb_pembelian` (`id_pembelian`),
  ADD KEY `fk_dpb_bahan` (`id_bahan`),
  ADD KEY `fk_dpb_produk` (`id_produk`);

--
-- Indexes for table `detail_pesanan_layanan`
--
ALTER TABLE `detail_pesanan_layanan`
  ADD PRIMARY KEY (`id_detail_layanan`),
  ADD KEY `fk_dpl_pesanan` (`id_pesanan`),
  ADD KEY `fk_dpl_layanan` (`id_layanan`);

--
-- Indexes for table `detail_pesanan_produk`
--
ALTER TABLE `detail_pesanan_produk`
  ADD PRIMARY KEY (`id_detail_produk`),
  ADD KEY `fk_dpp_pesanan` (`id_pesanan`),
  ADD KEY `fk_dpp_produk` (`id_produk`);

--
-- Indexes for table `file_pesanan`
--
ALTER TABLE `file_pesanan`
  ADD PRIMARY KEY (`id_file`),
  ADD KEY `fk_file_detail` (`id_detail_layanan`);

--
-- Indexes for table `kategori_layanan`
--
ALTER TABLE `kategori_layanan`
  ADD PRIMARY KEY (`id_kategori_layanan`),
  ADD UNIQUE KEY `uq_kat_layanan_slug` (`slug`);

--
-- Indexes for table `kategori_produk`
--
ALTER TABLE `kategori_produk`
  ADD PRIMARY KEY (`id_kategori_produk`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`),
  ADD UNIQUE KEY `uq_kode_layanan` (`kode_layanan`),
  ADD KEY `fk_layanan_kategori` (`id_kategori_layanan`);

--
-- Indexes for table `layanan_bahan`
--
ALTER TABLE `layanan_bahan`
  ADD PRIMARY KEY (`id_layanan_bahan`),
  ADD KEY `fk_lb_layanan` (`id_layanan`),
  ADD KEY `fk_lb_bahan` (`id_bahan`);

--
-- Indexes for table `mutasi_stok`
--
ALTER TABLE `mutasi_stok`
  ADD PRIMARY KEY (`id_mutasi`),
  ADD KEY `fk_ms_admin` (`id_admin`),
  ADD KEY `fk_ms_pesanan` (`id_pesanan`),
  ADD KEY `fk_ms_pembelian` (`id_pembelian`),
  ADD KEY `fk_ms_bahan` (`id_bahan`),
  ADD KEY `fk_ms_produk` (`id_produk`);

--
-- Indexes for table `opsi_detail_pesanan`
--
ALTER TABLE `opsi_detail_pesanan`
  ADD PRIMARY KEY (`id_opsi_detail`),
  ADD KEY `fk_odp_detail` (`id_detail_pesanan`),
  ADD KEY `fk_odp_opsi` (`id_opsi`);

--
-- Indexes for table `opsi_layanan`
--
ALTER TABLE `opsi_layanan`
  ADD PRIMARY KEY (`id_opsi`),
  ADD KEY `fk_opsi_layanan` (`id_layanan`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `uq_pelanggan_email` (`email`),
  ADD KEY `idx_pelanggan_wa` (`no_wa`);

--
-- Indexes for table `pemasok`
--
ALTER TABLE `pemasok`
  ADD PRIMARY KEY (`id_pemasok`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_pay_pesanan` (`id_pesanan`),
  ADD KEY `fk_pay_admin` (`id_admin`);

--
-- Indexes for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`),
  ADD KEY `fk_pembelian_pemasok` (`id_pemasok`),
  ADD KEY `fk_pembelian_admin` (`id_admin`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`kunci`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD UNIQUE KEY `uq_kode_pesanan` (`kode_pesanan`),
  ADD KEY `fk_pesanan_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_pesanan_admin` (`id_admin`),
  ADD KEY `fk_pesanan_promo` (`id_promo`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD UNIQUE KEY `uq_produk_sku` (`sku`),
  ADD KEY `fk_produk_kategori` (`id_kategori_produk`);

--
-- Indexes for table `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`id_promo`),
  ADD UNIQUE KEY `uq_kode_promo` (`kode_promo`),
  ADD KEY `fk_promo_kategori` (`id_kategori_layanan`);

--
-- Indexes for table `revisi_komplain`
--
ALTER TABLE `revisi_komplain`
  ADD PRIMARY KEY (`id_revisi_komplain`),
  ADD KEY `fk_rk_pesanan` (`id_pesanan`),
  ADD KEY `fk_rk_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `template_desain`
--
ALTER TABLE `template_desain`
  ADD PRIMARY KEY (`id_template`),
  ADD UNIQUE KEY `uq_kode_template` (`kode_template`),
  ADD KEY `fk_tpl_kategori` (`id_kategori_layanan`),
  ADD KEY `fk_tpl_layanan` (`id_layanan`),
  ADD KEY `fk_tpl_admin` (`id_admin`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `antrean`
--
ALTER TABLE `antrean`
  MODIFY `id_antrean` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id_bahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  MODIFY `id_detail_pembelian` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_pesanan_layanan`
--
ALTER TABLE `detail_pesanan_layanan`
  MODIFY `id_detail_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detail_pesanan_produk`
--
ALTER TABLE `detail_pesanan_produk`
  MODIFY `id_detail_produk` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `file_pesanan`
--
ALTER TABLE `file_pesanan`
  MODIFY `id_file` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori_layanan`
--
ALTER TABLE `kategori_layanan`
  MODIFY `id_kategori_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kategori_produk`
--
ALTER TABLE `kategori_produk`
  MODIFY `id_kategori_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `layanan_bahan`
--
ALTER TABLE `layanan_bahan`
  MODIFY `id_layanan_bahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mutasi_stok`
--
ALTER TABLE `mutasi_stok`
  MODIFY `id_mutasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `opsi_detail_pesanan`
--
ALTER TABLE `opsi_detail_pesanan`
  MODIFY `id_opsi_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `opsi_layanan`
--
ALTER TABLE `opsi_layanan`
  MODIFY `id_opsi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pemasok`
--
ALTER TABLE `pemasok`
  MODIFY `id_pemasok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pembelian` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `promo`
--
ALTER TABLE `promo`
  MODIFY `id_promo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `revisi_komplain`
--
ALTER TABLE `revisi_komplain`
  MODIFY `id_revisi_komplain` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `template_desain`
--
ALTER TABLE `template_desain`
  MODIFY `id_template` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `antrean`
--
ALTER TABLE `antrean`
  ADD CONSTRAINT `fk_antrean_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD CONSTRAINT `fk_dpb_bahan` FOREIGN KEY (`id_bahan`) REFERENCES `bahan_baku` (`id_bahan`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dpb_pembelian` FOREIGN KEY (`id_pembelian`) REFERENCES `pembelian` (`id_pembelian`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dpb_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `detail_pesanan_layanan`
--
ALTER TABLE `detail_pesanan_layanan`
  ADD CONSTRAINT `fk_dpl_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dpl_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `detail_pesanan_produk`
--
ALTER TABLE `detail_pesanan_produk`
  ADD CONSTRAINT `fk_dpp_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dpp_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE;

--
-- Constraints for table `file_pesanan`
--
ALTER TABLE `file_pesanan`
  ADD CONSTRAINT `fk_file_detail` FOREIGN KEY (`id_detail_layanan`) REFERENCES `detail_pesanan_layanan` (`id_detail_layanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `layanan`
--
ALTER TABLE `layanan`
  ADD CONSTRAINT `fk_layanan_kategori` FOREIGN KEY (`id_kategori_layanan`) REFERENCES `kategori_layanan` (`id_kategori_layanan`) ON UPDATE CASCADE;

--
-- Constraints for table `layanan_bahan`
--
ALTER TABLE `layanan_bahan`
  ADD CONSTRAINT `fk_lb_bahan` FOREIGN KEY (`id_bahan`) REFERENCES `bahan_baku` (`id_bahan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lb_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mutasi_stok`
--
ALTER TABLE `mutasi_stok`
  ADD CONSTRAINT `fk_ms_admin` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ms_bahan` FOREIGN KEY (`id_bahan`) REFERENCES `bahan_baku` (`id_bahan`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ms_pembelian` FOREIGN KEY (`id_pembelian`) REFERENCES `pembelian` (`id_pembelian`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ms_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ms_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `opsi_detail_pesanan`
--
ALTER TABLE `opsi_detail_pesanan`
  ADD CONSTRAINT `fk_odp_detail` FOREIGN KEY (`id_detail_pesanan`) REFERENCES `detail_pesanan_layanan` (`id_detail_layanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_odp_opsi` FOREIGN KEY (`id_opsi`) REFERENCES `opsi_layanan` (`id_opsi`) ON UPDATE CASCADE;

--
-- Constraints for table `opsi_layanan`
--
ALTER TABLE `opsi_layanan`
  ADD CONSTRAINT `fk_opsi_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pay_admin` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pay_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD CONSTRAINT `fk_pembelian_admin` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembelian_pemasok` FOREIGN KEY (`id_pemasok`) REFERENCES `pemasok` (`id_pemasok`) ON UPDATE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_admin` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pesanan_promo` FOREIGN KEY (`id_promo`) REFERENCES `promo` (`id_promo`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori_produk`) REFERENCES `kategori_produk` (`id_kategori_produk`) ON UPDATE CASCADE;

--
-- Constraints for table `promo`
--
ALTER TABLE `promo`
  ADD CONSTRAINT `fk_promo_kategori` FOREIGN KEY (`id_kategori_layanan`) REFERENCES `kategori_layanan` (`id_kategori_layanan`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `revisi_komplain`
--
ALTER TABLE `revisi_komplain`
  ADD CONSTRAINT `fk_rk_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rk_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `template_desain`
--
ALTER TABLE `template_desain`
  ADD CONSTRAINT `fk_tpl_admin` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tpl_kategori` FOREIGN KEY (`id_kategori_layanan`) REFERENCES `kategori_layanan` (`id_kategori_layanan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tpl_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
