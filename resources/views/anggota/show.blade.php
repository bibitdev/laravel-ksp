<x-app-layout>
    <x-slot name="title">Detail Anggota — {{ $anggota->nama }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('anggota.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Detail Anggota</h2>
                <p class="text-sm text-gray-500 mt-0.5">Informasi lengkap data keanggotaan</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('anggota.edit', $anggota) }}"
               id="btn-edit-anggota"
               class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <form method="POST"
                  action="{{ route('anggota.destroy', $anggota) }}"
                  id="form-hapus-anggota"
                  onsubmit="return confirm('Hapus anggota {{ addslashes($anggota->nama) }}? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        id="btn-hapus-anggota"
                        class="inline-flex items-center gap-2 bg-white hover:bg-red-50 border border-gray-200 hover:border-red-300 text-gray-600 hover:text-red-600 text-sm font-medium px-4 py-2.5 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus
                </button>
            </form>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-5">

        {{-- ═══════════════════════════════════
             PROFIL CARD
             ═══════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Banner --}}
            <div class="h-24 bg-gradient-to-r from-blue-600 to-blue-700"></div>

            <div class="px-6 pb-6">
                {{-- Avatar --}}
                <div class="flex items-end justify-between -mt-10 mb-4">
                    <div class="relative">
                        @if ($anggota->foto)
                            <img src="{{ Storage::url($anggota->foto) }}"
                                 alt="{{ $anggota->nama }}"
                                 class="w-20 h-20 rounded-2xl object-cover border-4 border-white shadow-md">
                        @else
                            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-400 to-blue-600 border-4 border-white shadow-md flex items-center justify-center">
                                <span class="text-white text-3xl font-bold">
                                    {{ strtoupper(substr($anggota->nama, 0, 1)) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Status Badge --}}
                    <div class="mt-12">
                        @if ($anggota->status === 'aktif')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse inline-block"></span>
                                Anggota Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold bg-gray-100 text-gray-500">
                                <span class="w-2 h-2 rounded-full bg-gray-400 inline-block"></span>
                                Non-aktif
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Nama & Nomor --}}
                <h1 class="text-xl font-bold text-gray-900">{{ $anggota->nama }}</h1>
                <div class="flex items-center gap-2 mt-1">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-mono font-semibold">
                        {{ $anggota->nomor_anggota }}
                    </span>
                    <span class="text-gray-400 text-sm">•</span>
                    <span class="text-sm text-gray-500">{{ $anggota->pekerjaan ?? 'Pekerjaan tidak dicantumkan' }}</span>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             STATISTIK
             ═══════════════════════════════════ --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            {{-- Total Simpanan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Simpanan</p>
                    <p class="text-lg font-bold text-gray-900 mt-0.5 truncate">
                        Rp {{ number_format($totalSimpanan, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $anggota->simpanans_count }} transaksi</p>
                </div>
            </div>

            {{-- Total Pinjaman --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Pinjaman</p>
                    <p class="text-lg font-bold text-gray-900 mt-0.5 truncate">
                        Rp {{ number_format($totalPinjaman, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $anggota->pinjamans_count }} pinjaman
                        @if($pinjamanAktif > 0)
                            &bull; <span class="text-amber-600 font-medium">{{ $pinjamanAktif }} aktif</span>
                        @endif
                    </p>
                </div>
            </div>

            {{-- Total Dokumen --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Dokumen</p>
                    <p class="text-lg font-bold text-gray-900 mt-0.5">
                        {{ number_format($anggota->dokumens_count) }}
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">dokumen tersimpan</p>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             RINGKASAN SIMPANAN PER JENIS
             ═══════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Ringkasan Simpanan</h3>
                </div>
                <a href="{{ route('simpanan.index', ['anggota_id' => $anggota->id]) }}"
                   class="text-xs font-medium text-blue-600 hover:underline">
                    Lihat semua →
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-y lg:divide-y-0 divide-gray-100">
                {{-- Pokok --}}
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                        <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wide">Pokok</p>
                    </div>
                    <p class="text-lg font-bold text-gray-900 truncate">
                        Rp {{ number_format($rekapSimpanan['pokok'], 0, ',', '.') }}
                    </p>
                    @if($rekapSimpanan['pokok'] == 0)
                        <p class="text-xs text-gray-400 mt-0.5">Belum ada</p>
                    @endif
                </div>

                {{-- Wajib --}}
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-500 inline-block"></span>
                        <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wide">Wajib</p>
                    </div>
                    <p class="text-lg font-bold text-gray-900 truncate">
                        Rp {{ number_format($rekapSimpanan['wajib'], 0, ',', '.') }}
                    </p>
                    @if($rekapSimpanan['wajib'] == 0)
                        <p class="text-xs text-gray-400 mt-0.5">Belum ada</p>
                    @endif
                </div>

                {{-- Sukarela --}}
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>
                        <p class="text-xs font-semibold text-amber-600 uppercase tracking-wide">Sukarela</p>
                    </div>
                    <p class="text-lg font-bold text-gray-900 truncate">
                        Rp {{ number_format($rekapSimpanan['sukarela'], 0, ',', '.') }}
                    </p>
                    @if($rekapSimpanan['sukarela'] == 0)
                        <p class="text-xs text-gray-400 mt-0.5">Belum ada</p>
                    @endif
                </div>

                {{-- Total --}}
                <div class="p-5 bg-gray-50/60">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600 inline-block"></span>
                        <p class="text-xs font-bold text-blue-600 uppercase tracking-wide">Total</p>
                    </div>
                    <p class="text-lg font-bold text-gray-900 truncate">
                        Rp {{ number_format($rekapSimpanan['total'], 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $anggota->simpanans_count }} transaksi</p>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             RINGKASAN PINJAMAN
             ═══════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-amber-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Ringkasan Pinjaman</h3>
                </div>
                <a href="{{ route('pinjaman.index', ['search' => $anggota->nomor_anggota]) }}"
                   class="text-xs font-medium text-blue-600 hover:underline">
                    Lihat semua →
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-y lg:divide-y-0 divide-gray-100">
                {{-- Pinjaman Aktif --}}
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>
                        <p class="text-xs font-semibold text-amber-600 uppercase tracking-wide">Aktif</p>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $ringkasanPinjaman['aktif'] }}
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">pinjaman berjalan</p>
                </div>

                {{-- Total Nominal --}}
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-500 inline-block"></span>
                        <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Total Nominal</p>
                    </div>
                    <p class="text-lg font-bold text-gray-900 truncate">
                        Rp {{ number_format($ringkasanPinjaman['totalNominal'], 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">akumulasi semua pinjaman</p>
                </div>

                {{-- Total Sisa --}}
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-400 inline-block"></span>
                        <p class="text-xs font-semibold text-red-500 uppercase tracking-wide">Sisa Pinjaman</p>
                    </div>
                    <p class="text-lg font-bold text-gray-900 truncate">
                        Rp {{ number_format($ringkasanPinjaman['sisaTotal'], 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">belum terbayar</p>
                </div>

                {{-- Status Terakhir --}}
                <div class="p-5 bg-gray-50/60">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-gray-400 inline-block"></span>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Status Terakhir</p>
                    </div>
                    @php
                        $statusTerakhir = $ringkasanPinjaman['statusTerakhir'];
                        $badgeCfg = match($statusTerakhir) {
                            'pending'   => ['bg-yellow-100 text-yellow-700', 'Pending'],
                            'disetujui' => ['bg-amber-100 text-amber-700', 'Berjalan'],
                            'ditolak'   => ['bg-red-100 text-red-700', 'Ditolak'],
                            'lunas'     => ['bg-emerald-100 text-emerald-700', 'Lunas'],
                            default     => ['bg-gray-100 text-gray-500', '—'],
                        };
                    @endphp
                    @if ($statusTerakhir)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeCfg[0] }}">
                            {{ $badgeCfg[1] }}
                        </span>
                        <p class="text-xs text-gray-400 mt-2">pinjaman terakhir</p>
                    @else
                        <p class="text-sm text-gray-400 mt-1">Belum ada</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             DATA LENGKAP
             ═══════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Data Pribadi --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-indigo-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Data Pribadi</h3>
                </div>

                <dl class="space-y-3.5">
                    <div class="flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">NIK</dt>
                        <dd class="text-sm font-mono font-semibold text-gray-800 text-right">{{ $anggota->nik }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Jenis Kelamin</dt>
                        <dd class="text-sm font-medium text-gray-800 text-right">
                            {{ $anggota->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Tempat & Tgl Lahir</dt>
                        <dd class="text-sm font-medium text-gray-800 text-right">
                            {{ $anggota->tempat_lahir }},
                            {{ $anggota->tanggal_lahir?->translatedFormat('d F Y') ?? '—' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">No. Telepon</dt>
                        <dd class="text-sm font-medium text-gray-800 text-right">{{ $anggota->telepon }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Pekerjaan</dt>
                        <dd class="text-sm font-medium text-gray-800 text-right">{{ $anggota->pekerjaan ?? '—' }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5">
                        <dt class="text-sm text-gray-500 mb-1.5">Alamat</dt>
                        <dd class="text-sm font-medium text-gray-800 leading-relaxed">{{ $anggota->alamat }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Data Keanggotaan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Data Keanggotaan</h3>
                </div>

                <dl class="space-y-3.5">
                    <div class="flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Nomor Anggota</dt>
                        <dd>
                            <span class="font-mono text-sm font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg">
                                {{ $anggota->nomor_anggota }}
                            </span>
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Tanggal Bergabung</dt>
                        <dd class="text-sm font-semibold text-gray-800">
                            {{ $anggota->tanggal_bergabung?->translatedFormat('d F Y') ?? '—' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Lama Bergabung</dt>
                        <dd class="text-sm font-semibold text-gray-800">
                            @if($anggota->tanggal_bergabung)
                                {{ $anggota->tanggal_bergabung->diffForHumans(null, true) }}
                            @else
                                —
                            @endif
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Status</dt>
                        <dd>
                            @if ($anggota->status === 'aktif')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400 inline-block"></span>
                                    Non-aktif
                                </span>
                            @endif
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500">Diinput</dt>
                        <dd class="text-sm text-gray-600 text-right">
                            {{ $anggota->created_at?->translatedFormat('d F Y, H:i') ?? '—' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500">Diperbarui</dt>
                        <dd class="text-sm text-gray-600 text-right">
                            {{ $anggota->updated_at?->translatedFormat('d F Y, H:i') ?? '—' }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             QUICK LINKS
             ═══════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Data Terkait</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <a href="{{ route('simpanan.index') }}"
                   class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-100 hover:border-emerald-200 hover:bg-emerald-50 transition-all group">
                    <div class="w-9 h-9 bg-emerald-50 group-hover:bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Simpanan</p>
                        <p class="text-xs text-gray-400">{{ $anggota->simpanans_count }} transaksi</p>
                    </div>
                </a>

                <a href="{{ route('pinjaman.index') }}"
                   class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-100 hover:border-amber-200 hover:bg-amber-50 transition-all group">
                    <div class="w-9 h-9 bg-amber-50 group-hover:bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Pinjaman</p>
                        <p class="text-xs text-gray-400">{{ $anggota->pinjamans_count }} pinjaman</p>
                    </div>
                </a>

                <a href="{{ route('dokumen.index') }}"
                   class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-100 hover:border-indigo-200 hover:bg-indigo-50 transition-all group">
                    <div class="w-9 h-9 bg-indigo-50 group-hover:bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Dokumen</p>
                        <p class="text-xs text-gray-400">{{ $anggota->dokumens_count }} dokumen</p>
                    </div>
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
