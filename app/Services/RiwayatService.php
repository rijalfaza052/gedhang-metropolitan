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
            $payload   = base64_encode($json);
            $signature = hash_hmac('sha256', $payload, $this->kunciCookie());

            service('response')->setCookie([
                'name'     => self::COOKIE_NAME,
                'value'    => $payload . '.' . $signature,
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
        $rawCookie  = (string) (service('request')->getCookie(self::COOKIE_NAME) ?? '');
        if ($rawCookie !== '' && str_contains($rawCookie, '.')) {
            [$payload, $signature] = explode('.', $rawCookie, 2);
            $expected = hash_hmac('sha256', $payload, $this->kunciCookie());
            if ($payload !== '' && $signature !== '' && hash_equals($expected, $signature)) {
                $json    = base64_decode($payload, true);
                $decoded = is_string($json) ? json_decode($json, true) : null;
                if (is_array($decoded)) {
                    $dariCookie = $decoded;
                }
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

    public function milikiKode(string $kode): bool
    {
        $kode = strtoupper(trim($kode));

        return $this->formatKodeValid($kode) && in_array($kode, $this->ambilDaftarKode(), true);
    }

    private function kunciCookie(): string
    {
        $encKey = (string) env('encryption.key', '');
        if ($encKey !== '') {
            return $encKey;
        }

        return hash(
            'sha256',
            (string) env('MIDTRANS_SERVER_KEY', '')
            . '|' . (string) env('database.default.password', '')
            . '|' . APPPATH
        );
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
    public function mappingStatus(string $status, string $caraAmbil = 'ambil'): array
    {
        $metodeLabel = 'Ambil di Tempat';

        return match ($status) {
            PesananModel::STATUS_MENUNGGU => [
                'label'        => 'Menunggu Pembayaran',
                'badge_class'  => 'bg-amber-100 text-amber-900 border border-amber-300 dark:bg-amber-500/20 dark:text-amber-200 dark:border-amber-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => false,
                'progress'     => 20,
                'selesai'      => false,
                'aksi'         => 'bayar',
            ],
            PesananModel::STATUS_DIBAYAR,
            PesananModel::STATUS_DIPROSES => [
                'label'        => 'LUNAS / Diproses',
                'badge_class'  => 'bg-sky-100 text-sky-900 border border-sky-300 dark:bg-sky-500/20 dark:text-sky-200 dark:border-sky-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => false,
                'progress'     => 55,
                'selesai'      => false,
                'aksi'         => 'struk',
            ],
            PesananModel::STATUS_SIAP,
            PesananModel::STATUS_DIKIRIM => [
                'label'        => 'Siap Diambil',
                'badge_class'  => 'bg-purple-100 text-purple-900 border border-purple-300 dark:bg-purple-500/20 dark:text-purple-200 dark:border-purple-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => false,
                'progress'     => 85,
                'selesai'      => false,
                'aksi'         => 'struk',
            ],
            PesananModel::STATUS_SELESAI => [
                'label'        => 'Sudah Diambil / Selesai',
                'badge_class'  => 'bg-emerald-100 text-emerald-900 border border-emerald-300 dark:bg-emerald-500/20 dark:text-emerald-200 dark:border-emerald-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => false,
                'progress'     => 100,
                'selesai'      => true,
                'aksi'         => 'struk',
            ],
            PesananModel::STATUS_BATAL => [
                'label'        => 'Dibatalkan',
                'badge_class'  => 'bg-rose-100 text-rose-900 border border-rose-300 dark:bg-rose-500/20 dark:text-rose-200 dark:border-rose-400/40',
                'metode_label' => $metodeLabel,
                'is_delivery'  => false,
                'progress'     => 0,
                'selesai'      => true,
                'aksi'         => 'struk',
            ],
            default => [
                'label'        => $status,
                'badge_class'  => 'bg-stone-100 text-stone-800 border border-stone-300 dark:bg-white/10 dark:text-white dark:border-white/20',
                'metode_label' => $metodeLabel,
                'is_delivery'  => false,
                'progress'     => 25,
                'selesai'      => false,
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
