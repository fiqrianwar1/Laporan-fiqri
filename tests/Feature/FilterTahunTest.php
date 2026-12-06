<?php

use App\Models\LaporanOplosan;
use App\Models\RiwayatOrder;
use App\Models\SuratJalan;
use App\Models\User;
use App\Support\Periode;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

/**
 * Chip pilih tahun: harus muncul di semua halaman laporan, berisi tahun
 * yang benar-benar ada datanya, dan benar-benar menyaring data.
 */
test('chip tahun berisi tahun yang ada di data, urut dari terbaru', function () {
    foreach (['2024-03-01', '2026-09-01'] as $i => $tanggal) {
        LaporanOplosan::create([
            'tanggal' => $tanggal,
            'no_plat' => 'DA 100'.$i.' XY',
            'kode_warna_unit' => 'White',
            'no_bukti_nota' => 'INV-'.$i,
            'rincian_bahan' => 'Tinting',
            'qty_cc' => 100,
            'harga_nota' => 100000,
        ]);
    }

    $tahun = Periode::daftarTahun()->all();

    expect($tahun)->toContain(2024, 2026)
        ->and($tahun)->toBe(collect($tahun)->sortDesc()->values()->all());
});

test('halaman laporan menampilkan chip tahun dan bisa menyaring per tahun', function () {
    $tinter = User::factory()->create(['role' => 'tinter']);

    foreach ([['2024-05-01', 'NOTA-LAMA'], ['2026-09-01', 'NOTA-BARU']] as [$tanggal, $nomor]) {
        LaporanOplosan::create([
            'tanggal' => $tanggal,
            'no_plat' => 'DA 1234 XY',
            'kode_warna_unit' => 'Super White 040',
            'no_bukti_nota' => $nomor,
            'rincian_bahan' => 'Tinting',
            'qty_cc' => 100,
            'harga_nota' => 100000,
        ]);
    }

    RiwayatOrder::create([
        'tanggal' => '2025-01-10',
        'no_bukti_faktur' => 'FAKTUR-2025',
        'nama_barang' => 'Thinner',
        'qty' => 1,
        'satuan' => 'GLN',
        'harga_satuan' => 10000,
        'diskon_persen' => 0,
    ]);

    SuratJalan::create([
        'tanggal' => '2026-10-02',
        'nomor_surat' => 'SJ-001',
        'nama_barang' => 'Cat',
        'jumlah' => 2,
    ]);

    // Chip tahun muncul di halaman daftar tiap modul.
    foreach (['laporan-oplosan.index', 'riwayat-order.index', 'laporan-harian.index', 'surat-jalan.index'] as $route) {
        actingAs($tinter)->get(route($route))
            ->assertOk()
            ->assertSee('aria-label="Pilih tahun"', escape: false)
            ->assertSee('Filter tahun 2024', escape: false)
            ->assertSee('Filter tahun 2026', escape: false);
    }

    // Tahun dari modul lain ikut muncul (2025 hanya ada di riwayat order).
    actingAs($tinter)->get(route('laporan-oplosan.index'))
        ->assertOk()
        ->assertSee('Filter tahun 2025', escape: false);

    // Menyaring per tahun benar-benar mempersempit data.
    actingAs($tinter)->get(route('laporan-oplosan.index', ['tahun' => 2024]))
        ->assertOk()
        ->assertSee('NOTA-LAMA')
        ->assertDontSee('NOTA-BARU');

    actingAs($tinter)->get(route('laporan-oplosan.index', ['tahun' => 2026]))
        ->assertOk()
        ->assertSee('NOTA-BARU')
        ->assertDontSee('NOTA-LAMA');
});

test('chip tahun juga ada di dashboard, preview PDF, dan halaman manajer', function () {
    $tinter = User::factory()->create(['role' => 'tinter']);
    $manajer = User::factory()->create(['role' => 'manajer']);

    LaporanOplosan::create([
        'tanggal' => '2024-07-01',
        'no_plat' => 'DA 5555 XY',
        'kode_warna_unit' => 'Black',
        'no_bukti_nota' => 'INV-2024',
        'rincian_bahan' => 'Tinting',
        'qty_cc' => 50,
        'harga_nota' => 50000,
    ]);

    actingAs($tinter)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('aria-label="Pilih tahun"', escape: false);

    actingAs($tinter)->get(route('laporan-oplosan.preview'))
        ->assertOk()
        ->assertSee('aria-label="Pilih tahun"', escape: false);

    actingAs($manajer)->get(route('manajer.laporan-oplosan'))
        ->assertOk()
        ->assertSee('aria-label="Pilih tahun"', escape: false)
        ->assertSee('Filter tahun 2024', escape: false);
});
