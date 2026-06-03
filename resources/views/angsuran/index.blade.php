<x-app-layout>
    <x-slot name="title">Angsuran</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Pembayaran Angsuran</h2>
            <p class="text-sm text-gray-500 mt-0.5">Pantau tagihan dan pembayaran angsuran pinjaman</p>
        </div>
        <a href="{{ route('angsuran.create') }}"
           id="btn-catat-pembayaran"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Catat Pembayaran
        </a>
    </x-slot>

    {{-- ═══════ WIDGET STATISTIK ═══════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        {{-- Total Terbayar --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Total Terbayar</p>
            </div>
            <p class="text-lg font-bold text-gray-900 truncate">Rp {{ number_format($statistik['totalTerbayar'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ number_format($statistik['sudah']) }} angsuran lunas</p>
        </div>

        {{-- Pembayaran Bulan Ini --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Bulan Ini</p>
            </div>
            <p class="text-lg font-bold text-gray-900 truncate">Rp {{ number_format($statistik['bulanIni'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ now()->translatedFormat('F Y') }}</p>
        </div>

        {{-- Pinjaman Aktif --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Belum/Terlambat</p>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($statistik['belum'] + $statistik['terlambat']) }}</p>
            <p class="text-xs text-gray-400 mt-1">
                {{ $statistik['terlambat'] > 0 ? number_format($statistik['terlambat']) . ' terlambat' : 'Tidak ada tunggakan' }}
            </p>
        </div>

        {{-- Pinjaman Lunas --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Pinjaman Lunas</p>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($statistik['pinjamanLunas']) }}</p>
            <p class="text-xs text-gray-400 mt-1">dari {{ number_format($statistik['pinjamanAktif'] + $statistik['pinjamanLunas']) }} total pinjaman</p>
        </div>
    </div>

    {{-- ═══════ FILTER ═══════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
        <form method="GET" action="{{ route('angsuran.index') }}" id="form-filter-angsuran">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="relative sm:col-span-2">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="search" name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nomor pinjaman / nama anggota..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <select id="filter-status" name="status"
                            class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-white transition-all">
                        <option value="">Semua Status</option>
                        <option value="belum"     {{ request('status') === 'belum'     ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="sudah"     {{ request('status') === 'sudah'     ? 'selected' : '' }}>Sudah Bayar</option>
                        <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <div>
                    <input type="date" id="dari" name="dari"
                           value="{{ request('dari') }}"
                           class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                           placeholder="Dari tanggal">
                </div>
            </div>
            <div class="flex gap-2 mt-3">
                <button type="submit" id="btn-filter"
                        class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Filter
                </button>
                @if ($hasFilter)
                    <a href="{{ route('angsuran.index') }}" id="btn-reset"
                       class="inline-flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ═══════ TABEL ═══════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <p class="text-sm text-gray-500">
                Menampilkan
                <span class="font-semibold text-gray-800">{{ $angsurans->firstItem() ?? 0 }}</span>–<span class="font-semibold text-gray-800">{{ $angsurans->lastItem() ?? 0 }}</span>
                dari <span class="font-semibold text-gray-800">{{ $angsurans->total() }}</span> angsuran
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">No. Pinjaman</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Anggota</th>
                        <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Ke-</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Tgl Bayar</th>
                        <th class="text-right px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Jatuh Tempo</th>
                        <th class="text-right px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tagihan</th>
                        <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($angsurans as $angsuran)
                        @php
                            $statusCfg = match($angsuran->status) {
                                'sudah'     => ['bg-emerald-100 text-emerald-700', 'Lunas'],
                                'terlambat' => ['bg-red-100 text-red-700',         'Terlambat'],
                                default     => ['bg-gray-100 text-gray-600',        'Belum'],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($angsuran->pinjaman)
                                    <a href="{{ route('pinjaman.show', $angsuran->pinjaman) }}"
                                       class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded-lg hover:bg-blue-100 transition-colors">
                                        {{ $angsuran->pinjaman->nomor_pinjaman }}
                                    </a>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $angsuran->pinjaman->anggota->nama ?? '—' }}</p>
                                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $angsuran->pinjaman->anggota->nomor_anggota ?? '' }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                    {{ $angsuran->ke_angsuran }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                {{ $angsuran->tanggal_angsuran?->translatedFormat('d M Y') ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap text-gray-600">
                                {{ $angsuran->tanggal_jatuh_tempo?->format('d/m/Y') ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <span class="font-semibold text-gray-900">Rp {{ number_format($angsuran->jumlah_angsuran + $angsuran->denda, 0, ',', '.') }}</span>
                                @if ($angsuran->denda > 0)
                                    <span class="block text-xs text-red-500">+denda Rp {{ number_format($angsuran->denda, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusCfg[0] }}">
                                    {{ $statusCfg[1] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('angsuran.show', $angsuran) }}"
                                       id="btn-detail-{{ $angsuran->id }}" title="Detail"
                                       class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </a>
                                    @if ($angsuran->status === 'belum' || $angsuran->status === 'terlambat')
                                        <a href="{{ route('angsuran.create', ['pinjaman_id' => $angsuran->pinjaman_id]) }}"
                                           id="btn-bayar-{{ $angsuran->id }}" title="Bayar"
                                           class="p-2 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    @if ($angsuran->status === 'sudah')
                                        <form method="POST" action="{{ route('angsuran.destroy', $angsuran) }}"
                                              id="form-batal-{{ $angsuran->id }}"
                                              onsubmit="return confirm('Batalkan pembayaran angsuran ke-{{ $angsuran->ke_angsuran }} ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" id="btn-batal-{{ $angsuran->id }}" title="Batalkan Pembayaran"
                                                    class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 font-medium">Tidak ada data angsuran</p>
                                    <p class="text-gray-400 text-sm mt-1">
                                        @if ($hasFilter)
                                            Tidak ada hasil untuk filter tersebut.
                                            <a href="{{ route('angsuran.index') }}" class="text-blue-600 hover:underline">Reset filter</a>
                                        @else
                                            Belum ada jadwal angsuran. Setujui pinjaman untuk membuat jadwal.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($angsurans->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $angsurans->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
