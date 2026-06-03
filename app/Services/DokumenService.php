<?php

namespace App\Services;

use App\Models\Dokumen;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DokumenService
{
    /**
     * Upload file dokumen ke storage dan return path-nya.
     *
     * @param  UploadedFile  $file
     * @param  string  $subfolder  Subfolder di dalam dokumen/ (anggota|pinjaman|jaminan|lainnya)
     * @return string  Path relatif file yang tersimpan
     */
    public function uploadFile(UploadedFile $file, string $subfolder = 'lainnya'): string
    {
        $allowedSubfolders = ['anggota', 'pinjaman', 'jaminan', 'lainnya'];
        if (! in_array($subfolder, $allowedSubfolders)) {
            $subfolder = 'lainnya';
        }

        return $file->store("dokumen/{$subfolder}", 'public');
    }

    /**
     * Hapus file dokumen dari storage.
     */
    public function deleteFile(string $filePath): bool
    {
        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->delete($filePath);
        }

        return false;
    }

    /**
     * Ambil URL publik dokumen.
     */
    public function getPublicUrl(string $filePath): string
    {
        return Storage::disk('public')->url($filePath);
    }

    /**
     * Cari dokumen berdasarkan keyword.
     *
     * @param  string  $keyword
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function search(string $keyword)
    {
        return Dokumen::with(['anggota', 'kategoriDokumen'])
            ->where(function ($query) use ($keyword) {
                $query->where('nama_dokumen', 'like', "%{$keyword}%")
                    ->orWhere('nomor_dokumen', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('anggota', fn ($q) => $q->where('nama', 'like', "%{$keyword}%"))
                    ->orWhereHas('anggota', fn ($q) => $q->where('nomor_anggota', 'like', "%{$keyword}%"));
            });
    }

    /**
     * Ambil info file (ukuran dalam human-readable format).
     */
    public function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' Bytes';
    }
}
