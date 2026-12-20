<?php

namespace App\Controllers;

use App\Models\PengaturanModel;
use App\Services\JamBukaService;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    protected function dataLayoutDasar(string $title): array
    {
        $pengaturanModel = new PengaturanModel();
        $jamBukaService  = new JamBukaService();
        $keranjang       = session()->get('keranjang') ?? [];

        $jumlahKeranjang = 0;
        foreach ($keranjang as $item) {
            $jumlahKeranjang += (int) ($item['jumlah'] ?? 0);
        }

        $uji = ENVIRONMENT === 'development' ? (string) $this->request->getGet('uji_popup') : '';

        $popup = match ($uji) {
            'tutup' => $jamBukaService->popupContoh('akan_tutup'),
            'buka'  => $jamBukaService->popupContoh('akan_buka'),
            default => $jamBukaService->cekPopupOperasional(),
        };

        return [
            'title'            => $title,
            'pengaturan'       => $pengaturanModel->ambilPengaturan(),
            'statusToko'       => $jamBukaService->cekStatus(),
            'jumlahKeranjang'  => $jumlahKeranjang,
            'popupOperasional' => $popup,
            'popupPreview'     => $uji !== '',
        ];
    }
}