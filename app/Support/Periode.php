<?php

namespace App\Support;

use App\Models\LaporanHarianOplosan;
use App\Models\LaporanOplosan;
use App\Models\RiwayatOrder;
use App\Models\SuratJalan;
use Illuminate\Support\Collection;

/**
 * Daftar periode (tahun) yang benar-benar ada datanya.
 *
 * Dipakai untuk mengisi chip "pilih tahun" di halaman laporan, supaya
 * pengguna bisa pindah tahun dengan sekali klik - sama seperti chip bulan
 * yang sudah ada. Daftarnya digabung dari keempat modul agar tahun yang
 * hanya muncul di salah satu modul tetap ikut tampil.
 */
class Periode
{
    /**
     * @param  bool  $pakaiSemuaModul  false = hanya oplosan & order (dipakai
     *                                 halaman manajer), true = keempat modul.
     * @return Collection<int, int> tahun urut dari yang terbaru
     */
    public static function daftarTahun(bool $pakaiSemuaModul = true): Collection
    {
        $daftar = LaporanOplosan::query()->pluck('tanggal')
            ->merge(RiwayatOrder::query()->pluck('tanggal'));

        if ($pakaiSemuaModul) {
            $daftar = $daftar
                ->merge(LaporanHarianOplosan::query()->pluck('tanggal'))
                ->merge(SuratJalan::query()->pluck('tanggal'));
        }

        return $daftar
            ->filter()
            ->map(fn ($tanggal) => (int) $tanggal->format('Y'))
            ->push(now()->year)
            ->unique()
            ->sortDesc()
            ->values();
    }
}
