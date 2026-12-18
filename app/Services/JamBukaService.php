<?php

declare(strict_types=1);

namespace App\Services;

use CodeIgniter\I18n\Time;

class JamBukaService
{
    public const JAM_BUKA  = '14:00';
    public const JAM_TUTUP = '21:30';

    public function cekStatus(?Time $waktu = null): array
    {
        $sekarang = $waktu ?? Time::now('Asia/Jakarta');
        $jamMenit = $sekarang->format('H:i');

        $sedangBuka = ($jamMenit >= self::JAM_BUKA && $jamMenit <= self::JAM_TUTUP);

        return [
            'buka'            => $sedangBuka,
            'waktu_wib'       => $sekarang->format('H:i:s') . ' WIB',
            'jam_operasional' => self::JAM_BUKA . '–' . self::JAM_TUTUP . ' WIB',
        ];
    }
}