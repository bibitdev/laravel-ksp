<x-app-layout>
    <x-slot name="title">Edit Dokumen — {{ $dokumen->nama_dokumen }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('dokumen.show', $dokumen) }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Edit Dokumen</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    <span class="font-mono text-indigo-600">{{ $dokumen->nomor_dokumen }}</span>
                    &mdash; {{ $dokumen->nama_dokumen }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <form method="POST"
              action="{{ route('dokumen.update', $dokumen) }}"
              enctype="multipart/form-data"
              id="form-edit-dokumen"
              novalidate>
            @csrf
            @method('PATCH')

            {{-- ── NOMOR DOKUMEN ─────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Nomor Dokumen</h3>
                </div>

                <div class="relative">
                    <input type="text"
                           value="{{ $dokumen->nomor_dokumen }}"
                           readonly
                           class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 text-gray-500 font-mono cursor-not-allowed">
                    <div class="absolute inset-y-0 right-3 flex items-center">
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-lg">Tetap</span>
                    </div>
                </div>
                <p class="mt-1.5 text-xs text-gray-400">Nomor dokumen tidak dapat diubah.</p>
            </div>

            {{-- ── METADATA DOKUMEN ──────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Informasi Dokumen</h3>
                </div>

                <div class="space-y-4">
                    {{-- Nama Dokumen --}}
                    <div>
                        <label for="nama_dokumen" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nama Dokumen <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="nama_dokumen"
                               name="nama_dokumen"
                               value="{{ old('nama_dokumen', $dokumen->nama_dokumen) }}"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('nama_dokumen') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('nama_dokumen')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label for="kategori_dokumen_id" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Kategori Dokumen <span class="text-red-500">*</span>
                        </label>
                        <select id="kategori_dokumen_id"
                                name="kategori_dokumen_id"
                                class="w-full px-4 py-2.5 text-sm border {{ $errors->has('kategori_dokumen_id') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                            <option value="">— Pilih Kategori —</option>
                            @foreach ($kategoris as $kat)
                                <option value="{{ $kat->id }}"
                                    {{ old('kategori_dokumen_id', $dokumen->kategori_dokumen_id) == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_dokumen_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Anggota --}}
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
                                    {{ old('anggota_id', $dokumen->anggota_id) == $ang->id ? 'selected' : '' }}>
                                    [{{ $ang->nomor_anggota }}] {{ $ang->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Upload --}}
                    <div>
                        <label for="tanggal_upload" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tanggal Dokumen <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="tanggal_upload"
                               name="tanggal_upload"
                               value="{{ old('tanggal_upload', $dokumen->tanggal_upload?->toDateString()) }}"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('tanggal_upload') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('tanggal_upload')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan</label>
                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  rows="3"
                                  class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all resize-none">{{ old('deskripsi', $dokumen->deskripsi) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ── FILE SAAT INI & GANTI FILE ────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">File Dokumen</h3>
                </div>

                {{-- File saat ini --}}
                @if ($dokumen->file_path)
                    <div class="flex items-center gap-3 p-3.5 bg-gray-50 rounded-xl border border-gray-200 mb-4">
                        @php
                            $ext = strtoupper($dokumen->tipe_file ?? '?');
                            $iconColor = match(strtolower($dokumen->tipe_file ?? '')) {
                                'pdf'         => 'bg-red-100 text-red-600',
                                'jpg','jpeg','png' => 'bg-green-100 text-green-600',
                                'doc','docx'  => 'bg-blue-100 text-blue-600',
                                default       => 'bg-gray-100 text-gray-500',
                            };
                        @endphp
                        <div class="w-10 h-10 rounded-xl {{ $iconColor }} flex items-center justify-center flex-shrink-0 text-xs font-bold">
                            {{ $ext }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">File Saat Ini</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $fileSize ?? '—' }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('dokumen.preview', $dokumen) }}"
                               target="_blank"
                               class="text-xs text-emerald-600 hover:underline font-medium">Preview</a>
                            <span class="text-gray-300">|</span>
                            <a href="{{ route('dokumen.download', $dokumen) }}"
                               class="text-xs text-blue-600 hover:underline font-medium">Download</a>
                        </div>
                    </div>
                @endif

                {{-- Upload file baru --}}
                <div>
                    <p class="text-sm font-medium text-gray-700 mb-2">
                        Ganti File <span class="text-gray-400 font-normal">(opsional — biarkan kosong untuk mempertahankan file saat ini)</span>
                    </p>
                    <div id="dropzone-edit"
                         class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50/30 transition-all"
                         onclick="document.getElementById('file').click()">
                        <div id="dropzone-edit-empty">
                            <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <p class="text-sm text-gray-500">Klik untuk pilih file pengganti</p>
                            <p class="text-xs text-gray-400 mt-1">PDF, DOC, DOCX, JPG, JPEG, PNG — Maks. 5 MB</p>
                        </div>
                        <div id="dropzone-edit-preview" class="hidden">
                            <div class="flex items-center justify-center gap-3">
                                <div id="edit-file-icon" class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 text-xs font-bold uppercase"></div>
                                <div class="text-left">
                                    <p id="edit-file-name" class="text-sm font-semibold text-gray-800"></p>
                                    <p id="edit-file-size" class="text-xs text-gray-400 mt-0.5"></p>
                                </div>
                            </div>
                            <p class="text-xs text-blue-600 mt-3 hover:underline">Klik untuk ganti pilihan</p>
                        </div>
                    </div>

                    <input type="file"
                           id="file"
                           name="file"
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           class="hidden">

                    @error('file')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    @if ($dokumen->file_path)
                        <div class="mt-3 flex items-start gap-2 p-3 bg-amber-50 border border-amber-200 rounded-xl">
                            <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-xs text-amber-700">
                                Jika file baru dipilih, file lama akan dihapus permanen dari server.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ── TOMBOL AKSI ───────────────────────────────────── --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('dokumen.show', $dokumen) }}"
                   class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                    ← Kembali ke Detail
                </a>
                <div class="flex items-center gap-3">
                    <a href="{{ route('dokumen.index') }}"
                       class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all">
                        Batal
                    </a>
                    <button type="submit"
                            id="btn-update-dokumen"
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

    @push('scripts')
    <script>
        const fileInput = document.getElementById('file');
        const emptyDiv  = document.getElementById('dropzone-edit-empty');
        const prevDiv   = document.getElementById('dropzone-edit-preview');
        const icon      = document.getElementById('edit-file-icon');
        const name      = document.getElementById('edit-file-name');
        const size      = document.getElementById('edit-file-size');

        function formatBytes(bytes) {
            if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
            if (bytes >= 1024)    return (bytes / 1024).toFixed(2) + ' KB';
            return bytes + ' Bytes';
        }

        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const ext = file.name.split('.').pop().toUpperCase();
            icon.textContent = ext;
            name.textContent = file.name;
            size.textContent = formatBytes(file.size);
            emptyDiv.classList.add('hidden');
            prevDiv.classList.remove('hidden');
        });
    </script>
    @endpush

</x-app-layout>
