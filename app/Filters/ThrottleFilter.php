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
        $maxReq    = isset($arguments[0]) ? max(1, (int) $arguments[0]) : 30;
        $windowSec = isset($arguments[1]) ? max(1, (int) $arguments[1]) : MINUTE;

        $pathRaw   = strtolower(trim((string) $request->getUri()->getPath(), '/'));
        $pathNorm  = preg_replace('#^index\.php/?#', '', $pathRaw) ?? $pathRaw;
        $bucketKey = 'th_' . md5((string) $request->getIPAddress() . '_' . $pathNorm);

        if ($throttler->check($bucketKey, $maxReq, $windowSec) === false) {
            $pesan = 'Terlalu banyak permintaan dalam waktu singkat. Mohon tunggu beberapa detik lalu coba lagi.';
            $isAjax = $request->isAJAX() || str_contains($request->getHeaderLine('Accept'), 'application/json');
            if ($isAjax) {
                return Services::response()
                    ->setStatusCode(429)
                    ->setJSON(['ok' => false, 'pesan' => $pesan]);
            }

            return Services::response()
                ->setStatusCode(429)
                ->setBody($pesan);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
