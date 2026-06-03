<?php

namespace App\Services;

use App\Models\Simpanan;

class SimpananService
{
    /**
     * Hitung total simpanan per anggota.
     */
    public function getTotalPerAnggota(int $anggotaId): float
    {
        return (float) Simpanan::where('anggota_id', $anggotaId)->sum('jumlah');
    }

    /**
     * Hitung total simpanan per jenis untuk satu anggota.
     *
     * @return array<string, float>
     */
    public function getRekap(int $anggotaId): array
    {
        $jenis = ['pokok', 'wajib', 'sukarela'];
        $rekap = [];

        foreach ($jenis as $j) {
            $rekap[$j] = (float) Simpanan::where('anggota_id', $anggotaId)
                ->where('jenis_simpanan', $j)
                ->sum('jumlah');
        }

        $rekap['total'] = array_sum($rekap);

        return $rekap;
    }

    /**
     * Rekap total semua simpanan koperasi per jenis (global).
     *
     * @return array<string, float>
     */
    public function getRekapGlobal(): array
    {
        $jenis = ['pokok', 'wajib', 'sukarela'];
        $rekap = [];

        foreach ($jenis as $j) {
            $rekap[$j] = (float) Simpanan::where('jenis_simpanan', $j)->sum('jumlah');
        }

        $rekap['total'] = array_sum($rekap);

        return $rekap;
    }

    /**
     * Ambil statistik ringkasan (alias dari getRekapGlobal).
     *
     * @return array<string, float>
     */
    public function getStatistics(): array
    {
        return $this->getRekapGlobal();
    }

    /**
     * Total seluruh simpanan (semua anggota).
     */
    public function getTotalSimpanan(): float
    {
        return (float) Simpanan::sum('jumlah');
    }

    /**
     * Ambil simpanan berdasarkan jenis.
     *
     * @param  string  $jenis  pokok|wajib|sukarela
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function getByJenis(string $jenis)
    {
        return Simpanan::with('anggota')
            ->where('jenis_simpanan', $jenis)
            ->latest('tanggal_simpan');
    }

    /**
     * Ambil seluruh simpanan milik anggota tertentu.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function getByAnggota(int $anggotaId)
    {
        return Simpanan::with('pencatat')
            ->where('anggota_id', $anggotaId)
            ->latest('tanggal_simpan');
    }

    /**
     * Format angka menjadi format mata uang Rupiah.
     */
    public function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
