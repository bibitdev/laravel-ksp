<x-app-layout>
    <x-slot name="title">Catat Pembayaran Angsuran</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('angsuran.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Catat Pembayaran Angsuran</h2>
                <p class="text-sm text-gray-500 mt-0.5">Pembayaran diterapkan ke angsuran berikutnya yang belum dibayar</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <form method="POST" action="{{ route('angsuran.store') }}" id="form-angsuran" novalidate>
            @csrf

            {{-- ── PILIH PINJAMAN ────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Pilih Pinjaman</h3>
                </div>

                <div>
                    <label for="pinjaman_id" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Pinjaman <span class="text-red-500">*</span>
                    </label>
                    <select id="pinjaman_id" name="pinjaman_id"
                            onchange="if (this.value) window.location='{{ route('angsuran.create') }}?pinjaman_id=' + this.value"
                            class="w-full px-4 py-2.5 text-sm border {{ $errors->has('pinjaman_id') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                        <option value="">— Pilih Pinjaman Aktif —</option>
                        @foreach ($pinjamans as $pinjaman)
                            <option value="{{ $pinjaman->id }}"
                                {{ old('pinjaman_id', $pinjamanTerpilih?->id) == $pinjaman->id ? 'selected' : '' }}>
                                [{{ $pinjaman->nomor_pinjaman }}] {{ $pinjaman->anggota->nama ?? '—' }}
                                — Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('pinjaman_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ── INFO PINJAMAN TERPILIH ────────────────────── --}}
            @if ($pinjamanTerpilih)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-9 h-9 bg-amber-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900">Info Pinjaman</h3>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500 mb-1">Anggota</p>
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $pinjamanTerpilih->anggota->nama ?? '—' }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500 mb-1">Nominal</p>
                            <p class="text-sm font-bold text-gray-900">Rp {{ number_format($pinjamanTerpilih->jumlah_pinjaman, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-emerald-50 rounded-xl p-3">
                            <p class="text-xs text-emerald-600 mb-1">Terbayar</p>
                            <p class="text-sm font-bold text-emerald-700">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-3">
                            <p class="text-xs text-amber-600 mb-1">Sisa</p>
                            <p class="text-sm font-bold text-amber-700">Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="mb-2">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-medium text-gray-500">Progres Pelunasan</span>
                            <span class="text-xs font-bold {{ $persentase >= 100 ? 'text-emerald-600' : 'text-gray-700' }}">{{ $persentase }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all duration-500 {{ $persentase >= 100 ? 'bg-emerald-500' : 'bg-blue-500' }}"
                                 style="width: {{ $persentase }}%"></div>
                        </div>
                    </div>
                </div>

                {{-- ── ANGSURAN BERIKUTNYA ────────────────────── --}}
                @if ($angsuranBerikutnya)
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-5 mb-5 text-white">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-200 mb-3">Angsuran Berikutnya</p>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <p class="text-xs text-blue-200">Ke-</p>
                                <p class="text-2xl font-bold mt-0.5">{{ $angsuranBerikutnya->ke_angsuran }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-blue-200">Jatuh Tempo</p>
                                <p class="text-base font-bold mt-0.5">{{ $angsuranBerikutnya->tanggal_jatuh_tempo?->format('d/m/Y') }}</p>
                                @if ($angsuranBerikutnya->status === 'terlambat')
                                    <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-red-200 text-red-800">
                                        Terlambat
                                    </span>
                                @endif
                            </div>
                            <div>
                                <p class="text-xs text-blue-200">Tagihan</p>
                                <p class="text-xl font-bold mt-0.5">Rp {{ number_format($angsuranBerikutnya->jumlah_angsuran, 0, ',', '.') }}</p>
                                <p class="text-xs text-blue-200 mt-0.5">
                                    Pokok Rp {{ number_format($angsuranBerikutnya->jumlah_pokok, 0, ',', '.') }}
                                    + Bunga Rp {{ number_format($angsuranBerikutnya->jumlah_bunga, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 mb-5 flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm font-semibold text-emerald-700">Semua angsuran pinjaman ini sudah lunas!</p>
                    </div>
                @endif
            @endif

            {{-- ── FORM PEMBAYARAN ──────────────────────────── --}}
            @if (!$pinjamanTerpilih || $angsuranBerikutnya)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900">Detail Pembayaran</h3>
                    </div>

                    <div class="space-y-4">
                        {{-- Jumlah Angsuran --}}
                        <div>
                            <label for="jumlah_angsuran" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Jumlah Angsuran <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-semibold text-gray-500">Rp</span>
                                <input type="number" id="jumlah_angsuran" name="jumlah_angsuran"
                                       value="{{ old('jumlah_angsuran', $angsuranBerikutnya ? (int) $angsuranBerikutnya->jumlah_angsuran : '') }}"
                                       min="0" step="1000"
                                       class="w-full pl-10 pr-4 py-2.5 text-sm border {{ $errors->has('jumlah_angsuran') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            @error('jumlah_angsuran')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tanggal & Denda --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="tanggal_angsuran" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Tanggal Pembayaran <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="tanggal_angsuran" name="tanggal_angsuran"
                                       value="{{ old('tanggal_angsuran', now()->toDateString()) }}"
                                       class="w-full px-4 py-2.5 text-sm border {{ $errors->has('tanggal_angsuran') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                @error('tanggal_angsuran')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="denda" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Denda <span class="text-xs text-gray-400">(opsional)</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-semibold text-gray-500">Rp</span>
                                    <input type="number" id="denda" name="denda"
                                           value="{{ old('denda', 0) }}" min="0" step="1000"
                                           class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                </div>
                                @error('denda')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Keterangan --}}
                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" rows="2"
                                      placeholder="Catatan tambahan (opsional)"
                                      class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all resize-none">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Tombol --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('angsuran.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all">
                    Batal
                </a>
                @if (!$pinjamanTerpilih || $angsuranBerikutnya)
                    <button type="submit" id="btn-simpan"
                            class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Pembayaran
                    </button>
                @endif
            </div>
        </form>
    </div>
</x-app-layout>
