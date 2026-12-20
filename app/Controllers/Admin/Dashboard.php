<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use Config\Database;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $pesananModel = new PesananModel();
        $db           = Database::connect();

        $perluDiproses = $pesananModel->whereIn('status', [
            PesananModel::STATUS_DIBAYAR,
            PesananModel::STATUS_DIPROSES,
        ])->countAllResults();

        $totalSelesai = $pesananModel->where('status', PesananModel::STATUS_SELESAI)
            ->countAllResults();

        $omzetRow = $pesananModel->builder()
            ->selectSum('total')
            ->where('status', PesananModel::STATUS_SELESAI)
            ->get()
            ->getRowArray();

        $penjualanBulanan = $db->query(
            "SELECT TO_CHAR(dibuat_pada, 'YYYY-MM') AS bulan,
                    COALESCE(SUM(total), 0) AS total_omzet
             FROM pesanan
             WHERE status = ?
             GROUP BY TO_CHAR(dibuat_pada, 'YYYY-MM')
             ORDER BY bulan ASC
             LIMIT 6",
            [PesananModel::STATUS_SELESAI]
        )->getResultArray();

        $menuTerfavorit = $db->query(
            "SELECT m.nama, m.kelompok, SUM(dp.jumlah) AS total_terjual
             FROM detail_pesanan dp
             JOIN menu m ON m.id = dp.menu_id
             JOIN pesanan p ON p.id = dp.pesanan_id
             WHERE p.status = ?
             GROUP BY m.id, m.nama, m.kelompok
             ORDER BY total_terjual DESC
             LIMIT 5",
            [PesananModel::STATUS_SELESAI]
        )->getResultArray();

        $pesananTerbaru = $pesananModel->orderBy('id', 'DESC')->findAll(5);

        return view('admin/dashboard', [
            'title'            => 'Dashboard Admin - Gedhang Metropolitan',
            'perluDiproses'    => $perluDiproses,
            'totalSelesai'     => $totalSelesai,
            'totalOmzet'       => (int) ($omzetRow['total'] ?? 0),
            'penjualanBulanan' => $penjualanBulanan,
            'menuTerfavorit'   => $menuTerfavorit,
            'pesananTerbaru'   => $pesananTerbaru,
        ]);
    }
}
