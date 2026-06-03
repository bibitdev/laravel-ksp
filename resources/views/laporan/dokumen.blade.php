<x-app-layout>
    <x-slot name="title">Laporan Dokumen</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Laporan Dokumen</h2>
            <p class="text-sm text-gray-500 mt-0.5">Rekap dokumen anggota berdasarkan periode upload</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-semibold text-blue-600 uppercase">Total Dokumen</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($total) }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-semibold text-indigo-600 uppercase">Total Ukuran</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($total_ukuran / 1024, 1, ',', '.') }} KB</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
        <form method="GET" action="{{ route('laporan.dokumen') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="date" name="dari" value="{{ $periode_dari }}" class="px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
            <input type="date" name="sampai" value="{{ $periode_sampai }}" class="px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl">Filter</button>
            <a href="{{ route('laporan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-xl text-center">Kembali</a>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nomor</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Dokumen</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($data as $dokumen)
                        <tr>
                            <td class="px-6 py-4">{{ $dokumen->tanggal_upload?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-blue-700">{{ $dokumen->nomor_dokumen }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $dokumen->nama_dokumen }}</td>
                            <td class="px-6 py-4">{{ $dokumen->anggota->nama ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $dokumen->kategoriDokumen->nama_kategori ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Tidak ada data dokumen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
