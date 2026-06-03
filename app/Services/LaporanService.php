<?php

namespace App\Services;

use App\Models\Angsuran;
use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LaporanService
{
    /**
     * Laporan simpanan dalam rentang periode tertentu.
     *
     * @return array<string, mixed>
     */
    public function laporanSimpanan(Carbon $dari, Carbon $sampai): array
    {
        $simpanans = Simpanan::with('anggota')
            ->whereBetween('tanggal_simpan', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal_simpan')
            ->get();

        return [
            'data'         => $simpanans,
            'total'        => $simpanans->sum('jumlah'),
            'total_pokok'  => $simpanans->where('jenis_simpanan', 'pokok')->sum('jumlah'),
            'total_wajib'  => $simpanans->where('jenis_simpanan', 'wajib')->sum('jumlah'),
            'total_sukarela' => $simpanans->where('jenis_simpanan', 'sukarela')->sum('jumlah'),
            'periode_dari' => $dari->format('d/m/Y'),
            'periode_sampai' => $sampai->format('d/m/Y'),
        ];
    }

    /**
     * Laporan pinjaman dalam rentang periode tertentu.
     *
     * @return array<string, mixed>
     */
    public function laporanPinjaman(Carbon $dari, Carbon $sampai): array
    {
        $pinjamans = Pinjaman::with('anggota')
            ->whereBetween('tanggal_pengajuan', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal_pengajuan')
            ->get();

        return [
            'data'              => $pinjamans,
            'total_pinjaman'    => $pinjamans->sum('jumlah_pinjaman'),
            'total_disetujui'   => $pinjamans->where('status', 'disetujui')->count(),
            'total_pending'     => $pinjamans->where('status', 'pending')->count(),
            'total_ditolak'     => $pinjamans->where('status', 'ditolak')->count(),
            'total_lunas'       => $pinjamans->where('status', 'lunas')->count(),
            'periode_dari'      => $dari->format('d/m/Y'),
            'periode_sampai'    => $sampai->format('d/m/Y'),
        ];
    }

    /**
     * Laporan angsuran per bulan.
     *
     * @return array<string, mixed>
     */
    public function laporanAngsuranBulanan(int $bulan, int $tahun): array
    {
        $angsurans = Angsuran::with(['pinjaman.anggota'])
            ->whereMonth('tanggal_jatuh_tempo', $bulan)
            ->whereYear('tanggal_jatuh_tempo', $tahun)
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        return [
            'data'           => $angsurans,
            'total_tagihan'  => $angsurans->sum('jumlah_angsuran'),
            'total_terbayar' => $angsurans->where('status', 'sudah')->sum('jumlah_angsuran'),
            'total_belum'    => $angsurans->whereIn('status', ['belum', 'terlambat'])->sum('jumlah_angsuran'),
            'bulan'          => Carbon::create($tahun, $bulan)->translatedFormat('F Y'),
        ];
    }

    /**
     * Laporan daftar anggota aktif/nonaktif.
     *
     * @return array<string, mixed>
     */
    public function laporanAnggota(?string $status = null): array
    {
        $query = Anggota::query();

        if ($status) {
            $query->where('status', $status);
        }

        $anggotas = $query->orderBy('nomor_anggota')->get();

        return [
            'data'            => $anggotas,
            'total'           => $anggotas->count(),
            'total_aktif'     => $anggotas->where('status', 'aktif')->count(),
            'total_nonaktif'  => $anggotas->where('status', 'nonaktif')->count(),
        ];
    }
}
