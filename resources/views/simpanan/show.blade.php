<x-app-layout>
    <x-slot name="title">Detail Simpanan</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('simpanan.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Detail Transaksi Simpanan</h2>
                <p class="text-sm text-gray-500 mt-0.5">Informasi lengkap transaksi simpanan</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('simpanan.edit', $simpanan) }}"
               id="btn-edit-simpanan"
               class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <form method="POST"
                  action="{{ route('simpanan.destroy', $simpanan) }}"
                  id="form-hapus-simpanan"
                  onsubmit="return confirm('Hapus transaksi simpanan Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }} milik {{ addslashes($simpanan->anggota->nama ?? '') }}?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        id="btn-hapus-simpanan"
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

        {{-- ═══════════════════════════════════
             HERO CARD TRANSAKSI
             ═══════════════════════════════════ --}}
        @php
            $jenisConfig = [
                'pokok'    => ['bg-emerald-600', 'Simpanan Pokok',    'from-emerald-600 to-emerald-700'],
                'wajib'    => ['bg-indigo-600',  'Simpanan Wajib',    'from-indigo-600 to-indigo-700'],
                'sukarela' => ['bg-amber-500',   'Simpanan Sukarela', 'from-amber-500 to-amber-600'],
            ];
            $cfg = $jenisConfig[$simpanan->jenis_simpanan] ?? ['bg-gray-500', 'Simpanan', 'from-gray-500 to-gray-600'];
        @endphp

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="h-24 bg-gradient-to-r {{ $cfg[2] }}"></div>
            <div class="px-6 pb-6">
                <div class="flex items-end justify-between -mt-8 mb-4">
                    <div class="w-16 h-16 {{ $cfg[0] }} rounded-2xl border-4 border-white shadow-md flex items-center justify-center flex-shrink-0">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div class="mt-10">
                        <span class="text-3xl font-bold text-gray-900">
                            Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <h1 class="text-xl font-bold text-gray-900">{{ $cfg[1] }}</h1>
                <div class="flex items-center gap-2 mt-1.5">
                    <span class="text-sm font-medium text-gray-600">{{ $simpanan->anggota->nama ?? '—' }}</span>
                    <span class="text-gray-300">•</span>
                    <span class="text-xs font-mono text-gray-400">{{ $simpanan->anggota->nomor_anggota ?? '' }}</span>
                    <span class="text-gray-300">•</span>
                    <span class="text-sm text-gray-500">{{ $simpanan->tanggal_simpan?->translatedFormat('d F Y') ?? '—' }}</span>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             DETAIL TRANSAKSI
             ═══════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Informasi Simpanan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Informasi Simpanan</h3>
                </div>

                <dl class="space-y-3.5">
                    <div class="flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Jenis Simpanan</dt>
                        <dd>
                            @php
                                $badgeColor = match($simpanan->jenis_simpanan) {
                                    'pokok'    => 'bg-emerald-100 text-emerald-700',
                                    'wajib'    => 'bg-indigo-100 text-indigo-700',
                                    'sukarela' => 'bg-amber-100 text-amber-700',
                                    default    => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                {{ ucfirst($simpanan->jenis_simpanan) }}
                            </span>
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Jumlah</dt>
                        <dd class="text-base font-bold text-gray-900">
                            Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500">Tanggal Simpan</dt>
                        <dd class="text-sm font-semibold text-gray-800">
                            {{ $simpanan->tanggal_simpan?->translatedFormat('d F Y') ?? '—' }}
                        </dd>
                    </div>
                    @if ($simpanan->keterangan)
                        <div class="border-t border-gray-50 pt-3.5">
                            <dt class="text-sm text-gray-500 mb-1.5">Keterangan</dt>
                            <dd class="text-sm text-gray-700 bg-gray-50 rounded-xl p-3 leading-relaxed">
                                {{ $simpanan->keterangan }}
                            </dd>
                        </div>
                    @endif
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500">Dicatat oleh</dt>
                        <dd class="text-sm font-medium text-gray-800 text-right">
                            {{ $simpanan->pencatat->name ?? '—' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500">Waktu Catat</dt>
                        <dd class="text-sm text-gray-600 text-right">
                            {{ $simpanan->created_at?->translatedFormat('d F Y, H:i') ?? '—' }}
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Rekap Simpanan Anggota --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">Rekap Simpanan Anggota</h3>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $simpanan->anggota->nama ?? '—' }}</p>
                    </div>
                </div>

                <dl class="space-y-3.5">
                    <div class="flex justify-between items-center gap-4">
                        <dt class="flex items-center gap-2 text-sm text-gray-500">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                            Simpanan Pokok
                        </dt>
                        <dd class="text-sm font-semibold text-gray-800">
                            Rp {{ number_format($rekapAnggota['pokok'], 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="flex items-center gap-2 text-sm text-gray-500">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500 inline-block"></span>
                            Simpanan Wajib
                        </dt>
                        <dd class="text-sm font-semibold text-gray-800">
                            Rp {{ number_format($rekapAnggota['wajib'], 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="flex items-center gap-2 text-sm text-gray-500">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>
                            Simpanan Sukarela
                        </dt>
                        <dd class="text-sm font-semibold text-gray-800">
                            Rp {{ number_format($rekapAnggota['sukarela'], 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="border-t-2 border-gray-200 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm font-bold text-gray-700">Total Simpanan</dt>
                        <dd class="text-base font-bold text-gray-900">
                            Rp {{ number_format($rekapAnggota['total'], 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>

                {{-- Link ke profil anggota --}}
                @if ($simpanan->anggota)
                    <div class="mt-5 pt-4 border-t border-gray-100">
                        <a href="{{ route('anggota.show', $simpanan->anggota) }}"
                           class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Lihat Profil Lengkap Anggota →
                        </a>
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>
