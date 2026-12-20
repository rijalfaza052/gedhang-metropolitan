<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DetailPesananModel;
use App\Models\PesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class PesananAdmin extends BaseController
{
    public const TRANSISI_SAH = [
        PesananModel::STATUS_MENUNGGU => [PesananModel::STATUS_DIBAYAR, PesananModel::STATUS_BATAL],
        PesananModel::STATUS_DIBAYAR  => [PesananModel::STATUS_DIPROSES, PesananModel::STATUS_BATAL],
        PesananModel::STATUS_DIPROSES => [PesananModel::STATUS_SIAP, PesananModel::STATUS_DIKIRIM, PesananModel::STATUS_BATAL],
        PesananModel::STATUS_SIAP     => [PesananModel::STATUS_SELESAI],
        PesananModel::STATUS_DIKIRIM  => [PesananModel::STATUS_SELESAI],
        PesananModel::STATUS_SELESAI  => [],
        PesananModel::STATUS_BATAL    => [],
    ];

    public function index(): string
    {
        $pesananModel = new PesananModel();
        $filterStatus = trim((string) $this->request->getGet('status'));

        if ($filterStatus !== '') {
            $pesananModel->where('status', $filterStatus);
        }

        $daftarPesanan = $pesananModel->orderBy('id', 'DESC')->findAll();

        return view('admin/pesanan_index', [
            'title'         => 'Kelola Pesanan - Admin Gedhang Metropolitan',
            'daftarPesanan' => $daftarPesanan,
            'filterStatus'  => $filterStatus,
            'semuaStatus'   => array_keys(self::TRANSISI_SAH),
        ]);
    }

    public function detail(int $id): string
    {
        $pesananModel = new PesananModel();
        $detailModel  = new DetailPesananModel();

        $pesanan = $pesananModel->find($id);
        if (! $pesanan) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $detail        = $detailModel->ambilBerdasarkanPesanan($id);
        $statusTujuan  = self::TRANSISI_SAH[$pesanan['status']] ?? [];

        return view('admin/pesanan_detail', [
            'title'        => 'Detail ' . $pesanan['kode'] . ' - Admin',
            'pesanan'      => $pesanan,
            'detail'       => $detail,
            'statusTujuan' => $statusTujuan,
        ]);
    }

    public function ubahStatus(int $id): RedirectResponse
    {
        $pesananModel = new PesananModel();
        $pesanan      = $pesananModel->find($id);

        if (! $pesanan) {
            return redirect()->to(site_url('admin/pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $statusBaru    = trim((string) $this->request->getPost('status'));
        $pilihanSah    = self::TRANSISI_SAH[$pesanan['status']] ?? [];

        if (! in_array($statusBaru, $pilihanSah, true)) {
            return redirect()->back()->with('error', 'Transisi status tidak diizinkan dari ' . $pesanan['status'] . '.');
        }

        $pesananModel->update($id, ['status' => $statusBaru]);

        return redirect()->to(site_url('admin/pesanan/' . $id))->with('sukses', 'Status pesanan diubah ke ' . $statusBaru . '.');
    }

    public function simpanOngkir(int $id): RedirectResponse
    {
        $pesananModel = new PesananModel();
        $pesanan      = $pesananModel->find($id);

        if (! $pesanan) {
            return redirect()->to(site_url('admin/pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $ongkir = max(0, (int) $this->request->getPost('ongkir'));
        $pesananModel->update($id, ['ongkir' => $ongkir]);

        return redirect()->to(site_url('admin/pesanan/' . $id))->with('sukses', 'Ongkir GoSend diperbarui.');
    }
}