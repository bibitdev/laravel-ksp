<x-app-layout>
    <x-slot name="title">Detail Angsuran — Ke-{{ $angsuran->ke_angsuran }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('angsuran.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Detail Angsuran</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    <span class="font-mono font-semibold text-blue-700">{{ $angsuran->pinjaman->nomor_pinjaman ?? '—' }}</span>
                    · Angsuran ke-{{ $angsuran->ke_angsuran }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if ($angsuran->status !== 'sudah')
                <a href="{{ route('angsuran.create', ['pinjaman_id' => $angsuran->pinjaman_id]) }}"
                   id="btn-bayar-sekarang"
                   class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Bayar Sekarang
                </a>
            @endif
            @if ($angsuran->status === 'sudah')
                <form method="POST" action="{{ route('angsuran.destroy', $angsuran) }}"
                      id="form-batal-angsuran"
                      onsubmit="return confirm('Batalkan pembayaran angsuran ke-{{ $angsuran->ke_angsuran }} ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" id="btn-batal-angsuran"
                            class="inline-flex items-center gap-2 bg-white hover:bg-red-50 border border-gray-200 hover:border-red-300 text-gray-600 hover:text-red-600 text-sm font-medium px-4 py-2.5 rounded-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Batalkan Pembayaran
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    @php
        $statusCfg = match($angsuran->status) {
            'sudah'     => ['bg-emerald-100 text-emerald-700', '✓ Lunas'],
            'terlambat' => ['bg-red-100 text-red-700',         '⚠ Terlambat'],
            default     => ['bg-gray-100 text-gray-600',        'Belum Bayar'],
        };
    @endphp

    <div class="max-w-4xl mx-auto space-y-5">

        {{-- ══ HERO CARD ════════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="h-20 bg-gradient-to-r from-blue-600 to-indigo-600"></div>
            <div class="px-6 pb-6">
                <div class="flex items-end justify-between -mt-8 mb-4">
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl border-4 border-white shadow-md flex items-center justify-center">
                        <span class="text-white text-xl font-bold">{{ $angsuran->ke_angsuran }}</span>
                    </div>
                    <div class="mt-10 text-right">
                        <p class="text-3xl font-bold text-gray-900">
                            Rp {{ number_format($angsuran->jumlah_angsuran + $angsuran->denda, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-500 mt-0.5">Total Tagihan Angsuran Ke-{{ $angsuran->ke_angsuran }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold {{ $statusCfg[0] }}">
                    {{ $statusCfg[1] }}
                </span>
            </div>
        </div>

        {{-- ══ DETAIL 2-KOLOM ════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Detail Pembayaran --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Rincian Angsuran</h3>
                </div>
                <dl class="space-y-3.5">
                    <div class="flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Pokok</dt>
                        <dd class="text-sm font-semibold text-gray-900">Rp {{ number_format($angsuran->jumlah_pokok, 0, ',', '.') }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Bunga</dt>
                        <dd class="text-sm font-semibold text-gray-900">Rp {{ number_format($angsuran->jumlah_bunga, 0, ',', '.') }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Angsuran</dt>
                        <dd class="text-sm font-semibold text-gray-900">Rp {{ number_format($angsuran->jumlah_angsuran, 0, ',', '.') }}</dd>
                    </div>
                    @if ($angsuran->denda > 0)
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                            <dt class="text-sm text-red-500">Denda</dt>
                            <dd class="text-sm font-semibold text-red-600">Rp {{ number_format($angsuran->denda, 0, ',', '.') }}</dd>
                        </div>
                    @endif
                    <div class="border-t border-gray-100 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm font-semibold text-gray-700">Total Dibayar</dt>
                        <dd class="text-base font-bold text-gray-900">Rp {{ number_format($angsuran->jumlah_angsuran + $angsuran->denda, 0, ',', '.') }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Jatuh Tempo</dt>
                        <dd class="text-sm font-semibold text-gray-900">{{ $angsuran->tanggal_jatuh_tempo?->translatedFormat('d F Y') ?? '—' }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Tanggal Bayar</dt>
                        <dd class="text-sm font-semibold {{ $angsuran->tanggal_angsuran ? 'text-emerald-700' : 'text-gray-400' }}">
                            {{ $angsuran->tanggal_angsuran?->translatedFormat('d F Y') ?? '—' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Dicatat oleh</dt>
                        <dd class="text-sm text-gray-700">{{ $angsuran->pencatat->name ?? '—' }}</dd>
                    </div>
                    @if ($angsuran->keterangan)
                        <div class="border-t border-gray-50 pt-3.5">
                            <dt class="text-sm text-gray-500 mb-1.5">Keterangan</dt>
                            <dd class="text-sm text-gray-700 bg-gray-50 rounded-xl p-3 leading-relaxed">{{ $angsuran->keterangan }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Status Pinjaman --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-amber-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Status Pinjaman</h3>
                </div>

                @if ($angsuran->pinjaman)
                    @php $pin = $angsuran->pinjaman; @endphp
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
                            <dd class="text-sm font-semibold text-gray-900 text-right">
                                {{ $pin->anggota->nama ?? '—' }}
                                <span class="block text-xs text-gray-400 font-mono font-normal">{{ $pin->anggota->nomor_anggota ?? '' }}</span>
                            </dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500">Nominal Pinjaman</dt>
                            <dd class="text-sm font-bold text-gray-900">Rp {{ number_format($pin->jumlah_pinjaman, 0, ',', '.') }}</dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500">Total Terbayar</dt>
                            <dd class="text-sm font-bold text-emerald-700">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500">Sisa Pinjaman</dt>
                            <dd class="text-sm font-bold text-amber-700">Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}</dd>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5">
                            <div class="flex items-center justify-between mb-2">
                                <dt class="text-sm text-gray-500">Pelunasan</dt>
                                <dd class="text-sm font-bold {{ $persentase >= 100 ? 'text-emerald-600' : 'text-gray-700' }}">{{ $persentase }}%</dd>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="h-2.5 rounded-full transition-all {{ $persentase >= 100 ? 'bg-emerald-500' : 'bg-blue-500' }}"
                                     style="width: {{ $persentase }}%"></div>
                            </div>
                        </div>
                        <div class="border-t border-gray-50 pt-3.5">
                            <a href="{{ route('pinjaman.show', $pin) }}"
                               class="text-xs font-medium text-blue-600 hover:underline">
                                Lihat riwayat angsuran selengkapnya →
                            </a>
                        </div>
                    </dl>
                @else
                    <p class="text-sm text-gray-400">Data pinjaman tidak ditemukan.</p>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>
