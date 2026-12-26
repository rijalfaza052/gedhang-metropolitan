<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\CartService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Keranjang extends BaseController
{
    private CartService $cartService;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->cartService = new CartService();
    }

    public function index(): string
    {
        $ringkasan = $this->cartService->ringkasan();

        $data = array_merge(
            $this->dataLayoutDasar('Keranjang & Checkout - Gedhang Metropolitan'),
            [
                'items'      => $ringkasan['items'],
                'totalItem'  => $ringkasan['total_item'],
                'totalHarga' => $ringkasan['total_harga'],
            ]
        );

        return view('keranjang/index', $data);
    }

    public function tambah(): RedirectResponse|ResponseInterface
    {
        $produkId = (int) $this->request->getPost('produk_id');
        $menuId   = (int) $this->request->getPost('menu_id');
        $ukuran   = (string) $this->request->getPost('ukuran');
        $jumlah   = (int) $this->request->getPost('jumlah');
        $catatan  = (string) $this->request->getPost('catatan');

        $hasil = $this->cartService->tambah($produkId, $menuId, $ukuran, $jumlah, $catatan);
        $isAjax = $this->request->isAJAX()
            || str_contains($this->request->getHeaderLine('Accept'), 'application/json');

        if ($isAjax) {
            $ringkasan = $this->cartService->ringkasan();

            return $this->response
                ->setStatusCode($hasil['ok'] ? 200 : 422)
                ->setJSON([
                    'ok'         => $hasil['ok'],
                    'pesan'      => $hasil['pesan'],
                    'key'        => $hasil['key'] ?? null,
                    'jumlah'     => (int) ($hasil['jumlah'] ?? 0),
                    'total_item' => $ringkasan['total_item'],
                    'csrf_token' => csrf_token(),
                    'csrf_hash'  => csrf_hash(),
                ]);
        }

        if (! $hasil['ok']) {
            return redirect()->back()->with('error', $hasil['pesan']);
        }

        return redirect()->back()->with('sukses', $hasil['pesan']);
    }

    public function ubah(): RedirectResponse|ResponseInterface
    {
        $key    = (string) $this->request->getPost('key');
        $jumlah = (int) $this->request->getPost('jumlah');

        $this->cartService->ubahJumlah($key, $jumlah);
        $pesan = $jumlah <= 0
            ? 'Item dihapus dari keranjang.'
            : 'Jumlah item diperbarui.';

        $isAjax = $this->request->isAJAX()
            || str_contains($this->request->getHeaderLine('Accept'), 'application/json');

        if ($isAjax) {
            $ringkasan  = $this->cartService->ringkasan();
            $jumlahBaru = 0;
            foreach ($ringkasan['items'] as $item) {
                if (($item['key'] ?? '') === $key) {
                    $jumlahBaru = (int) $item['jumlah'];
                    break;
                }
            }

            return $this->response
                ->setStatusCode(200)
                ->setJSON([
                    'ok'         => true,
                    'pesan'      => $pesan,
                    'key'        => $key,
                    'jumlah'     => $jumlahBaru,
                    'total_item' => $ringkasan['total_item'],
                    'csrf_token' => csrf_token(),
                    'csrf_hash'  => csrf_hash(),
                ]);
        }

        return redirect()->to(site_url('keranjang'))->with('sukses', $pesan);
    }

    public function hapus(): RedirectResponse|ResponseInterface
    {
        $key = (string) $this->request->getPost('key');

        $this->cartService->hapus($key);

        $isAjax = $this->request->isAJAX()
            || str_contains($this->request->getHeaderLine('Accept'), 'application/json');

        if ($isAjax) {
            $ringkasan = $this->cartService->ringkasan();

            return $this->response
                ->setStatusCode(200)
                ->setJSON([
                    'ok'         => true,
                    'pesan'      => 'Item dihapus dari keranjang.',
                    'key'        => $key,
                    'jumlah'     => 0,
                    'total_item' => $ringkasan['total_item'],
                    'csrf_token' => csrf_token(),
                    'csrf_hash'  => csrf_hash(),
                ]);
        }

        return redirect()->to(site_url('keranjang'))->with('sukses', 'Item dihapus dari keranjang.');
    }
}