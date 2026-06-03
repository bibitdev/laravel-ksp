<x-app-layout>
    <x-slot name="title">Upload Dokumen</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('dokumen.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Upload Dokumen</h2>
                <p class="text-sm text-gray-500 mt-0.5">Arsipkan dokumen anggota ke sistem</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <form method="POST"
              action="{{ route('dokumen.store') }}"
              enctype="multipart/form-data"
              id="form-upload-dokumen"
              novalidate>
            @csrf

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
                           id="nomor_dokumen"
                           value="{{ $nomorDokumen }}"
                           readonly
                           class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 text-gray-500 font-mono cursor-not-allowed">
                    <div class="absolute inset-y-0 right-3 flex items-center">
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-lg">Auto</span>
                    </div>
                </div>
                <p class="mt-1.5 text-xs text-gray-400">Nomor dokumen digenerate otomatis oleh sistem.</p>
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
                               value="{{ old('nama_dokumen') }}"
                               placeholder="Contoh: KTP Anggota, Sertifikat Tanah, ..."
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
                                <option value="{{ $kat->id }}" {{ old('kategori_dokumen_id') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_dokumen_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-gray-400">
                            Belum ada kategori?
                            <a href="{{ route('kategori-dokumen.create') }}" target="_blank" class="text-blue-600 hover:underline">Tambah kategori baru →</a>
                        </p>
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
                                <option value="{{ $ang->id }}" {{ old('anggota_id') == $ang->id ? 'selected' : '' }}>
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
                               value="{{ old('tanggal_upload', now()->toDateString()) }}"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('tanggal_upload') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('tanggal_upload')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Keterangan / Deskripsi
                        </label>
                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  rows="3"
                                  placeholder="Keterangan tambahan tentang dokumen ini (opsional)"
                                  class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all resize-none">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ── UPLOAD FILE ───────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Upload File</h3>
                </div>

                {{-- Dropzone area --}}
                <div id="dropzone"
                     class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50/30 transition-all"
                     onclick="document.getElementById('file').click()">
                    <div id="dropzone-empty">
                        <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-700">Klik untuk pilih file atau drag & drop</p>
                        <p class="text-xs text-gray-400 mt-1">PDF, DOC, DOCX, JPG, JPEG, PNG — Maks. 5 MB</p>
                    </div>
                    <div id="dropzone-preview" class="hidden">
                        <div class="flex items-center justify-center gap-3">
                            <div id="file-icon" class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 text-xs font-bold uppercase"></div>
                            <div class="text-left">
                                <p id="file-name" class="text-sm font-semibold text-gray-800"></p>
                                <p id="file-size" class="text-xs text-gray-400 mt-0.5"></p>
                            </div>
                        </div>
                        <p class="text-xs text-blue-600 mt-3 hover:underline">Klik untuk ganti file</p>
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
            </div>

            {{-- ── TOMBOL AKSI ───────────────────────────────────── --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('dokumen.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit"
                        id="btn-simpan-dokumen"
                        class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Upload Dokumen
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        const fileInput  = document.getElementById('file');
        const dropzone   = document.getElementById('dropzone');
        const emptyState = document.getElementById('dropzone-empty');
        const preview    = document.getElementById('dropzone-preview');
        const fileIcon   = document.getElementById('file-icon');
        const fileName   = document.getElementById('file-name');
        const fileSize   = document.getElementById('file-size');

        function formatBytes(bytes) {
            if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
            if (bytes >= 1024)    return (bytes / 1024).toFixed(2) + ' KB';
            return bytes + ' Bytes';
        }

        function showPreview(file) {
            const ext = file.name.split('.').pop().toUpperCase();
            fileIcon.textContent = ext;
            fileName.textContent = file.name;
            fileSize.textContent = formatBytes(file.size);
            emptyState.classList.add('hidden');
            preview.classList.remove('hidden');
        }

        fileInput.addEventListener('change', function () {
            if (this.files[0]) showPreview(this.files[0]);
        });

        // Drag & drop support
        dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('border-blue-400', 'bg-blue-50/30'); });
        dropzone.addEventListener('dragleave', () => { dropzone.classList.remove('border-blue-400', 'bg-blue-50/30'); });
        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('border-blue-400', 'bg-blue-50/30');
            const dt = e.dataTransfer;
            if (dt.files.length) {
                fileInput.files = dt.files;
                showPreview(dt.files[0]);
            }
        });
    </script>
    @endpush

</x-app-layout>
