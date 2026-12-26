<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DetailPesananModel;
use App\Models\PesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class PesananAdmin extends BaseController
{
    public const TRANSISI_SAH = [
        PesananModel::STATUS_MENUNGGU => [PesananModel::STATUS_DIBAYAR, PesananModel::STATUS_BATAL],
        PesananModel::STATUS_DIBAYAR  => [PesananModel::STATUS_SIAP, PesananModel::STATUS_SELESAI, PesananModel::STATUS_BATAL],
        PesananModel::STATUS_SIAP     => [PesananModel::STATUS_SELESAI, PesananModel::STATUS_BATAL],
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

        $daftarPesanan    = $pesananModel->orderBy('id', 'DESC')->findAll();
        $jumlahPesananBaru = (new PesananModel())->where('status', PesananModel::STATUS_DIBAYAR)->countAllResults();

        $idsBaru = array_values(array_map(
            static fn (array $row): int => (int) $row['id'],
            array_filter($daftarPesanan, static fn (array $row): bool => $row['status'] === PesananModel::STATUS_DIBAYAR)
        ));

        return view('admin/pesanan_index', [
            'title'             => 'Kelola Pesanan - Admin Gedhang Metropolitan',
            'daftarPesanan'     => $daftarPesanan,
            'filterStatus'      => $filterStatus,
            'semuaStatus'       => array_keys(self::TRANSISI_SAH),
            'jumlahPesananBaru' => $jumlahPesananBaru,
            'idsBaruAwal'       => $idsBaru,
        ]);
    }

    public function polling(): ResponseInterface
    {
        $pesananModel = new PesananModel();
        $filterStatus = trim((string) $this->request->getGet('status'));

        if ($filterStatus !== '') {
            $pesananModel->where('status', $filterStatus);
        }

        $daftarPesanan = $pesananModel->orderBy('id', 'DESC')->findAll(100);
        $pesananBaru   = (new PesananModel())
            ->select('id')
            ->where('status', PesananModel::STATUS_DIBAYAR)
            ->orderBy('id', 'DESC')
            ->findAll(100);

        $idsBaru = array_map(static fn (array $r): int => (int) $r['id'], $pesananBaru);

        $rows = [];
        foreach ($daftarPesanan as $p) {
            $rows[] = [
                'id'           => (int) $p['id'],
                'kode'         => (string) $p['kode'],
                'nama_pemesan' => (string) $p['nama_pemesan'],
                'pengambilan'  => 'Ambil di Tempat',
                'total'        => (int) $p['total'],
                'status'       => (string) $p['status'],
                'url_detail'   => site_url('admin/pesanan/' . $p['id']),
            ];
        }

        return $this->response->setJSON([
            'ok'               => true,
            'jumlah_baru'      => count($idsBaru),
            'pesanan_baru_ids' => $idsBaru,
            'rows'             => $rows,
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

        $detail       = $detailModel->ambilBerdasarkanPesanan($id);
        $statusTujuan = self::TRANSISI_SAH[$pesanan['status']] ?? [];

        // Ekstrak nomor WA pembeli dari kolom alamat_kirim ("WA: 08xxx | ...")
        $urlWaPembeli = null;
        if (preg_match('/WA:\s*([0-9+\-\s]+)/i', (string) ($pesanan['alamat_kirim'] ?? ''), $m)) {
            $hp = preg_replace('/[^0-9]/', '', $m[1]);
            if (str_starts_with($hp, '0')) {
                $hp = '62' . substr($hp, 1);
            }
            if (strlen($hp) >= 9) {
                $pesanPembeli = "Halo Kak {$pesanan['nama_pemesan']}, pesanan Gedhang Metropolitan ({$pesanan['kode']}) sudah SIAP DIAMBIL di outlet! Terima kasih sudah memesan.";
                $urlWaPembeli = 'https://wa.me/' . $hp . '?text=' . rawurlencode($pesanPembeli);
            }
        }

        return view('admin/pesanan_detail', [
            'title'        => 'Detail ' . $pesanan['kode'] . ' - Admin',
            'pesanan'      => $pesanan,
            'detail'       => $detail,
            'statusTujuan' => $statusTujuan,
            'urlWaPembeli' => $urlWaPembeli,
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

        $db = \Config\Database::connect();
        $db->transStart();
        $db->table('pesanan')
            ->where('id', $id)
            ->where('status', $pesanan['status'])
            ->update(['status' => $statusBaru]);
        $terubah = $db->affectedRows();
        $db->transComplete();

        if ($terubah !== 1) {
            return redirect()->back()->with('error', 'Status pesanan baru saja berubah. Silakan muat ulang halaman.');
        }

        $redirect = redirect()->to(site_url('admin/pesanan/' . $id))
            ->with('sukses', 'Status pesanan diubah ke ' . $statusBaru . '.');

        if ($statusBaru === PesananModel::STATUS_SELESAI) {
            $redirect->with('siap_kirim_wa_pembeli', true);
        }

        return $redirect;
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