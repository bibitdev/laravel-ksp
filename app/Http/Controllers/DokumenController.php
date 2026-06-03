<?php

namespace App\Http\Controllers;

use App\Http\Requests\DokumenRequest;
use App\Models\Anggota;
use App\Models\Dokumen;
use App\Models\KategoriDokumen;
use App\Services\DokumenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenController extends Controller
{
    public function __construct(
        private readonly DokumenService $dokumenService
    ) {}

    // ────────────────────────────────────────────────────────────────
    // INDEX — daftar dokumen dengan search & filter
    // ────────────────────────────────────────────────────────────────

    public function index(Request $request): View
    {
        $query = Dokumen::with(['anggota', 'kategoriDokumen', 'uploadedBy'])
            ->latest('tanggal_upload');

        // Search nama / nomor dokumen
        if ($request->filled('search')) {
            $kw = $request->search;
            $query->where(function ($q) use ($kw) {
                $q->where('nama_dokumen', 'like', "%{$kw}%")
                  ->orWhere('nomor_dokumen', 'like', "%{$kw}%")
                  ->orWhere('deskripsi', 'like', "%{$kw}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_dokumen_id', $request->kategori_id);
        }

        // Filter anggota
        if ($request->filled('anggota_id')) {
            $query->where('anggota_id', $request->anggota_id);
        }

        $dokumens  = $query->paginate(15)->withQueryString();
        $kategoris = KategoriDokumen::orderBy('nama_kategori')->get();
        $anggotas  = Anggota::orderBy('nama')->get(['id', 'nama', 'nomor_anggota']);

        return view('dokumen.index', compact('dokumens', 'kategoris', 'anggotas'));
    }

    // ────────────────────────────────────────────────────────────────
    // CREATE
    // ────────────────────────────────────────────────────────────────

    public function create(): View
    {
        $kategoris    = KategoriDokumen::orderBy('nama_kategori')->get();
        $anggotas     = Anggota::where('status', 'aktif')->orderBy('nama')->get();
        $nomorDokumen = Dokumen::generateNomor('KSP-DOK', 'nomor_dokumen');

        return view('dokumen.create', compact('kategoris', 'anggotas', 'nomorDokumen'));
    }

    // ────────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────────

    public function store(DokumenRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Tentukan subfolder berdasarkan kategori (default: lainnya)
        $subfolder = 'lainnya';

        // Upload file
        $file         = $request->file('file');
        $data['file_path']    = $this->dokumenService->uploadFile($file, $subfolder);
        $data['ukuran_file']  = $file->getSize();
        $data['tipe_file']    = $file->getClientOriginalExtension();
        $data['nomor_dokumen'] = Dokumen::generateNomor('KSP-DOK', 'nomor_dokumen');
        $data['uploaded_by']  = auth()->id();

        // Hapus field 'file' agar tidak masuk fillable
        unset($data['file']);

        Dokumen::create($data);

        return redirect()
            ->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diupload.');
    }

    // ────────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────────

    public function show(Dokumen $dokumen): View
    {
        $dokumen->load(['anggota', 'kategoriDokumen', 'uploadedBy']);

        $fileSize = $dokumen->ukuran_file
            ? $this->dokumenService->formatFileSize($dokumen->ukuran_file)
            : '—';

        $fileExists = Storage::disk('public')->exists($dokumen->file_path ?? '');

        return view('dokumen.show', compact('dokumen', 'fileSize', 'fileExists'));
    }

    // ────────────────────────────────────────────────────────────────
    // EDIT
    // ────────────────────────────────────────────────────────────────

    public function edit(Dokumen $dokumen): View
    {
        $dokumen->load(['anggota', 'kategoriDokumen']);
        $kategoris = KategoriDokumen::orderBy('nama_kategori')->get();
        $anggotas  = Anggota::orderBy('nama')->get();

        $fileSize = $dokumen->ukuran_file
            ? $this->dokumenService->formatFileSize($dokumen->ukuran_file)
            : null;

        return view('dokumen.edit', compact('dokumen', 'kategoris', 'anggotas', 'fileSize'));
    }

    // ────────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────────

    public function update(DokumenRequest $request, Dokumen $dokumen): RedirectResponse
    {
        $data = $request->validated();

        // Jika ada file baru → hapus file lama, upload baru
        if ($request->hasFile('file')) {
            if ($dokumen->file_path) {
                $this->dokumenService->deleteFile($dokumen->file_path);
            }

            $file               = $request->file('file');
            $data['file_path']  = $this->dokumenService->uploadFile($file, 'lainnya');
            $data['ukuran_file'] = $file->getSize();
            $data['tipe_file']  = $file->getClientOriginalExtension();
        }

        unset($data['file']);

        $dokumen->update($data);

        return redirect()
            ->route('dokumen.show', $dokumen)
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    // ────────────────────────────────────────────────────────────────
    // DESTROY
    // ────────────────────────────────────────────────────────────────

    public function destroy(Dokumen $dokumen): RedirectResponse
    {
        // Hapus file fisik dari storage
        if ($dokumen->file_path) {
            $this->dokumenService->deleteFile($dokumen->file_path);
        }

        $dokumen->delete();

        return redirect()
            ->route('dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }

    // ────────────────────────────────────────────────────────────────
    // DOWNLOAD
    // ────────────────────────────────────────────────────────────────

    public function download(Dokumen $dokumen): StreamedResponse|RedirectResponse
    {
        if (! $dokumen->file_path || ! Storage::disk('public')->exists($dokumen->file_path)) {
            return redirect()
                ->route('dokumen.show', $dokumen)
                ->with('error', 'File tidak ditemukan di server.');
        }

        // Gunakan nama dokumen yang bersih sebagai nama file download
        $extension  = $dokumen->tipe_file ?? pathinfo($dokumen->file_path, PATHINFO_EXTENSION);
        $namaFile   = str($dokumen->nama_dokumen)->slug('_') . '.' . $extension;

        return Storage::disk('public')->download($dokumen->file_path, $namaFile);
    }

    // ────────────────────────────────────────────────────────────────
    // PREVIEW — tampilkan file di browser (PDF & gambar inline)
    // ────────────────────────────────────────────────────────────────

    public function preview(Dokumen $dokumen): Response|RedirectResponse|StreamedResponse
    {
        if (! $dokumen->file_path || ! Storage::disk('public')->exists($dokumen->file_path)) {
            return redirect()
                ->route('dokumen.show', $dokumen)
                ->with('error', 'File tidak ditemukan di server.');
        }

        $tipe      = strtolower($dokumen->tipe_file ?? pathinfo($dokumen->file_path, PATHINFO_EXTENSION));
        $mimeTypes = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
        ];

        // Jika tipe file bisa di-preview inline (PDF atau gambar)
        if (isset($mimeTypes[$tipe])) {
            $mimeType = $mimeTypes[$tipe];
            $content  = Storage::disk('public')->get($dokumen->file_path);
            $filename = basename($dokumen->file_path);

            return response($content, 200, [
                'Content-Type'        => $mimeType,
                'Content-Disposition' => "inline; filename=\"{$filename}\"",
                'Cache-Control'       => 'private, max-age=3600',
            ]);
        }

        // Untuk tipe file lain (doc, docx) → langsung download
        return $this->download($dokumen);
    }
}
