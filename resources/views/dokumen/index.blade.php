<x-app-layout>
    <x-slot name="title">Dokumen</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Pengarsipan Dokumen</h2>
            <p class="text-sm text-gray-500 mt-0.5">Kelola seluruh dokumen anggota KSP DGRJ</p>
        </div>
        <a href="{{ route('dokumen.create') }}"
           id="btn-upload-dokumen"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            Upload Dokumen
        </a>
    </x-slot>

    {{-- ═══════════════════════════════════
         FILTER & SEARCH
         ═══════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
        <form method="GET" action="{{ route('dokumen.index') }}" id="form-filter-dokumen">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

                {{-- Search nama/nomor --}}
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           id="search-dokumen"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama / nomor dokumen..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>

                {{-- Filter Kategori --}}
                <div>
                    <select id="filter-kategori"
                            name="kategori_id"
                            class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Anggota --}}
                <div>
                    <select id="filter-anggota"
                            name="anggota_id"
                            class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                        <option value="">Semua Anggota</option>
                        @foreach ($anggotas as $ang)
                            <option value="{{ $ang->id }}" {{ request('anggota_id') == $ang->id ? 'selected' : '' }}>
                                [{{ $ang->nomor_anggota }}] {{ $ang->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="flex gap-2">
                    <button type="submit"
                            id="btn-filter"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Cari
                    </button>
                    @if(request()->hasAny(['search', 'kategori_id', 'anggota_id']))
                        <a href="{{ route('dokumen.index') }}"
                           id="btn-reset"
                           class="inline-flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════
         TABEL DOKUMEN
         ═══════════════════════════════════ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Info hasil --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <p class="text-sm text-gray-500">
                Menampilkan
                <span class="font-semibold text-gray-800">{{ $dokumens->firstItem() ?? 0 }}</span>–<span class="font-semibold text-gray-800">{{ $dokumens->lastItem() ?? 0 }}</span>
                dari <span class="font-semibold text-gray-800">{{ $dokumens->total() }}</span> dokumen
            </p>
            <span class="text-xs text-gray-400">Hal. {{ $dokumens->currentPage() }} / {{ $dokumens->lastPage() }}</span>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">No. Dokumen</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Dokumen</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Kategori</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Anggota</th>
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Tgl Upload</th>
                        <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($dokumens as $dok)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            {{-- No. Dokumen --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-mono font-semibold">
                                    {{ $dok->nomor_dokumen }}
                                </span>
                            </td>

                            {{-- Nama + tipe file --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    {{-- Ikon tipe file --}}
                                    @php
                                        $ext = strtolower($dok->tipe_file ?? '');
                                        $iconColor = match($ext) {
                                            'pdf'          => 'bg-red-100 text-red-600',
                                            'jpg', 'jpeg', 'png' => 'bg-green-100 text-green-600',
                                            'doc', 'docx'  => 'bg-blue-100 text-blue-600',
                                            default        => 'bg-gray-100 text-gray-500',
                                        };
                                    @endphp
                                    <div class="w-9 h-9 rounded-xl {{ $iconColor }} flex items-center justify-center flex-shrink-0 text-xs font-bold uppercase">
                                        {{ strtoupper($ext) ?: '?' }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $dok->nama_dokumen }}</p>
                                        @if ($dok->deskripsi)
                                            <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $dok->deskripsi }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Kategori --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    {{ $dok->kategoriDokumen->nama_kategori ?? '—' }}
                                </span>
                            </td>

                            {{-- Anggota --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-900">{{ $dok->anggota->nama ?? '—' }}</p>
                                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $dok->anggota->nomor_anggota ?? '' }}</p>
                            </td>

                            {{-- Tgl Upload --}}
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600 text-sm">
                                {{ $dok->tanggal_upload?->format('d/m/Y') ?? '—' }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1">
                                    {{-- Preview --}}
                                    <a href="{{ route('dokumen.preview', $dok) }}"
                                       id="btn-preview-{{ $dok->id }}"
                                       title="Preview"
                                       target="_blank"
                                       class="p-2 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    {{-- Detail --}}
                                    <a href="{{ route('dokumen.show', $dok) }}"
                                       id="btn-detail-{{ $dok->id }}"
                                       title="Detail"
                                       class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </a>

                                    {{-- Download --}}
                                    <a href="{{ route('dokumen.download', $dok) }}"
                                       id="btn-download-{{ $dok->id }}"
                                       title="Download"
                                       class="p-2 rounded-lg text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('dokumen.edit', $dok) }}"
                                       id="btn-edit-{{ $dok->id }}"
                                       title="Edit"
                                       class="p-2 rounded-lg text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    {{-- Hapus --}}
                                    <form method="POST"
                                          action="{{ route('dokumen.destroy', $dok) }}"
                                          id="form-hapus-{{ $dok->id }}"
                                          onsubmit="return confirm('Hapus dokumen \'{{ addslashes($dok->nama_dokumen) }}\'? File juga akan dihapus dari server.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                id="btn-hapus-{{ $dok->id }}"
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 font-medium">Tidak ada dokumen ditemukan</p>
                                    <p class="text-gray-400 text-sm mt-1">
                                        @if(request()->hasAny(['search', 'kategori_id', 'anggota_id']))
                                            Coba ubah filter pencarian.
                                            <a href="{{ route('dokumen.index') }}" class="text-blue-600 hover:underline">Reset filter</a>
                                        @else
                                            Belum ada dokumen yang diarsipkan.
                                        @endif
                                    </p>
                                    @unless(request()->hasAny(['search', 'kategori_id', 'anggota_id']))
                                        <a href="{{ route('dokumen.create') }}"
                                           class="mt-4 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                            </svg>
                                            Upload Dokumen Pertama
                                        </a>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($dokumens->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $dokumens->links() }}
            </div>
        @endif
    </div>

</x-app-layout>
