<x-app-layout>
    <x-slot name="title">Detail Pinjaman — {{ $pinjaman->nomor_pinjaman }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('pinjaman.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Detail Pinjaman</h2>
                <p class="text-sm text-gray-500 mt-0.5">Informasi lengkap pinjaman anggota</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pinjaman.edit', $pinjaman) }}" id="btn-edit-pinjaman"
               class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <form method="POST" action="{{ route('pinjaman.destroy', $pinjaman) }}"
                  id="form-hapus-pinjaman"
                  onsubmit="return confirm('Hapus pinjaman {{ $pinjaman->nomor_pinjaman }}?')">
                @csrf @method('DELETE')
                <button type="submit" id="btn-hapus-pinjaman"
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

        {{-- ══ HERO CARD ══════════════════════════════════════════════ --}}
        @php
            $statusCfg = match($pinjaman->status) {
                'pending'   => ['from-yellow-500 to-yellow-600', 'bg-yellow-500',  'Pending',   'bg-yellow-100 text-yellow-800'],
                'disetujui' => ['from-amber-500 to-orange-500',  'bg-amber-500',   'Berjalan',  'bg-amber-100 text-amber-800'],
                'ditolak'   => ['from-red-600 to-red-700',       'bg-red-600',     'Ditolak',   'bg-red-100 text-red-800'],
                'lunas'     => ['from-emerald-600 to-emerald-700','bg-emerald-600','Lunas',     'bg-emerald-100 text-emerald-800'],
                default     => ['from-gray-500 to-gray-600',     'bg-gray-500',    ucfirst($pinjaman->status), 'bg-gray-100 text-gray-700'],
            };
        @endphp

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="h-20 bg-gradient-to-r {{ $statusCfg[0] }}"></div>
            <div class="px-6 pb-6">
                <div class="flex items-end justify-between -mt-8 mb-4">
                    <div class="w-16 h-16 {{ $statusCfg[1] }} rounded-2xl border-4 border-white shadow-md flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="mt-10 text-right">
                        <p class="text-3xl font-bold text-gray-900">
                            Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-500 mt-0.5">Pokok pinjaman</p>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">{{ $pinjaman->anggota->nama ?? '—' }}</h1>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded-lg">
                                {{ $pinjaman->nomor_pinjaman }}
                            </span>
                            <span class="text-gray-300">•</span>
                            <span class="text-xs font-mono text-gray-400">{{ $pinjaman->anggota->nomor_anggota ?? '' }}</span>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold {{ $statusCfg[3] }}">
                        {{ $statusCfg[2] }}
                    </span>
                </div>
            </div>
        </div>

        {{-- ══ KALKULASI (4 kolom) ════════════════════════════════════ --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Total Bunga</p>
                <p class="text-lg font-bold text-gray-900 truncate">Rp {{ number_format($totalBunga, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $pinjaman->bunga_persen }}%/bln × {{ $pinjaman->tenor_bulan }} bln</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Total Bayar</p>
                <p class="text-lg font-bold text-gray-900 truncate">Rp {{ number_format($totalKembalian, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">Pokok + bunga</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Angsuran/Bln</p>
                <p class="text-lg font-bold text-gray-900 truncate">Rp {{ number_format($pinjaman->angsuran_per_bulan, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">Selama {{ $pinjaman->tenor_bulan }} bulan</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border {{ $sisaPinjaman > 0 ? 'border-amber-200 bg-amber-50/30' : 'border-emerald-200 bg-emerald-50/30' }} p-5">
                <p class="text-xs font-semibold {{ $sisaPinjaman > 0 ? 'text-amber-600' : 'text-emerald-600' }} uppercase tracking-wider mb-1.5">Sisa Pinjaman</p>
                <p class="text-lg font-bold text-gray-900 truncate">Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $sisaPinjaman == 0 ? 'Lunas ✓' : 'Belum terbayar' }}</p>
            </div>
        </div>

        {{-- ══ UBAH STATUS ═══════════════════════════════════════════ --}}
        @if ($pinjaman->status !== 'lunas' && $pinjaman->status !== 'ditolak')
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">Ubah Status Pinjaman</h3>
                <div class="flex flex-wrap gap-2">
                    @if ($pinjaman->status === 'pending')
                        <form method="POST" action="{{ route('pinjaman.updateStatus', $pinjaman) }}" id="form-setujui">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="disetujui">
                            <button type="submit" id="btn-setujui"
                                    onclick="return confirm('Setujui pinjaman ini?')"
                                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Setujui
                            </button>
                        </form>
                        <form method="POST" action="{{ route('pinjaman.updateStatus', $pinjaman) }}" id="form-tolak">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="ditolak">
                            <button type="submit" id="btn-tolak"
                                    onclick="return confirm('Tolak pinjaman ini?')"
                                    class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Tolak
                            </button>
                        </form>
                    @endif
                    @if ($pinjaman->status === 'disetujui')
                        <form method="POST" action="{{ route('pinjaman.updateStatus', $pinjaman) }}" id="form-lunas">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="lunas">
                            <button type="submit" id="btn-lunas"
                                    onclick="return confirm('Tandai pinjaman ini sebagai LUNAS?')"
                                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Tandai Lunas
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif

        {{-- ══ INFO LENGKAP 2-KOLOM ══════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Detail Pinjaman --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-amber-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Informasi Pinjaman</h3>
                </div>
                <dl class="space-y-3.5">
                    <div class="flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Nomor Pinjaman</dt>
                        <dd><span class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg">{{ $pinjaman->nomor_pinjaman }}</span></dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Jumlah Pinjaman</dt>
                        <dd class="text-sm font-bold text-gray-900">Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Bunga / Bulan</dt>
                        <dd class="text-sm font-semibold text-gray-800">{{ $pinjaman->bunga_persen }}%</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Tenor</dt>
                        <dd class="text-sm font-semibold text-gray-800">{{ $pinjaman->tenor_bulan }} bulan</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Tgl. Pengajuan</dt>
                        <dd class="text-sm font-semibold text-gray-800">{{ $pinjaman->tanggal_pengajuan?->translatedFormat('d F Y') ?? '—' }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Tgl. Disetujui</dt>
                        <dd class="text-sm font-semibold text-gray-800">{{ $pinjaman->tanggal_disetujui?->translatedFormat('d F Y') ?? '—' }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Jatuh Tempo</dt>
                        <dd class="text-sm font-semibold text-gray-800">{{ $pinjaman->tanggal_jatuh_tempo?->translatedFormat('d F Y') ?? '—' }}</dd>
                    </div>
                    @if ($pinjaman->tujuan_pinjaman)
                        <div class="border-t border-gray-50 pt-3.5">
                            <dt class="text-sm text-gray-500 mb-1.5">Tujuan Pinjaman</dt>
                            <dd class="text-sm text-gray-700 bg-gray-50 rounded-xl p-3 leading-relaxed">{{ $pinjaman->tujuan_pinjaman }}</dd>
                        </div>
                    @endif
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Diproses oleh</dt>
                        <dd class="text-sm font-medium text-gray-800">{{ $pinjaman->diproses->name ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Jaminan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-indigo-50 rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900">Data Jaminan</h3>
                    </div>
                    @if (!$pinjaman->jaminan)
                        <a href="{{ route('jaminan.create', ['pinjaman_id' => $pinjaman->id]) }}"
                           class="text-xs font-medium text-blue-600 hover:underline">+ Tambah Jaminan</a>
                    @else
                        <a href="{{ route('jaminan.edit', $pinjaman->jaminan) }}"
                           class="text-xs font-medium text-amber-600 hover:underline">Edit Jaminan</a>
                    @endif
                </div>

                @if ($pinjaman->jaminan)
                    <dl class="space-y-3.5">
                        <div class="flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500">Jenis Jaminan</dt>
                            <dd>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">
                                    {{ $pinjaman->jaminan->jenis_jaminan }}
                                </span>
                            </dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                            <dt class="text-sm text-gray-500">Nama Jaminan</dt>
                            <dd class="text-sm font-semibold text-gray-800 text-right">{{ $pinjaman->jaminan->nama_jaminan }}</dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500">Nilai Taksir</dt>
                            <dd class="text-sm font-bold text-gray-900">
                                @if ($pinjaman->jaminan->nilai_taksir)
                                    Rp {{ number_format($pinjaman->jaminan->nilai_taksir, 0, ',', '.') }}
                                @else
                                    —
                                @endif
                            </dd>
                        </div>
                        @if ($pinjaman->jaminan->keterangan)
                            <div class="border-t border-gray-50 pt-3.5">
                                <dt class="text-sm text-gray-500 mb-1.5">Keterangan</dt>
                                <dd class="text-sm text-gray-700 bg-gray-50 rounded-xl p-3">{{ $pinjaman->jaminan->keterangan }}</dd>
                            </div>
                        @endif
                        @if ($pinjaman->jaminan->file_path)
                            <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                                <dt class="text-sm text-gray-500">Dokumen Jaminan</dt>
                                <dd>
                                    <a href="{{ Storage::url($pinjaman->jaminan->file_path) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-600 hover:underline">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        Lihat Dokumen
                                    </a>
                                </dd>
                            </div>
                        @endif
                        <div class="border-t border-gray-50 pt-3.5">
                            <a href="{{ route('jaminan.show', $pinjaman->jaminan) }}"
                               class="text-xs font-medium text-indigo-600 hover:underline">Detail jaminan selengkapnya →</a>
                        </div>
                    </dl>
                @else
                    <div class="flex flex-col items-center py-8 text-center">
                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500 font-medium">Belum ada data jaminan</p>
                        <a href="{{ route('jaminan.create', ['pinjaman_id' => $pinjaman->id]) }}"
                           class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-blue-600 hover:underline">
                            + Tambahkan jaminan
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- ══ JADWAL ANGSURAN ═══════════════════════════════════════ --}}
        @if ($pinjaman->status === 'disetujui' || $pinjaman->status === 'lunas')
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-blue-50 rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900">Jadwal Angsuran</h3>
                    </div>
                    <span class="text-xs text-gray-400">{{ $pinjaman->tenor_bulan }} angsuran</span>
                </div>
                <div class="overflow-x-auto max-h-72 overflow-y-auto">
                    <table class="w-full text-sm">
                        <thead class="sticky top-0">
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Ke-</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Jatuh Tempo</th>
                                <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Pokok</th>
                                <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Bunga</th>
                                <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($jadwalAngsuran as $j)
                                <tr class="hover:bg-gray-50/70 transition-colors">
                                    <td class="px-5 py-3">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                            {{ $j['ke_angsuran'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-gray-600 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($j['tanggal_jatuh_tempo'])->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="px-5 py-3 text-right text-gray-700">Rp {{ number_format($j['jumlah_pokok'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right text-gray-500">Rp {{ number_format($j['jumlah_bunga'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-gray-900">Rp {{ number_format($j['jumlah_angsuran'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- ══ QUICK LINKS ══════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Data Terkait</h3>
            <div class="flex flex-wrap gap-3">
                @if ($pinjaman->anggota)
                    <a href="{{ route('anggota.show', $pinjaman->anggota) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 hover:border-blue-200 hover:bg-blue-50 text-sm font-medium text-gray-700 hover:text-blue-700 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Profil Anggota
                    </a>
                @endif
                @if ($pinjaman->jaminan)
                    <a href="{{ route('jaminan.show', $pinjaman->jaminan) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 hover:border-indigo-200 hover:bg-indigo-50 text-sm font-medium text-gray-700 hover:text-indigo-700 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Detail Jaminan
                    </a>
                @endif
                <a href="{{ route('pinjaman.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 hover:border-gray-300 hover:bg-gray-50 text-sm font-medium text-gray-700 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Semua Pinjaman
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
