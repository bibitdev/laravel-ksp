<x-app-layout>
    <x-slot name="title">Laporan</x-slot>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Laporan</h2>
            <p class="text-sm text-gray-500 mt-0.5">Ringkasan data koperasi untuk admin dan ketua</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
        @foreach ([
            ['Anggota', 'Daftar anggota aktif dan nonaktif', route('laporan.anggota'), 'bg-blue-50 text-blue-700'],
            ['Dokumen', 'Dokumen anggota berdasarkan periode upload', route('laporan.dokumen'), 'bg-indigo-50 text-indigo-700'],
            ['Simpanan', 'Transaksi simpanan berdasarkan periode', route('laporan.simpanan'), 'bg-emerald-50 text-emerald-700'],
            ['Pinjaman', 'Pengajuan pinjaman berdasarkan periode', route('laporan.pinjaman'), 'bg-amber-50 text-amber-700'],
        ] as [$title, $desc, $url, $class])
            <a href="{{ $url }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:border-blue-200 hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-xl {{ $class }} flex items-center justify-center font-bold">{{ substr($title, 0, 1) }}</div>
                <h3 class="mt-4 font-bold text-gray-900">{{ $title }}</h3>
                <p class="mt-1 text-sm text-gray-500">{{ $desc }}</p>
            </a>
        @endforeach
    </div>
</x-app-layout>
