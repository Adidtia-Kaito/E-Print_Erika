<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter autentikasi panel.
 *
 * Pemakaian di Routes:
 *   'adminauth'                  -> semua akun yang sudah login
 *   'adminauth:OWNER'            -> hanya OWNER
 *   'adminauth:OWNER,ADMIN'      -> OWNER atau ADMIN
 *   'adminauth:OWNER,ADMIN,KASIR'-> semua role (eksplisit)
 */
class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('isAdminLoggedIn')) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (! empty($arguments)) {
            $role = (string) $session->get('admin_role');
            if (! in_array($role, $arguments, true)) {
                $tujuan = $role === 'KASIR' ? '/admin/kasir' : '/admin/dashboard';
                $pesan  = in_array('OWNER', $arguments, true) && count($arguments) === 1
                    ? 'Akses ditolak. Menu ini khusus Owner.'
                    : 'Akses ditolak. Akun Anda tidak memiliki izin untuk menu ini.';

                return redirect()->to($tujuan)->with('error', $pesan);
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
