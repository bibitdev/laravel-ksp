<?php

namespace App\Http\Controllers;

use App\Http\Requests\JaminanRequest;
use App\Models\Jaminan;
use App\Models\Pinjaman;
use App\Traits\HasDocumentUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JaminanController extends Controller
{
    use HasDocumentUpload;

    // ────────────────────────────────────────────────────────────────
    // INDEX
    // ────────────────────────────────────────────────────────────────

    public function index(Request $request): View
    {
        $query = Jaminan::with(['pinjaman.anggota'])->latest();

        if ($request->filled('search')) {
            $kw = $request->search;
            $query->where(function ($q) use ($kw) {
                $q->where('nama_jaminan', 'like', "%{$kw}%")
                  ->orWhere('jenis_jaminan', 'like', "%{$kw}%")
                  ->orWhereHas('pinjaman.anggota', fn ($qa) =>
                      $qa->where('nama', 'like', "%{$kw}%")
                  );
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_jaminan', $request->jenis);
        }

        $jaminans  = $query->paginate(15)->withQueryString();
        $hasFilter = $request->hasAny(['search', 'jenis']);

        return view('jaminan.index', compact('jaminans', 'hasFilter'));
    }

    // ────────────────────────────────────────────────────────────────
    // CREATE
    // ────────────────────────────────────────────────────────────────

    public function create(Request $request): View
    {
        $pinjamans       = Pinjaman::with('anggota')
            ->whereDoesntHave('jaminan')
            ->orderByDesc('tanggal_pengajuan')
            ->get();
        $pinjamanTerpilih = $request->filled('pinjaman_id')
            ? Pinjaman::with('anggota')->find($request->pinjaman_id)
            : null;

        return view('jaminan.create', compact('pinjamans', 'pinjamanTerpilih'));
    }

    // ────────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────────

    public function store(JaminanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('file')) {
            $data['file_path'] = $this->uploadDocument($request->file('file'), 'jaminan');
        }

        Jaminan::create($data);

        return redirect()
            ->route('jaminan.index')
            ->with('success', 'Data jaminan berhasil disimpan.');
    }

    // ────────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────────

    public function show(Jaminan $jaminan): View
    {
        $jaminan->load(['pinjaman.anggota']);

        return view('jaminan.show', compact('jaminan'));
    }

    // ────────────────────────────────────────────────────────────────
    // EDIT
    // ────────────────────────────────────────────────────────────────

    public function edit(Jaminan $jaminan): View
    {
        $jaminan->load(['pinjaman.anggota']);
        $pinjamans = Pinjaman::with('anggota')
            ->where(function ($query) use ($jaminan) {
                $query->whereDoesntHave('jaminan')
                    ->orWhere('id', $jaminan->pinjaman_id);
            })
            ->orderByDesc('tanggal_pengajuan')
            ->get();

        return view('jaminan.edit', compact('jaminan', 'pinjamans'));
    }

    // ────────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────────

    public function update(JaminanRequest $request, Jaminan $jaminan): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($jaminan->file_path) {
                $this->deleteDocument($jaminan->file_path);
            }
            $data['file_path'] = $this->uploadDocument($request->file('file'), 'jaminan');
        }

        $jaminan->update($data);

        return redirect()
            ->route('jaminan.show', $jaminan)
            ->with('success', 'Data jaminan berhasil diperbarui.');
    }

    // ────────────────────────────────────────────────────────────────
    // DESTROY
    // ────────────────────────────────────────────────────────────────

    public function destroy(Jaminan $jaminan): RedirectResponse
    {
        if ($jaminan->file_path) {
            $this->deleteDocument($jaminan->file_path);
        }

        $jaminan->delete();

        return redirect()
            ->route('jaminan.index')
            ->with('success', 'Data jaminan berhasil dihapus.');
    }
}
