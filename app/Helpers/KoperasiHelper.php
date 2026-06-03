<?php

namespace App\Helpers;

use App\Models\Anggota;
use App\Models\Dokumen;
use App\Models\Pinjaman;

class KoperasiHelper
{
    /**
     * Format angka menjadi format Rupiah.
     *
     * Contoh: 1500000 → "Rp 1.500.000"
     *
     * @param  float|int|string  $amount
     * @param  bool  $showSymbol  Tampilkan simbol "Rp" atau tidak
     */
    public static function formatRupiah(float|int|string $amount, bool $showSymbol = true): string
    {
        $formatted = number_format((float) $amount, 0, ',', '.');

        return $showSymbol ? "Rp {$formatted}" : $formatted;
    }

    /**
     * Generate nomor anggota baru.
     *
     * Format: KSP-ANG-YYYY-NNN
     * Contoh: KSP-ANG-2024-001
     */
    public static function generateNomorAnggota(): string
    {
        return Anggota::generateNomor('KSP-ANG', 'nomor_anggota');
    }

    /**
     * Generate nomor pinjaman baru.
     *
     * Format: KSP-PIN-YYYY-NNN
     * Contoh: KSP-PIN-2024-001
     */
    public static function generateNomorPinjaman(): string
    {
        return Pinjaman::generateNomor('KSP-PIN', 'nomor_pinjaman');
    }

    /**
     * Generate nomor dokumen baru.
     *
     * Format: KSP-DOK-YYYY-NNN
     * Contoh: KSP-DOK-2024-001
     */
    public static function generateNomorDokumen(): string
    {
        return Dokumen::generateNomor('KSP-DOK', 'nomor_dokumen');
    }

    /**
     * Format tanggal ke format Indonesia.
     *
     * Contoh: 2024-01-15 → "15 Januari 2024"
     */
    public static function formatTanggal(string|\Carbon\Carbon $tanggal): string
    {
        $carbon = $tanggal instanceof \Carbon\Carbon
            ? $tanggal
            : \Carbon\Carbon::parse($tanggal);

        return $carbon->translatedFormat('d F Y');
    }

    /**
     * Singkat nama bulan dalam Bahasa Indonesia.
     *
     * Contoh: 1 → "Jan", 12 → "Des"
     */
    public static function namaBulan(int $bulan): string
    {
        $bulanMap = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $bulanMap[$bulan] ?? '-';
    }
}
