<x-app-layout>
    <x-slot name="title">Edit Simpanan</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('simpanan.show', $simpanan) }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Edit Transaksi Simpanan</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Ubah data simpanan — <span class="font-medium text-gray-700">{{ $simpanan->anggota->nama ?? '—' }}</span>
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <form method="POST"
              action="{{ route('simpanan.update', $simpanan) }}"
              id="form-edit-simpanan"
              novalidate>
            @csrf
            @method('PATCH')

            {{-- ── PILIH ANGGOTA ─────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Data Anggota</h3>
                </div>

                <div>
                    <label for="anggota_id" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Anggota <span class="text-red-500">*</span>
                    </label>
                    <select id="anggota_id"
                            name="anggota_id"
                            class="w-full px-4 py-2.5 text-sm border {{ $errors->has('anggota_id') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                        <option value="">— Pilih Anggota —</option>
                        @foreach ($anggotas as $ang)
                            <option value="{{ $ang->id }}"
                                {{ old('anggota_id', $simpanan->anggota_id) == $ang->id ? 'selected' : '' }}>
                                [{{ $ang->nomor_anggota }}] {{ $ang->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('anggota_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ── DETAIL SIMPANAN ───────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Detail Transaksi</h3>
                </div>

                <div class="space-y-4">
                    {{-- Jenis Simpanan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Simpanan <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach ([
                                'pokok'    => ['Pokok',    'bg-emerald-50 border-emerald-200 text-emerald-700', 'peer-checked:bg-emerald-600 peer-checked:border-emerald-600 peer-checked:text-white'],
                                'wajib'    => ['Wajib',    'bg-indigo-50 border-indigo-200 text-indigo-700',   'peer-checked:bg-indigo-600 peer-checked:border-indigo-600 peer-checked:text-white'],
                                'sukarela' => ['Sukarela', 'bg-amber-50 border-amber-200 text-amber-700',      'peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white'],
                            ] as $val => [$label, $color, $checked])
                                <label class="relative cursor-pointer">
                                    <input type="radio"
                                           name="jenis_simpanan"
                                           value="{{ $val }}"
                                           class="peer sr-only"
                                           {{ old('jenis_simpanan', $simpanan->jenis_simpanan) === $val ? 'checked' : '' }}>
                                    <div class="px-3 py-2.5 rounded-xl border-2 text-center text-sm font-semibold transition-all
                                                {{ $color }} {{ $checked }} hover:opacity-90">
                                        {{ $label }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('jenis_simpanan')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jumlah --}}
                    <div>
                        <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Jumlah Simpanan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-semibold text-gray-500">Rp</span>
                            <input type="number"
                                   id="jumlah"
                                   name="jumlah"
                                   value="{{ old('jumlah', (int) $simpanan->jumlah) }}"
                                   min="1000"
                                   step="1000"
                                   class="w-full pl-10 pr-4 py-2.5 text-sm border {{ $errors->has('jumlah') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        </div>
                        @error('jumlah')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal --}}
                    <div>
                        <label for="tanggal_simpan" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tanggal Simpan <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="tanggal_simpan"
                               name="tanggal_simpan"
                               value="{{ old('tanggal_simpan', $simpanan->tanggal_simpan?->toDateString()) }}"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('tanggal_simpan') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('tanggal_simpan')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan</label>
                        <textarea id="keterangan"
                                  name="keterangan"
                                  rows="3"
                                  class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all resize-none">{{ old('keterangan', $simpanan->keterangan) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('simpanan.show', $simpanan) }}"
                   class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                    ← Kembali ke Detail
                </a>
                <div class="flex items-center gap-3">
                    <a href="{{ route('simpanan.index') }}"
                       class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all">
                        Batal
                    </a>
                    <button type="submit"
                            id="btn-update"
                            class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
