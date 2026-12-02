<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

<<<<<<< HEAD
=======
/**
 * Filter autentikasi panel.
 *
 * Pemakaian di Routes:
 *   'adminauth'                  -> semua akun yang sudah login
 *   'adminauth:OWNER'            -> hanya OWNER
 *   'adminauth:OWNER,ADMIN'      -> OWNER atau ADMIN
 *   'adminauth:OWNER,ADMIN,KASIR'-> semua role (eksplisit)
 */
>>>>>>> revisi-admin
class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('isAdminLoggedIn')) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu.');
        }

<<<<<<< HEAD
        if (! empty($arguments) && in_array('OWNER', $arguments)) {
            if ($session->get('admin_role') !== 'OWNER') {
                return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak. Menu ini khusus Owner.');
=======
        if (! empty($arguments)) {
            $role = (string) $session->get('admin_role');
            if (! in_array($role, $arguments, true)) {
                $tujuan = $role === 'KASIR' ? '/admin/kasir' : '/admin/dashboard';
                $pesan  = in_array('OWNER', $arguments, true) && count($arguments) === 1
                    ? 'Akses ditolak. Menu ini khusus Owner.'
                    : 'Akses ditolak. Akun Anda tidak memiliki izin untuk menu ini.';

                return redirect()->to($tujuan)->with('error', $pesan);
>>>>>>> revisi-admin
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> revisi-admin
