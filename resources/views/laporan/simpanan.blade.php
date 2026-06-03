<x-app-layout>
    <x-slot name="title">Laporan Simpanan</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Laporan Simpanan</h2>
            <p class="text-sm text-gray-500 mt-0.5">Periode {{ $periode_dari }} sampai {{ $periode_sampai }}</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        @foreach ([
            ['Total', $total, 'text-blue-600'],
            ['Pokok', $total_pokok, 'text-emerald-600'],
            ['Wajib', $total_wajib, 'text-indigo-600'],
            ['Sukarela', $total_sukarela, 'text-amber-600'],
        ] as [$label, $value, $class])
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-semibold uppercase {{ $class }}">{{ $label }}</p>
                <p class="mt-2 text-xl font-bold text-gray-900">Rp {{ number_format($value, 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
        <form method="GET" action="{{ route('laporan.simpanan') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="date" name="dari" value="{{ $dari }}" class="px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
            <input type="date" name="sampai" value="{{ $sampai }}" class="px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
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
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($data as $simpanan)
                        <tr>
                            <td class="px-6 py-4">{{ $simpanan->tanggal_simpan?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $simpanan->anggota->nama ?? '-' }}</td>
                            <td class="px-6 py-4">{{ ucfirst($simpanan->jenis_simpanan) }}</td>
                            <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500">Tidak ada transaksi simpanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
