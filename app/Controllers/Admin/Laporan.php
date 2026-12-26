<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class Laporan extends BaseController
{
    public function index(): string
    {
        $db = Database::connect();

        $rekapBulanan = $db->query(
            "SELECT TO_CHAR(dibuat_pada, 'YYYY-MM') AS bulan,
                    COUNT(*) AS jumlah_transaksi,
                    COALESCE(SUM(total), 0) AS total_omzet
             FROM pesanan
             WHERE status = ?
             GROUP BY TO_CHAR(dibuat_pada, 'YYYY-MM')
             ORDER BY bulan DESC",
            [PesananModel::STATUS_SELESAI]
        )->getResultArray();

        $datasetPembeli = $db->query(
            "SELECT p.kode, p.dibuat_pada, p.nama_pemesan, p.cara_ambil, p.alamat_kirim, p.total, p.status
             FROM pesanan p
             ORDER BY p.id DESC"
        )->getResultArray();

        return view('admin/laporan', [
            'title'          => 'Laporan Penjualan & Dataset Pembeli - Admin',
            'rekapBulanan'   => $rekapBulanan,
            'datasetPembeli' => $datasetPembeli,
        ]);
    }

    public function exportCsv(): ResponseInterface
    {
        $db   = Database::connect();
        $rows = $db->query(
            "SELECT kode, dibuat_pada, nama_pemesan, cara_ambil, alamat_kirim, total, status
             FROM pesanan
             ORDER BY id DESC"
        )->getResultArray();

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Kode', 'Tanggal', 'Nama Pemesan', 'Pengambilan', 'Kontak & Alamat', 'Total (Rp)', 'Status']);

        $netralkanCsv = static function (string $nilai): string {
            if ($nilai !== '' && str_contains("=+-@\t\r", $nilai[0])) {
                return "'" . $nilai;
            }

            return $nilai;
        };

        foreach ($rows as $row) {
            fputcsv($handle, [
                $netralkanCsv((string) $row['kode']),
                $netralkanCsv((string) $row['dibuat_pada']),
                $netralkanCsv((string) $row['nama_pemesan']),
                $netralkanCsv('Ambil di Tempat'),
                $netralkanCsv((string) ($row['alamat_kirim'] ?? '')),
                (int) $row['total'],
                $netralkanCsv((string) $row['status']),
            ]);
        }

        rewind($handle);
        $csv = (string) stream_get_contents($handle);
        fclose($handle);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', 'attachment; filename="dataset-pembeli-gedhang-metropolitan.csv"')
            ->setBody($csv);
    }
}
