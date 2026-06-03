<x-app-layout>
    <x-slot name="title">Detail Dokumen — {{ $dokumen->nama_dokumen }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('dokumen.index') }}"
               class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Detail Dokumen</h2>
                <p class="text-sm text-gray-500 mt-0.5">Informasi lengkap arsip dokumen</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('dokumen.edit', $dokumen) }}"
               id="btn-edit-dokumen"
               class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <form method="POST"
                  action="{{ route('dokumen.destroy', $dokumen) }}"
                  id="form-hapus-dokumen"
                  onsubmit="return confirm('Hapus dokumen \'{{ addslashes($dokumen->nama_dokumen) }}\'?\nFile juga akan dihapus permanen dari server.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        id="btn-hapus-dokumen"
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
             HERO CARD DOKUMEN
             ═══════════════════════════════════ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="h-20 bg-gradient-to-r from-indigo-600 to-indigo-700"></div>
            <div class="px-6 pb-6">
                <div class="flex items-end justify-between -mt-8 mb-4">
                    {{-- Ikon tipe file --}}
                    @php
                        $ext = strtolower($dokumen->tipe_file ?? '');
                        $iconBg = match($ext) {
                            'pdf'                => 'bg-red-500',
                            'jpg','jpeg','png'   => 'bg-green-500',
                            'doc','docx'         => 'bg-blue-500',
                            default              => 'bg-gray-400',
                        };
                    @endphp
                    <div class="w-16 h-16 {{ $iconBg }} rounded-2xl border-4 border-white shadow-md flex items-center justify-center flex-shrink-0">
                        <span class="text-white text-sm font-extrabold uppercase">
                            {{ strtoupper($ext) ?: '?' }}
                        </span>
                    </div>

                    {{-- Tombol aksi file --}}
                    @if ($fileExists)
                        <div class="flex items-center gap-2 mt-10">
                            <a href="{{ route('dokumen.preview', $dokumen) }}"
                               id="btn-preview-dokumen"
                               target="_blank"
                               class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Preview
                            </a>
                            <a href="{{ route('dokumen.download', $dokumen) }}"
                               id="btn-download-dokumen"
                               class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                Download
                            </a>
                        </div>
                    @else
                        <div class="mt-10">
                            <span class="inline-flex items-center gap-1.5 px-3 py-2 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                File tidak ditemukan
                            </span>
                        </div>
                    @endif
                </div>

                <h1 class="text-xl font-bold text-gray-900">{{ $dokumen->nama_dokumen }}</h1>
                <div class="flex items-center gap-2 mt-1.5">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-mono font-semibold">
                        {{ $dokumen->nomor_dokumen }}
                    </span>
                    @if ($dokumen->kategoriDokumen)
                        <span class="text-gray-400">•</span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                            {{ $dokumen->kategoriDokumen->nama_kategori }}
                        </span>
                    @endif
                    @if ($fileExists)
                        <span class="text-gray-400">•</span>
                        <span class="text-xs text-gray-500">{{ $fileSize }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             PREVIEW AREA (PDF / Gambar)
             ═══════════════════════════════════ --}}
        @if ($fileExists)
            @php $tipe = strtolower($dokumen->tipe_file ?? ''); @endphp

            @if (in_array($tipe, ['jpg', 'jpeg', 'png']))
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 bg-emerald-50 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900">Preview Gambar</h3>
                        </div>
                    </div>
                    <div class="p-4 bg-gray-50 flex justify-center">
                        <img src="{{ route('dokumen.preview', $dokumen) }}"
                             alt="{{ $dokumen->nama_dokumen }}"
                             class="max-h-[500px] rounded-xl object-contain shadow-sm">
                    </div>
                </div>
            @elseif ($tipe === 'pdf')
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 bg-red-50 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900">Preview PDF</h3>
                        </div>
                        <a href="{{ route('dokumen.preview', $dokumen) }}"
                           target="_blank"
                           class="text-xs font-medium text-indigo-600 hover:underline">
                            Buka di tab baru →
                        </a>
                    </div>
                    <div class="p-0">
                        <iframe src="{{ route('dokumen.preview', $dokumen) }}"
                                class="w-full"
                                style="height: 600px;"
                                title="{{ $dokumen->nama_dokumen }}">
                        </iframe>
                    </div>
                </div>
            @endif
        @endif

        {{-- ═══════════════════════════════════
             INFORMASI LENGKAP
             ═══════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Detail Dokumen --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-indigo-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Informasi Dokumen</h3>
                </div>

                <dl class="space-y-3.5">
                    <div class="flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Nomor Dokumen</dt>
                        <dd>
                            <span class="font-mono text-sm font-semibold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg">
                                {{ $dokumen->nomor_dokumen }}
                            </span>
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Nama Dokumen</dt>
                        <dd class="text-sm font-semibold text-gray-800 text-right">{{ $dokumen->nama_dokumen }}</dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Kategori</dt>
                        <dd>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                {{ $dokumen->kategoriDokumen->nama_kategori ?? '—' }}
                            </span>
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Tanggal Dokumen</dt>
                        <dd class="text-sm font-semibold text-gray-800">
                            {{ $dokumen->tanggal_upload?->translatedFormat('d F Y') ?? '—' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Tipe File</dt>
                        <dd>
                            @php
                                $tipeColor = match(strtolower($dokumen->tipe_file ?? '')) {
                                    'pdf'                => 'bg-red-100 text-red-700',
                                    'jpg','jpeg','png'   => 'bg-green-100 text-green-700',
                                    'doc','docx'         => 'bg-blue-100 text-blue-700',
                                    default              => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $tipeColor }}">
                                {{ $dokumen->tipe_file ?? '—' }}
                            </span>
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Ukuran File</dt>
                        <dd class="text-sm font-semibold text-gray-800">{{ $fileSize }}</dd>
                    </div>
                    @if ($dokumen->deskripsi)
                        <div class="border-t border-gray-50 pt-3.5">
                            <dt class="text-sm text-gray-500 mb-1.5">Keterangan</dt>
                            <dd class="text-sm text-gray-700 leading-relaxed bg-gray-50 rounded-xl p-3">
                                {{ $dokumen->deskripsi }}
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Detail Anggota & Upload --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-8 h-8 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900">Informasi Anggota & Upload</h3>
                </div>

                <dl class="space-y-3.5">
                    <div class="flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Nama Anggota</dt>
                        <dd class="text-sm font-semibold text-gray-800 text-right">
                            {{ $dokumen->anggota->nama ?? '—' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">No. Anggota</dt>
                        <dd>
                            @if ($dokumen->anggota)
                                <span class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg">
                                    {{ $dokumen->anggota->nomor_anggota }}
                                </span>
                            @else
                                <span class="text-sm text-gray-400">—</span>
                            @endif
                        </dd>
                    </div>
                    @if ($dokumen->anggota)
                        <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                            <dt class="text-sm text-gray-500 flex-shrink-0">Detail Anggota</dt>
                            <dd>
                                <a href="{{ route('anggota.show', $dokumen->anggota) }}"
                                   class="text-xs font-medium text-blue-600 hover:underline">
                                    Lihat profil →
                                </a>
                            </dd>
                        </div>
                    @endif
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Diupload oleh</dt>
                        <dd class="text-sm font-medium text-gray-800 text-right">
                            {{ $dokumen->uploadedBy->name ?? '—' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Waktu Upload</dt>
                        <dd class="text-sm text-gray-600 text-right">
                            {{ $dokumen->created_at?->translatedFormat('d F Y, H:i') ?? '—' }}
                        </dd>
                    </div>
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-start gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Diperbarui</dt>
                        <dd class="text-sm text-gray-600 text-right">
                            {{ $dokumen->updated_at?->translatedFormat('d F Y, H:i') ?? '—' }}
                        </dd>
                    </div>

                    {{-- Status File --}}
                    <div class="border-t border-gray-50 pt-3.5 flex justify-between items-center gap-4">
                        <dt class="text-sm text-gray-500 flex-shrink-0">Status File</dt>
                        <dd>
                            @if ($fileExists)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>
                                    Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block"></span>
                                    Tidak Ditemukan
                                </span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             TOMBOL AKSI BAWAH (DOC/DOCX)
             ═══════════════════════════════════ --}}
        @if ($fileExists && in_array(strtolower($dokumen->tipe_file ?? ''), ['doc', 'docx']))
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 flex items-center gap-4">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-blue-800">File Word tidak dapat di-preview langsung</p>
                    <p class="text-sm text-blue-700 mt-0.5">Silakan download file untuk membukanya di Microsoft Word atau Google Docs.</p>
                </div>
                <a href="{{ route('dokumen.download', $dokumen) }}"
                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Download
                </a>
            </div>
        @endif

    </div>
</x-app-layout>
