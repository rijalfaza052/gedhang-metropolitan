<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class ThrottleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $throttler = Services::throttler();
        $ipKey     = md5((string) $request->getIPAddress() . '_' . $request->getUri()->getPath());

        // Maksimal 30 permintaan per menit per IP pada rute sensitif (checkout / keranjang)
        if ($throttler->check($ipKey, 30, MINUTE) === false) {
            return redirect()->back()->with(
                'error',
                'Terlalu banyak permintaan dalam waktu singkat. Mohon tunggu beberapa detik lalu coba lagi.'
            );
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
