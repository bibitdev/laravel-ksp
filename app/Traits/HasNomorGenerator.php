<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

trait HasNomorGenerator
{
    /**
     * Generate nomor urut otomatis berdasarkan prefix dan kolom di tabel.
     *
     * Format: PREFIX-YYYY-NNN (contoh: KSP-ANG-2024-001)
     *
     * @param  string  $prefix   Prefix nomor (contoh: KSP-ANG, KSP-PIN, KSP-DOK)
     * @param  string  $column   Nama kolom nomor di tabel (default: nomor_anggota)
     * @param  int     $padding  Panjang padding angka urut (default: 3)
     */
    public static function generateNomor(string $prefix, string $column = 'nomor_anggota', int $padding = 3): string
    {
        $tahun = now()->year;
        $like = "{$prefix}-{$tahun}-%";

        $last = static::where($column, 'like', $like)
            ->orderBy($column, 'desc')
            ->value($column);

        if ($last) {
            $lastNumber = (int) substr($last, strrpos($last, '-') + 1);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return "{$prefix}-{$tahun}-" . str_pad($nextNumber, $padding, '0', STR_PAD_LEFT);
    }
}
