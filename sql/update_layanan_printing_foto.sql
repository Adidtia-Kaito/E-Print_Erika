-- Migrasi katalog layanan:
-- 1. Menggabungkan layanan kategori 1 menjadi 1 layanan "Printing" + 3 opsi Jilid opsional
-- 2. Menambahkan kategori & layanan "Printing Foto" (Premium Glossy, Ukuran Foto, Bingkai & Finishing)

-- 1. Update kategori 1 menjadi Printing
UPDATE kategori_layanan
SET nama_kategori = 'Printing',
    deskripsi = 'Cetak dokumen hitam putih/warna, upload file langsung, dan pilihan jilid.'
WHERE id_kategori_layanan = 1;

-- 2. Tambah kategori Printing Foto jika belum ada
INSERT INTO kategori_layanan (nama_kategori, slug, status_aktif, deskripsi, ikon)
SELECT 'Printing Foto', 'printing-foto', 1, 'Cetak pas foto & foto kenangan dengan kertas Premium Glossy berbagai ukuran dan opsi bingkai.', 'bi-camera'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori_layanan WHERE slug = 'printing-foto'
);

SET @id_kat_foto := (SELECT id_kategori_layanan FROM kategori_layanan WHERE slug = 'printing-foto' LIMIT 1);

-- 3. Update layanan PRT-DOK menjadi Printing, nonaktifkan PRT-JLD dan PRT-UPL
UPDATE layanan
SET nama_layanan = 'Printing',
    deskripsi = 'Cetak dokumen A4/F4/A3 hitam putih atau warna dengan pilihan jilid & finishing.',
    harga_dasar = 500.00,
    satuan_hitung = 'lembar',
    butuh_file = 1,
    butuh_dimensi = 0,
    status_aktif = 1
WHERE id_layanan = 1 OR kode_layanan = 'PRT-DOK';

UPDATE layanan
SET status_aktif = 0
WHERE kode_layanan IN ('PRT-JLD', 'PRT-UPL');

-- 4. Tambah layanan Printing Foto (FTO-001) jika belum ada
INSERT INTO layanan (
    id_kategori_layanan,
    kode_layanan,
    nama_layanan,
    harga_dasar,
    satuan_hitung,
    deskripsi,
    butuh_file,
    butuh_dimensi,
    estimasi_durasi_menit,
    status_aktif
)
SELECT
    @id_kat_foto,
    'FTO-001',
    'Printing Foto',
    3000.00,
    'lembar',
    'Cetak foto tajam dengan kertas Premium Glossy, berbagai ukuran foto, dan pilihan bingkai.',
    1,
    0,
    30,
    1
WHERE NOT EXISTS (
    SELECT 1 FROM layanan WHERE kode_layanan = 'FTO-001'
);

SET @id_layanan_printing := (SELECT id_layanan FROM layanan WHERE kode_layanan = 'PRT-DOK' LIMIT 1);
SET @id_layanan_foto := (SELECT id_layanan FROM layanan WHERE kode_layanan = 'FTO-001' LIMIT 1);

-- 5. Pastikan layanan Printing punya 3 opsi Jilid opsional
INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Jilid Lakban', 'Jilid', 'TETAP', 0, 3000.00, 1, @id_layanan_printing
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_printing AND nama_opsi = 'Jilid Lakban'
);

-- Pindahkan Jilid Spiral Kawat (id_opsi = 6) dari PRT-JLD ke Printing jika belum ada di Printing
UPDATE opsi_layanan
SET id_layanan = @id_layanan_printing,
    wajib_dipilih = 0,
    tipe_harga = 'TETAP',
    status_aktif = 1
WHERE id_opsi = 6
  AND NOT EXISTS (
      SELECT 1 FROM (SELECT id_opsi FROM opsi_layanan WHERE id_layanan = @id_layanan_printing AND nama_opsi = 'Jilid Spiral Kawat') AS tmp
  );

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Jilid Spiral Kawat', 'Jilid', 'TETAP', 0, 10000.00, 1, @id_layanan_printing
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_printing AND nama_opsi = 'Jilid Spiral Kawat'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Jilid Softcover / Mika', 'Jilid', 'TETAP', 0, 15000.00, 1, @id_layanan_printing
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_printing AND nama_opsi = 'Jilid Softcover / Mika'
);

-- 6. Opsi untuk Printing Foto: Bahan Kertas, Ukuran Foto, dan Tambahan & Bingkai
INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Premium Glossy', 'Bahan Kertas', 'PER_UNIT', 1, 0.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = 'Premium Glossy'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Silky / Doff Premium', 'Bahan Kertas', 'PER_UNIT', 1, 1000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = 'Silky / Doff Premium'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Pas Foto (2x3 / 3x4 / 4x6)', 'Ukuran Foto', 'PER_UNIT', 1, 0.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = 'Pas Foto (2x3 / 3x4 / 4x6)'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT '3R (8,9 x 12,7 cm)', 'Ukuran Foto', 'PER_UNIT', 1, 1000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = '3R (8,9 x 12,7 cm)'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT '4R (10,2 x 15,2 cm)', 'Ukuran Foto', 'PER_UNIT', 1, 2000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = '4R (10,2 x 15,2 cm)'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT '5R (12,7 x 17,8 cm)', 'Ukuran Foto', 'PER_UNIT', 1, 5000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = '5R (12,7 x 17,8 cm)'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT '8R / A4 (20 x 25 cm)', 'Ukuran Foto', 'PER_UNIT', 1, 12000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = '8R / A4 (20 x 25 cm)'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT '10R (25 x 30 cm)', 'Ukuran Foto', 'PER_UNIT', 1, 18000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = '10R (25 x 30 cm)'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Bingkai Minimalis', 'Tambahan & Bingkai', 'TETAP', 0, 25000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = 'Bingkai Minimalis'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Bingkai Kayu / Estetik', 'Tambahan & Bingkai', 'TETAP', 0, 40000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = 'Bingkai Kayu / Estetik'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Laminating Glossy / Doff', 'Tambahan & Bingkai', 'PER_UNIT', 0, 3000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = 'Laminating Glossy / Doff'
);

INSERT INTO opsi_layanan (nama_opsi, grup_opsi, tipe_harga, wajib_dipilih, harga_tambahan, status_aktif, id_layanan)
SELECT 'Edit Ganti Background / Retouch', 'Tambahan & Bingkai', 'TETAP', 0, 5000.00, 1, @id_layanan_foto
WHERE NOT EXISTS (
    SELECT 1 FROM opsi_layanan WHERE id_layanan = @id_layanan_foto AND nama_opsi = 'Edit Ganti Background / Retouch'
);
