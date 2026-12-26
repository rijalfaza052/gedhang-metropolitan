<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DetailPesananModel;
use App\Models\PesananModel;
use App\Services\RiwayatService;
use CodeIgniter\HTTP\ResponseInterface;

class Riwayat extends BaseController
{
    public function index(): string
    {
        $daftar   = $this->ambilDaftarMonitoring();
        $hasAktif = $this->adaPesananAktif($daftar);

        $data = array_merge(
            $this->dataLayoutDasar('Monitoring Pesanan - Gedhang Metropolitan'),
            [
                'daftarPesanan' => $daftar,
                'hasAktif'      => $hasAktif,
            ]
        );

        return view('riwayat/index', $data);
    }

    public function polling(): ResponseInterface
    {
        $daftar   = $this->ambilDaftarMonitoring();
        $hasAktif = $this->adaPesananAktif($daftar);

        $items = [];
        foreach ($daftar as $row) {
            $items[] = [
                'kode'         => $row['kode'],
                'status_label' => $row['status_label'],
                'badge_class'  => $row['badge_class'],
                'progress'     => $row['progress'],
                'selesai'      => $row['selesai'],
                'aksi'         => $row['aksi'],
                'url_aksi'     => $row['aksi'] === 'bayar'
                    ? site_url('pesanan/' . $row['kode'] . '/bayar')
                    : site_url('struk/' . $row['token_struk']),
                'label_aksi'   => $row['aksi'] === 'bayar' ? 'Bayar QRIS' : 'Lihat Struk',
            ];
        }

        return $this->response->setJSON([
            'ok'        => true,
            'has_aktif' => $hasAktif,
            'items'     => $items,
        ]);
    }

    private function ambilDaftarMonitoring(): array
    {
        $riwayatService = new RiwayatService();
        $pesananModel   = new PesananModel();
        $detailModel    = new DetailPesananModel();

        $daftarKode = $riwayatService->ambilDaftarKode();
        $daftar     = [];

        if (! empty($daftarKode)) {
            $rows = $pesananModel->whereIn('kode', $daftarKode)
                ->orderBy('id', 'DESC')
                ->findAll();

            foreach ($rows as $row) {
                $detail = $detailModel->ambilBerdasarkanPesanan((int) $row['id']);
                $info   = $riwayatService->mappingStatus((string) $row['status']);

                $ringkasanItem = [];
                foreach ($detail as $d) {
                    $ringkasanItem[] = sprintf(
                        '%s - %s (Box %s) × %d',
                        (string) $d['nama_produk'],
                        (string) $d['nama_menu'],
                        (string) $d['ukuran'],
                        (int) $d['jumlah']
                    );
                }

                $daftar[] = [
                    'id'             => (int) $row['id'],
                    'kode'           => (string) $row['kode'],
                    'token_struk'    => (string) $row['token_struk'],
                    'total'          => (int) $row['total'],
                    'dibuat_pada'    => (string) ($row['dibuat_pada'] ?? ''),
                    'ringkasan_item' => $ringkasanItem,
                    'status_label'   => $info['label'],
                    'badge_class'    => $info['badge_class'],
                    'metode_label'   => $info['metode_label'],
                    'progress'       => (int) ($info['progress'] ?? 20),
                    'selesai'        => (bool) ($info['selesai'] ?? false),
                    'aksi'           => $info['aksi'],
                ];
            }
        }

        return $daftar;
    }

    private function adaPesananAktif(array $daftar): bool
    {
        foreach ($daftar as $row) {
            if (empty($row['selesai'])) {
                return true;
            }
        }

        return false;
    }
}
