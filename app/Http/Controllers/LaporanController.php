<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Services\LaporanService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function __construct(
        private readonly LaporanService $laporanService
    ) {}

    public function index(): View
    {
        return view('laporan.index');
    }

    public function anggota(Request $request): View
    {
        $data = $this->laporanService->laporanAnggota($request->filled('status') ? $request->status : null);

        return view('laporan.anggota', $data + [
            'status' => $request->status,
        ]);
    }

    public function dokumen(Request $request): View
    {
        $query = Dokumen::with(['anggota', 'kategoriDokumen', 'uploadedBy'])
            ->latest('tanggal_upload');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_upload', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_upload', '<=', $request->sampai);
        }

        $dokumens = $query->get();

        return view('laporan.dokumen', [
            'data' => $dokumens,
            'total' => $dokumens->count(),
            'total_ukuran' => $dokumens->sum('ukuran_file'),
            'periode_dari' => $request->dari,
            'periode_sampai' => $request->sampai,
        ]);
    }

    public function simpanan(Request $request): View
    {
        [$dari, $sampai] = $this->periode($request);
        $data = $this->laporanService->laporanSimpanan($dari, $sampai);

        return view('laporan.simpanan', $data + [
            'dari' => $dari->toDateString(),
            'sampai' => $sampai->toDateString(),
        ]);
    }

    public function pinjaman(Request $request): View
    {
        [$dari, $sampai] = $this->periode($request);
        $data = $this->laporanService->laporanPinjaman($dari, $sampai);

        return view('laporan.pinjaman', $data + [
            'dari' => $dari->toDateString(),
            'sampai' => $sampai->toDateString(),
        ]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function periode(Request $request): array
    {
        $dari = $request->filled('dari')
            ? Carbon::parse($request->dari)
            : now()->startOfMonth();
        $sampai = $request->filled('sampai')
            ? Carbon::parse($request->sampai)
            : now()->endOfMonth();

        return [$dari, $sampai];
    }
}
