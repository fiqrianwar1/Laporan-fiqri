{{--
    Satu tanggal laporan harian oplosan (dipakai di halaman index).

    Bentuknya mengikuti kartu nota di laporan oplosan: kepala berisi tanggal,
    cabang, jumlah pekerjaan & volume, lalu rincian pekerjaan hari itu dibuka
    lewat tombol. Tiap pekerjaan tetap bisa diubah / dihapus dari sini.
--}}
@php
    use App\Support\Tanggal;

    // Cabang tiap pekerjaan bisa beda; yang ditonjolkan cabang pertamanya.
    $cabangHari = $hari['items']->pluck('cabang_area')->filter()->unique()->values();

    // Platnya dirangkum di kepala kartu supaya unit hari itu terlihat sekilas.
    $platHari = $hari['items']->pluck('plat_nomor')->filter()->unique()->values();
    $platRingkas = $platHari->take(3)->implode(' · ')
        . ($platHari->count() > 3 ? ' +' . ($platHari->count() - 3) . ' lainnya' : '');

    $persenSama = $hari['jumlahItem'] > 0
        ? round(($hari['sama'] / $hari['jumlahItem']) * 100)
        : 0;
@endphp

<div class="bg-white transition hover:bg-slate-50/60 {{ $loop->first ? '' : 'border-t border-slate-200/60' }}">
    <div class="flex flex-wrap items-center gap-3 px-4 py-4 sm:px-5">
        {{-- Tanggal ditulis sebagai angka besar + bulan kecil, biar tanggal 1
             langsung ketahuan tanpa harus dibaca panjang. --}}
        <div class="flex h-11 w-11 shrink-0 flex-col items-center justify-center rounded-lg bg-blue-600 text-white">
            <span class="text-base font-extrabold leading-none">{{ $hari['tanggal']?->format('d') ?? '—' }}</span>
            <span class="text-[9px] font-semibold uppercase leading-tight">{{ $hari['tanggal']?->translatedFormat('M') }}</span>
        </div>

        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-bold text-slate-800">{{ Tanggal::panjang($hari['tanggal']) }}</p>
            <p class="truncate text-[11px] text-slate-500">
                <span class="font-bold text-blue-600">{{ $hari['jumlahItem'] }} pekerjaan</span>
                &middot; {{ number_format($hari['volume']) }} cc
                @if ($platRingkas)
                    &middot; {{ $platRingkas }}
                @endif
            </p>
            @if ($cabangHari->isNotEmpty())
                <span class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-700 ring-1 ring-blue-100">
                    <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                    </svg>
                    {{ $cabangHari->implode(', ') }}
                </span>
            @endif
        </div>

        <div class="shrink-0 text-right">
            <p class="angka text-base font-extrabold text-slate-900">{{ number_format($hari['volume']) }} cc</p>
            <p class="text-[11px] text-slate-500">
                @if ($hari['durasi'] > 0)
                    {{ number_format($hari['durasi']) }} mnt &middot;
                @endif
                <span class="{{ $persenSama === 100 ? 'font-bold text-emerald-600' : 'font-semibold text-amber-600' }}">
                    {{ $persenSama }}% sama
                </span>
            </p>
        </div>
    </div>

    {{-- Tombol buka/tutup rincian pekerjaan hari ini. Rinciannya berupa tabel
         (sama seperti rincian nota di laporan oplosan), dan Edit/Hapus ada di
         kolom Aksi paling kanan. --}}
    <details class="group">
        <summary class="btn-detail cursor-pointer list-none marker:hidden">
            <span class="transition group-open:rotate-90">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
                </svg>
            </span>
            <span class="group-open:hidden">Buka rincian pekerjaan ({{ $hari['jumlahItem'] }})</span>
            <span class="hidden group-open:inline">Tutup rincian pekerjaan</span>
        </summary>

        {{-- Tabel dibuat pas selebar kartu (table-fixed + lebar kolom persen),
             jadi di layar lebar tidak ada scroll samping. overflow-x-auto
             cuma jaring pengaman untuk layar yang sangat sempit. --}}
        <div class="table-wrap overflow-x-auto overscroll-x-contain">
            <table class="table-item table-fixed">
                <colgroup>
                    <col style="width: 4%">
                    <col style="width: 14%">
                    <col style="width: 15%">
                    <col style="width: 19%">
                    <col style="width: 9%">
                    <col style="width: 13%">
                    <col style="width: 9%">
                    <col style="width: 17%">
                </colgroup>
                <thead>
                    <tr>
                        <th class="td-no">#</th>
                        <th>Kode Warna</th>
                        <th>Plat / Tipe</th>
                        <th>Bahan</th>
                        <th class="text-right">Volume</th>
                        <th>Jam / Durasi</th>
                        <th>Matching</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hari['items'] as $baris)
                        @php
                            $warnaMatching = [
                                'Sama'  => 'pill-emerald',
                                'Mirip' => 'pill-amber',
                                'Beda'  => 'pill-rose',
                            ][$baris->hasil_matching] ?? 'pill-slate';
                        @endphp
                        <tr>
                            <td class="td-no">{{ $loop->iteration }}</td>
                            <td class="break-words font-semibold text-slate-800">{{ $baris->kode_warna ?: '—' }}</td>
                            <td class="break-words">
                                <p class="font-semibold text-slate-800">{{ $baris->plat_nomor ?: '—' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $baris->tipe_mobil ?: '—' }}</p>
                            </td>
                            <td class="break-words">
                                <p class="font-semibold text-slate-800">{{ $baris->bahan_cat ?: '—' }}</p>
                                @if ($baris->keterangan)
                                    <p class="text-[11px] text-slate-400">{{ $baris->keterangan }}</p>
                                @endif
                            </td>
                            <td class="text-right"><span class="angka-kecil text-slate-700">{{ number_format($baris->volume_cc) }} cc</span></td>
                            <td>
                                <p class="whitespace-nowrap">
                                    {{ $baris->jam_dibuat ? \Illuminate\Support\Str::of($baris->jam_dibuat)->substr(0, 5) : '—' }}
                                    @if ($baris->jam_selesai)
                                        &rarr; {{ \Illuminate\Support\Str::of($baris->jam_selesai)->substr(0, 5) }}
                                    @endif
                                </p>
                                @if ($baris->durasi_menit !== null)
                                    <p class="text-[11px] text-slate-400">{{ $baris->durasi_menit }} mnt</p>
                                @endif
                            </td>
                            <td><span class="pill {{ $warnaMatching }}">{{ $baris->hasil_matching }}</span></td>
                            <td>
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('laporan-harian.edit', $baris) }}"
                                       class="btn-act whitespace-nowrap bg-amber-50 text-amber-700 hover:bg-amber-100" title="Edit baris ini">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('laporan-harian.destroy', $baris) }}" method="POST"
                                          onsubmit="return confirm('Hapus baris laporan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-act whitespace-nowrap bg-rose-50 text-rose-600 hover:bg-rose-100" title="Hapus baris ini">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-7 0v12a1 1 0 001 1h6a1 1 0 001-1V7"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        {{-- 4 kolom sebelum Volume (#, Kode, Plat/Tipe, Bahan). --}}
                        <td colspan="4" class="angka-label border-t-2 border-slate-200 text-right">
                            Total Hari Ini
                        </td>
                        {{-- Volume + Jam + Matching digabung supaya angka total tidak terpotong. --}}
                        <td colspan="3" class="border-t-2 border-slate-200 text-right">
                            <span class="angka-total">{{ number_format($hari['volume']) }} cc</span>
                            @if ($hari['durasi'] > 0)
                                <span class="angka-kecil ml-2">&middot; {{ number_format($hari['durasi']) }} mnt</span>
                            @endif
                        </td>
                        {{-- Kolom Aksi dikosongkan. --}}
                        <td class="border-t-2 border-slate-200"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </details>
</div>