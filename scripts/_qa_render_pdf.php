<?php

use App\Http\Controllers\LaporanOplosanController;
use App\Http\Controllers\RiwayatOrderController;
use App\Models\LaporanOplosan;
use App\Models\RiwayatOrder;
use App\Support\Cabang;
use App\Support\NotaGrouper;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

$dir = storage_path('app/_qa-pdf');
if (! is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$cases = [
    'oplosan-semua' => [
        new Request([]),
        fn ($r) => app(LaporanOplosanController::class)->exportPdf($r),
        'laporan_oplosan.pdf',
    ],
    'oplosan-sept' => [
        new Request(['bulan' => '9', 'tahun' => '2026']),
        fn ($r) => app(LaporanOplosanController::class)->exportPdf($r),
        'laporan_oplosan.pdf',
    ],
    'riwayat-semua' => [
        new Request([]),
        fn ($r) => app(RiwayatOrderController::class)->exportPdf($r),
        'riwayat_order.pdf',
    ],
];

foreach ($cases as $nama => [$request, $cb, $view]) {
    $mulai = microtime(true);

    try {
        $laporans = LaporanOplosan::query()->get();
        $orders = RiwayatOrder::query()->get();

        $notas = NotaGrouper::withTotals(
            NotaGrouper::group($laporans, fn ($l) => $l->nomor_nota, fn ($l) => $l->no_bukti_nota),
            fn ($l) => (float) $l->harga_nota,
        );
        $bagian = Cabang::kelompokkanNota($notas);

        $data = [
            'notas' => $notas,
            'bagian' => $bagian,
            'orders' => $orders,
            'totalOplosan' => $laporans->count(),
            'totalCc' => $laporans->sum('qty_cc'),
            'totalBiaya' => $laporans->sum('harga_nota'),
            'totalBelanja' => $orders->sum(fn ($o) => (float) $o->total_item),
            'namaBulan' => null,
            'tahun' => '2026',
            'cabang' => null,
        ];

        $pdf = Pdf::loadView($view, $data)->setPaper('a4', 'landscape');
        $pdf->setOption('isPhpEnabled', true);
        $output = $pdf->output();

        $file = $dir.DIRECTORY_SEPARATOR.$nama.'.pdf';
        file_put_contents($file, $output);

        echo str_pad($nama, 20).' OK  halaman='.$pdf->getDomPDF()->getCanvas()->get_page_count()
            .'  ukuran='.round(strlen($output) / 1024).'KB  waktu='.round(microtime(true) - $mulai, 1)."s  -> $file\n";
    } catch (Throwable $e) {
        echo str_pad($nama, 20).' ERROR '.get_class($e).': '.$e->getMessage()."\n";
    }
}
