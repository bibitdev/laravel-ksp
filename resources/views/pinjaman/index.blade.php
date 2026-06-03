<x-app-layout>
    <x-slot name="title">Pinjaman</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Manajemen Pinjaman</h2>
            <p class="text-sm text-gray-500 mt-0.5">Kelola pengajuan dan data pinjaman anggota KSP DGRJ</p>
        </div>
        <a href="{{ route('pinjaman.create') }}"
           id="btn-tambah-pinjaman"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Ajukan Pinjaman
        </a>
    </x-slot>

    {{-- ═══════════════════════════════════
         WIDGET STATISTIK
         ═══════════════════════════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        {{-- Total Pinjaman --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</p>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($statistik['total']) }}</p>
            <p class="text-xs text-gray-400 mt-1">Semua pengajuan</p>
        </div>

        {{-- Aktif (Disetujui) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Berjalan</p>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($statistik['aktif']) }}</p>
            <p class="text-xs text-gray-400 mt-1">Pinjaman disetujui</p>
        </div>

        {{-- Lunas --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Lunas</p>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($statistik['lunas']) }}</p>
            <p class="text-xs text-gray-400 mt-1">Telah dilunasi</p>
        </div>

        {{-- Outstanding --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-red-600 uppercase tracking-wider">Outstanding</p>
            </div>
            <p class="text-xl font-bold text-gray-900 truncate">Rp {{ number_format($statistik['outstanding'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Sisa belum terbayar</p>
        </div>
    </div>

    {{-- ═══════════════════════════════════
         FILTER
         ═══════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
        <form method="GET" action="{{ route('pinjaman.index') }}" id="form-filter-pinjaman">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="relative sm:col-span-2">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="search" name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama / nomor anggota..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <select id="filter-status" name="status"
                            class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                        <option value="">Semua Status</option>
                        <option value="pending"    {{ request('status') === 'pending'    ? 'selected' : '' }}>Pending</option>
                        <option value="disetujui"  {{ request('status') === 'disetujui'  ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak"    {{ request('status') === 'ditolak'    ? 'selected' : '' }}>Ditolak</option>
                        <option value="lunas"      {{ request('status') === 'lunas'      ? 'selected' : '' }}>Lunas</option>
                    </select>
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
                    <a href="{{ route('pinjaman.index') }}" id="btn-reset"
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
         TABEL
         ═══════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <p class="text-sm text-gray-500">
                Menampilkan
                <span class="font-semibold text-gray-800">{{ $pinjamans->firstItem() ?? 0 }}</span>–<span class="font-semibold text-gray-800">{{ $pinjamans->lastItem() ?? 0 }}</span>
                dari <span class="font-semibold text-gray-800">{{ $pinjamans->total() }}</span> pinjaman
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">No. Pinjaman</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Anggota</th>
                        <th class="text-right px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Nominal</th>
                        <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Tenor</th>
                        <th class="text-right px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Angsuran/Bln</th>
                        <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($pinjamans as $p)
                        @php
                            $statusCfg = match($p->status) {
                                'pending'   => ['bg-yellow-100 text-yellow-700', 'Pending'],
                                'disetujui' => ['bg-amber-100 text-amber-700',  'Berjalan'],
                                'ditolak'   => ['bg-red-100 text-red-700',      'Ditolak'],
                                'lunas'     => ['bg-emerald-100 text-emerald-700','Lunas'],
                                default     => ['bg-gray-100 text-gray-600', ucfirst($p->status)],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded-lg">
                                    {{ $p->nomor_pinjaman }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $p->anggota->nama ?? '—' }}</p>
                                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $p->anggota->nomor_anggota ?? '' }}</p>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <span class="font-semibold text-gray-900">Rp {{ number_format($p->jumlah_pinjaman, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap text-gray-600">
                                {{ $p->tenor_bulan }} bln
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <span class="font-medium text-gray-800">Rp {{ number_format($p->angsuran_per_bulan, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusCfg[0] }}">
                                    {{ $statusCfg[1] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('pinjaman.show', $p) }}" id="btn-detail-{{ $p->id }}" title="Detail"
                                       class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('pinjaman.edit', $p) }}" id="btn-edit-{{ $p->id }}" title="Edit"
                                       class="p-2 rounded-lg text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('pinjaman.destroy', $p) }}"
                                          id="form-hapus-{{ $p->id }}"
                                          onsubmit="return confirm('Hapus pinjaman {{ $p->nomor_pinjaman }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" id="btn-hapus-{{ $p->id }}" title="Hapus"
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
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 font-medium">Tidak ada data pinjaman</p>
                                    <p class="text-gray-400 text-sm mt-1">
                                        @if ($hasFilter) Tidak ada hasil untuk filter tersebut.
                                            <a href="{{ route('pinjaman.index') }}" class="text-blue-600 hover:underline">Reset filter</a>
                                        @else Belum ada pengajuan pinjaman. @endif
                                    </p>
                                    @unless ($hasFilter)
                                        <a href="{{ route('pinjaman.create') }}"
                                           class="mt-4 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            Ajukan Pinjaman
                                        </a>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pinjamans->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $pinjamans->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
