<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PesananModel;

class RiwayatService
{
    public const SESSION_KEY = 'monitoring_pesanan';
    public const COOKIE_NAME = 'monitoring_pesanan';
    public const MAKS_ITEM   = 20;
    public const MASA_COOKIE = 2592000; // 30 hari

    public function simpanKeMonitoring(string $kode): void
    {
        $kode = strtoupper(trim($kode));
        if (! $this->formatKodeValid($kode)) {
            return;
        }

        $daftar = $this->ambilDaftarKode();
        $daftar = array_values(array_filter($daftar, static fn (string $k): bool => $k !== $kode));
        array_unshift($daftar, $kode);
        $daftar = array_slice($daftar, 0, self::MAKS_ITEM);

        session()->set(self::SESSION_KEY, $daftar);

        $json = json_encode($daftar);
        if ($json !== false) {
            service('response')->setCookie([
                'name'     => self::COOKIE_NAME,
                'value'    => $json,
                'expire'   => self::MASA_COOKIE,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => service('request')->isSecure(),
            ]);
        }
    }

    public function simpanKode(string $kode): void
    {
        $this->simpanKeMonitoring($kode);
    }

    /**
     * @return list<string>
     */
    public function ambilDaftarKode(): array
    {
        $dariSession = session()->get(self::SESSION_KEY);
        $dariSession = is_array($dariSession) ? $dariSession : [];

        $dariCookie = [];
        foreach ([self::COOKIE_NAME, 'gm_riwayat_pesanan'] as $cookieKey) {
            $rawCookie = (string) (service('request')->getCookie($cookieKey) ?? '');
            if ($rawCookie === '') {
                continue;
            }
            $decoded = json_decode($rawCookie, true);
            if (is_array($decoded)) {
                $dariCookie = array_merge($dariCookie, $decoded);
            }
        }

        $gabungan = [];
        foreach (array_merge($dariSession, $dariCookie) as $item) {
            if (! is_string($item)) {
                continue;
            }
            $kode = strtoupper(trim($item));
            if ($this->formatKodeValid($kode) && ! in_array($kode, $gabungan, true)) {
                $gabungan[] = $kode;
            }
            if (count($gabungan) >= self::MAKS_ITEM) {
                break;
            }
        }

        return $gabungan;
    }

    public function formatKodeValid(string $kode): bool
    {
        return (bool) preg_match('/^GM-\d{8}-[A-Z0-9]{4,8}$/', strtoupper(trim($kode)));
    }

    /**
     * Mapping label status & badge berdasarkan status DB + metode pengambilan.
     *
     * @return array{label: string, badge_class: string, metode_label: string, is_delivery: bool, aksi: string}
     */
    public function mappingStatus(string $status, string $caraAmbil): array
    {
        $isDelivery  = strtolower(trim($caraAmbil)) === 'gosend';
        $metodeLabel = $isDelivery ? 'Delivery' : 'Ambil di Tempat';

        return match ($status) {
            PesananModel::STATUS_MENUNGGU => [
                'label'        => 'Menunggu Pembayaran',
                'badge_class'  => 'bg-amber-100 text-amber-900 border border-amber-300 dark:bg-amber-500/20 dark:text-amber-200 dark:border-amber-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => $isDelivery,
                'aksi'         => 'bayar',
            ],
            PesananModel::STATUS_DIBAYAR,
            PesananModel::STATUS_DIPROSES => [
                'label'        => 'Diproses / Dikerjakan',
                'badge_class'  => 'bg-sky-100 text-sky-900 border border-sky-300 dark:bg-sky-500/20 dark:text-sky-200 dark:border-sky-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => $isDelivery,
                'aksi'         => 'struk',
            ],
            PesananModel::STATUS_SIAP,
            PesananModel::STATUS_DIKIRIM => [
                'label'        => $isDelivery ? 'Sedang Diantar' : 'Siap Diambil',
                'badge_class'  => 'bg-purple-100 text-purple-900 border border-purple-300 dark:bg-purple-500/20 dark:text-purple-200 dark:border-purple-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => $isDelivery,
                'aksi'         => 'struk',
            ],
            PesananModel::STATUS_SELESAI => [
                'label'        => $isDelivery ? 'Sudah Diterima / Selesai' : 'Sudah Diambil / Selesai',
                'badge_class'  => 'bg-emerald-100 text-emerald-900 border border-emerald-300 dark:bg-emerald-500/20 dark:text-emerald-200 dark:border-emerald-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => $isDelivery,
                'aksi'         => 'struk',
            ],
            PesananModel::STATUS_BATAL => [
                'label'        => 'Dibatalkan',
                'badge_class'  => 'bg-rose-100 text-rose-900 border border-rose-300 dark:bg-rose-500/20 dark:text-rose-200 dark:border-rose-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => $isDelivery,
                'aksi'         => 'struk',
            ],
            default => [
                'label'        => $status,
                'badge_class'  => 'bg-stone-100 text-stone-800 border border-stone-300 dark:bg-white/10 dark:text-white dark:border-white/20',
                'metode_label' => $metodeLabel,
                'is_delivery'  => $isDelivery,
                'aksi'         => 'struk',
            ],
        };
    }

    /**
     * Ambil ringkasan alamat singkat (tanpa prefix WA: ...).
     */
    public function ringkasAlamat(?string $alamatKirim): ?string
    {
        $raw = trim((string) $alamatKirim);
        if ($raw === '') {
            return null;
        }

        if (preg_match('/Alamat:\s*([^|]+)/i', $raw, $m)) {
            return trim($m[1]);
        }

        return null;
    }
}
