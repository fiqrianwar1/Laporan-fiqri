<?php

use App\Models\LaporanOplosan;
use App\Models\RiwayatOrder;
use Illuminate\Support\Facades\DB;

$read = [];
foreach (['laporan_oplosan_oplosan', 'riwayat_orders'] as $t) {
    try {
        $rows = DB::select("SELECT * FROM `$t` LIMIT 6");
        $read[$t] = ['count' => count($rows), 'sample' => $rows];
    } catch (Throwable $e) {
        $read[$t] = ['error' => $e->getMessage()];
    }
}

echo "=== MODELS ===\n";

foreach ([LaporanOplosan::class, RiwayatOrder::class] as $m) {
    try {
        $model = new $m;
        echo $m.' table='.$model->getTable()."\n";
        echo 'count='.$model::query()->count()."\n";
    } catch (Throwable $e) {
        echo $m.' ERROR: '.$e->getMessage()."\n";
    }
}

echo "\n=== RAW SAMPLE ===\n";
echo json_encode($read, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
