<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DetailPesananModel;
use App\Models\PesananModel;
use App\Services\OrderService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Services\MidtransService;


class Pesanan extends BaseController
{
    private OrderService $orderService;
    private PesananModel $pesananModel;
    private DetailPesananModel $detailModel;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->orderService = new OrderService();
        $this->pesananModel = new PesananModel();
        $this->detailModel  = new DetailPesananModel();
    }

    public function buat(): RedirectResponse
    {
        $hasil = $this->orderService->buatPesanan($this->request->getPost());

        if (! $hasil['ok']) {
            return redirect()->back()->withInput()->with('error', $hasil['pesan']);
        }

        (new \App\Services\RiwayatService())->simpanKeMonitoring((string) $hasil['kode']);

        return redirect()->to(site_url('pesanan/' . $hasil['kode'] . '/bayar'));
    }

    public function bayar(string $kode): string|RedirectResponse
    {
        $riwayatService = new \App\Services\RiwayatService();
        if (! $riwayatService->milikiKode($kode)) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $pesanan = $this->pesananModel->cariDenganKode($kode);
        if (! $pesanan) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $riwayatService->simpanKeMonitoring((string) $pesanan['kode']);

        $midtransService = new MidtransService();
        $pesanan         = $midtransService->sinkronkanPesanan($pesanan);

        // Jika sudah dibayar/selesai, langsung arahkan ke Struk agar tidak tampil halaman bayar kosong
        if (! in_array($pesanan['status'], [PesananModel::STATUS_MENUNGGU, PesananModel::STATUS_BATAL], true)) {
            return redirect()->to(site_url('struk/' . $pesanan['token_struk']));
        }

        $detail        = $this->detailModel->ambilBerdasarkanPesanan((int) $pesanan['id']);
        $snapToken     = null;
        $midtransError = null;

        if ($pesanan['status'] === PesananModel::STATUS_MENUNGGU) {
            $hasilSnap = $midtransService->buatSnapToken($pesanan, $detail);
            if ($hasilSnap['ok']) {
                $snapToken = $hasilSnap['snap_token'];
            } else {
                $midtransError = $hasilSnap['pesan'];
            }
        }

        $data = array_merge(
            $this->dataLayoutDasar('Pembayaran QRIS - ' . $pesanan['kode']),
            [
                'pesanan'           => $pesanan,
                'detail'            => $detail,
                'snapToken'         => $snapToken,
                'midtransError'     => $midtransError,
                'midtransClientKey' => $midtransService->getClientKey(),
                'snapJsUrl'         => $midtransService->getSnapJsUrl(),
            ]
        );

        return view('pesanan/bayar', $data);
    }

    public function status(string $kode): ResponseInterface
    {
        $riwayatService = new \App\Services\RiwayatService();
        if (! $riwayatService->milikiKode($kode)) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false]);
        }

        $pesanan = $this->pesananModel->cariDenganKode($kode);
        if (! $pesanan) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false]);
        }

        $midtransService = new MidtransService();
        $pesanan         = $midtransService->sinkronkanPesanan($pesanan);

        $lunas = $pesanan['status'] !== PesananModel::STATUS_MENUNGGU
            && $pesanan['status'] !== PesananModel::STATUS_BATAL;

        return $this->response->setJSON([
            'ok'        => true,
            'status'    => $pesanan['status'],
            'lunas'     => $lunas,
            'url_struk' => site_url('struk/' . $pesanan['token_struk']),
        ]);
    }
}