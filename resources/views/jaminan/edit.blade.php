<x-app-layout>
    <x-slot name="title">Edit Jaminan — {{ $jaminan->nama_jaminan }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('jaminan.show', $jaminan) }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Edit Jaminan</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    <span class="font-semibold text-indigo-700">{{ $jaminan->nama_jaminan }}</span>
                    · {{ $jaminan->pinjaman->nomor_pinjaman ?? '—' }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <form method="POST" action="{{ route('jaminan.update', $jaminan) }}" id="form-edit-jaminan"
              enctype="multipart/form-data" novalidate>
            @csrf
            @method('PATCH')

            {{-- ── PINJAMAN ─────────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Data Pinjaman</h3>
                </div>

                <div>
                    <label for="pinjaman_id" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Pinjaman <span class="text-red-500">*</span>
                    </label>
                    <select id="pinjaman_id" name="pinjaman_id"
                            class="w-full px-4 py-2.5 text-sm border {{ $errors->has('pinjaman_id') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                        <option value="">— Pilih Pinjaman —</option>
                        @foreach ($pinjamans as $pin)
                            <option value="{{ $pin->id }}"
                                {{ old('pinjaman_id', $jaminan->pinjaman_id) == $pin->id ? 'selected' : '' }}>
                                [{{ $pin->nomor_pinjaman }}] {{ $pin->anggota->nama ?? '—' }}
                                — Rp {{ number_format($pin->jumlah_pinjaman, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('pinjaman_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ── DETAIL JAMINAN ──────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-indigo-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Detail Jaminan</h3>
                </div>

                <div class="space-y-4">
                    {{-- Jenis Jaminan --}}
                    <div>
                        <label for="jenis_jaminan" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Jenis Jaminan <span class="text-red-500">*</span>
                        </label>
                        <select id="jenis_jaminan" name="jenis_jaminan"
                                class="w-full px-4 py-2.5 text-sm border {{ $errors->has('jenis_jaminan') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                            <option value="">— Pilih Jenis Jaminan —</option>
                            @foreach (['BPKB Motor', 'BPKB Mobil', 'Sertifikat Tanah', 'Sertifikat Rumah', 'Lainnya'] as $jenis)
                                <option value="{{ $jenis }}"
                                    {{ old('jenis_jaminan', $jaminan->jenis_jaminan) === $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_jaminan')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama / Nomor Jaminan --}}
                    <div>
                        <label for="nama_jaminan" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nama / Nomor Jaminan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama_jaminan" name="nama_jaminan"
                               value="{{ old('nama_jaminan', $jaminan->nama_jaminan) }}"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('nama_jaminan') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        @error('nama_jaminan')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nilai Taksir --}}
                    <div>
                        <label for="nilai_taksir" class="block text-sm font-medium text-gray-700 mb-1.5">Nilai Taksir</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-semibold text-gray-500">Rp</span>
                            <input type="number" id="nilai_taksir" name="nilai_taksir"
                                   value="{{ old('nilai_taksir', (int) $jaminan->nilai_taksir) }}"
                                   min="0" step="100000"
                                   class="w-full pl-10 pr-4 py-2.5 text-sm border {{ $errors->has('nilai_taksir') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        </div>
                        @error('nilai_taksir')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan</label>
                        <textarea id="keterangan" name="keterangan" rows="3"
                                  class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all resize-none">{{ old('keterangan', $jaminan->keterangan) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ── UPLOAD DOKUMEN ────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">Dokumen Jaminan</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Kosongkan jika tidak ingin mengganti file</p>
                    </div>
                </div>

                @if ($jaminan->file_path)
                    <div class="flex items-center gap-3 p-3 bg-indigo-50 rounded-xl mb-4">
                        <svg class="w-5 h-5 text-indigo-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-indigo-700">File saat ini</p>
                            <a href="{{ Storage::url($jaminan->file_path) }}" target="_blank"
                               class="text-xs text-indigo-600 hover:underline truncate block">
                                {{ basename($jaminan->file_path) }}
                            </a>
                        </div>
                        <a href="{{ Storage::url($jaminan->file_path) }}" target="_blank"
                           class="text-xs font-medium text-indigo-600 hover:underline flex-shrink-0">
                            Lihat →
                        </a>
                    </div>
                @endif

                <div>
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-1.5">
                        {{ $jaminan->file_path ? 'Ganti File (opsional)' : 'Upload File (opsional)' }}
                    </label>
                    <input type="file" id="file" name="file"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-gray-200 rounded-xl py-2 px-3 transition-all cursor-pointer">
                    @error('file')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-400">PDF, JPG, PNG — Maks. 5 MB</p>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('jaminan.show', $jaminan) }}"
                   class="text-sm text-gray-500 hover:text-gray-700 transition-colors">← Kembali ke Detail</a>
                <div class="flex gap-3">
                    <a href="{{ route('jaminan.index') }}"
                       class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all">
                        Batal
                    </a>
                    <button type="submit" id="btn-update"
                            class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm transition-all">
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
