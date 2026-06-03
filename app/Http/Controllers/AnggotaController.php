<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnggotaRequest;
use App\Models\Anggota;
use App\Services\PinjamanService;
use App\Services\SimpananService;
use App\Traits\HasDocumentUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    use HasDocumentUpload;

    /**
     * Tampilkan daftar anggota dengan search & pagination.
     */
    public function index(Request $request): View
    {
        $query = Anggota::query();

        // Search berdasarkan nama
        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        // Search berdasarkan NIK
        if ($request->filled('nik')) {
            $query->where('nik', 'like', '%' . $request->nik . '%');
        }

        // Filter status (opsional)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $anggotas = $query->orderByDesc('tanggal_bergabung')
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('anggota.index', compact('anggotas'));
    }

    /**
     * Tampilkan form tambah anggota baru.
     */
    public function create(): View
    {
        $nomorAnggota = Anggota::generateNomor('KSP-ANG', 'nomor_anggota');

        return view('anggota.create', compact('nomorAnggota'));
    }

    /**
     * Simpan anggota baru ke database.
     */
    public function store(AnggotaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Generate nomor anggota otomatis
        $data['nomor_anggota'] = Anggota::generateNomor('KSP-ANG', 'nomor_anggota');

        // Handle upload foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->uploadDocument($request->file('foto'), 'foto-anggota');
        }

        Anggota::create($data);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail anggota beserta statistik.
     */
    public function show(Anggota $anggota): View
    {
        $anggota->loadCount(['dokumens', 'simpanans', 'pinjamans']);

        $totalSimpanan = $anggota->simpanans()->sum('jumlah');
        $totalPinjaman = $anggota->pinjamans()->sum('jumlah_pinjaman');
        $pinjamanAktif = $anggota->pinjamans()->where('status', 'disetujui')->count();

        // Rekap simpanan per jenis untuk dashboard anggota
        $simpananService  = app(SimpananService::class);
        $rekapSimpanan    = $simpananService->getRekap($anggota->id);

        $pinjamanService  = app(PinjamanService::class);
        $ringkasanPinjaman = $pinjamanService->getRingkasanAnggota($anggota->id);

        return view('anggota.show', compact(
            'anggota',
            'totalSimpanan',
            'totalPinjaman',
            'pinjamanAktif',
            'rekapSimpanan',
            'ringkasanPinjaman'
        ));
    }

    /**
     * Tampilkan form edit anggota.
     */
    public function edit(Anggota $anggota): View
    {
        return view('anggota.edit', compact('anggota'));
    }

    /**
     * Update data anggota.
     */
    public function update(AnggotaRequest $request, Anggota $anggota): RedirectResponse
    {
        $data = $request->validated();

        // Handle upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($anggota->foto) {
                $this->deleteDocument($anggota->foto);
            }
            $data['foto'] = $this->uploadDocument($request->file('foto'), 'foto-anggota');
        } else {
            // Jangan overwrite foto lama jika tidak ada upload baru
            unset($data['foto']);
        }

        $anggota->update($data);

        return redirect()
            ->route('anggota.show', $anggota)
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Hapus anggota. Cek relasi terlebih dahulu.
     */
    public function destroy(Anggota $anggota): RedirectResponse
    {
        // Cek apakah masih punya relasi data terkait
        $hasDokumen  = $anggota->dokumens()->exists();
        $hasSimpanan = $anggota->simpanans()->exists();
        $hasPinjaman = $anggota->pinjamans()->exists();

        if ($hasDokumen || $hasSimpanan || $hasPinjaman) {
            return redirect()
                ->route('anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena masih memiliki data terkait (dokumen, simpanan, atau pinjaman).');
        }

        // Hapus foto dari storage jika ada
        if ($anggota->foto) {
            $this->deleteDocument($anggota->foto);
        }

        $anggota->delete();

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
