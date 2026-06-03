<?php

namespace App\Http\Controllers;

use App\Http\Requests\AngsuranRequest;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Services\AngsuranService;
use App\Services\PinjamanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AngsuranController extends Controller
{
    public function __construct(
        private readonly AngsuranService $angsuranService,
        private readonly PinjamanService $pinjamanService
    ) {}

    // ────────────────────────────────────────────────────────────────
    // INDEX
    // ────────────────────────────────────────────────────────────────

    public function index(Request $request): View
    {
        $this->angsuranService->syncStatusTerlambat();

        $query = Angsuran::with(['pinjaman.anggota', 'pencatat'])
            ->orderBy('tanggal_jatuh_tempo');

        if ($request->filled('search')) {
            $kw = $request->search;
            $query->whereHas('pinjaman', fn ($q) =>
                $q->where('nomor_pinjaman', 'like', "%{$kw}%")
                  ->orWhereHas('anggota', fn ($qa) =>
                      $qa->where('nama', 'like', "%{$kw}%")
                         ->orWhere('nomor_anggota', 'like', "%{$kw}%")
                  )
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('dari')) {
            $query->where('tanggal_jatuh_tempo', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->where('tanggal_jatuh_tempo', '<=', $request->sampai);
        }

        $angsurans = $query->paginate(15)->withQueryString();
        $hasFilter = $request->hasAny(['search', 'status', 'dari', 'sampai']);
        $statistik = $this->angsuranService->getStatistics();

        return view('angsuran.index', compact('angsurans', 'statistik', 'hasFilter'));
    }

    // ────────────────────────────────────────────────────────────────
    // CREATE
    // ────────────────────────────────────────────────────────────────

    public function create(Request $request): View
    {
        $pinjamans = Pinjaman::with('anggota')
            ->where('status', 'disetujui')
            ->orderByDesc('tanggal_disetujui')
            ->get();

        $pinjamanTerpilih = $request->filled('pinjaman_id')
            ? Pinjaman::with('anggota')->find($request->pinjaman_id)
            : null;

        $angsuranBerikutnya = null;
        $totalTerbayar      = 0;
        $sisaPinjaman       = 0;
        $persentase         = 0;

        if ($pinjamanTerpilih) {
            $this->pinjamanService->ensureJadwalAngsuranTersimpan($pinjamanTerpilih);
            $angsuranBerikutnya = $this->angsuranService->getAngsuranBerikutnya($pinjamanTerpilih);
            $totalTerbayar      = $this->angsuranService->getTotalTerbayar($pinjamanTerpilih);
            $sisaPinjaman       = $this->angsuranService->getSisaPinjaman($pinjamanTerpilih);
            $persentase         = $this->angsuranService->getPersentasePelunasan($pinjamanTerpilih);
        }

        return view('angsuran.create', compact(
            'pinjamans',
            'pinjamanTerpilih',
            'angsuranBerikutnya',
            'totalTerbayar',
            'sisaPinjaman',
            'persentase'
        ));
    }

    // ────────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────────

    public function store(AngsuranRequest $request): RedirectResponse
    {
        $data     = $request->validated();
        $pinjaman = Pinjaman::with('anggota')->findOrFail($data['pinjaman_id']);

        if ($pinjaman->status !== 'disetujui') {
            return back()->withInput()->with('error', 'Hanya pinjaman berstatus disetujui yang dapat dibayar angsurannya.');
        }

        $this->pinjamanService->ensureJadwalAngsuranTersimpan($pinjaman);
        $angsuran = $this->angsuranService->getAngsuranBerikutnya($pinjaman);

        if (! $angsuran) {
            return back()->withInput()->with('error', 'Pinjaman ini tidak memiliki angsuran yang belum dibayar.');
        }

        $totalBayar  = (float) $data['jumlah_angsuran'] + (float) ($data['denda'] ?? 0);
        $targetBayar = (float) $angsuran->jumlah_angsuran + (float) ($data['denda'] ?? 0);

        if (round($totalBayar, 2) < round($targetBayar, 2)) {
            return back()->withInput()->with('error', 'Jumlah pembayaran kurang dari tagihan angsuran berikutnya (Rp ' . number_format($angsuran->jumlah_angsuran, 0, ',', '.') . ').');
        }

        $angsuran->update([
            'tanggal_angsuran' => $data['tanggal_angsuran'],
            'denda'            => $data['denda'] ?? 0,
            'status'           => 'sudah',
            'keterangan'       => $data['keterangan'] ?? null,
            'dicatat_oleh'     => auth()->id(),
        ]);

        // Update status pinjaman otomatis
        $this->angsuranService->updateStatusPinjaman($pinjaman->fresh());

        return redirect()
            ->route('angsuran.show', $angsuran)
            ->with('success', 'Pembayaran angsuran ke-' . $angsuran->ke_angsuran . ' berhasil dicatat.');
    }

    // ────────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────────

    public function show(Angsuran $angsuran): View
    {
        $angsuran->load(['pinjaman.anggota', 'pinjaman.angsurans', 'pencatat']);

        $pinjaman   = $angsuran->pinjaman;
        $totalTerbayar = $pinjaman ? $this->angsuranService->getTotalTerbayar($pinjaman) : 0;
        $sisaPinjaman  = $pinjaman ? $this->angsuranService->getSisaPinjaman($pinjaman) : 0;
        $persentase    = $pinjaman ? $this->angsuranService->getPersentasePelunasan($pinjaman) : 0;

        return view('angsuran.show', compact('angsuran', 'totalTerbayar', 'sisaPinjaman', 'persentase'));
    }

    // ────────────────────────────────────────────────────────────────
    // EDIT  (tidak diaktifkan di routes, hanya sebagai safety fallback)
    // ────────────────────────────────────────────────────────────────

    public function edit(Angsuran $angsuran): View
    {
        $angsuran->load(['pinjaman.anggota']);

        return view('angsuran.show', compact('angsuran'));
    }

    // ────────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────────

    public function update(Request $request, Angsuran $angsuran): RedirectResponse
    {
        $request->validate([
            'keterangan' => ['nullable', 'string'],
        ]);

        $angsuran->update(['keterangan' => $request->keterangan]);

        return back()->with('success', 'Keterangan angsuran diperbarui.');
    }

    // ────────────────────────────────────────────────────────────────
    // DESTROY
    // ────────────────────────────────────────────────────────────────

    public function destroy(Angsuran $angsuran): RedirectResponse
    {
        $pinjaman = $angsuran->pinjaman;

        // Hanya angsuran yang sudah dibayar yang dapat dibatalkan
        if ($angsuran->status !== 'sudah') {
            return back()->with('error', 'Hanya pembayaran yang sudah dicatat yang dapat dibatalkan.');
        }

        // Kembalikan status angsuran ke belum/terlambat
        $jatuhTempo = $angsuran->tanggal_jatuh_tempo?->toDateString();
        $statusBaru = $jatuhTempo && $jatuhTempo < now()->toDateString() ? 'terlambat' : 'belum';

        $angsuran->update([
            'tanggal_angsuran' => null,
            'denda'            => 0,
            'status'           => $statusBaru,
            'keterangan'       => null,
            'dicatat_oleh'     => null,
        ]);

        // Hitung ulang & update status pinjaman
        if ($pinjaman) {
            $this->angsuranService->updateStatusPinjaman($pinjaman->fresh());
        }

        return redirect()
            ->route('angsuran.index')
            ->with('success', 'Pembayaran angsuran ke-' . $angsuran->ke_angsuran . ' berhasil dibatalkan.');
    }
}
