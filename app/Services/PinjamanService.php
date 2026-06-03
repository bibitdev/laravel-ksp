<?php

namespace App\Services;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Support\Collection;

class PinjamanService
{
    /**
     * Hitung angsuran per bulan menggunakan metode flat rate.
     *
     * @param  float  $jumlahPinjaman
     * @param  float  $bungaPersen  Bunga per bulan (%)
     * @param  int    $tenorBulan
     */
    public function hitungAngsuranPerBulan(float $jumlahPinjaman, float $bungaPersen, int $tenorBulan): float
    {
        $bunga            = $jumlahPinjaman * ($bungaPersen / 100);
        $pokokPerBulan    = $jumlahPinjaman / $tenorBulan;
        $angsuranPerBulan = $pokokPerBulan + $bunga;

        return round($angsuranPerBulan, 2);
    }

    /**
     * Hitung total bunga yang harus dibayar selama tenor.
     */
    public function hitungTotalBunga(float $jumlahPinjaman, float $bungaPersen, int $tenorBulan): float
    {
        $bungaPerBulan = $jumlahPinjaman * ($bungaPersen / 100);

        return round($bungaPerBulan * $tenorBulan, 2);
    }

    /**
     * Hitung total yang harus dikembalikan (pokok + total bunga).
     */
    public function hitungTotalKembalian(float $jumlahPinjaman, float $bungaPersen, int $tenorBulan): float
    {
        return $jumlahPinjaman + $this->hitungTotalBunga($jumlahPinjaman, $bungaPersen, $tenorBulan);
    }

    /**
     * Generate jadwal angsuran lengkap untuk sebuah pinjaman.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function generateJadwalAngsuran(Pinjaman $pinjaman): Collection
    {
        $jadwal           = collect();
        $pokokPerBulan    = round($pinjaman->jumlah_pinjaman / $pinjaman->tenor_bulan, 2);
        $bungaPerBulan    = round($pinjaman->jumlah_pinjaman * ($pinjaman->bunga_persen / 100), 2);
        $angsuranPerBulan = $pokokPerBulan + $bungaPerBulan;
        $tanggalMulai     = $pinjaman->tanggal_disetujui ?? $pinjaman->tanggal_pengajuan ?? now();

        for ($i = 1; $i <= $pinjaman->tenor_bulan; $i++) {
            $jadwal->push([
                'ke_angsuran'         => $i,
                'jumlah_angsuran'     => $angsuranPerBulan,
                'jumlah_pokok'        => $pokokPerBulan,
                'jumlah_bunga'        => $bungaPerBulan,
                'tanggal_jatuh_tempo' => $tanggalMulai->copy()->addMonths($i)->toDateString(),
            ]);
        }

        return $jadwal;
    }

    /**
     * Pastikan jadwal angsuran pinjaman sudah tersimpan di database.
     *
     * @return Collection<int, Angsuran>
     */
    public function ensureJadwalAngsuranTersimpan(Pinjaman $pinjaman): Collection
    {
        if ($pinjaman->angsurans()->exists()) {
            return $pinjaman->angsurans()->orderBy('ke_angsuran')->get();
        }

        $jadwal = $this->generateJadwalAngsuran($pinjaman);

        return $jadwal->map(function (array $item) use ($pinjaman) {
            return Angsuran::create([
                'pinjaman_id'         => $pinjaman->id,
                'anggota_id'          => $pinjaman->anggota_id,
                'ke_angsuran'         => $item['ke_angsuran'],
                'jumlah_angsuran'     => $item['jumlah_angsuran'],
                'jumlah_pokok'        => $item['jumlah_pokok'],
                'jumlah_bunga'        => $item['jumlah_bunga'],
                'tanggal_jatuh_tempo' => $item['tanggal_jatuh_tempo'],
                'status'              => 'belum',
            ]);
        });
    }

    /**
     * Hitung sisa pinjaman (outstanding) berdasarkan angsuran yang sudah dibayar.
     */
    public function hitungSisaPinjaman(Pinjaman $pinjaman): float
    {
        $totalDibayar = $pinjaman->angsurans()
            ->where('status', 'sudah')
            ->sum('jumlah_pokok');

        return max(0, (float) $pinjaman->jumlah_pinjaman - (float) $totalDibayar);
    }

    /**
     * Statistik global pinjaman (digunakan di index dan dashboard).
     *
     * @return array<string, float|int>
     */
    public function getStatistikGlobal(): array
    {
        $total     = Pinjaman::count();
        $aktif     = Pinjaman::where('status', 'disetujui')->count();
        $lunas     = Pinjaman::where('status', 'lunas')->count();
        $pending   = Pinjaman::where('status', 'pending')->count();
        $ditolak   = Pinjaman::where('status', 'ditolak')->count();

        // Total nominal outstanding (pokok belum terbayar)
        $outstanding = 0;
        Pinjaman::where('status', 'disetujui')
            ->with('angsurans')
            ->each(function ($p) use (&$outstanding) {
                $dibayar      = $p->angsurans->where('status', 'sudah')->sum('jumlah_pokok');
                $outstanding += max(0, (float) $p->jumlah_pinjaman - (float) $dibayar);
            });

        // Total nominal semua pinjaman
        $totalNominal = (float) Pinjaman::sum('jumlah_pinjaman');

        return compact('total', 'aktif', 'lunas', 'pending', 'ditolak', 'outstanding', 'totalNominal');
    }

    /**
     * Ringkasan pinjaman per anggota (untuk halaman detail anggota).
     *
     * @return array<string, mixed>
     */
    public function getRingkasanAnggota(int $anggotaId): array
    {
        $pinjamans = Pinjaman::where('anggota_id', $anggotaId)
            ->with('angsurans')
            ->get();

        $aktif          = $pinjamans->whereIn('status', ['pending', 'disetujui'])->count();
        $totalNominal   = $pinjamans->sum('jumlah_pinjaman');
        $statusTerakhir = $pinjamans->sortByDesc('tanggal_pengajuan')->first()?->status;

        $sisaTotal = 0;
        foreach ($pinjamans->where('status', 'disetujui') as $p) {
            $dibayar    = $p->angsurans->where('status', 'sudah')->sum('jumlah_pokok');
            $sisaTotal += max(0, (float) $p->jumlah_pinjaman - (float) $dibayar);
        }

        return [
            'aktif'          => $aktif,
            'totalNominal'   => (float) $totalNominal,
            'sisaTotal'      => $sisaTotal,
            'statusTerakhir' => $statusTerakhir,
        ];
    }
}
