<x-app-layout>
    <x-slot name="title">Jaminan</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Data Jaminan</h2>
            <p class="text-sm text-gray-500 mt-0.5">Kelola dokumen dan informasi jaminan pinjaman</p>
        </div>
        <a href="{{ route('jaminan.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
            Tambah Jaminan
        </a>
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
        <form method="GET" action="{{ route('jaminan.index') }}">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari jaminan / anggota..."
                       class="sm:col-span-2 w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                <input type="text" name="jenis" value="{{ request('jenis') }}" placeholder="Jenis jaminan"
                       class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div class="flex items-center gap-2 mt-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl">Filter</button>
                @if ($hasFilter)
                    <a href="{{ route('jaminan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-xl">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 text-sm text-gray-500">
            Menampilkan <span class="font-semibold text-gray-800">{{ $jaminans->firstItem() ?? 0 }}</span>-<span class="font-semibold text-gray-800">{{ $jaminans->lastItem() ?? 0 }}</span>
            dari <span class="font-semibold text-gray-800">{{ $jaminans->total() }}</span> jaminan
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Pinjaman</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jaminan</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nilai Taksir</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">File</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($jaminans as $jaminan)
                        <tr class="hover:bg-gray-50/80">
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-blue-700">{{ $jaminan->pinjaman->nomor_pinjaman ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $jaminan->pinjaman->anggota->nama ?? '-' }}</p>
                                <p class="text-xs text-gray-400">{{ $jaminan->pinjaman->anggota->nomor_anggota ?? '' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $jaminan->nama_jaminan }}</p>
                                <p class="text-xs text-gray-500">{{ $jaminan->jenis_jaminan }}</p>
                            </td>
                            <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format($jaminan->nilai_taksir ?? 0, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $jaminan->file_path ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $jaminan->file_path ? 'Ada' : 'Tidak ada' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('jaminan.show', $jaminan) }}" class="px-3 py-1.5 rounded-lg text-blue-600 hover:bg-blue-50">Detail</a>
                                    <a href="{{ route('jaminan.edit', $jaminan) }}" class="px-3 py-1.5 rounded-lg text-amber-600 hover:bg-amber-50">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">Belum ada data jaminan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jaminans->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">{{ $jaminans->links() }}</div>
        @endif
    </div>
</x-app-layout>
