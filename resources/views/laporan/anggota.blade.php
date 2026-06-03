<x-app-layout>
    <x-slot name="title">Laporan Anggota</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Laporan Anggota</h2>
            <p class="text-sm text-gray-500 mt-0.5">Rekap anggota berdasarkan status</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase">Total</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($total) }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-semibold text-emerald-600 uppercase">Aktif</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($total_aktif) }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-semibold text-red-600 uppercase">Nonaktif</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($total_nonaktif) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
        <form method="GET" action="{{ route('laporan.anggota') }}" class="flex flex-col sm:flex-row gap-3">
            <select name="status" class="w-full sm:w-64 px-3 py-2.5 text-sm border border-gray-200 rounded-xl bg-white focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl">Filter</button>
            <a href="{{ route('laporan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-xl text-center">Kembali</a>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nomor</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Telepon</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Bergabung</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($data as $anggota)
                        <tr>
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-blue-700">{{ $anggota->nomor_anggota }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $anggota->nama }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $anggota->telepon ?: '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $anggota->tanggal_bergabung?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $anggota->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($anggota->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Tidak ada data anggota.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
