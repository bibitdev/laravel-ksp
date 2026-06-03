<?php

namespace App\Services;

use App\Models\Angsuran;
use App\Models\Pinjaman;

class AngsuranService
{
    /**
     * Cek apakah ada angsuran yang sudah lewat jatuh tempo dan belum dibayar,
     * lalu update statusnya menjadi 'terlambat'.
     */
    public function syncStatusTerlambat(): int
    {
        return Angsuran::where('status', 'belum')
            ->where('tanggal_jatuh_tempo', '<', now()->toDateString())
            ->update(['status' => 'terlambat']);
    }

    /**
     * Hitung denda berdasarkan jumlah hari terlambat.
     *
     * @param  float  $jumlahAngsuran
     * @param  int    $hariTerlambat
     * @param  float  $persenDendaPerHari  Default 0.1% per hari
     */
    public function hitungDenda(float $jumlahAngsuran, int $hariTerlambat, float $persenDendaPerHari = 0.001): float
    {
        if ($hariTerlambat <= 0) {
            return 0;
        }

        return round($jumlahAngsuran * $persenDendaPerHari * $hariTerlambat, 2);
    }

    /**
     * Hitung jumlah hari terlambat dari tanggal jatuh tempo.
     */
    public function hitungHariTerlambat(string $tanggalJatuhTempo): int
    {
        $jatuhTempo = \Carbon\Carbon::parse($tanggalJatuhTempo);

        if ($jatuhTempo->isFuture()) {
            return 0;
        }

        return (int) $jatuhTempo->diffInDays(now());
    }

    /**
     * Cek apakah semua angsuran pinjaman sudah lunas.
     */
    public function isPinjamanLunas(Pinjaman $pinjaman): bool
    {
        return ! $pinjaman->angsurans()
            ->whereIn('status', ['belum', 'terlambat'])
            ->exists();
    }

    /**
     * Ambil angsuran berikutnya yang belum dibayar.
     */
    public function getAngsuranBerikutnya(Pinjaman $pinjaman): ?Angsuran
    {
        return $pinjaman->angsurans()
            ->whereIn('status', ['belum', 'terlambat'])
            ->orderBy('ke_angsuran')
            ->first();
    }
}
