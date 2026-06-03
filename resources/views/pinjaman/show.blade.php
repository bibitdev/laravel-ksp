<x-app-layout>
    <x-slot name="title">Detail Pinjaman - {{ $pinjaman->nomor_pinjaman }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('pinjaman.index') }}" class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Detail Pinjaman</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $pinjaman->nomor_pinjaman }} - {{ $pinjaman->anggota->nama ?? '-' }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pinjaman.edit', $pinjaman) }}" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
                Edit
            </a>
        </div>
    </x-slot>

    @php
        $statusCfg = match($pinjaman->status) {
            'pending' => ['bg-yellow-100 text-yellow-700', 'Pending'],
            'disetujui' => ['bg-amber-100 text-amber-700', 'Disetujui'],
            'ditolak' => ['bg-red-100 text-red-700', 'Ditolak'],
            'lunas' => ['bg-emerald-100 text-emerald-700', 'Lunas'],
            default => ['bg-gray-100 text-gray-600', ucfirst($pinjaman->status)],
        };
    @endphp

    <div class="max-w-6xl mx-auto space-y-5">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">
                <div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusCfg[0] }}">
                        {{ $statusCfg[1] }}
                    </span>
                    <h1 class="mt-3 text-2xl font-bold text-gray-900">Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $pinjaman->tenor_bulan }} bulan - bunga {{ number_format($pinjaman->bunga_persen, 2, ',', '.') }}% per bulan</p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 w-full lg:w-auto">
                    <div class="bg-blue-50 rounded-xl p-4">
                        <p class="text-xs font-semibold text-blue-600 uppercase">Angsuran/Bln</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">Rp {{ number_format($pinjaman->angsuran_per_bulan, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-emerald-50 rounded-xl p-4">
                        <p class="text-xs font-semibold text-emerald-600 uppercase">Total Bayar</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">Rp {{ number_format($totalKembalian, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-red-50 rounded-xl p-4">
                        <p class="text-xs font-semibold text-red-600 uppercase">Sisa Pokok</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Informasi Pinjaman</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Anggota</dt>
                        <dd class="mt-1 font-semibold text-gray-900">{{ $pinjaman->anggota->nama ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Nomor Anggota</dt>
                        <dd class="mt-1 font-mono text-gray-700">{{ $pinjaman->anggota->nomor_anggota ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Tanggal Pengajuan</dt>
                        <dd class="mt-1 font-semibold text-gray-900">{{ $pinjaman->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Tanggal Disetujui</dt>
                        <dd class="mt-1 font-semibold text-gray-900">{{ $pinjaman->tanggal_disetujui?->format('d/m/Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Jatuh Tempo Akhir</dt>
                        <dd class="mt-1 font-semibold text-gray-900">{{ $pinjaman->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Total Bunga</dt>
                        <dd class="mt-1 font-semibold text-gray-900">Rp {{ number_format($totalBunga, 0, ',', '.') }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Tujuan</dt>
                        <dd class="mt-1 text-gray-700">{{ $pinjaman->tujuan_pinjaman ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Keterangan</dt>
                        <dd class="mt-1 text-gray-700">{{ $pinjaman->keterangan ?: '-' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="space-y-5">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Ubah Status</h3>
                    <form method="POST" action="{{ route('pinjaman.updateStatus', $pinjaman) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white">
                            @foreach (['pending' => 'Pending', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'lunas' => 'Lunas'] as $value => $label)
                                <option value="{{ $value }}" {{ $pinjaman->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                            Simpan Status
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-gray-900">Jaminan</h3>
                        @if (! $pinjaman->jaminan)
                            <a href="{{ route('jaminan.create', ['pinjaman_id' => $pinjaman->id]) }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Tambah</a>
                        @endif
                    </div>
                    @if ($pinjaman->jaminan)
                        <p class="font-semibold text-gray-900">{{ $pinjaman->jaminan->nama_jaminan }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $pinjaman->jaminan->jenis_jaminan }}</p>
                        <p class="text-sm text-gray-700 mt-3">Nilai taksir: Rp {{ number_format($pinjaman->jaminan->nilai_taksir ?? 0, 0, ',', '.') }}</p>
                        <a href="{{ route('jaminan.show', $pinjaman->jaminan) }}" class="inline-flex mt-4 text-sm font-medium text-blue-600 hover:text-blue-700">Lihat detail</a>
                    @else
                        <p class="text-sm text-gray-500">Belum ada jaminan untuk pinjaman ini.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ══ RIWAYAT ANGSURAN ════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Riwayat Angsuran</h3>
                </div>
                @if ($pinjaman->status === 'disetujui')
                    <a href="{{ route('angsuran.create', ['pinjaman_id' => $pinjaman->id]) }}"
                       id="btn-catat-angsuran"
                       class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Catat Pembayaran
                    </a>
                @endif
            </div>

            {{-- Progress Summary --}}
            <div class="grid grid-cols-3 divide-x divide-gray-100 border-b border-gray-100">
                <div class="p-4">
                    <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wide mb-1">Total Terbayar</p>
                    <p class="text-base font-bold text-gray-900 truncate">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</p>
                </div>
                <div class="p-4">
                    <p class="text-xs font-semibold text-amber-600 uppercase tracking-wide mb-1">Sisa Pokok</p>
                    <p class="text-base font-bold text-gray-900 truncate">Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}</p>
                </div>
                <div class="p-4">
                    <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-1.5">Pelunasan</p>
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-2 rounded-full {{ $persentase >= 100 ? 'bg-emerald-500' : 'bg-blue-500' }}"
                                 style="width: {{ $persentase }}%"></div>
                        </div>
                        <span class="text-xs font-bold {{ $persentase >= 100 ? 'text-emerald-600' : 'text-gray-700' }} flex-shrink-0">{{ $persentase }}%</span>
                    </div>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-12">Ke</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Pokok</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Bunga</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tagihan</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">Jatuh Tempo</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">Tgl Bayar</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($pinjaman->angsurans->count() ? $pinjaman->angsurans->sortBy('ke_angsuran') : collect($jadwalAngsuran) as $a)
                            @php
                                $isModel    = $a instanceof \App\Models\Angsuran;
                                $status     = $isModel ? $a->status : 'belum';
                                $ke         = $isModel ? $a->ke_angsuran : $a['ke_angsuran'];
                                $pokok      = $isModel ? $a->jumlah_pokok : $a['jumlah_pokok'];
                                $bunga      = $isModel ? $a->jumlah_bunga : $a['jumlah_bunga'];
                                $tagihan    = $isModel ? $a->jumlah_angsuran : $a['jumlah_angsuran'];
                                $jatuhTempo = $isModel ? $a->tanggal_jatuh_tempo?->format('d/m/Y') : \Carbon\Carbon::parse($a['tanggal_jatuh_tempo'])->format('d/m/Y');
                                $tglBayar   = $isModel ? $a->tanggal_angsuran?->translatedFormat('d M Y') : null;
                                $ket        = $isModel ? $a->keterangan : null;
                                $statusCfg  = match($status) {
                                    'sudah'     => ['bg-emerald-100 text-emerald-700', 'Lunas', 'bg-emerald-50/50'],
                                    'terlambat' => ['bg-red-100 text-red-700',         'Terlambat', 'bg-red-50/30'],
                                    default     => ['bg-gray-100 text-gray-600',        'Belum', ''],
                                };
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition-colors {{ $statusCfg[2] }}">
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full {{ $status === 'sudah' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }} text-xs font-bold">
                                        {{ $ke }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right text-gray-700">Rp {{ number_format($pokok, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-gray-700">Rp {{ number_format($bunga, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-900">Rp {{ number_format($tagihan, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $jatuhTempo }}</td>
                                <td class="px-4 py-3 whitespace-nowrap {{ $tglBayar ? 'text-emerald-700 font-medium' : 'text-gray-400' }}">
                                    {{ $tglBayar ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-gray-500 text-xs max-w-xs truncate">{{ $ket ?: '—' }}</td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @if ($isModel && $status !== 'sudah' && $pinjaman->status === 'disetujui')
                                        <a href="{{ route('angsuran.create', ['pinjaman_id' => $pinjaman->id]) }}"
                                           class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusCfg[0] }} hover:opacity-80 transition-opacity">
                                            {{ $statusCfg[1] }}
                                        </a>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusCfg[0] }}">
                                            {{ $statusCfg[1] }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-gray-500">Belum ada jadwal angsuran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

