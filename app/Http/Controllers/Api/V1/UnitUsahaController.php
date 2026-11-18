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
            'success' => true,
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
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        $validated['kode_unik'] = $codeGenerator->generate();

        $unit = UnitUsaha::create($validated);

        $unit->refresh();
        $unit->load(['kategori', 'divisi']);

        return response()->json([
            'success' => true,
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
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        $unit->update($validated);

        $unit->refresh();
        $unit->load(['kategori', 'divisi']);

        return response()->json([
            'success' => true,
            'data' => $unit
        ], 200);
    }

    // DELETE: Menghapus unit usaha
    public function destroy($id): JsonResponse
    {
        $unit = UnitUsaha::findOrFail($id);

        $unit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Unit usaha berhasil dihapus.'
        ], 200);
    }

}