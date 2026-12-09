<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Antarmuka Pelanggan (Halaman 01 - 11)
$routes->get('layanan', 'Home::layanan');
$routes->get('pesan/dokumen', 'Home::pesanDokumen');
$routes->get('pesan/spanduk', 'Home::pesanSpanduk');
$routes->get('pesan/undangan', 'Home::pesanUndangan');
$routes->get('pesan/banner', 'Home::pesanBanner');
$routes->get('pesan/foto', 'Home::pesanFoto');
$routes->get('pesan/(:num)', 'Home::pesan/$1');
$routes->get('keranjang', 'Home::keranjang');
$routes->get('pesanan-saya', 'Home::pesananSaya');
$routes->get('profil', 'Home::profil');

// A0 - Autentikasi Admin, Owner, & Kasir
$routes->get('admin/login', 'Admin\AuthController::login');
$routes->post('admin/login', 'Admin\AuthController::attemptLogin');
$routes->get('admin/logout', 'Admin\AuthController::logout');

// Hak akses per role
$semua   = ['filter' => 'adminauth:OWNER,ADMIN,KASIR']; // Owner, Admin, Kasir
$staf    = ['filter' => 'adminauth:OWNER,ADMIN'];       // Owner & Admin (tanpa Kasir)
$owner   = ['filter' => 'adminauth:OWNER'];             // khusus Owner
$kasirOn = ['filter' => 'adminauth:KASIR,ADMIN,OWNER'];

$routes->group('admin', function ($routes) use ($semua, $staf, $owner, $kasirOn) {
    // A1 - Dashboard
    $routes->get('dashboard', 'Admin\DashboardController::index', $staf);

    // Kasir - input pelanggan walk-in
    $routes->get('kasir', 'Admin\KasirController::index', $kasirOn);
    $routes->post('kasir/store', 'Admin\KasirController::store', $kasirOn);
    $routes->get('kasir/struk/(:num)', 'Admin\KasirController::struk/$1', $kasirOn);

    // A2 - Pesanan & A4 - Antrean (2 jalur)
    $routes->get('pesanan', 'Admin\OperasionalController::pesanan', $semua);
    $routes->post('pesanan/update-status', 'Admin\OperasionalController::updateStatusPesanan', $semua);
    $routes->get('antrean', 'Admin\OperasionalController::antrean', $semua);
    $routes->post('antrean/update-status', 'Admin\OperasionalController::updateStatusAntrean', $semua);
    $routes->post('antrean/pengaturan', 'Admin\OperasionalController::simpanPengaturanAntrean', $staf);

    // A5 - Layanan & Opsi, Template Desain, A7 - Promo, A6 - Inventori, A8 - Pembelian
    $routes->get('layanan', 'Admin\KatalogInventoriController::layanan', $staf);
    $routes->post('layanan/store', 'Admin\KatalogInventoriController::storeLayanan', $staf);
    $routes->post('layanan/store-opsi', 'Admin\KatalogInventoriController::storeOpsi', $staf);

    // Template Desain (upload gambar dari admin -> tampil di pelanggan)
    $routes->get('template', 'Admin\KatalogInventoriController::template', $staf);
    $routes->post('template/store', 'Admin\KatalogInventoriController::storeTemplate', $staf);
    $routes->post('template/toggle/(:num)', 'Admin\KatalogInventoriController::toggleTemplate/$1', $staf);
    $routes->post('template/delete/(:num)', 'Admin\KatalogInventoriController::deleteTemplate/$1', $staf);

    $routes->get('promo', 'Admin\KatalogInventoriController::promo', $staf);
    $routes->post('promo/store', 'Admin\KatalogInventoriController::storePromo', $staf);
    $routes->post('promo/toggle/(:num)', 'Admin\KatalogInventoriController::togglePromo/$1', $staf);

    $routes->get('inventori', 'Admin\KatalogInventoriController::inventori', $staf);
    $routes->post('inventori/store-bahan', 'Admin\KatalogInventoriController::storeBahan', $staf);
    $routes->post('inventori/store-produk', 'Admin\KatalogInventoriController::storeProduk', $staf);
    $routes->post('inventori/penyesuaian', 'Admin\KatalogInventoriController::penyesuaianStok', $staf);
    $routes->post('inventori/pemakaian', 'Admin\KatalogInventoriController::catatPemakaianBahan', $staf);

    $routes->get('pembelian', 'Admin\KatalogInventoriController::pembelian', $staf);
    $routes->post('pembelian/store-pemasok', 'Admin\KatalogInventoriController::storePemasok', $staf);
    $routes->post('pembelian/store', 'Admin\KatalogInventoriController::storePembelian', $staf);

    // A9 - Pembayaran
    $routes->get('pembayaran', 'Admin\OperasionalController::pembayaran', $staf);
    $routes->post('pembayaran/konfirmasi', 'Admin\OperasionalController::konfirmasiPembayaran', $staf);

    // A10 & A11 - Khusus Owner
    $routes->get('laporan', 'Admin\OwnerController::laporan', $owner);
    $routes->get('laporan/export/(:segment)', 'Admin\OwnerController::exportLaporan/$1', $owner);
    $routes->get('pengguna', 'Admin\OwnerController::pengguna', $owner);
    $routes->post('pengguna/store-admin', 'Admin\OwnerController::storeAdmin', $owner);
    $routes->post('pengguna/toggle-status/(:num)', 'Admin\OwnerController::toggleStatusAdmin/$1', $owner);
});

// ============================================================
// API Pelanggan — Stateless JWT
// ============================================================
$routes->options('api/(:any)', static function () {
    return service('response')->setStatusCode(204);
});

// Rute API Publik (tanpa JWT)
$routes->post('api/pelanggan/register', 'Api\Pelanggan\AuthController::register');
$routes->post('api/pelanggan/login', 'Api\Pelanggan\AuthController::login');
$routes->get('api/pelanggan/katalog', 'Api\Pelanggan\KatalogController::index');
$routes->post('api/pelanggan/hitung-estimasi', 'Api\Pelanggan\KatalogController::hitungEstimasi');

// Rute API Terproteksi JWT
$routes->post('api/midtrans/notification', 'Api\MidtransController::notification');

$routes->group('api/pelanggan', ['filter' => 'jwtpelanggan'], static function ($routes) {
    $routes->get('profil', 'Api\Pelanggan\AuthController::profil');
    $routes->post('profil/update', 'Api\Pelanggan\AuthController::updateProfil');
    $routes->get('file/(:num)', 'Api\Pelanggan\FileController::download/$1');

    $routes->post('cek-promo', 'Api\Pelanggan\PesananController::cekPromo');
    $routes->post('checkout', 'Api\Pelanggan\PesananController::checkout');
    $routes->get('pesanan', 'Api\Pelanggan\PesananController::index');
    $routes->get('pesanan/(:num)', 'Api\Pelanggan\PesananController::detail/$1');
    $routes->post('pesanan/(:num)/revisi-file', 'Api\Pelanggan\PesananController::revisiFile/$1');
    $routes->post('pesanan/(:num)/komplain', 'Api\Pelanggan\PesananController::komplain/$1');

    // Checkout routes (protected by JWT)
    $routes->post('pesanan/(:num)/bayar', 'Api\Pelanggan\PembayaranController::token/$1');
});
