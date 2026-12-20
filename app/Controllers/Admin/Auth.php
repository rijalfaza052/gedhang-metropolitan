<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login(): string|RedirectResponse
    {
        if (session()->get('admin_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('admin/login');
    }

    public function prosesLogin(): RedirectResponse
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $adminModel = new AdminModel();
        $admin      = $adminModel->cariDenganUsername($username);

        if (! $admin || ! password_verify($password, (string) $admin['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate(true);
        session()->set([
            'admin_id'       => (int) $admin['id'],
            'admin_username' => $admin['username'],
        ]);

        return redirect()->to(site_url('admin'));
    }

    public function logout(): RedirectResponse
    {
        session()->remove(['admin_id', 'admin_username']);
        session()->regenerate(true);

        return redirect()->to(site_url('admin/login'))->with('sukses', 'Berhasil logout.');
    }
}