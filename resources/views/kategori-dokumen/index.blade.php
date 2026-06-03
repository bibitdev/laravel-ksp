<x-app-layout>
    <x-slot name="title">Kategori Dokumen</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Kategori Dokumen</h2>
            <p class="text-sm text-gray-500 mt-0.5">Kelola kategori pengarsipan dokumen KSP DGRJ</p>
        </div>
        <a href="{{ route('kategori-dokumen.create') }}"
           id="btn-tambah-kategori"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kategori
        </a>
    </x-slot>

    <div class="max-w-4xl mx-auto">

        {{-- ═══════════════════════════════════
             TABEL KATEGORI
             ═══════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <p class="text-sm text-gray-500">
                    Total <span class="font-semibold text-gray-800">{{ $kategoris->total() }}</span> kategori
                </p>
                <span class="text-xs text-gray-400">Hal. {{ $kategoris->currentPage() }} / {{ $kategoris->lastPage() }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Kategori</th>
                            <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Keterangan</th>
                            <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Jumlah Dokumen</th>
                            <th class="text-center px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($kategoris as $kat)
                            <tr class="hover:bg-gray-50/80 transition-colors group">
                                {{-- Nama Kategori --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-indigo-50 group-hover:bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                        </div>
                                        <span class="font-semibold text-gray-900">{{ $kat->nama_kategori }}</span>
                                    </div>
                                </td>

                                {{-- Keterangan --}}
                                <td class="px-6 py-4 text-gray-500 max-w-xs">
                                    <p class="line-clamp-2">{{ $kat->keterangan ?? '—' }}</p>
                                </td>

                                {{-- Jumlah Dokumen --}}
                                <td class="px-6 py-4 text-center">
                                    @if ($kat->dokumens_count > 0)
                                        <a href="{{ route('dokumen.index', ['kategori_id' => $kat->id]) }}"
                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 hover:bg-blue-200 transition-colors">
                                            {{ $kat->dokumens_count }}
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-400">
                                            0
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        {{-- Edit --}}
                                        <a href="{{ route('kategori-dokumen.edit', $kat) }}"
                                           id="btn-edit-kategori-{{ $kat->id }}"
                                           title="Edit"
                                           class="p-2 rounded-lg text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>

                                        {{-- Hapus --}}
                                        <form method="POST"
                                              action="{{ route('kategori-dokumen.destroy', $kat) }}"
                                              id="form-hapus-kategori-{{ $kat->id }}"
                                              onsubmit="return confirm('Hapus kategori \'{{ addslashes($kat->nama_kategori) }}\'?\nKategori yang masih memiliki dokumen tidak dapat dihapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    id="btn-hapus-kategori-{{ $kat->id }}"
                                                    title="Hapus"
                                                    class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all"
                                                    {{ $kat->dokumens_count > 0 ? 'disabled' : '' }}>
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
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 font-medium">Belum ada kategori dokumen</p>
                                        <p class="text-gray-400 text-sm mt-1">Tambahkan kategori untuk mulai mengarsipkan dokumen.</p>
                                        <a href="{{ route('kategori-dokumen.create') }}"
                                           class="mt-4 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            Tambah Kategori Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($kategoris->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                    {{ $kategoris->links() }}
                </div>
            @endif
        </div>

        {{-- ═══════════════════════════════════
             INFO BOX
             ═══════════════════════════════════ --}}
        <div class="mt-5 bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <p class="text-sm text-blue-700">
                Kategori yang masih memiliki dokumen <strong>tidak dapat dihapus</strong>.
                Tombol hapus akan dinonaktifkan otomatis. Pindahkan atau hapus dokumen terlebih dahulu sebelum menghapus kategori.
            </p>
        </div>

    </div>
</x-app-layout>
