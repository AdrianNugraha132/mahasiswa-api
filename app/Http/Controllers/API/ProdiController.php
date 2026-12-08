<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Prodi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    /**
     * Menampilkan semua data prodi.
     */
    public function index(): JsonResponse
    {
        // Mengambil semua data prodi
        $prodis = Prodi::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Data Prodi',
            'data' => $prodis
        ], 200);
    }

    /**
     * Menyimpan data prodi baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kd_prodi' => 'required|string|max:10|unique:prodis,kd_prodi',
            'nama_prodi' => 'required|string|max:255|unique:prodis,nama_prodi',
        ]);

        $prodi = Prodi::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data Prodi Berhasil Ditambahkan',
            'data' => $prodi
        ], 201);
    }

    /**
     * Menampilkan detail satu data prodi.
     */
    public function show(string $id): JsonResponse
    {
        $prodi = Prodi::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail Data Prodi',
            'data' => $prodi
        ], 200);
    }

    /**
     * Mengupdate data prodi.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        // 1. Cari data berdasarkan primary key yang baru (kd_prodi)
        $prodi = Prodi::findOrFail($id);

        // 2. Validasi
        // PENTING: Karena primary key-nya bukan 'id', aturan unique harus disesuaikan.
        // Kita harus mengecualikan 'kd_prodi' milik record yang sedang diupdate.
        $validated = $request->validate([
            'kd_prodi' => 'sometimes|required|string|max:10|unique:prodis,kd_prodi,' . $prodi->kd_prodi . ',kd_prodi',
            'nama_prodi' => 'required|string|max:255',
        ]);

        // 3. Update data
        $prodi->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data Prodi Berhasil Diperbarui',
            'data' => $prodi
        ], 200);
    }

    /**
     * Menghapus data prodi.
     */
    public function destroy(string $id): JsonResponse
    {
        $prodi = Prodi::findOrFail($id);
        $prodi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data Prodi Berhasil Dihapus'
        ], 200);
    }
}
