<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Dashboard</h2>
            <p class="text-sm text-gray-500 mt-0.5">Selamat datang, <span class="font-medium text-blue-600">{{ auth()->user()->name }}</span></p>
        </div>
        <div class="text-right hidden sm:block">
            <p class="text-sm font-medium text-gray-700">{{ now()->translatedFormat('l') }}</p>
            <p class="text-xs text-gray-500">{{ now()->translatedFormat('d F Y') }}</p>
        </div>
    </x-slot>

    {{-- ═══════════════════════════════════════════
         KARTU STATISTIK
         ═══════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

        {{-- Total Anggota --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-shadow group">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-100 transition-colors">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-2xl font-bold text-gray-900">{{ number_format($total_anggota) }}</p>
                <p class="text-sm text-gray-500 mt-0.5">Total Anggota</p>
                <div class="flex items-center gap-1 mt-1.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                        {{ number_format($total_anggota_aktif) }} aktif
                    </span>
                </div>
            </div>
        </div>

        {{-- Total Dokumen --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-shadow group">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center flex-shrink-0 group-hover:bg-indigo-100 transition-colors">
                <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-2xl font-bold text-gray-900">{{ number_format($total_dokumen) }}</p>
                <p class="text-sm text-gray-500 mt-0.5">Total Dokumen</p>
                <div class="mt-1.5">
                    <a href="{{ route('dokumen.index') }}" class="text-xs text-indigo-600 hover:underline font-medium">Lihat semua →</a>
                </div>
            </div>
        </div>

        {{-- Total Simpanan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-shadow group">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-100 transition-colors">
                <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xl font-bold text-gray-900 truncate">
                    Rp {{ number_format($total_simpanan, 0, ',', '.') }}
                </p>
                <p class="text-sm text-gray-500 mt-0.5">Total Simpanan</p>
                <div class="mt-1.5">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('simpanan.index') }}" class="text-xs text-emerald-600 hover:underline font-medium">Lihat semua →</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Total Pinjaman --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-shadow group">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center flex-shrink-0 group-hover:bg-amber-100 transition-colors">
                <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-2xl font-bold text-gray-900">{{ number_format($total_pinjaman) }}</p>
                <p class="text-sm text-gray-500 mt-0.5">Total Pinjaman</p>
                <div class="flex items-center gap-1 mt-1.5">
                    @if($total_pinjaman_pending > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                            {{ $total_pinjaman_pending }} pending
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ALERT ANGSURAN (jika ada terlambat)
         ═══════════════════════════════════════════ --}}
    @if($angsuran_terlambat > 0)
        <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl p-4 flex items-start gap-3">
            <div class="flex-shrink-0 w-8 h-8 bg-red-100 rounded-xl flex items-center justify-center mt-0.5">
                <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold text-red-800">Perhatian: Ada Angsuran Terlambat</p>
                <p class="text-sm text-red-700 mt-0.5">
                    Terdapat <strong>{{ $angsuran_terlambat }}</strong> angsuran yang melewati jatuh tempo.
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('angsuran.index') }}" class="underline font-medium">Lihat detail →</a>
                    @endif
                </p>
            </div>
        </div>
    @endif

    {{-- ═══════════════════════════════════════════
         TABEL DATA TERBARU
         ═══════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        {{-- Dokumen Terbaru --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-indigo-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Dokumen Terbaru</h3>
                </div>
                <a href="{{ route('dokumen.index') }}"
                   class="text-xs font-medium text-blue-600 hover:text-blue-700 hover:underline transition-colors">
                    Lihat semua →
                </a>
            </div>

            @if($dokumen_terbaru->isEmpty())
                <div class="px-6 py-12 text-center">
                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-sm text-gray-500">Belum ada dokumen tersimpan</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($dokumen_terbaru as $dok)
                        <div class="flex items-center gap-3 px-6 py-3.5 hover:bg-gray-50 transition-colors">
                            <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $dok->nama_dokumen }}</p>
                                <p class="text-xs text-gray-500 truncate mt-0.5">
                                    {{ $dok->anggota->nama ?? '-' }} &bull;
                                    <span class="text-indigo-600">{{ $dok->kategoriDokumen->nama_kategori ?? '-' }}</span>
                                </p>
                            </div>
                            <div class="flex-shrink-0 text-right">
                                <p class="text-xs text-gray-400">
                                    {{ $dok->tanggal_upload?->format('d/m/Y') ?? '-' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Pinjaman Aktif --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-amber-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Pinjaman Aktif</h3>
                </div>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('pinjaman.index') }}"
                       class="text-xs font-medium text-blue-600 hover:text-blue-700 hover:underline transition-colors">
                        Lihat semua →
                    </a>
                @endif
            </div>

            @if($pinjaman_aktif->isEmpty())
                <div class="px-6 py-12 text-center">
                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm text-gray-500">Tidak ada pinjaman aktif saat ini</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($pinjaman_aktif as $pinjaman)
                        <div class="flex items-center gap-3 px-6 py-3.5 hover:bg-gray-50 transition-colors">
                            <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-amber-700 text-xs font-bold">
                                    {{ strtoupper(substr($pinjaman->anggota->nama ?? 'A', 0, 1)) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $pinjaman->anggota->nama ?? '-' }}
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $pinjaman->tanggal_disetujui?->format('d/m/Y') ?? '-' }}
                                </p>
                            </div>
                            <div class="flex-shrink-0 text-right">
                                <p class="text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}
                                </p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700 mt-0.5">
                                    Aktif
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    {{-- ═══════════════════════════════════════════
         ANGSURAN JATUH TEMPO (WIDGET)
         ═══════════════════════════════════════════ --}}
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-amber-50 rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Angsuran Jatuh Tempo</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Belum dibayar dalam 7 hari ke depan</p>
                </div>
            </div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('angsuran.index', ['status' => 'belum']) }}"
                   class="text-xs font-medium text-blue-600 hover:underline">
                    Kelola semua →
                </a>
            @endif
        </div>

        @if($angsuran_jatuh_tempo_list->isEmpty())
            <div class="px-6 py-10 text-center">
                <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-600">Tidak ada angsuran jatuh tempo</p>
                <p class="text-xs text-gray-400 mt-0.5">Semua angsuran berjalan dengan baik</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">No. Pinjaman</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">Jatuh Tempo</th>
                            <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nominal</th>
                            <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($angsuran_jatuh_tempo_list as $jt)
                            @php
                                $isOverdue = $jt->tanggal_jatuh_tempo?->isPast();
                            @endphp
                            <tr class="hover:bg-amber-50/50 transition-colors">
                                <td class="px-6 py-3.5">
                                    <p class="font-semibold text-gray-900">{{ $jt->pinjaman->anggota->nama ?? '—' }}</p>
                                    <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $jt->pinjaman->anggota->nomor_anggota ?? '' }}</p>
                                </td>
                                <td class="px-6 py-3.5">
                                    @if($jt->pinjaman)
                                        <a href="{{ route('pinjaman.show', $jt->pinjaman) }}"
                                           class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded-lg hover:bg-blue-100 transition-colors">
                                            {{ $jt->pinjaman->nomor_pinjaman }}
                                        </a>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="{{ $isOverdue ? 'text-red-600 font-semibold' : 'text-gray-700' }}">
                                        {{ $jt->tanggal_jatuh_tempo?->translatedFormat('d M Y') ?? '—' }}
                                    </span>
                                    @if ($isOverdue)
                                        <span class="block text-xs text-red-500">{{ $jt->tanggal_jatuh_tempo->diffForHumans() }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right font-semibold text-gray-900 whitespace-nowrap">
                                    Rp {{ number_format($jt->jumlah_angsuran, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                        {{ $jt->status === 'terlambat' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $jt->status === 'terlambat' ? 'Terlambat' : 'Belum Bayar' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</x-app-layout>
