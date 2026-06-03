<?php

namespace App\Services;

use App\Models\Angsuran;
use App\Models\Anggota;
use App\Models\Dokumen;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Illuminate\Database\Eloquent\Collection;

class DashboardService
{
    // ─── Statistik Kartu ───────────────────────────────────────────

    public function getTotalAnggota(): int
    {
        return Anggota::count();
    }

    public function getTotalAnggotaAktif(): int
    {
        return Anggota::where('status', 'aktif')->count();
    }

    public function getTotalDokumen(): int
    {
        return Dokumen::count();
    }

    public function getTotalSimpanan(): float
    {
        return (float) Simpanan::sum('jumlah');
    }

    public function getTotalPinjaman(): int
    {
        return Pinjaman::count();
    }

    public function getTotalPinjamanAktif(): float
    {
        return (float) Pinjaman::where('status', 'disetujui')->sum('jumlah_pinjaman');
    }

    public function getTotalPinjamanPending(): int
    {
        return Pinjaman::where('status', 'pending')->count();
    }

    // ─── Data Tabel ────────────────────────────────────────────────

    /**
     * Ambil 5 dokumen terbaru beserta relasi anggota dan kategori.
     */
    public function getDokumenTerbaru(int $limit = 5): Collection
    {
        return Dokumen::with(['anggota', 'kategoriDokumen'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Ambil 5 pinjaman aktif (status disetujui) terbaru.
     */
    public function getPinjamanAktif(int $limit = 5): Collection
    {
        return Pinjaman::with('anggota')
            ->where('status', 'disetujui')
            ->latest('tanggal_disetujui')
            ->limit($limit)
            ->get();
    }

    /**
     * Ambil angsuran jatuh tempo bulan ini yang belum dibayar.
     */
    public function getAngsuranJatuhTempoBulanIni(): int
    {
        return Angsuran::where('status', 'belum')
            ->whereMonth('tanggal_jatuh_tempo', now()->month)
            ->whereYear('tanggal_jatuh_tempo', now()->year)
            ->count();
    }

    /**
     * Ambil 5 angsuran jatuh tempo (terdekat/terlambat) beserta relasi pinjaman & anggota.
     */
    public function getAngsuranJatuhTempoList(int $limit = 5): Collection
    {
        return Angsuran::with(['pinjaman.anggota'])
            ->whereIn('status', ['belum', 'terlambat'])
            ->where('tanggal_jatuh_tempo', '<=', now()->addDays(7)->toDateString())
            ->orderBy('tanggal_jatuh_tempo')
            ->limit($limit)
            ->get();
    }

    /**
     * Ambil angsuran yang sudah lewat jatuh tempo dan belum dibayar.
     */
    public function getAngsuranTerlambat(): int
    {
        return Angsuran::where('status', 'terlambat')
            ->orWhere(function ($q) {
                $q->where('status', 'belum')
                  ->where('tanggal_jatuh_tempo', '<', now()->toDateString());
            })->count();
    }

    /**
     * Kumpulkan semua data yang dibutuhkan halaman dashboard.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        return [
            // Kartu statistik
            'total_anggota'          => $this->getTotalAnggota(),
            'total_anggota_aktif'    => $this->getTotalAnggotaAktif(),
            'total_dokumen'          => $this->getTotalDokumen(),
            'total_simpanan'         => $this->getTotalSimpanan(),
            'total_pinjaman'         => $this->getTotalPinjaman(),
            'total_pinjaman_aktif'   => $this->getTotalPinjamanAktif(),
            'total_pinjaman_pending' => $this->getTotalPinjamanPending(),

            // Angsuran info
            'angsuran_jatuh_tempo'      => $this->getAngsuranJatuhTempoBulanIni(),
            'angsuran_terlambat'        => $this->getAngsuranTerlambat(),
            'angsuran_jatuh_tempo_list' => $this->getAngsuranJatuhTempoList(),

            // Data tabel
            'dokumen_terbaru' => $this->getDokumenTerbaru(),
            'pinjaman_aktif'  => $this->getPinjamanAktif(),
        ];
    }

    /**
     * @deprecated Gunakan getDashboardData() sebagai gantinya.
     */
    public function getRingkasan(): array
    {
        return $this->getDashboardData();
    }
}
