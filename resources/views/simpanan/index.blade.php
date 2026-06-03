<x-app-layout>
    <x-slot name="title">Simpanan</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Transaksi Simpanan</h2>
            <p class="text-sm text-gray-500 mt-0.5">Kelola seluruh transaksi simpanan anggota KSP DGRJ</p>
        </div>
        <a href="{{ route('simpanan.create') }}"
           id="btn-tambah-simpanan"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Simpanan
        </a>
    </x-slot>

    {{-- ═══════════════════════════════════
         WIDGET STATISTIK
         ═══════════════════════════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        {{-- Total --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</p>
            </div>
            <p class="text-xl font-bold text-gray-900 truncate">Rp {{ number_format($statistik['total'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Semua jenis simpanan</p>
        </div>

        {{-- Pokok --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Pokok</p>
            </div>
            <p class="text-xl font-bold text-gray-900 truncate">Rp {{ number_format($statistik['pokok'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Simpanan pokok</p>
        </div>

        {{-- Wajib --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Wajib</p>
            </div>
            <p class="text-xl font-bold text-gray-900 truncate">Rp {{ number_format($statistik['wajib'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Simpanan wajib</p>
        </div>

        {{-- Sukarela --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Sukarela</p>
            </div>
            <p class="text-xl font-bold text-gray-900 truncate">Rp {{ number_format($statistik['sukarela'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Simpanan sukarela</p>
        </div>
    </div>

    {{-- ═══════════════════════════════════
         FILTER & SEARCH
         ═══════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
        <form method="GET" action="{{ route('simpanan.index') }}" id="form-filter-simpanan">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">

                {{-- Search anggota --}}
                <div class="relative lg:col-span-2">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           id="search-anggota"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama / nomor anggota..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>

                {{-- Filter Jenis --}}
                <div>
                    <select id="filter-jenis"
                            name="jenis"
                            class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                        <option value="">Semua Jenis</option>
                        <option value="pokok"    {{ request('jenis') === 'pokok'    ? 'selected' : '' }}>Pokok</option>
                        <option value="wajib"    {{ request('jenis') === 'wajib'    ? 'selected' : '' }}>Wajib</option>
                        <option value="sukarela" {{ request('jenis') === 'sukarela' ? 'selected' : '' }}>Sukarela</option>
                    </select>
                </div>

                {{-- Filter Tanggal --}}
                <div>
                    <input type="date"
                           id="filter-dari"
                           name="dari"
                           value="{{ request('dari') }}"
                           title="Dari tanggal"
                           class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <input type="date"
                           id="filter-sampai"
                           name="sampai"
                           value="{{ request('sampai') }}"
                           title="Sampai tanggal"
                           class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
            </div>

            <div class="flex items-center gap-2 mt-3">
                <button type="submit"
                        id="btn-filter"
                        class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Filter
                </button>
                @if ($hasFilter)
                    <a href="{{ route('simpanan.index') }}"
                       id="btn-reset"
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

    {{-- ═══════════════════════════════════
         TABEL SIMPANAN
         ═══════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <p class="text-sm text-gray-500">
                Menampilkan
                <span class="font-semibold text-gray-800">{{ $simpanans->firstItem() ?? 0 }}</span>–<span class="font-semibold text-gray-800">{{ $simpanans->lastItem() ?? 0 }}</span>
                dari <span class="font-semibold text-gray-800">{{ $simpanans->total() }}</span> transaksi
            </p>
            <span class="text-xs text-gray-400">Hal. {{ $simpanans->currentPage() }} / {{ $simpanans->lastPage() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Anggota</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Jenis Simpanan</th>
                        <th class="text-right px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Tanggal</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Keterangan</th>
                        <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($simpanans as $s)
                        @php
                            $badgeColor = match($s->jenis_simpanan) {
                                'pokok'    => 'bg-emerald-100 text-emerald-700',
                                'wajib'    => 'bg-indigo-100 text-indigo-700',
                                'sukarela' => 'bg-amber-100 text-amber-700',
                                default    => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            {{-- Anggota --}}
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $s->anggota->nama ?? '—' }}</p>
                                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $s->anggota->nomor_anggota ?? '' }}</p>
                            </td>

                            {{-- Jenis --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                    {{ ucfirst($s->jenis_simpanan) }}
                                </span>
                            </td>

                            {{-- Jumlah --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <span class="font-semibold text-gray-900">
                                    Rp {{ number_format($s->jumlah, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600 text-sm">
                                {{ $s->tanggal_simpan?->format('d/m/Y') ?? '—' }}
                            </td>

                            {{-- Keterangan --}}
                            <td class="px-6 py-4 text-gray-500 max-w-xs">
                                <p class="line-clamp-1">{{ $s->keterangan ?? '—' }}</p>
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1">
                                    {{-- Detail --}}
                                    <a href="{{ route('simpanan.show', $s) }}"
                                       id="btn-detail-{{ $s->id }}"
                                       title="Detail"
                                       class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('simpanan.edit', $s) }}"
                                       id="btn-edit-{{ $s->id }}"
                                       title="Edit"
                                       class="p-2 rounded-lg text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    {{-- Hapus --}}
                                    <form method="POST"
                                          action="{{ route('simpanan.destroy', $s) }}"
                                          id="form-hapus-{{ $s->id }}"
                                          onsubmit="return confirm('Hapus transaksi simpanan Rp {{ number_format($s->jumlah, 0, ',', '.') }} milik {{ addslashes($s->anggota->nama ?? '') }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                id="btn-hapus-{{ $s->id }}"
                                                title="Hapus"
                                                class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 font-medium">Tidak ada transaksi simpanan</p>
                                    <p class="text-gray-400 text-sm mt-1">
                                        @if ($hasFilter)
                                            Tidak ada hasil untuk filter tersebut.
                                            <a href="{{ route('simpanan.index') }}" class="text-blue-600 hover:underline">Reset filter</a>
                                        @else
                                            Belum ada transaksi simpanan yang dicatat.
                                        @endif
                                    </p>
                                    @unless ($hasFilter)
                                        <a href="{{ route('simpanan.create') }}"
                                           class="mt-4 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            Catat Simpanan Pertama
                                        </a>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($simpanans->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $simpanans->links() }}
            </div>
        @endif
    </div>

</x-app-layout>
