<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isAdminLoggedIn')) {
<<<<<<< HEAD
            return redirect()->to('/admin/dashboard');
=======
            return redirect()->to($this->halamanAwal((string) session()->get('admin_role')));
>>>>>>> revisi-admin
        }

        return view('admin/auth/login');
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('kata_sandi');

        $adminModel = new AdminModel();
        $admin      = $adminModel->where('username', $username)->first();

        if (! $admin || ! password_verify($password, $admin['kata_sandi'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau kata sandi salah.');
        }

        if ((int) $admin['status_aktif'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan. Hubungi Owner.');
        }

        session()->set([
            'isAdminLoggedIn' => true,
            'id_admin'        => $admin['id_admin'],
            'admin_nama'      => $admin['nama_lengkap'],
            'admin_username'  => $admin['username'],
            'admin_role'      => $admin['role'],
        ]);

<<<<<<< HEAD
        return redirect()->to('/admin/dashboard');
=======
        return redirect()->to($this->halamanAwal($admin['role']));
    }

    /** Kasir langsung diarahkan ke halaman kasir; role lain ke dashboard. */
    private function halamanAwal(string $role): string
    {
        return $role === 'KASIR' ? '/admin/kasir' : '/admin/dashboard';
>>>>>>> revisi-admin
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/admin/login')->with('success', 'Anda telah keluar dari panel.');
    }
}