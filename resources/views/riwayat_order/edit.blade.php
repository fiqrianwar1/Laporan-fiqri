@extends('layouts.app')

@section('title', 'Edit Riwayat Order')

@section('content')
<div class="mx-auto max-w-4xl space-y-5">
    {{-- Header: bentuknya sama dengan halaman Tambah, hanya beda warna badge. --}}
    <div class="hero-dash">
        <div class="relative z-10 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div class="min-w-0">
                <p class="hero-meta">Mode Edit &middot; {{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
                <h1 class="hero-title">Edit Riwayat Order</h1>
                <p class="hero-sub">Perbarui data pembelian bahan dan consumable.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('riwayat-order.index') }}" class="btn btn-outline btn-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
        <div class="kipas-hero" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
        </div>
    </div>

    @if ($saudaraNota->isNotEmpty())
        {{-- Pengingat item lain di nota yang sama: supaya nomor urut tidak tertukar. --}}
        <div class="rounded-xl border border-indigo-100 bg-indigo-50/60 p-4">
            <p class="text-xs font-bold text-indigo-700">
                Nota ini berisi {{ $saudaraNota->count() + 1 }} item
            </p>
            <ul class="mt-2 space-y-1 text-xs text-slate-600">
                @foreach ($saudaraNota as $lain)
                    <li class="flex items-center justify-between gap-3">
                        <span class="truncate">
                            <span class="font-bold text-slate-500">#{{ $lain->nomor_urut ?? '-' }}</span>
                            {{ $lain->nama_barang }}
                        </span>
                        <span class="shrink-0 font-semibold text-slate-700">{{ number_format($lain->qty) }} {{ $lain->satuan }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('riwayat-order.update', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Informasi order --}}
        <div class="form-card">
            <div class="form-card-head">
                <div class="stat-icon bg-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a3 3 0 0 1 6 0M9 5h6"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="card-title">Informasi Order</h2>
                    <p class="card-sub">Semua item dengan No. Bukti Faktur yang sama akan digabung jadi satu nota.</p>
                </div>
            </div>

            <div class="form-card-body">
                <div class="sm:col-span-2">
                    <label for="cabang_area" class="label">Cabang / Area <span class="text-rose-500">*</span></label>
                    <select id="cabang_area" name="cabang_area" class="input">
                        @foreach (\App\Support\Cabang::daftar() as $cabang)
                            <option value="{{ $cabang }}" {{ old('cabang_area', $order->cabang_area) === $cabang ? 'selected' : '' }}>
                                {{ $cabang }}
                            </option>
                        @endforeach
                    </select>
                    @error('cabang_area') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tanggal" class="label">Tanggal <span class="text-rose-500">*</span></label>
                    <input id="tanggal" type="date" name="tanggal"
                           value="{{ old('tanggal', $order->tanggal->format('Y-m-d')) }}" class="input">
                    @error('tanggal') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="no_bukti_faktur" class="label">No. Bukti Faktur <span class="text-rose-500">*</span></label>
                    <input id="no_bukti_faktur" type="text" name="no_bukti_faktur"
                           value="{{ old('no_bukti_faktur', $order->no_bukti_faktur) }}"
                           placeholder="Contoh: WPJ.260905001" class="input">
                    <p class="mt-1.5 text-xs text-slate-400">Item lain dengan nomor ini akan ikut jadi satu nota.</p>
                    @error('no_bukti_faktur') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nomor_urut" class="label">Nomor Urut Item</label>
                    <input id="nomor_urut" type="number" min="1" step="1" name="nomor_urut"
                           value="{{ old('nomor_urut', $order->nomor_urut) }}" placeholder="1" class="input">
                    <p class="mt-1.5 text-xs text-slate-400">Urutan barang di dalam nota (biasanya sesuai faktur).</p>
                    @error('nomor_urut') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Detail barang --}}
        <div class="form-card">
            <div class="form-card-head">
                <div class="stat-icon bg-emerald-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Zm-8 0V4m0 0 2 2m-2-2-2 2"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="card-title">Detail Barang</h2>
                    <p class="card-sub">Masukkan material yang dibeli beserta kuantitasnya.</p>
                </div>
            </div>

            <div class="form-card-body">
                <div>
                    <label for="kode_barang" class="label">Kode Barang <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="kode_barang" type="text" name="kode_barang"
                           value="{{ old('kode_barang', $order->kode_barang) }}"
                           placeholder="Contoh: MAT-001" class="input">
                    @error('kode_barang') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nama_barang" class="label">Nama Barang / Material <span class="text-rose-500">*</span></label>
                    <input id="nama_barang" type="text" name="nama_barang"
                           value="{{ old('nama_barang', $order->nama_barang) }}"
                           placeholder="Contoh: Thinner, Primer, Amplas" class="input">
                    @error('nama_barang') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="qty" class="label">Qty <span class="text-rose-500">*</span></label>
                    <input id="qty" type="number" min="0" step="1" name="qty"
                           value="{{ old('qty', $order->qty) }}" placeholder="0" class="input">
                    @error('qty') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="satuan" class="label">Satuan <span class="text-rose-500">*</span></label>
                    <input id="satuan" type="text" name="satuan" value="{{ old('satuan', $order->satuan) }}"
                           placeholder="ROL / GLN / PCS / LTR / TIN" class="input uppercase">
                    <p class="mt-1.5 text-xs text-slate-400">Gunakan satuan yang sesuai dengan barang.</p>
                    @error('satuan') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Harga --}}
        <div class="form-card">
            <div class="form-card-head">
                <div class="stat-icon bg-orange-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 10v-2"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="card-title">Harga &amp; Diskon</h2>
                    <p class="card-sub">Atur harga satuan dan potongan pembelian.</p>
                </div>
            </div>

            <div class="form-card-body"
                 x-data="hitungDiskon({{ (float) old('harga_satuan', $order->harga_satuan) }}, {{ (int) old('qty', $order->qty) }}, {{ (float) old('diskon_persen', $order->diskon_persen) }})">
                <div x-data="rupiahInput({{ (float) old('harga_satuan', $order->harga_satuan) }})"
                     x-effect="$dispatch('harga-diubah', { nilai })">
                    <label for="harga_satuan" class="label">Harga Satuan (Rp) <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-sm font-medium text-slate-400">Rp</span>
                        <input id="harga_satuan" type="text" inputmode="numeric" autocomplete="off" x-model="tampil"
                               placeholder="0" class="input pl-10">
                        <input type="hidden" name="harga_satuan" :value="nilai">
                    </div>
                    <p class="mt-1.5 text-xs text-slate-400">Ketik angka saja, pemisah ribuan otomatis ditambahkan.</p>
                    @error('harga_satuan') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="diskon_persen" class="label">Diskon <span class="font-normal text-slate-400">(%)</span></label>
                    <div class="relative">
                        <input id="diskon_persen" type="number" min="0" max="100" step="0.01" name="diskon_persen"
                               value="{{ old('diskon_persen', $order->diskon_persen) }}" x-model.number="diskon"
                               placeholder="0" class="input pr-10">
                        <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-sm font-medium text-slate-400">%</span>
                    </div>
                    @error('diskon_persen') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Ringkasan hitungan: nominal diskon & total setelah potongan. --}}
                <div class="sm:col-span-2 rounded-lg bg-slate-50/80 px-4 py-3 text-xs text-slate-600 ring-1 ring-slate-200/70">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span>Total sebelum diskon: <span class="angka-kecil font-bold text-slate-800" x-text="rupiah(totalKotor)"></span></span>
                        <span>Nominal diskon: <span class="angka-kecil font-bold text-emerald-600" x-text="rupiah(nominalDiskon)"></span></span>
                        <span>Total setelah diskon: <span class="angka-kecil font-bold text-slate-900" x-text="rupiah(totalAkhir)"></span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bukti --}}
        <div class="form-card">
            <div class="form-card-head">
                <div class="stat-icon bg-violet-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16.5V5a2 2 0 0 1 2-2h8.586A2 2 0 0 1 16 3.586L20.414 8A2 2 0 0 1 21 9.414V19a2 2 0 0 1-2 2H8m-4-4 4 4m0-4v4"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="card-title">Bukti Faktur</h2>
                    <p class="card-sub">Kosongkan bila tidak ingin mengganti foto yang sudah tersimpan.</p>
                </div>
            </div>

            <div class="p-4 sm:p-5">
                @if ($order->foto_faktur)
                    <div class="mb-4 flex flex-col gap-3 rounded-lg border border-blue-100 bg-blue-50/50 p-3.5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-blue-100 bg-white text-blue-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5Z M13 3v6h6"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Foto faktur saat ini</p>
                                <p class="text-xs text-slate-500">Upload file baru untuk menggantinya.</p>
                            </div>
                        </div>
                        <a href="{{ Storage::url($order->foto_faktur) }}" target="_blank"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-white px-3.5 py-2 text-xs font-semibold text-blue-600 shadow-sm ring-1 ring-blue-100 transition hover:bg-blue-50">
                            Lihat Foto
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4m-3-7 5 5m0 0V4m0 5h-5"/>
                            </svg>
                        </a>
                    </div>
                @endif

                <label for="foto_faktur"
                       class="group flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300/80 bg-white/50 px-6 py-8 text-center transition hover:border-blue-400 hover:bg-white">
                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm ring-1 ring-slate-200 transition-colors group-hover:text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V4m0 0L8 8m4-4 4 4M5 20h14"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-700">Pilih foto faktur</p>
                    <p class="mt-1 text-xs text-slate-400">JPG, JPEG, PNG atau format gambar lainnya</p>
                    <input id="foto_faktur" type="file" name="foto_faktur" accept="image/*" class="hidden">
                </label>
                <p id="file-name" class="mt-2 hidden text-xs font-bold text-blue-600"></p>
                @error('foto_faktur') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Aksi --}}
        <div class="form-actions">
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="hidden text-xs font-medium text-slate-500 sm:block">
                    Pastikan data yang diperbarui sudah benar sebelum disimpan.
                </p>
                <div class="flex w-full gap-3 sm:w-auto">
                    <a href="{{ route('riwayat-order.index') }}" class="btn btn-outline flex-1 sm:flex-none">Batal</a>
                    <button type="submit" class="btn btn-primary flex-1 sm:flex-none">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Tampilkan nama file yang dipilih supaya pengguna yakin fotonya masuk.
document.getElementById('foto_faktur')?.addEventListener('change', function () {
    const fileName = document.getElementById('file-name');
    if (!fileName) return;

    if (this.files?.length) {
        fileName.textContent = `File dipilih: ${this.files[0].name}`;
        fileName.classList.remove('hidden');
    } else {
        fileName.classList.add('hidden');
    }
});
</script>
@endsection