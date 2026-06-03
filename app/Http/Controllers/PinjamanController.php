<?php

namespace App\Http\Controllers;

use App\Http\Requests\PinjamanRequest;
use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Services\AngsuranService;
use App\Services\PinjamanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PinjamanController extends Controller
{
    public function __construct(
        private readonly PinjamanService $pinjamanService,
        private readonly AngsuranService $angsuranService
    ) {}

    // ────────────────────────────────────────────────────────────────
    // INDEX
    // ────────────────────────────────────────────────────────────────

    public function index(Request $request): View
    {
        $query = Pinjaman::with(['anggota', 'diproses'])
            ->latest('tanggal_pengajuan');

        // Search anggota (nama / nomor anggota)
        if ($request->filled('search')) {
            $kw = $request->search;
            $query->whereHas('anggota', fn ($q) =>
                $q->where('nama', 'like', "%{$kw}%")
                  ->orWhere('nomor_anggota', 'like', "%{$kw}%")
            );
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pinjamans = $query->paginate(15)->withQueryString();

        // Statistik global
        $statistik = $this->pinjamanService->getStatistikGlobal();

        $hasFilter = $request->hasAny(['search', 'status']);

        return view('pinjaman.index', compact('pinjamans', 'statistik', 'hasFilter'));
    }

    // ────────────────────────────────────────────────────────────────
    // CREATE
    // ────────────────────────────────────────────────────────────────

    public function create(Request $request): View
    {
        $anggotas        = Anggota::where('status', 'aktif')->orderBy('nama')->get();
        $anggotaTerpilih = $request->filled('anggota_id')
            ? Anggota::find($request->anggota_id)
            : null;

        return view('pinjaman.create', compact('anggotas', 'anggotaTerpilih'));
    }

    // ────────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────────

    public function store(PinjamanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Hitung angsuran dan simpan ke kolom
        $data['angsuran_per_bulan'] = $this->pinjamanService->hitungAngsuranPerBulan(
            (float) $data['jumlah_pinjaman'],
            (float) $data['bunga_persen'],
            (int)   $data['tenor_bulan']
        );

        // Auto-generate nomor pinjaman
        $data['nomor_pinjaman'] = Pinjaman::generateNomor('KSP-PIN', 'nomor_pinjaman');
        $data['status']          = 'pending';
        $data['diproses_oleh']   = auth()->id();

        $pinjaman = Pinjaman::create($data);

        return redirect()
            ->route('pinjaman.show', $pinjaman)
            ->with('success', 'Pengajuan pinjaman berhasil disimpan.');
    }

    // ────────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────────

    public function show(Pinjaman $pinjaman): View
    {
        $pinjaman->load(['anggota', 'jaminan', 'angsurans', 'diproses']);

        $totalBunga    = $this->pinjamanService->hitungTotalBunga(
            (float) $pinjaman->jumlah_pinjaman,
            (float) $pinjaman->bunga_persen,
            (int)   $pinjaman->tenor_bulan
        );
        $totalKembalian = $this->pinjamanService->hitungTotalKembalian(
            (float) $pinjaman->jumlah_pinjaman,
            (float) $pinjaman->bunga_persen,
            (int)   $pinjaman->tenor_bulan
        );
        $sisaPinjaman   = $this->pinjamanService->hitungSisaPinjaman($pinjaman);
        $jadwalAngsuran = $this->pinjamanService->generateJadwalAngsuran($pinjaman);
        $totalTerbayar  = $this->angsuranService->getTotalTerbayar($pinjaman);
        $persentase     = $this->angsuranService->getPersentasePelunasan($pinjaman);

        return view('pinjaman.show', compact(
            'pinjaman',
            'totalBunga',
            'totalKembalian',
            'sisaPinjaman',
            'jadwalAngsuran',
            'totalTerbayar',
            'persentase'
        ));
    }

    // ────────────────────────────────────────────────────────────────
    // EDIT
    // ────────────────────────────────────────────────────────────────

    public function edit(Pinjaman $pinjaman): View
    {
        $pinjaman->load('anggota');
        $anggotas = Anggota::orderBy('nama')->get();

        return view('pinjaman.edit', compact('pinjaman', 'anggotas'));
    }

    // ────────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────────

    public function update(PinjamanRequest $request, Pinjaman $pinjaman): RedirectResponse
    {
        $data = $request->validated();

        // Hitung ulang angsuran jika nominal/bunga/tenor berubah
        $data['angsuran_per_bulan'] = $this->pinjamanService->hitungAngsuranPerBulan(
            (float) $data['jumlah_pinjaman'],
            (float) $data['bunga_persen'],
            (int)   $data['tenor_bulan']
        );

        $pinjaman->update($data);

        return redirect()
            ->route('pinjaman.show', $pinjaman)
            ->with('success', 'Data pinjaman berhasil diperbarui.');
    }

    // ────────────────────────────────────────────────────────────────
    // DESTROY
    // ────────────────────────────────────────────────────────────────

    public function destroy(Pinjaman $pinjaman): RedirectResponse
    {
        // Proteksi: tidak boleh hapus jika sudah ada angsuran
        if ($pinjaman->angsurans()->exists()) {
            return back()->with('error',
                'Pinjaman tidak dapat dihapus karena sudah memiliki data angsuran.'
            );
        }

        $pinjaman->delete();

        return redirect()
            ->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil dihapus.');
    }

    // ────────────────────────────────────────────────────────────────
    // UPDATE STATUS (Setujui / Tolak / Lunas)
    // ────────────────────────────────────────────────────────────────

    public function updateStatus(Request $request, Pinjaman $pinjaman): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,disetujui,ditolak,lunas'],
        ]);

        $data = ['status' => $request->status];

        if ($request->status === 'disetujui') {
            $data['tanggal_disetujui']  = now()->toDateString();
            $data['tanggal_jatuh_tempo'] = now()->addMonths($pinjaman->tenor_bulan)->toDateString();
        }

        $pinjaman->update($data);

        if ($request->status === 'disetujui') {
            $this->pinjamanService->ensureJadwalAngsuranTersimpan($pinjaman->fresh());
        }

        $label = match($request->status) {
            'disetujui' => 'disetujui',
            'ditolak'   => 'ditolak',
            'lunas'     => 'ditandai lunas',
            default     => 'diperbarui',
        };

        return back()->with('success', "Status pinjaman berhasil {$label}.");
    }
}
