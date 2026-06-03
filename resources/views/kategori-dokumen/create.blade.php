<x-app-layout>
    <x-slot name="title">Tambah Kategori Dokumen</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('kategori-dokumen.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Tambah Kategori Dokumen</h2>
                <p class="text-sm text-gray-500 mt-0.5">Buat kategori baru untuk pengarsipan dokumen</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <form method="POST"
              action="{{ route('kategori-dokumen.store') }}"
              id="form-tambah-kategori"
              novalidate>
            @csrf

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-9 h-9 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Detail Kategori</h3>
                </div>

                <div class="space-y-4">
                    {{-- Nama Kategori --}}
                    <div>
                        <label for="nama_kategori" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="nama_kategori"
                               name="nama_kategori"
                               value="{{ old('nama_kategori') }}"
                               placeholder="Contoh: KTP, Sertifikat Tanah, Perjanjian Kredit, ..."
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('nama_kategori') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('nama_kategori')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Keterangan
                        </label>
                        <textarea id="keterangan"
                                  name="keterangan"
                                  rows="4"
                                  placeholder="Deskripsi singkat tentang jenis dokumen dalam kategori ini (opsional)"
                                  class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all resize-none">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('kategori-dokumen.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit"
                        id="btn-simpan-kategori"
                        class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
