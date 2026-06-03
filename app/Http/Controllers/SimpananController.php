<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpananRequest;
use App\Models\Anggota;
use App\Models\Simpanan;
use App\Services\SimpananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SimpananController extends Controller
{
    public function __construct(
        private readonly SimpananService $simpananService
    ) {}

    // ────────────────────────────────────────────────────────────────
    // INDEX
    // ────────────────────────────────────────────────────────────────

    public function index(Request $request): View
    {
        $query = Simpanan::with(['anggota', 'pencatat'])
            ->latest('tanggal_simpan');

        // Search anggota (nama / nomor anggota)
        if ($request->filled('search')) {
            $kw = $request->search;
            $query->whereHas('anggota', fn ($q) =>
                $q->where('nama', 'like', "%{$kw}%")
                  ->orWhere('nomor_anggota', 'like', "%{$kw}%")
            );
        }

        // Filter jenis simpanan
        if ($request->filled('jenis')) {
            $query->where('jenis_simpanan', $request->jenis);
        }

        // Filter tanggal dari
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_simpan', '>=', $request->dari);
        }

        // Filter tanggal sampai
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_simpan', '<=', $request->sampai);
        }

        $simpanans  = $query->paginate(15)->withQueryString();
        $statistik  = $this->simpananService->getRekapGlobal();

        // Statistik difilter berdasarkan query yang sama (untuk konteks filter)
        $hasFilter = $request->hasAny(['search', 'jenis', 'dari', 'sampai']);

        return view('simpanan.index', compact('simpanans', 'statistik', 'hasFilter'));
    }

    // ────────────────────────────────────────────────────────────────
    // CREATE
    // ────────────────────────────────────────────────────────────────

    public function create(Request $request): View
    {
        $anggotas       = Anggota::where('status', 'aktif')->orderBy('nama')->get();
        $anggotaTerpilih = $request->filled('anggota_id')
            ? Anggota::find($request->anggota_id)
            : null;

        return view('simpanan.create', compact('anggotas', 'anggotaTerpilih'));
    }

    // ────────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────────

    public function store(SimpananRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['dicatat_oleh'] = auth()->id();

        Simpanan::create($data);

        return redirect()
            ->route('simpanan.index')
            ->with('success', 'Transaksi simpanan berhasil dicatat.');
    }

    // ────────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────────

    public function show(Simpanan $simpanan): View
    {
        $simpanan->load(['anggota', 'pencatat']);
        $rekapAnggota = $this->simpananService->getRekap($simpanan->anggota_id);

        return view('simpanan.show', compact('simpanan', 'rekapAnggota'));
    }

    // ────────────────────────────────────────────────────────────────
    // EDIT
    // ────────────────────────────────────────────────────────────────

    public function edit(Simpanan $simpanan): View
    {
        $simpanan->load('anggota');
        $anggotas = Anggota::orderBy('nama')->get();

        return view('simpanan.edit', compact('simpanan', 'anggotas'));
    }

    // ────────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────────

    public function update(SimpananRequest $request, Simpanan $simpanan): RedirectResponse
    {
        $simpanan->update($request->validated());

        return redirect()
            ->route('simpanan.show', $simpanan)
            ->with('success', 'Data simpanan berhasil diperbarui.');
    }

    // ────────────────────────────────────────────────────────────────
    // DESTROY
    // ────────────────────────────────────────────────────────────────

    public function destroy(Simpanan $simpanan): RedirectResponse
    {
        $simpanan->delete();

        return redirect()
            ->route('simpanan.index')
            ->with('success', 'Data simpanan berhasil dihapus.');
    }
}
