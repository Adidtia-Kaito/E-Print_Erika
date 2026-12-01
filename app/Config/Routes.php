<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Admin\AuthController::login');

// A0 - Autentikasi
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

    // A5 - Layanan & Opsi, A7 - Promo, A6 - Inventori, A8 - Pembelian
    $routes->get('layanan', 'Admin\KatalogInventoriController::layanan', $staf);
    $routes->post('layanan/store', 'Admin\KatalogInventoriController::storeLayanan', $staf);

    $routes->get('promo', 'Admin\KatalogInventoriController::promo', $staf);
    $routes->post('promo/store', 'Admin\KatalogInventoriController::storePromo', $staf);
    $routes->post('promo/toggle/(:num)', 'Admin\KatalogInventoriController::togglePromo/$1', $staf);

    $routes->get('inventori', 'Admin\KatalogInventoriController::inventori', $staf);
    $routes->post('inventori/store-bahan', 'Admin\KatalogInventoriController::storeBahan', $staf);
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
