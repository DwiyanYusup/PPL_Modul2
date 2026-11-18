<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\KategoriUnitUsaha;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReferenceDataController extends Controller
{
    // GET: Daftar kategori
    public function kategori(): JsonResponse
    {
        $kategori = KategoriUnitUsaha::query()
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return response()->json([
            'success' => true,
            'data' => $kategori,
        ], 200);
    }

    // POST: Tambah kategori
    public function storeKategori(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kategori_unit_usaha', 'nama'),
            ],
        ]);

        $kategori = KategoriUnitUsaha::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan.',
            'data' => $kategori,
        ], 201);
    }

    // PUT: Edit kategori
    public function updateKategori(Request $request, $id): JsonResponse
    {
        $kategori = KategoriUnitUsaha::findOrFail($id);

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kategori_unit_usaha', 'nama')
                    ->ignore($kategori->id),
            ],
        ]);

        $kategori->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui.',
            'data' => $kategori->fresh(),
        ], 200);
    }

    // DELETE: Hapus kategori jika tidak digunakan
    public function destroyKategori($id): JsonResponse
    {
        $kategori = KategoriUnitUsaha::findOrFail($id);

        if ($kategori->unitUsaha()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak dapat dihapus karena masih digunakan oleh unit usaha.',
            ], 409);
        }

        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus.',
        ], 200);
    }

    // GET: Daftar divisi
    public function divisi(): JsonResponse
    {
        $divisi = Divisi::query()
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return response()->json([
            'success' => true,
            'data' => $divisi,
        ], 200);
    }
    // POST: Tambah divisi
    public function storeDivisi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('divisi', 'nama'),
            ],
        ]);

        $divisi = Divisi::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Divisi berhasil ditambahkan.',
            'data' => $divisi,
        ], 201);
    }

    // PUT: Edit divisi
    public function updateDivisi(Request $request, $id): JsonResponse
    {
        $divisi = Divisi::findOrFail($id);

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('divisi', 'nama')->ignore($divisi->id),
            ],
        ]);

        $divisi->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Divisi berhasil diperbarui.',
            'data' => $divisi->fresh(),
        ], 200);
    }

    // DELETE: Hapus divisi jika tidak digunakan
    public function destroyDivisi($id): JsonResponse
    {
        $divisi = Divisi::findOrFail($id);

        if ($divisi->unitUsaha()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Divisi tidak dapat dihapus karena masih digunakan oleh unit usaha.',
            ], 409);
        }

        $divisi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Divisi berhasil dihapus.',
        ], 200);
    }
}