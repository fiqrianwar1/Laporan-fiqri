<?php

use App\Models\LaporanHarianOplosan;
use App\Models\LaporanOplosan;
use App\Models\RiwayatOrder;
use App\Models\SuratJalan;
use App\Support\Periode;
use Illuminate\Contracts\Console\Kernel;

/**
 * Cek isi database TANPA mengubah apa pun (hanya SELECT / count).
 *
 * Jalankan: php scripts/_cek_db_aman.php
 *
 * Dipakai untuk memastikan data asli utuh setelah menjalankan test atau
 * perubahan kode. Skrip ini sengaja tidak pernah memanggil create/update/
 * delete, jadi aman dijalankan di database produksi/lokal.
 */

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo 'Koneksi aktif : '.config('database.default').PHP_EOL;
echo 'Database      : '.config('database.connections.'.config('database.default').'.database').PHP_EOL;
echo str_repeat('-', 64).PHP_EOL;

$daftar = [
    'LaporanOplosan' => [LaporanOplosan::class, 'no_bukti_nota'],
    'RiwayatOrder' => [RiwayatOrder::class, 'no_bukti_faktur'],
    'LaporanHarianOplosan' => [LaporanHarianOplosan::class, null],
    'SuratJalan' => [SuratJalan::class, 'nomor_surat'],
];

foreach ($daftar as $nama => [$model, $kolomNota]) {
    $baris = $model::query()->count();
    $terakhir = $model::query()->max('updated_at') ?? '-';

    echo str_pad($nama, 24).' baris='.str_pad((string) $baris, 6)
        .' terakhir_diubah='.$terakhir.PHP_EOL;

    if ($kolomNota) {
        $nota = $model::query()->pluck($kolomNota)->filter()->unique()->count();
        echo str_pad('', 24).' nota unik='.$nota.PHP_EOL;
    }
}

echo str_repeat('-', 64).PHP_EOL;
echo 'Tahun yang ada datanya: '
    .Periode::daftarTahun()->implode(', ').PHP_EOL;
