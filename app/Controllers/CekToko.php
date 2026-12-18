<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\JamBukaService;

class CekToko extends BaseController
{
    public function index(): string
    {
        $service = new JamBukaService();
        $status  = $service->cekStatus();

        return view('cek_toko', [
            'namaToko' => 'Gedhang Metropolitan',
            'status'   => $status,
        ]);
    }
}