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

    public function tambah(): RedirectResponse
    {
        $produkId = (int) $this->request->getPost('produk_id');
        $menuId   = (int) $this->request->getPost('menu_id');
        $ukuran   = (string) $this->request->getPost('ukuran');
        $jumlah   = (int) $this->request->getPost('jumlah');
        $catatan  = (string) $this->request->getPost('catatan');

        $hasil = $this->cartService->tambah($produkId, $menuId, $ukuran, $jumlah, $catatan);

        if (! $hasil['ok']) {
            return redirect()->back()->with('error', $hasil['pesan']);
        }

        return redirect()->back()->with('sukses', $hasil['pesan']);
    }

    public function ubah(): RedirectResponse
    {
        $key    = (string) $this->request->getPost('key');
        $jumlah = (int) $this->request->getPost('jumlah');

        $this->cartService->ubahJumlah($key, $jumlah);

        return redirect()->to(site_url('keranjang'))->with('sukses', 'Jumlah item diperbarui.');
    }

    public function hapus(): RedirectResponse
    {
        $key = (string) $this->request->getPost('key');

        $this->cartService->hapus($key);

        return redirect()->to(site_url('keranjang'))->with('sukses', 'Item dihapus dari keranjang.');
    }
}