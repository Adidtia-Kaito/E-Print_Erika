# Catatan Revisi E-Print Erika

## Cara pasang
1. Import `database/db_eprint_erika_revisi.sql` (database baru lengkap + data contoh).
   Jika DB lama sudah berisi data, jalankan `database/db_upgrade_revisi.sql` saja.
2. Jalankan: `php spark serve` (PHP 8.2+), buka http://localhost:8080
3. Akun contoh (kata sandi semua: `password`):
   erika (OWNER), rina.admin (ADMIN), dina.kasir (KASIR)

## 1. Antrean 2 jalur
- Kolom `prioritas` (NORMAL/TINGGI) dihapus -> `jenis_antrean` (REGULER/BESAR), `durasi_menit`, `estimasi_siap`.
- Batas pekerjaan besar diatur di menu Antrean (tabel `pengaturan`, default 480 menit).
- Antrean Reguler (siap hari ini): durasi terpendek didahulukan (2 < 10), durasi sama -> FIFO.
- Antrean Besar (siap beberapa hari lagi): estimasi siap terdekat -> durasi -> FIFO.
- Antrean dibuat otomatis saat pesanan walk-in disimpan / pesanan online diproses.

## 2. Laporan Owner berfilter
Harian, mingguan, bulanan, tahunan, rentang tanggal. Ringkasan, tren, rekap layanan, rincian
transaksi, perbandingan dengan periode sebelumnya, ekspor Excel/PDF mengikuti filter.

## 3. Label bahan baku
`mutasi_stok.tujuan` = PRODUKSI / TERJUAL (+ harga jual & pembeli). Menu Inventori ->
"Catat Pemakaian / Penjualan". Bahan terjual masuk pendapatan laporan.

## 4. Kasir walk-in
Role KASIR: hanya menu Kasir Walk-in, Pesanan, Antrean. Input pembeli, layanan, produk ATK,
pembayaran (tunai/QRIS/transfer/bayar nanti), cetak struk + nomor antrean.
