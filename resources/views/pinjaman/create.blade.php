<x-app-layout>
    <x-slot name="title">Ajukan Pinjaman</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('pinjaman.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Pengajuan Pinjaman</h2>
                <p class="text-sm text-gray-500 mt-0.5">Buat pengajuan pinjaman baru untuk anggota</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <form method="POST" action="{{ route('pinjaman.store') }}" id="form-pinjaman" novalidate>
            @csrf

            {{-- ── ANGGOTA ────────────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Data Pemohon</h3>
                </div>

                <div>
                    <label for="anggota_id" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Anggota <span class="text-red-500">*</span>
                    </label>
                    <select id="anggota_id" name="anggota_id"
                            class="w-full px-4 py-2.5 text-sm border {{ $errors->has('anggota_id') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                        <option value="">— Pilih Anggota —</option>
                        @foreach ($anggotas as $ang)
                            <option value="{{ $ang->id }}"
                                {{ old('anggota_id', $anggotaTerpilih?->id) == $ang->id ? 'selected' : '' }}>
                                [{{ $ang->nomor_anggota }}] {{ $ang->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('anggota_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ── DETAIL PINJAMAN ─────────────────────────── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-amber-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Detail Pinjaman</h3>
                </div>

                <div class="space-y-4">
                    {{-- Jumlah Pinjaman --}}
                    <div>
                        <label for="jumlah_pinjaman" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Jumlah Pinjaman <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-semibold text-gray-500">Rp</span>
                            <input type="number" id="jumlah_pinjaman" name="jumlah_pinjaman"
                                   value="{{ old('jumlah_pinjaman') }}" min="100000" step="100000"
                                   placeholder="0"
                                   class="w-full pl-10 pr-4 py-2.5 text-sm border {{ $errors->has('jumlah_pinjaman') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all preview-input">
                        </div>
                        @error('jumlah_pinjaman')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        <p class="mt-1 text-xs text-gray-400">Minimal Rp 100.000</p>
                    </div>

                    {{-- Bunga & Tenor (2 kolom) --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="bunga_persen" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Bunga / Bulan <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" id="bunga_persen" name="bunga_persen"
                                       value="{{ old('bunga_persen', '1.5') }}" min="0" max="100" step="0.1"
                                       class="w-full pl-4 pr-8 py-2.5 text-sm border {{ $errors->has('bunga_persen') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all preview-input">
                                <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm text-gray-400">%</span>
                            </div>
                            @error('bunga_persen')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="tenor_bulan" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Tenor <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" id="tenor_bulan" name="tenor_bulan"
                                       value="{{ old('tenor_bulan', '12') }}" min="1" max="120"
                                       class="w-full pl-4 pr-12 py-2.5 text-sm border {{ $errors->has('tenor_bulan') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all preview-input">
                                <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm text-gray-400">bln</span>
                            </div>
                            @error('tenor_bulan')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Tanggal Pengajuan --}}
                    <div>
                        <label for="tanggal_pengajuan" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tanggal Pengajuan <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="tanggal_pengajuan" name="tanggal_pengajuan"
                               value="{{ old('tanggal_pengajuan', now()->toDateString()) }}"
                               class="w-full px-4 py-2.5 text-sm border {{ $errors->has('tanggal_pengajuan') ? 'border-red-400 bg-red-50' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        @error('tanggal_pengajuan')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    {{-- Tujuan Pinjaman --}}
                    <div>
                        <label for="tujuan_pinjaman" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tujuan Pinjaman
                        </label>
                        <textarea id="tujuan_pinjaman" name="tujuan_pinjaman" rows="2"
                                  placeholder="Contoh: Modal usaha, Renovasi rumah, Pendidikan, ..."
                                  class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all resize-none">{{ old('tujuan_pinjaman') }}</textarea>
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

            {{-- ── PREVIEW OTOMATIS ──────────────────────────── --}}
            <div id="preview-angsuran" class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-5 mb-5 text-white hidden">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-200 mb-3">Kalkulasi Otomatis</p>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <p class="text-xs text-blue-200">Total Bunga</p>
                        <p class="text-lg font-bold mt-0.5" id="preview-bunga">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-blue-200">Total Bayar</p>
                        <p class="text-lg font-bold mt-0.5" id="preview-total">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-blue-200">Angsuran/Bln</p>
                        <p class="text-xl font-bold mt-0.5" id="preview-angsuran-per-bulan">—</p>
                    </div>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('pinjaman.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit" id="btn-simpan"
                        class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Pengajuan
                </button>
            </div>
        </form>
    </div>

    {{-- Preview Kalkulasi Real-time --}}
    <script>
        function formatRupiah(n) {
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        function hitungPreview() {
            const jumlah = parseFloat(document.getElementById('jumlah_pinjaman').value) || 0;
            const bunga  = parseFloat(document.getElementById('bunga_persen').value) || 0;
            const tenor  = parseInt(document.getElementById('tenor_bulan').value) || 0;
            const box    = document.getElementById('preview-angsuran');

            if (jumlah > 0 && tenor > 0) {
                const bungaPerBln   = jumlah * (bunga / 100);
                const totalBunga    = bungaPerBln * tenor;
                const totalKembalian = jumlah + totalBunga;
                const angsuranPerBln = (jumlah / tenor) + bungaPerBln;

                document.getElementById('preview-bunga').textContent             = formatRupiah(totalBunga);
                document.getElementById('preview-total').textContent             = formatRupiah(totalKembalian);
                document.getElementById('preview-angsuran-per-bulan').textContent = formatRupiah(angsuranPerBln);
                box.classList.remove('hidden');
            } else {
                box.classList.add('hidden');
            }
        }

        document.querySelectorAll('.preview-input').forEach(el => {
            el.addEventListener('input', hitungPreview);
        });

        // Jalankan saat halaman load jika ada old values
        hitungPreview();
    </script>
</x-app-layout>
