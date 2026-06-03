<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HasDocumentUpload
{
    /**
     * Upload file ke storage publik dan return path-nya.
     *
     * @param  UploadedFile  $file
     * @param  string  $folder  Folder tujuan (relatif dari storage/app/public/)
     * @return string  Path file yang tersimpan
     */
    public function uploadDocument(UploadedFile $file, string $folder = 'dokumen/lainnya'): string
    {
        return $file->store($folder, 'public');
    }

    /**
     * Hapus file dari storage.
     *
     * @param  string|null  $path
     */
    public function deleteDocument(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    /**
     * Ambil URL publik file.
     *
     * @param  string|null  $path
     */
    public function getDocumentUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Cek apakah file ada di storage.
     */
    public function documentExists(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        return Storage::disk('public')->exists($path);
    }
}
