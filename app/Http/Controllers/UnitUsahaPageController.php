<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\KategoriUnitUsaha;
use App\Models\UnitUsaha;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\UnitUsahaCodeGenerator;

class UnitUsahaPageController extends Controller
{
    public function data(): JsonResponse
    {
        $units = UnitUsaha::with([
            'kategori:id,nama',
            'divisi:id,nama',
        ])->get();

        return response()->json([
            'data' => $units,
        ]);
    }

    public function create(): View
    {
        return view('unit-usaha.create', [
            'kategoris' => KategoriUnitUsaha::orderBy('nama')->get(),
            'divisis' => Divisi::orderBy('nama')->get(),
        ]);
    }

    public function store(
        Request $request,
        UnitUsahaCodeGenerator $codeGenerator
    ): RedirectResponse {
        $validated = $request->validate([
            'nama' => 'required|string|max:150|unique:unit_usaha,nama',
            'profil' => 'nullable|string',
            'kategori_id' => 'required|integer|exists:kategori_unit_usaha,id',
            'divisi_id' => 'required|integer|exists:divisi,id',
        ]);

        $validated['kode_unik'] = $codeGenerator->generate();

        UnitUsaha::create($validated);

        return redirect()
            ->route('unit-usaha.index')
            ->with('success', 'Unit usaha berhasil ditambahkan.');
    }
}
