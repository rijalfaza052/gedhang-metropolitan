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

    /**
     * Cek apakah outlet dalam periode 10 menit sebelum buka/tutup
     * untuk menampilkan pop-up status operasional
     * 
     * @return array|null ['tipe' => 'akan_buka'|'akan_tutup', 'menit' => int, 'jam' => string] atau null
     */
    public function cekPopupOperasional(?Time $waktu = null): ?array
    {
        $sekarang = $waktu ?? Time::now('Asia/Jakarta');
        
        // Parse jam buka dan tutup
        $jamBukaTime = Time::parse(self::JAM_BUKA, 'Asia/Jakarta');
        $jamTutupTime = Time::parse(self::JAM_TUTUP, 'Asia/Jakarta');
        
        // Set tanggal yang sama untuk perbandingan waktu
        $jamBukaTime = $jamBukaTime->setDate(
            (int) $sekarang->format('Y'),
            (int) $sekarang->format('m'),
            (int) $sekarang->format('d')
        );
        $jamTutupTime = $jamTutupTime->setDate(
            (int) $sekarang->format('Y'),
            (int) $sekarang->format('m'),
            (int) $sekarang->format('d')
        );
        
        // Hitung selisih menit
        $menitSampaiBuka = $jamBukaTime->difference($sekarang)->getMinutes();
        $menitSampaiTutup = $jamTutupTime->difference($sekarang)->getMinutes();
        
        // Cek 10 menit sebelum buka (0-10 menit sebelum jam buka)
        if ($menitSampaiBuka > 0 && $menitSampaiBuka <= 10) {
            return [
                'tipe'  => 'akan_buka',
                'menit' => $menitSampaiBuka,
                'jam'   => self::JAM_BUKA,
            ];
        }
        
        // Cek 10 menit sebelum tutup (0-10 menit sebelum jam tutup)
        if ($menitSampaiTutup > 0 && $menitSampaiTutup <= 10) {
            return [
                'tipe'  => 'akan_tutup',
                'menit' => $menitSampaiTutup,
                'jam'   => self::JAM_TUTUP,
            ];
        }
        
        return null;
    }
}