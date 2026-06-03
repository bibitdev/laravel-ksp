<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriDokumenRequest;
use App\Models\KategoriDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KategoriDokumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // TODO: implement — tampilkan semua kategori dokumen
        $kategoris = KategoriDokumen::withCount('dokumens')->orderBy('nama_kategori')->paginate(15);

        return view('kategori-dokumen.index', compact('kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // TODO: implement — form tambah kategori baru
        return view('kategori-dokumen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KategoriDokumenRequest $request): RedirectResponse
    {
        // TODO: implement — simpan kategori baru
        KategoriDokumen::create($request->validated());

        return redirect()->route('kategori-dokumen.index')
            ->with('success', 'Kategori dokumen berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriDokumen $kategoriDokumen): View
    {
        // TODO: implement — form edit kategori
        return view('kategori-dokumen.edit', compact('kategoriDokumen'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KategoriDokumenRequest $request, KategoriDokumen $kategoriDokumen): RedirectResponse
    {
        // TODO: implement — update kategori
        $kategoriDokumen->update($request->validated());

        return redirect()->route('kategori-dokumen.index')
            ->with('success', 'Kategori dokumen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriDokumen $kategoriDokumen): RedirectResponse
    {
        // TODO: implement — validasi apakah masih ada dokumen yang terhubung
        if ($kategoriDokumen->dokumens()->exists()) {
            return redirect()->route('kategori-dokumen.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih memiliki dokumen.');
        }

        $kategoriDokumen->delete();

        return redirect()->route('kategori-dokumen.index')
            ->with('success', 'Kategori dokumen berhasil dihapus.');
    }
}
