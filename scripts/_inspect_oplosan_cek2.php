<?php

use App\Models\LaporanOplosan;
use App\Models\RiwayatOrder;
use App\Support\Cabang;
use App\Support\NotaGrouper;

$laporans = LaporanOplosan::query()->orderBy('tanggal')->orderBy('nomor_urut')->orderBy('id')->get();

echo 'OPLOSAN rows='.$laporans->count()."\n";

$notas = NotaGrouper::withTotals(
    NotaGrouper::group($laporans, fn ($l) => $l->nomor_nota, fn ($l) => $l->no_bukti_nota),
    fn ($l) => (float) $l->harga_nota,
);

echo 'NOTA groups='.$notas->count()."\n";
echo 'Tahun distinct: '.$laporans->pluck('tanggal')->map->format('Y')->unique()->implode(', ')."\n";
echo 'Bulan distinct: '.$laporans->pluck('tanggal')->map->format('Y-m')->unique()->implode(', ')."\n";
echo 'Cabang distinct: '.$laporans->pluck('cabang_area')->unique()->implode(' | ')."\n";
echo 'Total harga = '.number_format($notas->sum('total'), 2, ',', '.')."\n";

echo "\n--- Nota per cabang (kunci mentah) ---\n";
foreach (Cabang::daftar() as $c) {
    $jumlah = $notas->filter(fn ($n) => $n['items']->first()->cabang_area === $c)->count();
    echo "[$c] nota=$jumlah\n";
}

echo "\n--- Contoh 10 nota ---\n";
foreach ($notas->take(10) as $n) {
    echo $n['tanggal']->format('d/m/Y').' | '.$n['nomor'].' | items='.$n['jumlahItem']
        .' | cabang='.$n['items']->first()->cabang_area
        .' | total='.number_format($n['total'], 0, ',', '.')."\n";
}

echo "\n--- Nota dengan campuran cabang ---\n";
$campur = $notas->filter(fn ($n) => $n['items']->pluck('cabang_area')->unique()->count() > 1);
echo 'jumlah='.$campur->count()."\n";
foreach ($campur->take(5) as $n) {
    echo $n['tanggal']->format('d/m/Y').' | '.$n['nomor'].' | '.$n['items']->pluck('cabang_area')->unique()->implode(' + ')."\n";
}

echo "\n--- Nota dengan plat campuran ---\n";
$platCampur = $notas->filter(fn ($n) => $n['items']->pluck('no_plat')->unique()->count() > 1);
echo 'jumlah='.$platCampur->count()."\n";

echo "\n--- RIWAYAT ORDER ---\n";
$orders = RiwayatOrder::query()->get();
echo 'rows='.$orders->count()."\n";
echo 'Tahun: '.$orders->pluck('tanggal')->map->format('Y')->unique()->implode(', ')."\n";
echo 'Cabang: '.$orders->pluck('cabang_area')->unique()->implode(' | ')."\n";
echo 'total_baris null='.$orders->whereNull('total_baris')->count()."\n";
echo 'Total belanja='.number_format($orders->sum(fn ($o) => (float) $o->total_item), 2, ',', '.')."\n";
echo 'Total qty='.$orders->sum('qty')."\n";
