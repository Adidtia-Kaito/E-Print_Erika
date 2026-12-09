<?php

namespace App\Libraries;

/**
 * PricingService — Sumber tunggal perhitungan harga berbasis LOGIKA PROGRAM (bukan dari database).
 *
 * Semua tarif layanan, ukuran standar Indonesia (Pas Foto, 2R–20R, A5/A4/F4/A3, Spanduk, Banner, Undangan),
 * harga bingkai yang otomatis menyesuaikan ukuran foto, dan harga produk ATK dikelola terpusat di sini.
 */
class PricingService
{
    /**
     * Daftar ukuran standar Indonesia untuk Cetak Foto (FTO-001) & Cetak Foto + Bingkai (FTO-BKG).
     * Harga foto dan harga bingkai otomatis berubah sesuai ukuran yang dipilih.
     */
    public const UKURAN_FOTO = [
        'PAS_2X3'  => ['label' => 'Pas Foto 2x3 cm (isi 4 lbr)', 'cm' => '2 × 3 cm',        'harga_foto' => 5000,   'harga_bingkai' => 0,      'bisa_bingkai' => false],
        'PAS_3X4'  => ['label' => 'Pas Foto 3x4 cm (isi 4 lbr)', 'cm' => '3 × 4 cm',        'harga_foto' => 6000,   'harga_bingkai' => 0,      'bisa_bingkai' => false],
        'PAS_4X6'  => ['label' => 'Pas Foto 4x6 cm (isi 4 lbr)', 'cm' => '4 × 6 cm',        'harga_foto' => 8000,   'harga_bingkai' => 0,      'bisa_bingkai' => false],
        '2R'       => ['label' => '2R (6 x 9 cm)',               'cm' => '6 × 9 cm',        'harga_foto' => 2000,   'harga_bingkai' => 15000,  'bisa_bingkai' => true],
        '3R'       => ['label' => '3R (8,9 x 12,7 cm)',          'cm' => '8,9 × 12,7 cm',   'harga_foto' => 3000,   'harga_bingkai' => 18000,  'bisa_bingkai' => true],
        '4R'       => ['label' => '4R (10,2 x 15,2 cm)',         'cm' => '10,2 × 15,2 cm',  'harga_foto' => 4000,   'harga_bingkai' => 22000,  'bisa_bingkai' => true],
        '5R'       => ['label' => '5R (12,7 x 17,8 cm)',         'cm' => '12,7 × 17,8 cm',  'harga_foto' => 7000,   'harga_bingkai' => 28000,  'bisa_bingkai' => true],
        '6R'       => ['label' => '6R (15,2 x 20,3 cm)',         'cm' => '15,2 × 20,3 cm',  'harga_foto' => 10000,  'harga_bingkai' => 35000,  'bisa_bingkai' => true],
        '8R'       => ['label' => '8R (20,3 x 25,4 cm)',         'cm' => '20,3 × 25,4 cm',  'harga_foto' => 18000,  'harga_bingkai' => 45000,  'bisa_bingkai' => true],
        '8R_PLUS'  => ['label' => '8R+ / A4 (21 x 29,7 cm)',     'cm' => '21 × 29,7 cm',    'harga_foto' => 22000,  'harga_bingkai' => 50000,  'bisa_bingkai' => true],
        '10R'      => ['label' => '10R (25,4 x 30,5 cm)',        'cm' => '25,4 × 30,5 cm',  'harga_foto' => 25000,  'harga_bingkai' => 60000,  'bisa_bingkai' => true],
        '10R_PLUS' => ['label' => '10R+ (25,4 x 38,1 cm)',       'cm' => '25,4 × 38,1 cm',  'harga_foto' => 32000,  'harga_bingkai' => 72000,  'bisa_bingkai' => true],
        '12R'      => ['label' => '12R (30,5 x 40,6 cm)',        'cm' => '30,5 × 40,6 cm',  'harga_foto' => 45000,  'harga_bingkai' => 90000,  'bisa_bingkai' => true],
        '12R_PLUS' => ['label' => '12R+ / A3 (30,5 x 45,7 cm)',  'cm' => '30,5 × 45,7 cm',  'harga_foto' => 55000,  'harga_bingkai' => 105000, 'bisa_bingkai' => true],
        '16R'      => ['label' => '16R (40,6 x 50,8 cm)',        'cm' => '40,6 × 50,8 cm',  'harga_foto' => 85000,  'harga_bingkai' => 145000, 'bisa_bingkai' => true],
        '20R'      => ['label' => '20R (50,8 x 60,9 cm)',        'cm' => '50,8 × 60,9 cm',  'harga_foto' => 120000, 'harga_bingkai' => 190000, 'bisa_bingkai' => true],
    ];

    /** Ukuran kertas dokumen standar Indonesia (PRT-DOK) */
    public const UKURAN_DOKUMEN = [
        'A5' => ['label' => 'A5 (14,8 x 21 cm)',          'harga_bw' => 400,  'harga_warna' => 1200],
        'A4' => ['label' => 'A4 (21 x 29,7 cm)',          'harga_bw' => 500,  'harga_warna' => 1500],
        'F4' => ['label' => 'F4 / Folio (21,5 x 33 cm)',  'harga_bw' => 600,  'harga_warna' => 1800],
        'A3' => ['label' => 'A3 (29,7 x 42 cm)',          'harga_bw' => 1500, 'harga_warna' => 4500],
    ];

    /** Minimal pemesanan cetak undangan (pcs) */
    public const MIN_ORDER_UNDANGAN = 30;

    /** Ukuran undangan standar Indonesia (UND-001) — min. 30 pcs, mulai Rp 2.500/pcs */
    public const UKURAN_UNDANGAN = [
        'A6' => ['label' => 'A6 / Lipat 2 Kecil (10,5 x 14,8 cm)',    'harga' => 2500],
        'A5' => ['label' => 'A5 / Lipat 2 Standar (14,8 x 21 cm)',    'harga' => 3500],
        'B5' => ['label' => 'B5 / Lipat 3 Eksklusif (17,6 x 25 cm)',  'harga' => 4500],
        'A4' => ['label' => 'A4 / Hardcover Amplop (21 x 29,7 cm)',   'harga' => 7500],
    ];

    /** Ukuran banner standar Indonesia (BNR-001) */
    public const UKURAN_BANNER = [
        '60x160' => ['label' => 'X-Banner Standar (60 x 160 cm)',  'panjang' => 160, 'lebar' => 60, 'harga' => 55000],
        '80x180' => ['label' => 'Roll-Banner Kecil (80 x 180 cm)', 'panjang' => 180, 'lebar' => 80, 'harga' => 75000],
        '85x200' => ['label' => 'Roll-Banner Besar (85 x 200 cm)', 'panjang' => 200, 'lebar' => 85, 'harga' => 90000],
    ];

    /** Harga dasar per layanan (berdasarkan kode_layanan) dalam logika program */
    public const HARGA_DASAR_LAYANAN = [
        'PRT-DOK' => 500.0,
        'PRT-JLD' => 5000.0,
        'PRT-UPL' => 500.0,
        'SPD-001' => 25000.0, // per m2
        'UND-001' => 2500.0,  // per pcs (min. 30 pcs, mulai A6 Rp 2.500/pcs)
        'BNR-001' => 55000.0, // per m2 / paket standar 60x160
        'FTO-001' => 3000.0,  // mulai dari 3R (berubah otomatis sesuai ukuran)
        'FTO-BKG' => 26000.0, // mulai dari 4R + Bingkai Minimalis (berubah otomatis sesuai ukuran)
    ];

    /** Harga produk ATK / Bingkai satuan berdasarkan SKU dalam logika program */
    public const HARGA_PRODUK_SKU = [
        'ATK-001' => 48000.0,
        'ATK-002' => 4000.0,
        'ATK-003' => 65000.0,
        'ATK-004' => 15000.0,
        'BKG-4R'  => 22000.0,
        'BKG-5R'  => 28000.0,
        'BKG-6R'  => 35000.0,
        'BKG-8R'  => 45000.0,
        'BKG-10R' => 60000.0,
        'BKG-12R' => 90000.0,
    ];

    /**
     * Ambil harga dasar layanan dari logika program.
     */
    public static function getHargaDasarLayanan(string $kodeLayanan, float $fallback = 0.0): float
    {
        $kode = strtoupper(trim($kodeLayanan));

        return self::HARGA_DASAR_LAYANAN[$kode] ?? $fallback;
    }

    /**
     * Ambil harga produk ATK/Bingkai dari logika program berdasarkan SKU.
     */
    public static function getHargaProduk(string $sku, float $fallback = 0.0): float
    {
        $key = strtoupper(trim($sku));

        return self::HARGA_PRODUK_SKU[$key] ?? $fallback;
    }

    /**
     * Daftar ukuran & harga terstruktur untuk dikirim ke frontend/kasir.
     */
    public static function getCatalogPricingRules(): array
    {
        return [
            'foto'     => self::UKURAN_FOTO,
            'dokumen'  => self::UKURAN_DOKUMEN,
            'undangan' => self::UKURAN_UNDANGAN,
            'banner'   => self::UKURAN_BANNER,
        ];
    }

    /**
     * Deteksi kode ukuran foto dari nama opsi atau input ukuran_kode.
     */
    public static function detectFotoSizeCode(?string $ukuranInput, array $opsiRows = []): string
    {
        if ($ukuranInput) {
            $u = strtoupper(trim($ukuranInput));
            if (isset(self::UKURAN_FOTO[$u])) {
                return $u;
            }
            $detected = self::matchFotoSizeFromText($u);
            if ($detected !== null) {
                return $detected;
            }
        }

        foreach ($opsiRows as $op) {
            if (stripos((string) ($op['grup_opsi'] ?? ''), 'Ukuran') !== false) {
                $detected = self::matchFotoSizeFromText((string) ($op['nama_opsi'] ?? ''));
                if ($detected !== null) {
                    return $detected;
                }
            }
        }

        return '4R';
    }

    private static function matchFotoSizeFromText(string $text): ?string
    {
        $t = strtoupper($text);
        if (str_contains($t, '2X3') || str_contains($t, '2 X 3')) {
            return 'PAS_2X3';
        }
        if (str_contains($t, '3X4') || str_contains($t, '3 X 4')) {
            return 'PAS_3X4';
        }
        if (str_contains($t, '4X6') || str_contains($t, '4 X 6')) {
            return 'PAS_4X6';
        }
        if (str_contains($t, '20R')) {
            return '20R';
        }
        if (str_contains($t, '16R')) {
            return '16R';
        }
        if (str_contains($t, '12R+') || str_contains($t, '12R_PLUS') || str_contains($t, 'A3')) {
            return '12R_PLUS';
        }
        if (str_contains($t, '12R')) {
            return '12R';
        }
        if (str_contains($t, '10R+') || str_contains($t, '10R_PLUS')) {
            return '10R_PLUS';
        }
        if (str_contains($t, '10R')) {
            return '10R';
        }
        if (str_contains($t, '8R+') || str_contains($t, '8R_PLUS') || str_contains($t, 'A4')) {
            return '8R_PLUS';
        }
        if (str_contains($t, '8R')) {
            return '8R';
        }
        if (str_contains($t, '6R')) {
            return '6R';
        }
        if (str_contains($t, '5R')) {
            return '5R';
        }
        if (str_contains($t, '4R')) {
            return '4R';
        }
        if (str_contains($t, '3R')) {
            return '3R';
        }
        if (str_contains($t, '2R')) {
            return '2R';
        }

        return null;
    }

    /**
     * Hitung harga opsi tambahan dalam logika program (tidak bergantung pada kolom harga_tambahan di DB).
     */
    public static function resolveHargaOpsi(
        string $kodeLayanan,
        string $grupOpsi,
        string $namaOpsi,
        ?string $ukuranFotoCode = null,
        float $fallback = 0.0
    ): float {
        $kode = strtoupper(trim($kodeLayanan));
        $nama = strtolower(trim($namaOpsi));
        $grup = strtolower(trim($grupOpsi));

        // 1. Opsi Ukuran Foto: harga sudah dihitung sebagai harga satuan utama foto
        if (str_starts_with($kode, 'FTO') && str_contains($grup, 'ukuran')) {
            $sz = self::matchFotoSizeFromText($namaOpsi) ?? '4R';
            $info = self::UKURAN_FOTO[$sz] ?? self::UKURAN_FOTO['4R'];
            if ($kode === 'FTO-BKG') {
                return (float) ($info['harga_foto'] + $info['harga_bingkai']);
            }

            return (float) $info['harga_foto'];
        }

        // 2. Opsi Bingkai pada Cetak Foto (harga bingkai dinamis sesuai ukuran foto!)
        if (str_starts_with($kode, 'FTO') && (str_contains($nama, 'bingkai') || str_contains($grup, 'bingkai'))) {
            $sz = $ukuranFotoCode && isset(self::UKURAN_FOTO[$ukuranFotoCode]) ? $ukuranFotoCode : '4R';
            $baseFrame = (float) (self::UKURAN_FOTO[$sz]['harga_bingkai'] ?? 22000);

            if (str_contains($nama, 'tanpa bingkai')) {
                return 0.0;
            }
            if ($kode === 'FTO-BKG') {
                // Untuk paket Foto + Bingkai, Minimalis sudah termasuk di harga ukuran; upgrade bingkai menambah selisih
                if (str_contains($nama, 'minimalis')) {
                    return 0.0;
                }
                if (str_contains($nama, 'kayu') || str_contains($nama, 'estetik')) {
                    return round($baseFrame * 0.45, -2);
                }
                if (str_contains($nama, 'ukir') || str_contains($nama, 'gold') || str_contains($nama, 'klasik')) {
                    return round($baseFrame * 0.70, -2);
                }
            } else {
                // Untuk Cetak Foto biasa, memilih bingkai menambah harga bingkai penuh sesuai ukuran
                if ($baseFrame <= 0) {
                    $baseFrame = 22000.0; // fallback jika user memilih bingkai pada pas foto
                }
                if (str_contains($nama, 'kayu') || str_contains($nama, 'estetik')) {
                    return round($baseFrame * 1.45, -2);
                }
                if (str_contains($nama, 'ukir') || str_contains($nama, 'gold') || str_contains($nama, 'klasik')) {
                    return round($baseFrame * 1.70, -2);
                }
                if (str_contains($nama, 'minimalis')) {
                    return $baseFrame;
                }
            }
        }

        // 3. Opsi Kertas & Finishing Foto
        if (str_starts_with($kode, 'FTO')) {
            if (str_contains($nama, 'glossy') && ! str_contains($nama, 'laminating')) {
                return 0.0;
            }
            if (str_contains($nama, 'silky') || str_contains($nama, 'doff') && ! str_contains($nama, 'laminating')) {
                return 1000.0;
            }
            if (str_contains($nama, 'kanvas') || str_contains($nama, 'lustre')) {
                return 3000.0;
            }
            if (str_contains($nama, 'laminating')) {
                $sz = $ukuranFotoCode ?? '4R';
                if (in_array($sz, ['12R', '12R_PLUS', '16R', '20R'], true)) {
                    return 10000.0;
                }
                if (in_array($sz, ['6R', '8R', '8R_PLUS', '10R', '10R_PLUS'], true)) {
                    return 5000.0;
                }

                return 2500.0;
            }
            if (str_contains($nama, 'background') || str_contains($nama, 'retouch') || str_contains($nama, 'edit')) {
                return 5000.0;
            }
        }

        // 4. Opsi Printing Dokumen (Jilid)
        if (str_starts_with($kode, 'PRT')) {
            if (str_contains($nama, 'lakban')) {
                return 3000.0;
            }
            if (str_contains($nama, 'spiral')) {
                return 10000.0;
            }
            if (str_contains($nama, 'softcover') || str_contains($nama, 'mika')) {
                return 15000.0;
            }
            if (str_contains($nama, 'hardcover')) {
                return 30000.0;
            }
        }

        // 5. Opsi Banner & Spanduk
        if (str_starts_with($kode, 'BNR') || str_starts_with($kode, 'SPD')) {
            if (str_contains($nama, 'x-banner')) {
                return 45000.0;
            }
            if (str_contains($nama, 'roll-banner')) {
                return 120000.0;
            }
            if (str_contains($nama, 'tanpa rangka')) {
                return 0.0;
            }
            if (str_contains($nama, 'flexi 280')) {
                return 0.0;
            }
            if (str_contains($nama, 'flexi 340')) {
                return 5000.0;
            }
            if (str_contains($nama, 'flexi korea') || str_contains($nama, '440')) {
                return 15000.0;
            }
            if (str_contains($nama, 'albatros')) {
                return 20000.0;
            }
            if (str_contains($nama, 'mata ayam')) {
                return 0.0;
            }
            if (str_contains($nama, 'selongsong') || str_contains($nama, 'lipat')) {
                return 5000.0;
            }
        }

        // 6. Opsi Undangan
        if (str_starts_with($kode, 'UND')) {
            if (str_contains($nama, 'plastik opp')) {
                return 200.0;
            }
            if (str_contains($nama, 'label nama')) {
                return 300.0;
            }
            if (str_contains($nama, 'foil') || str_contains($nama, 'emboss')) {
                return 1000.0;
            }
        }

        return $fallback;
    }

    /**
     * Mesin hitung estimasi utama (dipakai oleh API Pelanggan, Checkout, dan Kasir Walk-in).
     *
     * @param array<string, mixed>       $layanan  Baris master layanan
     * @param list<array<string, mixed>> $opsiRows Baris opsi_layanan yang dipilih
     * @param array<string, mixed>       $params   [jumlah_halaman, jumlah_salinan, panjang_cm, lebar_cm, spesifikasi]
     *
     * @return array<string, mixed>
     */
    public static function hitungEstimasi(array $layanan, array $opsiRows, array $params): array
    {
        $kode          = strtoupper(trim((string) ($layanan['kode_layanan'] ?? '')));
        $butuhDimensi  = (int) ($layanan['butuh_dimensi'] ?? 0) === 1;
        $jumlahHalaman = max(1, (int) ($params['jumlah_halaman'] ?? 1));
        $jumlahSalinan = max(1, (int) ($params['jumlah_salinan'] ?? 1));
        $panjangCm     = isset($params['panjang_cm']) && $params['panjang_cm'] !== '' ? (float) $params['panjang_cm'] : null;
        $lebarCm       = isset($params['lebar_cm']) && $params['lebar_cm'] !== '' ? (float) $params['lebar_cm'] : null;

        $spekRaw = $params['spesifikasi'] ?? $params['spesifikasi_tambahan'] ?? [];
        if (is_string($spekRaw)) {
            $spek = json_decode($spekRaw, true);
            $spek = is_array($spek) ? $spek : [];
        } elseif (is_array($spekRaw)) {
            $spek = $spekRaw;
        } else {
            $spek = [];
        }

        $luasM2          = null;
        $hargaSatuan     = self::getHargaDasarLayanan($kode, (float) ($layanan['harga_dasar'] ?? 0));
        $kuantitasHitung = (float) ($jumlahHalaman * $jumlahSalinan);
        $labelUkuran     = null;
        $ukuranFotoCode  = null;
        $biayaDasar      = 0.0;

        // =====================================================================
        // A. CETAK FOTO (FTO-001) & CETAK FOTO + BINGKAI (FTO-BKG)
        // =====================================================================
        if (str_starts_with($kode, 'FTO')) {
            $ukuranFotoCode = self::detectFotoSizeCode($spek['ukuran_foto'] ?? ($params['ukuran'] ?? null), $opsiRows);
            $sizeInfo       = self::UKURAN_FOTO[$ukuranFotoCode] ?? self::UKURAN_FOTO['4R'];
            $labelUkuran    = $sizeInfo['label'];

            if ($kode === 'FTO-BKG') {
                // Jika ukuran pas foto tidak punya bingkai, fallback ke 4R
                if (! $sizeInfo['bisa_bingkai']) {
                    $ukuranFotoCode = '4R';
                    $sizeInfo       = self::UKURAN_FOTO['4R'];
                    $labelUkuran    = $sizeInfo['label'];
                }
                $hargaSatuan = (float) ($sizeInfo['harga_foto'] + $sizeInfo['harga_bingkai']);
            } else {
                $hargaSatuan = (float) $sizeInfo['harga_foto'];
            }

            $kuantitasHitung = (float) ($jumlahHalaman * $jumlahSalinan);
            $biayaDasar      = round($hargaSatuan * $kuantitasHitung, 0);
        }
        // =====================================================================
        // B. PRINTING DOKUMEN (PRT-DOK / PRT-JLD / PRT-UPL)
        // =====================================================================
        elseif (str_starts_with($kode, 'PRT')) {
            $ukText = strtoupper((string) ($spek['ukuran_kertas'] ?? ($params['ukuran'] ?? 'A4')));
            $ukKey  = 'A4';
            if (str_contains($ukText, 'A3')) {
                $ukKey = 'A3';
            } elseif (str_contains($ukText, 'F4') || str_contains($ukText, 'FOLIO')) {
                $ukKey = 'F4';
            } elseif (str_contains($ukText, 'A5')) {
                $ukKey = 'A5';
            }
            $docInfo     = self::UKURAN_DOKUMEN[$ukKey];
            $labelUkuran = $docInfo['label'];

            $warna      = strtolower((string) ($spek['warna_cetak'] ?? 'hitam putih'));
            $isColor    = str_contains($warna, 'color') || str_contains($warna, 'warna');
            $tarifHlm   = $isColor ? (float) $docInfo['harga_warna'] : (float) $docInfo['harga_bw'];

            $sisi       = strtolower((string) ($spek['sisi_cetak'] ?? '1 sisi'));
            $multSisi   = (str_contains($sisi, 'bolak') || str_contains($sisi, '2 sisi')) ? 1.8 : 1.0;

            $hargaSatuan = round($tarifHlm * $multSisi, 0);

            if (($layanan['satuan_hitung'] ?? '') === 'jilid') {
                $kuantitasHitung = (float) $jumlahSalinan;
                $biayaDasar      = round($jumlahSalinan * (self::getHargaDasarLayanan('PRT-JLD', 5000.0) + ($jumlahHalaman * $hargaSatuan)), 0);
            } else {
                $kuantitasHitung = (float) ($jumlahHalaman * $jumlahSalinan);
                $biayaDasar      = round($hargaSatuan * $kuantitasHitung, 0);
            }
        }
        // =====================================================================
        // C. CETAK UNDANGAN (UND-001)
        // =====================================================================
        elseif (str_starts_with($kode, 'UND')) {
            $ukText = strtoupper((string) ($spek['ukuran_undangan'] ?? ($params['ukuran'] ?? 'A5')));
            $ukKey  = 'A5';
            if (str_contains($ukText, 'A6')) {
                $ukKey = 'A6';
            } elseif (str_contains($ukText, 'B5')) {
                $ukKey = 'B5';
            } elseif (str_contains($ukText, 'A4')) {
                $ukKey = 'A4';
            }
            $undInfo     = self::UKURAN_UNDANGAN[$ukKey];
            $labelUkuran = $undInfo['label'];
            $hargaSatuan = (float) $undInfo['harga'];

            $kuantitasHitung = (float) max(self::MIN_ORDER_UNDANGAN, $jumlahHalaman * $jumlahSalinan);
            // Diskon grosir otomatis di logika program
            if ($kuantitasHitung >= 500) {
                $hargaSatuan = round($hargaSatuan * 0.85, 0);
            } elseif ($kuantitasHitung >= 300) {
                $hargaSatuan = round($hargaSatuan * 0.90, 0);
            }
            $biayaDasar = round($hargaSatuan * $kuantitasHitung, 0);
        }
        // =====================================================================
        // D. CETAK SPANDUK (SPD-001) & BANNER (BNR-001) — Berbasis Dimensi (cm -> m2)
        // =====================================================================
        elseif ($butuhDimensi) {
            $p      = max(10.0, (float) ($panjangCm ?? 100));
            $l      = max(10.0, (float) ($lebarCm ?? 100));
            $luasM2 = round(($p / 100.0) * ($l / 100.0), 4);
            $luasTagih = max(0.5, $luasM2); // minimal hitung 0.5 m2
            $labelUkuran = (int) $p . ' × ' . (int) $l . ' cm (' . number_format($luasM2, 2, ',', '.') . ' m²)';

            if (str_starts_with($kode, 'BNR')) {
                // Cek ukuran standar banner Indonesia
                $presetKey = ((int) min($p, $l)) . 'x' . ((int) max($p, $l));
                if (isset(self::UKURAN_BANNER[$presetKey])) {
                    $hargaSatuan     = (float) self::UKURAN_BANNER[$presetKey]['harga'];
                    $kuantitasHitung = (float) $jumlahSalinan;
                    $biayaDasar      = round($hargaSatuan * $jumlahSalinan, 0);
                } else {
                    $kuantitasHitung = round($luasTagih * $jumlahSalinan, 4);
                    $biayaDasar      = round($hargaSatuan * $kuantitasHitung, 0);
                }
            } else {
                $kuantitasHitung = round($luasTagih * $jumlahSalinan, 4);
                $biayaDasar      = round($hargaSatuan * $kuantitasHitung, 0);
            }
        }
        // =====================================================================
        // E. LAYANAN LAINNYA
        // =====================================================================
        else {
            $kuantitasHitung = (float) ($jumlahHalaman * $jumlahSalinan);
            $biayaDasar      = round($hargaSatuan * $kuantitasHitung, 0);
        }

        // =====================================================================
        // Hitung Opsi Tambahan (menggunakan PricingService::resolveHargaOpsi)
        // =====================================================================
        $detailOpsi     = [];
        $biayaOpsiTotal = 0.0;
        $pakaiBingkai   = ($kode === 'FTO-BKG');

        foreach ($opsiRows as $opsi) {
            $grup = (string) ($opsi['grup_opsi'] ?? '');
            $nama = (string) ($opsi['nama_opsi'] ?? '');
            $tipe = strtoupper((string) ($opsi['tipe_harga'] ?? 'TETAP'));

            // Pada layanan foto, opsi grup "Ukuran Foto" sudah masuk ke biayaDasar di atas
            if (str_starts_with($kode, 'FTO') && stripos($grup, 'ukuran') !== false) {
                $detailOpsi[] = [
                    'id_opsi'    => (int) $opsi['id_opsi'],
                    'nama_opsi'  => $nama,
                    'grup_opsi'  => $grup,
                    'tipe_harga' => $tipe,
                    'biaya'      => 0.0,
                ];
                continue;
            }

            if (stripos($nama, 'bingkai') !== false && stripos($nama, 'tanpa') === false) {
                $pakaiBingkai = true;
            }

            $tarifOpsi = self::resolveHargaOpsi(
                $kode,
                $grup,
                $nama,
                $ukuranFotoCode,
                (float) ($opsi['harga_tambahan'] ?? 0)
            );

            $subtotalOpsi = $tipe === 'PER_UNIT'
                ? round($tarifOpsi * $kuantitasHitung, 0)
                : round($tarifOpsi * $jumlahSalinan, 0);

            $biayaOpsiTotal += $subtotalOpsi;
            $detailOpsi[] = [
                'id_opsi'    => (int) $opsi['id_opsi'],
                'nama_opsi'  => $nama,
                'grup_opsi'  => $grup,
                'tipe_harga' => $tipe,
                'biaya'      => $subtotalOpsi,
            ];
        }

        $subTotal = round($biayaDasar + $biayaOpsiTotal, 0);

        return [
            'layanan'          => $layanan['nama_layanan'] ?? '',
            'kode_layanan'     => $kode,
            'ukuran_kode'      => $ukuranFotoCode,
            'label_ukuran'     => $labelUkuran,
            'harga_satuan'     => $hargaSatuan,
            'kuantitas_hitung' => $kuantitasHitung,
            'luas_m2'          => $luasM2,
            'biaya_dasar'      => $biayaDasar,
            'detail_opsi'      => $detailOpsi,
            'biaya_opsi_total' => round($biayaOpsiTotal, 0),
            'sub_total'        => $subTotal,
            'pakai_bingkai'    => $pakaiBingkai,
        ];
    }
}
