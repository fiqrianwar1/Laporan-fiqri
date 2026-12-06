@extends('layouts.app')

@section('title', 'Laporan Harian Oplosan')

@php
    use App\Support\Cabang;
@endphp

@section('content')
    <div class="space-y-5">
        {{-- ================= HEADER HALAMAN ================= --}}
        <div class="hero-dash">
            <div class="relative z-10 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="min-w-0">
                    <p class="hero-meta">Rekap Harian Tinter &middot; {{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
                    <h1 class="hero-title">Laporan Harian Oplosan</h1>
                    <p class="hero-sub">Catatan tiap pekerjaan oplosan cat: unit, bahan, volume, jam kerja, dan hasil matching.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('laporan-harian.preview', request()->query()) }}" class="btn btn-outline btn-sm">
                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 10v6m0 0-3-3m3 3 3-3m2 8H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a2 2 0 0 1 1.414.586l5.414 5.414A2 2 0 0 1 19 10.414V19a2 2 0 0 1-2 2Z"/>
                        </svg>
                        Preview PDF
                    </a>
                    <a href="{{ route('laporan-harian.pdf', request()->query()) }}" class="btn btn-outline btn-sm">
                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0 4-4m-4 4-4-4M4 20h16"/>
                        </svg>
                        Download
                    </a>
                    <a href="{{ route('laporan-harian.create') }}" class="btn btn-primary btn-sm">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Baris
                    </a>
                </div>
            </div>
            <div class="kipas-hero" aria-hidden="true">
                <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
            </div>
        </div>

        {{-- ================= STATISTIK ================= --}}
        @php
            // Warna garis atas kartu statistik, mengikuti warna ikonnya.
            $aksenKartu = [
                'bg-blue-600' => '#0b5f52', 'bg-orange-500' => '#f26a21', 'bg-indigo-600' => '#3340c9',
                'bg-emerald-600' => '#059669', 'bg-violet-600' => '#7c3aed', 'bg-rose-600' => '#e11d48',
                'bg-sky-600' => '#0284c7', 'bg-slate-800' => '#1f2d29',
            ];

            $statistik = [
                [
                    'label' => 'Total Pekerjaan',
                    'nilai' => number_format($totalBaris),
                    'sub'   => 'baris laporan tercatat',
                    'warna' => 'bg-blue-600',
                    'glow'  => 'bg-blue-500/10 group-hover:bg-blue-500/20',
                    'icon'  => 'M9 17V7m6 10V7M4 4h16v16H4z',
                ],
                [
                    'label' => 'Total Volume',
                    'nilai' => number_format($totalVolume) . ' cc',
                    'sub'   => 'pemakaian bahan oplosan',
                    'warna' => 'bg-orange-500',
                    'glow'  => 'bg-amber-500/10 group-hover:bg-amber-500/20',
                    'icon'  => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2',
                ],
                [
                    'label' => 'Total Durasi',
                    'nilai' => $totalDurasi > 0 ? number_format($totalDurasi) . ' mnt' : '—',
                    'sub'   => $totalDurasi > 0 ? number_format($totalDurasi / 60, 1) . ' jam kerja oplos' : 'durasi jam belum diisi',
                    'warna' => 'bg-violet-600',
                    'glow'  => 'bg-violet-500/10 group-hover:bg-violet-500/20',
                    'icon'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                ],
                [
                    'label' => 'Matching Sama',
                    'nilai' => $persenSama . '%',
                    'sub'   => number_format($totalBaris > 0 ? round($persenSama * $totalBaris / 100) : 0) . ' dari ' . number_format($totalBaris) . ' pekerjaan',
                    'warna' => 'bg-emerald-600',
                    'glow'  => 'bg-emerald-500/10 group-hover:bg-emerald-500/20',
                    'icon'  => 'M5 13l4 4L19 7',
                ],
            ];
        @endphp
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($statistik as $kartu)
                <div class="stat-card" style="--k: {{ $aksenKartu[$kartu['warna']] ?? '#d3ded8' }}">
                    <div class="relative z-10 flex items-start gap-3.5">
                        <div class="stat-icon {{ $kartu['warna'] }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $kartu['icon'] }}"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="stat-label">{{ $kartu['label'] }}</p>
                            <p class="angka-kartu mt-1">{{ $kartu['nilai'] }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ $kartu['sub'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ================= RINCIAN PER CABANG ================= --}}
        @if ($perCabang->isNotEmpty())
            <div class="card overflow-hidden">
                <div class="card-head flex">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="card-title">Rincian per Cabang</h2>
                            <p class="card-sub">Pekerjaan, volume &amp; matching tiap cabang pada periode ini.</p>
                        </div>
                    </div>
                </div>

                {{-- Grid kartu per cabang; kalau layar sempit kartunya bisa di-geser
                     (snap-scroll) supaya tetap rapi tanpa perlu di-zoom. --}}
                <div class="flex snap-x snap-mandatory gap-4 overflow-x-auto p-4 sm:grid sm:grid-cols-2 sm:overflow-visible sm:p-5">
                    @foreach ($perCabang as $c)
                        <div class="group relative min-w-[240px] shrink-0 snap-start overflow-hidden rounded-xl border border-slate-300 bg-white p-4 transition hover:border-blue-300 hover:shadow-lg sm:min-w-0">
                            <div class="relative z-10">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-800">{{ $c['cabang'] }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-500">
                                            {{ number_format($c['baris']) }} pekerjaan &middot;
                                            {{ $c['sama'] }} matching sama
                                        </p>
                                    </div>
                                    <span class="pill pill-blue shrink-0">{{ $c['persen'] }}%</span>
                                </div>

                                <p class="angka mt-3 text-xl font-extrabold tracking-tight text-slate-900">
                                    {{ number_format($c['volume']) }} cc
                                </p>

                                <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-blue-600"
                                         style="width: {{ max($c['persen'], 2) }}%"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Bahan cat terbanyak dipisah ke kartunya sendiri supaya kartu cabang
                 di atas benar-benar bersih dan fokus. --}}
            <div class="card overflow-hidden">
                <div class="card-head flex">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-500 text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="card-title">Bahan Cat Terbanyak</h2>
                            <p class="card-sub">Bahan yang paling sering dipakai mencat pada periode ini.</p>
                        </div>
                    </div>
                    <span class="pill pill-slate">Top {{ $perBahan->count() }}</span>
                </div>
                @if ($perBahan->isEmpty())
                    <p class="px-4 py-8 text-center text-sm text-slate-400">Belum ada data bahan.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($perBahan as $b)
                            <div class="flex items-center justify-between gap-3 px-4 py-3 sm:px-5">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-800">{{ $b['bahan'] }}</p>
                                    <p class="text-[11px] text-slate-500">{{ number_format($b['jumlah']) }} kali dipakai</p>
                                </div>
                                <span class="angka shrink-0 text-sm font-extrabold text-slate-900">{{ number_format($b['volume']) }} cc</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- ================= FILTER PERIODE ================= --}}
        <div class="filter-panel">
            <div class="filter-panel-head">
                <div class="icon-badge bg-slate-800 text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 4a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v2a1 1 0 0 1-.293.707L15 12.414V19l-6 3v-9.586L3.293 6.707A1 1 0 0 1 3 6V4Z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold leading-tight text-slate-900">Filter Periode</p>
                    <p class="text-[11px] leading-tight text-slate-500">
                        {{ number_format($totalBaris) }} baris
                        @if ($cabang)
                            &middot; {{ $cabang }}
                        @endif
                    </p>
                </div>
            </div>

            <div class="filter-panel-body">
                <form method="GET" action="{{ route('laporan-harian.index') }}" class="filter-baris items-end">
                    <div>
                        <label for="bulan" class="label">Bulan</label>
                        <div class="relative">
                            <select id="bulan" name="bulan" class="input appearance-none pr-10">
                                <option value="">Semua Bulan</option>
                                @foreach (['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $val => $label)
                                    <option value="{{ $val }}" {{ (string) $bulan === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="tahun" class="label">Tahun</label>
                        <input id="tahun" type="number" name="tahun" value="{{ $tahun }}" min="2000" max="2100" placeholder="Semua" class="input">
                    </div>

                    <div>
                        <label for="cabang" class="label">Cabang / Area</label>
                        <div class="relative">
                            <select id="cabang" name="cabang" class="input appearance-none pr-10">
                                <option value="">Semua Cabang</option>
                                @foreach (Cabang::daftar() as $c)
                                    <option value="{{ $c }}" {{ $cabang === $c ? 'selected' : '' }}>{{ $c }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="btn btn-dark h-[42px] flex-1">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14Z"/>
                            </svg>
                            Terapkan
                        </button>
                        @if ($bulan || $tahun || $cabang)
                            <a href="{{ route('laporan-harian.index') }}" class="btn btn-ghost h-[42px] shrink-0">Reset</a>
                        @endif
                    </div>
                    </form>

                    <x-bulan-chip :aksi="route('laporan-harian.index')" :bulan="request('bulan')" :tahun="request('tahun')" :cabang="request('cabang')" />
                    <x-tahun-chip :aksi="route('laporan-harian.index')" :tahun="request('tahun')" :bulan="request('bulan')" :cabang="request('cabang')" :daftar="$daftarTahun" />
                </div>
        </div>

        {{-- ================= DAFTAR BARIS ================= --}}
        <div class="card overflow-hidden">
            <div class="card-head flex">
                <div>
                    <h2 class="card-title">Catatan Harian</h2>
                    <p class="card-sub">Satu tanggal = satu blok berisi semua pekerjaan oplosan cat hari itu.</p>
                </div>
                <span class="pill pill-slate">
                    {{ number_format($hariHalaman->total()) }} Hari
                    @if ($hariHalaman->lastPage() > 1)
                        &middot; hal. {{ $hariHalaman->currentPage() }}/{{ $hariHalaman->lastPage() }}
                    @endif
                </span>
            </div>
            @if ($totalBaris === 0)
                <div class="px-6 py-14">
                    <div class="mx-auto flex max-w-sm flex-col items-center text-center">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-xl bg-slate-100 text-slate-400 shadow-inner">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Belum ada catatan</h3>
                        <p class="mt-1 text-sm text-slate-500">Tidak ada data untuk filter yang dipilih.</p>
                        <a href="{{ route('laporan-harian.create') }}" class="btn btn-primary mt-5">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Baris Pertama
                        </a>
                    </div>
                </div>
            @else
                {{-- Satu tanggal = satu kartu berisi seluruh pekerjaan hari itu.
                     Rinciannya dibuka-tutup lewat tombol, dan tiap pekerjaan
                     tetap bisa diubah / dihapus dari dalam kartu. --}}
                <div class="divide-y divide-slate-100">
                    @foreach ($hariHalaman as $hari)
                        @include('laporan_harian._hari', ['hari' => $hari])
                    @endforeach
                </div>
                <x-pager :paginator="$hariHalaman" anchor="daftar-harian" />
            @endif
        </div>
    </div>
@endsection
