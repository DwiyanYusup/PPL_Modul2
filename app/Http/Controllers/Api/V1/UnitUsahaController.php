<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\UnitUsaha;
use App\Services\UnitUsahaCodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UnitUsahaController extends Controller
{
    // GET: Mengambil daftar unit usaha
    public function index(): JsonResponse
    {
        $unitUsaha = UnitUsaha::with([
            'kategori:id,nama',
            'divisi:id,nama'
        ])
        ->orderBy('id')
        ->get();

        return response()->json([
            'data' => $unitUsaha
        ], 200);
    }

    // POST: Menambahkan unit usaha baru
    public function store(
        Request $request,
        UnitUsahaCodeGenerator $codeGenerator
    ): JsonResponse {
        $validated = $request->validate([
            'nama' => 'required|string|max:150|unique:unit_usaha,nama',
            'profil' => 'nullable|string',
            'kategori_id' => 'required|integer|exists:kategori_unit_usaha,id',
            'divisi_id' => 'required|integer|exists:divisi,id',
        ]);

        $validated['kode_unik'] = $codeGenerator->generate();

        $unit = UnitUsaha::create($validated);

        $unit->refresh();
        $unit->load(['kategori', 'divisi']);

        return response()->json([
            'message' => 'Unit usaha berhasil ditambahkan',
            'data' => $unit
        ], 201);
    }

    // PUT: Memperbarui data unit usaha
    public function update(Request $request, $id): JsonResponse
    {
        $unit = UnitUsaha::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:150|unique:unit_usaha,nama,' . $unit->id,
            'profil' => 'nullable|string',
            'kategori_id' => 'required|integer|exists:kategori_unit_usaha,id',
            'divisi_id' => 'required|integer|exists:divisi,id',
        ]);

        $unit->update($validated);

        $unit->refresh();
        $unit->load(['kategori', 'divisi']);

        return response()->json([
            'message' => 'Unit usaha berhasil diperbarui',
            'data' => $unit
        ], 200);
    }
}