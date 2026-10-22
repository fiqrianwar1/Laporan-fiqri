@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')

@php
    $logoUrl = \App\Support\Logo::ada() ? asset('images/' . basename(\App\Support\Logo::path())) : null;
@endphp

{{-- ===== Panel kiri: branding ===== --}}
<div class="brand-pane hidden lg:flex lg:w-1/2 flex-col justify-between p-12 xl:p-16 text-white">
    <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white p-1">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo WTJ" class="h-full w-full object-contain">
            @else
                <span class="font-display text-xl font-extrabold text-[color:var(--phthalo)]">W</span>
            @endif
        </div>
        <div>
            <p class="font-display text-lg font-bold leading-tight">Warna Tanjung Jaya</p>
            <p class="text-xs text-white/70">Laporan Fiqri</p>
        </div>
    </div>

    <div>
        <h1 class="font-display max-w-lg text-4xl font-extrabold leading-[1.08] tracking-tight xl:text-5xl">
            Laporan oplosan cat, rapi dari unit sampai PDF.
        </h1>
        <p class="mt-5 max-w-md text-base leading-relaxed text-white/75">
            Catat tinting per unit, pantau riwayat order, dan cetak laporan dari satu tempat.
        </p>

        <ul class="mt-8 space-y-3 text-sm text-white/90">
            @foreach ([
                'Input laporan oplosan per unit kendaraan',
                'Riwayat order tercatat rapi dan mudah dicari',
                'Preview dan ekspor PDF sekali klik',
            ] as $point)
                <li class="flex items-center gap-3">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-sm bg-[color:var(--cadmium)]"></span>
                    {{ $point }}
                </li>
            @endforeach
        </ul>
    </div>

    <div>
        <div class="kipas" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
        </div>
        <p class="mt-5 text-xs text-white/55">© {{ date('Y') }} Warna Tanjung Jaya. Semua hak dilindungi.</p>
    </div>
</div>

{{-- ===== Panel kanan: form login ===== --}}
<div class="auth-pane flex w-full items-center justify-center px-5 py-10 sm:px-8 lg:w-1/2">
    <div class="w-full max-w-md">

        {{-- Header versi mobile --}}
        <div class="mb-8 text-center lg:hidden">
            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-xl border border-[color:var(--garis)] bg-white p-1.5">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo WTJ" class="h-full w-full object-contain">
                @else
                    <span class="font-display text-2xl font-extrabold text-[color:var(--phthalo)]">W</span>
                @endif
            </div>
            <h1 class="font-display text-xl font-bold">Warna Tanjung Jaya</h1>
            <p class="mt-0.5 text-sm text-[color:var(--tinta-lembut)]">Laporan Fiqri · Sistem Laporan Oplosan</p>
        </div>

        <div class="auth-card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-bold tracking-tight">Masuk</h2>
            <p class="mb-6 mt-1 text-sm text-[color:var(--tinta-lembut)]">Pilih peranmu, lalu masukkan akun.</p>

            {{-- Pilihan peran: saling menggantikan --}}
            <div class="mb-4 grid grid-cols-2 gap-3" role="radiogroup" aria-label="Pilih peran">
                <button type="button" data-role="tinter" role="radio" aria-checked="true" aria-label="Peran tinter: bikin laporan"
                        class="role-btn is-active">
                    <span class="role-check">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span class="role-ico">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </span>
                    <p class="text-sm font-bold">Bikin Laporan</p>
                    <p class="mt-0.5 text-xs text-[color:var(--tinta-lembut)]">Isi dan kelola data</p>
                </button>

                <button type="button" data-role="manajer" role="radio" aria-checked="false" aria-label="Peran manajer: cek laporan"
                        class="role-btn">
                    <span class="role-check">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span class="role-ico">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </span>
                    <p class="text-sm font-bold">Cek Laporan</p>
                    <p class="mt-0.5 text-xs text-[color:var(--tinta-lembut)]">Manajer · lihat saja</p>
                </button>
            </div>

            {{-- Info mode terpilih --}}
            <div id="roleInfo" data-role="tinter" class="mb-5 flex items-center gap-2 rounded-lg px-3 py-2.5 text-xs font-medium text-[color:var(--tinta-lembut)]">
                <span id="roleDot" class="h-2 w-2 shrink-0 rounded-full"></span>
                <span id="roleInfoText">Mode: Bikin Laporan (bisa isi data)</span>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                @if ($errors->any())
                    <div class="flex items-start gap-2.5 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg style="width:1.125rem;height:1.125rem" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                               placeholder="nama@warnatanjungjaya.com"
                               class="field field-ikon" style="padding-left: 2.75rem;" autocomplete="username">
                    </div>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold">Password</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg style="width:1.125rem;height:1.125rem" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input type="password" name="password" id="password" required
                               placeholder="Masukkan password"
                               class="field field-ikon field-ikon-akhir" style="padding-left: 2.75rem; padding-right: 2.75rem;" autocomplete="current-password">
                        <button type="button" onclick="togglePassword()" aria-label="Tampilkan password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition-colors hover:text-slate-700">
                            <svg id="eyeIcon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eyeOffIcon" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="flex cursor-pointer select-none items-center gap-2 text-sm text-[color:var(--tinta-lembut)]">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-[color:var(--phthalo)] focus:ring-[color:var(--phthalo)]/30">
                    Ingat saya
                </label>

                <button type="submit" class="btn-masuk inline-flex w-full items-center justify-center gap-2 px-6 py-3 text-sm font-semibold">
                    Masuk
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-[color:var(--tinta-lembut)] lg:hidden">© {{ date('Y') }} Warna Tanjung Jaya</p>
    </div>
</div>

@push('scripts')
<script>
    const roleInfo = document.getElementById('roleInfo');
    const roleInfoText = document.getElementById('roleInfoText');
    const roleLabels = {
        tinter: 'Mode: Bikin Laporan (bisa isi data)',
        manajer: 'Mode: Cek Laporan (hanya melihat)',
    };

    function selectRole(btn) {
        document.querySelectorAll('.role-btn').forEach(b => {
            b.classList.remove('is-active');
            b.setAttribute('aria-checked', 'false');
        });

        btn.classList.add('is-active');
        btn.setAttribute('aria-checked', 'true');

        // Warna titik penanda diatur lewat CSS berdasarkan data-role.
        roleInfo.dataset.role = btn.dataset.role;
        roleInfoText.textContent = roleLabels[btn.dataset.role];
    }

    document.querySelectorAll('.role-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            selectRole(btn);
            document.getElementById('email')?.focus();
        });
    });

    function togglePassword() {
        const input = document.getElementById('password');
        const eye = document.getElementById('eyeIcon');
        const eyeOff = document.getElementById('eyeOffIcon');
        const show = input.type === 'password';

        input.type = show ? 'text' : 'password';
        eye.classList.toggle('hidden', show);
        eyeOff.classList.toggle('hidden', !show);
    }

    document.addEventListener('DOMContentLoaded', () => {
        selectRole(document.querySelector('.role-btn[data-role="tinter"]'));
    });
</script>
@endpush
@endsection
