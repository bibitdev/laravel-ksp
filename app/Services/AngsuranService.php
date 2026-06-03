<?php

namespace App\Services;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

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
        $jatuhTempo = Carbon::parse($tanggalJatuhTempo);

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

    /**
     * Hitung total yang sudah terbayar (jumlah_pokok) untuk sebuah pinjaman.
     */
    public function getTotalTerbayar(Pinjaman $pinjaman): float
    {
        return (float) $pinjaman->angsurans()
            ->where('status', 'sudah')
            ->sum('jumlah_pokok');
    }

    /**
     * Hitung total pembayaran (angsuran + denda) yang sudah dibayar.
     */
    public function getTotalPembayaranTerbayar(Pinjaman $pinjaman): float
    {
        $angsurans = $pinjaman->angsurans()->where('status', 'sudah')->get();

        return (float) $angsurans->sum(fn ($a) => (float) $a->jumlah_angsuran + (float) $a->denda);
    }

    /**
     * Hitung sisa pinjaman (pokok yang belum terbayar).
     */
    public function getSisaPinjaman(Pinjaman $pinjaman): float
    {
        $totalPokokTerbayar = $this->getTotalTerbayar($pinjaman);

        return max(0, (float) $pinjaman->jumlah_pinjaman - $totalPokokTerbayar);
    }

    /**
     * Hitung persentase pelunasan (0–100).
     */
    public function getPersentasePelunasan(Pinjaman $pinjaman): float
    {
        if ((float) $pinjaman->jumlah_pinjaman <= 0) {
            return 0;
        }

        $terbayar = $this->getTotalTerbayar($pinjaman);
        $persen   = ($terbayar / (float) $pinjaman->jumlah_pinjaman) * 100;

        return round(min(100, $persen), 1);
    }

    /**
     * Update status pinjaman otomatis berdasarkan kondisi angsuran.
     * - Jika semua angsuran 'sudah' → pinjaman = 'lunas'
     * - Jika ada yang belum/terlambat → pinjaman = 'disetujui'
     */
    public function updateStatusPinjaman(Pinjaman $pinjaman): void
    {
        if ($this->isPinjamanLunas($pinjaman)) {
            $pinjaman->update(['status' => 'lunas']);
        } elseif ($pinjaman->status === 'lunas') {
            // Revert ke disetujui jika angsuran dihapus/dibatalkan
            $pinjaman->update(['status' => 'disetujui']);
        }
    }

    /**
     * Ambil riwayat angsuran yang sudah dibayar untuk sebuah pinjaman.
     *
     * @return Collection<int, Angsuran>
     */
    public function getRiwayatPinjaman(Pinjaman $pinjaman): Collection
    {
        return $pinjaman->angsurans()
            ->orderBy('ke_angsuran')
            ->get();
    }

    /**
     * Statistik global angsuran untuk halaman index.
     *
     * @return array<string, int|float>
     */
    public function getStatistics(): array
    {
        $totalTagihan  = (float) Angsuran::sum('jumlah_angsuran');
        $totalTerbayar = (float) Angsuran::where('status', 'sudah')->sum('jumlah_angsuran');
        $belum         = Angsuran::where('status', 'belum')->count();
        $terlambat     = Angsuran::where('status', 'terlambat')->count();
        $sudah         = Angsuran::where('status', 'sudah')->count();

        $bulanIni = (float) Angsuran::where('status', 'sudah')
            ->whereMonth('tanggal_angsuran', now()->month)
            ->whereYear('tanggal_angsuran', now()->year)
            ->sum('jumlah_angsuran');

        $pinjamanAktif = Pinjaman::where('status', 'disetujui')->count();
        $pinjamanLunas = Pinjaman::where('status', 'lunas')->count();

        return compact(
            'totalTagihan',
            'totalTerbayar',
            'belum',
            'terlambat',
            'sudah',
            'bulanIni',
            'pinjamanAktif',
            'pinjamanLunas'
        );
    }

    /**
     * Ambil angsuran jatuh tempo bulan ini yang belum dibayar (untuk dashboard).
     *
     * @return Collection<int, Angsuran>
     */
    public function getAngsuranJatuhTempo(int $limit = 5): Collection
    {
        return Angsuran::with(['pinjaman.anggota'])
            ->whereIn('status', ['belum', 'terlambat'])
            ->where('tanggal_jatuh_tempo', '<=', now()->addDays(7)->toDateString())
            ->orderBy('tanggal_jatuh_tempo')
            ->limit($limit)
            ->get();
    }
}
