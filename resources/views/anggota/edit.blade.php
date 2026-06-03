<x-app-layout>
    <x-slot name="title">Edit Anggota — {{ $anggota->nama }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('anggota.show', $anggota) }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Edit Anggota</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    <span class="font-mono text-blue-600">{{ $anggota->nomor_anggota }}</span>
                    &mdash; {{ $anggota->nama }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <form method="POST"
              action="{{ route('anggota.update', $anggota) }}"
              enctype="multipart/form-data"
              id="form-edit-anggota"
              novalidate>
            @csrf
            @method('PATCH')

            {{-- ── NOMOR ANGGOTA ─────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Nomor Anggota</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Anggota</label>
                    <div class="relative">
                        <input type="text"
                               value="{{ $anggota->nomor_anggota }}"
                               readonly
                               class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 text-gray-500 font-mono cursor-not-allowed">
                        <div class="absolute inset-y-0 right-3 flex items-center">
                            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-lg">Tetap</span>
                        </div>
                    </div>
                    <p class="mt-1.5 text-xs text-gray-400">Nomor anggota tidak dapat diubah.</p>
                </div>
            </div>

            {{-- ── DATA PRIBADI ──────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Data Pribadi</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Nama --}}
                    <div class="sm:col-span-2">
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama', $anggota->nama) }}"
                               placeholder="Masukkan nama lengkap"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('nama')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NIK --}}
                    <div>
                        <label for="nik" class="block text-sm font-medium text-gray-700 mb-1.5">
                            NIK <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="nik"
                               name="nik"
                               value="{{ old('nik', $anggota->nik) }}"
                               placeholder="16 digit NIK"
                               maxlength="16"
                               inputmode="numeric"
                               class="w-full px-4 py-2.5 text-sm font-mono border {{ $errors->has('nik') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('nik')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <select id="jenis_kelamin"
                                name="jenis_kelamin"
                                class="w-full px-4 py-2.5 text-sm border {{ $errors->has('jenis_kelamin') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                            <option value="L" {{ old('jenis_kelamin', $anggota->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $anggota->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tempat Lahir --}}
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tempat Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="tempat_lahir"
                               name="tempat_lahir"
                               value="{{ old('tempat_lahir', $anggota->tempat_lahir) }}"
                               placeholder="Kota tempat lahir"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('tempat_lahir') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('tempat_lahir')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tanggal Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="tanggal_lahir"
                               name="tanggal_lahir"
                               value="{{ old('tanggal_lahir', $anggota->tanggal_lahir?->toDateString()) }}"
                               max="{{ now()->subDay()->toDateString() }}"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('tanggal_lahir') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('tanggal_lahir')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="sm:col-span-2">
                        <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Alamat <span class="text-red-500">*</span>
                        </label>
                        <textarea id="alamat"
                                  name="alamat"
                                  rows="3"
                                  placeholder="Alamat lengkap"
                                  class="w-full px-4 py-2.5 text-sm border {{ $errors->has('alamat') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all resize-none">{{ old('alamat', $anggota->alamat) }}</textarea>
                        @error('alamat')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nomor Telepon / HP <span class="text-red-500">*</span>
                        </label>
                        <input type="tel"
                               id="telepon"
                               name="telepon"
                               value="{{ old('telepon', $anggota->telepon) }}"
                               placeholder="08xx-xxxx-xxxx"
                               maxlength="15"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('telepon') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('telepon')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pekerjaan --}}
                    <div>
                        <label for="pekerjaan" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Pekerjaan
                        </label>
                        <input type="text"
                               id="pekerjaan"
                               name="pekerjaan"
                               value="{{ old('pekerjaan', $anggota->pekerjaan) }}"
                               placeholder="Pekerjaan (opsional)"
                               class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    </div>
                </div>
            </div>

            {{-- ── DATA KEANGGOTAAN ──────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Data Keanggotaan</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Tanggal Bergabung --}}
                    <div>
                        <label for="tanggal_bergabung" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tanggal Bergabung <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="tanggal_bergabung"
                               name="tanggal_bergabung"
                               value="{{ old('tanggal_bergabung', $anggota->tanggal_bergabung?->toDateString()) }}"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('tanggal_bergabung') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        @error('tanggal_bergabung')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Status Keanggotaan <span class="text-red-500">*</span>
                        </label>
                        <select id="status"
                                name="status"
                                class="w-full px-4 py-2.5 text-sm border {{ $errors->has('status') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                            <option value="aktif"    {{ old('status', $anggota->status) === 'aktif'    ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $anggota->status) === 'nonaktif' ? 'selected' : '' }}>Non-aktif</option>
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Foto --}}
                    <div class="sm:col-span-2">
                        <label for="foto" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Foto Profil
                        </label>
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-xl bg-gray-100 border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                                @if ($anggota->foto)
                                    <img id="foto-preview"
                                         src="{{ Storage::url($anggota->foto) }}"
                                         alt="{{ $anggota->nama }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <svg id="foto-placeholder" class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <img id="foto-preview" src="#" alt="Preview" class="hidden w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file"
                                       id="foto"
                                       name="foto"
                                       accept="image/jpeg,image/png"
                                       class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer">
                                <p class="mt-1.5 text-xs text-gray-400">
                                    @if ($anggota->foto)
                                        Upload foto baru untuk mengganti foto yang ada.
                                    @else
                                        JPG atau PNG, maks. 2MB. Opsional.
                                    @endif
                                </p>
                                @error('foto')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── TOMBOL AKSI ───────────────────────────────────── --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('anggota.show', $anggota) }}"
                   class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                    ← Kembali ke Detail
                </a>
                <div class="flex items-center gap-3">
                    <a href="{{ route('anggota.index') }}"
                       class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all">
                        Batal
                    </a>
                    <button type="submit"
                            id="btn-update-anggota"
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
        // Preview foto baru sebelum upload
        document.getElementById('foto').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                const img = document.getElementById('foto-preview');
                const placeholder = document.getElementById('foto-placeholder');
                img.src = ev.target.result;
                img.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
    @endpush

</x-app-layout>
