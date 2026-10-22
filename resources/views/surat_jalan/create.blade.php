@extends('layouts.app')

@section('title', 'Tambah Surat Jalan')

@section('content')
<div class="mx-auto max-w-4xl space-y-5">
    <div class="hero-dash">
        <div class="relative z-10 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div class="min-w-0">
                <p class="hero-meta">Tambah Data &middot; {{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
                <h1 class="hero-title">Tambah Surat Jalan</h1>
                <p class="hero-sub">Catat satu barang yang dikirim: nomor surat, tujuan, barang, kemasan, dan jumlahnya.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('surat-jalan.index') }}" class="btn btn-outline btn-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
        <div class="kipas-hero" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
        </div>
    </div>

    <form action="{{ route('surat-jalan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        @include('surat_jalan._form', [
            'data' => [],
            'tombol' => 'Simpan Surat Jalan',
        ])
    </form>
</div>
@endsection
