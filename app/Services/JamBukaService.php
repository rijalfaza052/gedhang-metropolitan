<?php

declare(strict_types=1);

namespace App\Services;

use CodeIgniter\I18n\Time;

class JamBukaService
{
    public const JAM_BUKA         = '14:00';
    public const JAM_TUTUP        = '21:30';
    public const MENIT_PERINGATAN = 10;

    public function cekStatus(?Time $waktu = null): array
    {
        $sekarang = $waktu ?? Time::now('Asia/Jakarta');
        $jamMenit = $sekarang->format('H:i');

        $sedangBuka = ($jamMenit >= self::JAM_BUKA && $jamMenit <= self::JAM_TUTUP);

        return [
            'buka'            => $sedangBuka,
            'waktu_wib'       => $sekarang->format('H:i:s') . ' WIB',
            'jam_operasional' => self::JAM_BUKA . '-' . self::JAM_TUTUP . ' WIB',
        ];

        }

    /**
     * Cek apakah outlet dalam 10 menit sebelum buka atau 10 menit sebelum tutup (WIB).
     *
     * @return array|null ['tipe' => 'akan_buka'|'akan_tutup', 'menit' => int, 'jam' => string]
     */
    public function cekPopupOperasional(?Time $waktu = null): ?array
    {
        $sekarang      = $waktu ?? Time::now('Asia/Jakarta');
        $menitSekarang = ((int) $sekarang->format('H')) * 60 + (int) $sekarang->format('i');

        $sisaBuka  = $this->keMenit(self::JAM_BUKA) - $menitSekarang;
        $sisaTutup = $this->keMenit(self::JAM_TUTUP) - $menitSekarang;

        if ($sisaBuka > 0 && $sisaBuka <= self::MENIT_PERINGATAN) {
            return $this->susunPopup('akan_buka', $sisaBuka);
        }

        if ($sisaTutup > 0 && $sisaTutup <= self::MENIT_PERINGATAN) {
            return $this->susunPopup('akan_tutup', $sisaTutup);
        }

        return null;
    }

    public function popupContoh(string $tipe): ?array
    {
        if (! in_array($tipe, ['akan_buka', 'akan_tutup'], true)) {
            return null;
        }

        return $this->susunPopup($tipe, self::MENIT_PERINGATAN);
    }

    private function susunPopup(string $tipe, int $menit): array
    {
        $jam = $tipe === 'akan_buka' ? self::JAM_BUKA : self::JAM_TUTUP;

        return [
            'tipe'  => $tipe,
            'menit' => $menit,
            'jam'   => str_replace(':', '.', $jam),
        ];
    }

    private function keMenit(string $jamMenit): int
    {
        [$jam, $menit] = array_map('intval', explode(':', $jamMenit));

        return $jam * 60 + $menit;
    }
}
