{{--
    Baris chip pilih TAHUN.

    Pasangan dari komponen x-bulan-chip: bulan dipilih lewat chip, tahun
    juga bisa dipilih dengan sekali klik. Chip ini tetap berupa link biasa
    supaya halaman jalan tanpa JS dan tidak mengubah cara kerja filter
    yang sudah ada (form bulan/tahun/cabang tetap seperti semula).

    Props:
      - $aksi     : URL halaman yang sedang dibuka (route index / preview).
      - $tahun    : nilai tahun aktif (string atau kosong).
      - $bulan    : nilai bulan aktif, dipertahankan saat pindah tahun.
      - $cabang   : nilai cabang aktif, dipertahankan saat pindah tahun.
      - $daftar   : daftar tahun yang tersedia (Collection / array).
--}}
@props([
    'aksi',
    'tahun' => '',
    'bulan' => '',
    'cabang' => '',
    'daftar' => [],
])

@php
    $tahunAktif = (string) ($tahun ?? '');
    $daftarTahun = collect($daftar)->filter()->unique()->sortDesc()->values();
    // Parameter yang ikut dibawa saat pindah tahun (bulan & cabang).
    $teruskan = array_filter([
        'bulan'  => $bulan,
        'cabang' => $cabang,
    ], fn ($v) => filled($v));
@endphp

<div class="mt-2.5 flex flex-wrap items-center gap-x-2 gap-y-2 border-t border-slate-200/60 pt-2.5">
    <span class="mr-0.5 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500">
        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
        </svg>
        Tahun
    </span>

    <div class="bulan-rail" role="group" aria-label="Pilih tahun">
        <a href="{{ $aksi . ($teruskan ? '?' . http_build_query($teruskan) : '') }}"
           title="Tampilkan semua tahun"
           class="bulan-chip {{ $tahunAktif === '' ? 'is-aktif' : '' }}">
            Semua
        </a>

        @foreach ($daftarTahun as $th)
            @php
                $aktif = $tahunAktif === (string) $th;
                $query = array_merge($teruskan, ['tahun' => $th]);
            @endphp
            <a href="{{ $aksi . '?' . http_build_query($query) }}"
               title="Filter tahun {{ $th }}"
               class="bulan-chip {{ $aktif ? 'is-aktif' : '' }}"
               @if ($aktif) aria-current="true" @endif>
                <svg class="bulan-cek h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
                {{ $th }}
            </a>
        @endforeach
    </div>
</div>
