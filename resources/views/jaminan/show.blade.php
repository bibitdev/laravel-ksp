<x-app-layout>
    <x-slot name="title">Detail Jaminan — {{ $jaminan->nama_jaminan }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('jaminan.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Detail Jaminan</h2>
                <p class="text-sm text-gray-500 mt-0.5">Informasi lengkap data jaminan pinjaman</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('jaminan.edit', $jaminan) }}" id="btn-edit-jaminan"
               class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <form method="POST" action="{{ route('jaminan.destroy', $jaminan) }}"
                  id="form-hapus-jaminan"
                  onsubmit="return confirm('Hapus jaminan \'{{ addslashes($jaminan->nama_jaminan) }}\'?')">
                @csrf @method('DELETE')
                <button type="submit" id="btn-hapus-jaminan"
                        class="inline-flex items-center gap-2 bg-white hover:bg-red-50 border border-gray-200 hover:border-red-300 text-gray-600 hover:text-red-600 text-sm font-medium px-4 py-2.5 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus
                </button>
            </form>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-5">

        {{-- ══ HERO CARD ════════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="h-20 bg-gradient-to-r from-indigo-600 to-indigo-700"></div>
            <div class="px-6 pb-6">
                <div class="flex items-end justify-between -mt-8 mb-4">
                    <div class="w-16 h-16 bg-indigo-600 rounded-2xl border-4 border-white shadow-md flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    @if ($jaminan->nilai_taksir)
                        <div class="mt-10 text-right">
                            <p class="text-3xl font-bold text-gray-900">
                                Rp {{ number_format($jaminan->nilai_taksir, 0, ',', '.') }}
                            </p>
                            <p class="text-sm text-gray-500 mt-0.5">Nilai taksir</p>
                        </div>
                    @endif
                </div>
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">{{ $jaminan->nama_jaminan }}</h1>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">
                                {{ $jaminan->jenis_jaminan }}
                            </span>
                        </div>
                    </div>
                    @if ($jaminan->file_path)
                        <a href="{{ Storage::url($jaminan->file_path) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-medium transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            Lihat Dokumen
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- ══ INFO 2-KOLOM ══════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Detail Jaminan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-indigo-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Informasi Jaminan</h3>
                </div>
                <dl class="space-y-3.5">
                    <div class="flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Jenis Jaminan</dt>
                        <dd>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">
                                {{ $jaminan->jenis_jaminan }}
                            </span>
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Nama / No. Jaminan</dt>
                        <dd class="text-sm font-semibold text-gray-800 text-right">{{ $jaminan->nama_jaminan }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Nilai Taksir</dt>
                        <dd class="text-sm font-bold text-gray-900">
                            @if ($jaminan->nilai_taksir)
                                Rp {{ number_format($jaminan->nilai_taksir, 0, ',', '.') }}
                            @else
                                <span class="text-gray-400 font-normal">—</span>
                            @endif
                        </dd>
                    </div>
                    @if ($jaminan->keterangan)
                        <div class="border-t border-gray-50 pt-3.5">
                            <dt class="text-sm text-gray-500 mb-1.5">Keterangan</dt>
                            <dd class="text-sm text-gray-700 bg-gray-50 rounded-xl p-3 leading-relaxed">
                                {{ $jaminan->keterangan }}
                            </dd>
                        </div>
                    @endif
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Dokumen</dt>
                        <dd>
                            @if ($jaminan->file_path)
                                <a href="{{ Storage::url($jaminan->file_path) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-600 hover:underline">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    Lihat Dokumen
                                </a>
                            @else
                                <span class="text-sm text-gray-400">Tidak ada</span>
                            @endif
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Dicatat</dt>
                        <dd class="text-sm text-gray-600">
                            {{ $jaminan->created_at?->translatedFormat('d F Y, H:i') ?? '—' }}
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Info Pinjaman Terkait --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-amber-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Pinjaman Terkait</h3>
                </div>

                @if ($jaminan->pinjaman)
                    @php
                        $pin = $jaminan->pinjaman;
                        $statusCfg = match($pin->status) {
                            'pending'   => ['bg-yellow-100 text-yellow-700', 'Pending'],
                            'disetujui' => ['bg-amber-100 text-amber-700',  'Berjalan'],
                            'ditolak'   => ['bg-red-100 text-red-700',      'Ditolak'],
                            'lunas'     => ['bg-emerald-100 text-emerald-700', 'Lunas'],
                            default     => ['bg-gray-100 text-gray-600', ucfirst($pin->status)],
                        };
                    @endphp
                    <dl class="space-y-3.5">
                        <div class="flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500">No. Pinjaman</dt>
                            <dd>
                                <a href="{{ route('pinjaman.show', $pin) }}"
                                   class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg hover:bg-blue-100 transition-colors">
                                    {{ $pin->nomor_pinjaman }}
                                </a>
                            </dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                            <dt class="text-sm text-gray-500">Anggota</dt>
                            <dd class="text-sm font-semibold text-gray-800 text-right">
                                {{ $pin->anggota->nama ?? '—' }}
                                <span class="block text-xs text-gray-400 font-mono font-normal">{{ $pin->anggota->nomor_anggota ?? '' }}</span>
                            </dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500">Jumlah Pinjaman</dt>
                            <dd class="text-sm font-bold text-gray-900">
                                Rp {{ number_format($pin->jumlah_pinjaman, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500">Tenor / Angsuran/Bln</dt>
                            <dd class="text-sm font-semibold text-gray-800">
                                {{ $pin->tenor_bulan }} bln
                                &bull; Rp {{ number_format($pin->angsuran_per_bulan, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500">Status</dt>
                            <dd>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusCfg[0] }}">
                                    {{ $statusCfg[1] }}
                                </span>
                            </dd>
                        </div>
                        @if ($jaminan->nilai_taksir && $pin->jumlah_pinjaman > 0)
                            @php
                                $rasio = round(($pin->jumlah_pinjaman / $jaminan->nilai_taksir) * 100, 1);
                                $rasioColor = $rasio <= 70 ? 'text-emerald-600' : ($rasio <= 90 ? 'text-amber-600' : 'text-red-600');
                            @endphp
                            <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                                <dt class="text-sm text-gray-500">Rasio Pinjaman/Jaminan</dt>
                                <dd class="text-sm font-bold {{ $rasioColor }}">{{ $rasio }}%</dd>
                            </div>
                        @endif
                        <div class="border-t border-gray-50 pt-3.5">
                            <a href="{{ route('pinjaman.show', $pin) }}"
                               class="text-xs font-medium text-blue-600 hover:underline">
                                Lihat detail pinjaman selengkapnya →
                            </a>
                        </div>
                    </dl>
                @else
                    <div class="flex flex-col items-center py-8 text-center">
                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">Data pinjaman tidak ditemukan</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- ══ QUICK LINKS ════════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Data Terkait</h3>
            <div class="flex flex-wrap gap-3">
                @if ($jaminan->pinjaman)
                    <a href="{{ route('pinjaman.show', $jaminan->pinjaman) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 hover:border-amber-200 hover:bg-amber-50 text-sm font-medium text-gray-700 hover:text-amber-700 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Detail Pinjaman
                    </a>
                    @if ($jaminan->pinjaman->anggota)
                        <a href="{{ route('anggota.show', $jaminan->pinjaman->anggota) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 hover:border-blue-200 hover:bg-blue-50 text-sm font-medium text-gray-700 hover:text-blue-700 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Profil Anggota
                        </a>
                    @endif
                @endif
                <a href="{{ route('jaminan.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 hover:border-gray-300 hover:bg-gray-50 text-sm font-medium text-gray-700 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Semua Jaminan
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
