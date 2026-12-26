<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DetailPesananModel;
use App\Models\PesananModel;
use App\Services\RiwayatService;

class Riwayat extends BaseController
{
    public function index(): string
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
                $info   = $riwayatService->mappingStatus((string) $row['status'], (string) ($row['cara_ambil'] ?? 'ambil'));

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
                    'is_delivery'    => $info['is_delivery'],
                    'alamat_singkat' => $info['is_delivery'] ? $riwayatService->ringkasAlamat($row['alamat_kirim'] ?? null) : null,
                    'aksi'           => $info['aksi'],
                ];
            }
        }

        $data = array_merge(
            $this->dataLayoutDasar('Monitoring Pesanan - Gedhang Metropolitan'),
            [
                'daftarPesanan' => $daftar,
            ]
        );

        return view('riwayat/index', $data);
    }
}
