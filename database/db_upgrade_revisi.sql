-- ======================================================================
--  E-PRINT ERIKA - SKRIP UPGRADE REVISI
--  Gunakan HANYA jika database lama (db_eprint_erika) sudah berisi data
--  dan Anda tidak ingin import ulang db_eprint_erika_revisi.sql.
--  Aman dijalankan satu kali pada skema versi sebelum revisi.
-- ======================================================================
USE `db_eprint_erika`;

-- 1) ANTREAN: ganti "prioritas" (NORMAL/TINGGI) menjadi jalur + rentang waktu
ALTER TABLE `antrean`
  ADD COLUMN `jenis_antrean` enum('REGULER','BESAR') NOT NULL DEFAULT 'REGULER' AFTER `status_antrean`,
  ADD COLUMN `durasi_menit` int(11) NOT NULL DEFAULT 30 AFTER `jenis_antrean`,
  ADD COLUMN `estimasi_siap` datetime DEFAULT NULL AFTER `durasi_menit`;

-- Isi durasi dari total estimasi layanan pada pesanan (default 30 bila tidak ada detail)
UPDATE `antrean` a
LEFT JOIN (
    SELECT d.id_pesanan, SUM(l.estimasi_durasi_menit) AS total
    FROM detail_pesanan_layanan d
    JOIN layanan l ON l.id_layanan = d.id_layanan
    GROUP BY d.id_pesanan
) x ON x.id_pesanan = a.id_pesanan
SET a.durasi_menit  = COALESCE(NULLIF(x.total, 0), 30),
    a.estimasi_siap = DATE_ADD(a.waktu_masuk, INTERVAL COALESCE(NULLIF(x.total, 0), 30) MINUTE);

UPDATE `antrean` SET `jenis_antrean` = IF(`durasi_menit` > 480, 'BESAR', 'REGULER');

-- Nomor antrean baru: A-xxx (reguler) dan B-xxx (besar)
SET @a := 0; SET @b := 0;
UPDATE `antrean`
SET `nomor_antrean` = IF(`jenis_antrean` = 'BESAR', CONCAT('B-', LPAD(@b := @b + 1, 3, '0')), CONCAT('A-', LPAD(@a := @a + 1, 3, '0')))
ORDER BY `waktu_masuk` ASC, `id_antrean` ASC;

ALTER TABLE `antrean`
  DROP COLUMN `prioritas`,
  ADD KEY `idx_antrean_jenis_status` (`jenis_antrean`,`status_antrean`,`durasi_menit`,`waktu_masuk`);

-- Pengaturan batas pekerjaan besar (menit)
CREATE TABLE IF NOT EXISTS `pengaturan` (
  `kunci` varchar(50) NOT NULL,
  `nilai` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pengaturan` (`kunci`, `nilai`, `keterangan`) VALUES
('batas_pekerjaan_besar_menit', '480', 'Pekerjaan dengan estimasi durasi di atas batas ini (menit) masuk Antrean Besar, selain itu Antrean Reguler (siap hari ini)')
ON DUPLICATE KEY UPDATE `keterangan` = VALUES(`keterangan`);

-- 2) MUTASI STOK: label bahan "PRODUKSI" atau "TERJUAL"
ALTER TABLE `mutasi_stok`
  ADD COLUMN `tujuan` enum('PRODUKSI','TERJUAL') DEFAULT NULL AFTER `id_produk`,
  ADD COLUMN `harga_jual_satuan` decimal(12,2) DEFAULT NULL AFTER `tujuan`,
  ADD COLUMN `nama_pembeli` varchar(100) DEFAULT NULL AFTER `harga_jual_satuan`,
  ADD KEY `idx_mutasi_tujuan` (`tujuan`,`waktu_mutasi`);

-- Data lama: pengurangan stok yang terkait pesanan dianggap pemakaian produksi
UPDATE `mutasi_stok` SET `tujuan` = 'PRODUKSI' WHERE `jenis_mutasi` = 'KURANG' AND `id_bahan` IS NOT NULL AND `id_pesanan` IS NOT NULL;

-- 3) PESANAN: nama pembeli walk-in + indeks untuk filter laporan
ALTER TABLE `pesanan`
  ADD COLUMN `nama_pembeli` varchar(100) DEFAULT NULL AFTER `nama_pesanan`,
  ADD KEY `idx_pesanan_waktu` (`waktu_pesan`);

-- 4) AKUN KASIR contoh (kata sandi: password) - ganti setelah login pertama
INSERT INTO `admin` (`nama_lengkap`, `email`, `no_wa`, `kata_sandi`, `username`, `role`, `status_aktif`)
SELECT 'Dina Maharani', 'dina@percetakan.id', '0812-0000-0004',
       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dina.kasir', 'KASIR', 1
WHERE NOT EXISTS (SELECT 1 FROM `admin` WHERE `username` = 'dina.kasir');
