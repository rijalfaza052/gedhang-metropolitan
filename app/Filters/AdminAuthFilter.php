<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $adminId = (int) session()->get('admin_id');
        if ($adminId <= 0) {
            return redirect()->to(site_url('admin/login'))
                ->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        $adminModel = new \App\Models\AdminModel();
        if (! $adminModel->find($adminId)) {
            session()->remove(['admin_id', 'admin_username']);
            session()->regenerate(true);

            return redirect()->to(site_url('admin/login'))
                ->with('error', 'Sesi admin sudah tidak valid. Silakan login kembali.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}