<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::orderBy('created_at', 'DESC')->paginate(5);
        $response = [
            'message' => 'Data Mahasiswa',
            'data' => $mahasiswa,
        ];
        return response()->json($response, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'nim_mahasiswa' => 'required',
            'nama_mahasiswa' => 'required',
            'angkatan_mahasiswa' => 'required',
            'kd_prodi' => 'required',
        ]);

        try {

            $mahasiswa = Mahasiswa::create($validatedData);

            return response()->json([
                'message' => 'Berhasil disimpan',
                'data' => $mahasiswa,
            ], 201);

        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Gagal menyimpan data.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        // Laravel otomatis mencari data berdasarkan NIM. Jika tidak ada, otomatis 404.
        return response()->json([
            "success" => true,
            "message" => "Data Mahasiswa ditemukan.",
            "data" => $mahasiswa,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validatedData = $request->validate([
            'nama_mahasiswa' => 'sometimes|required',
            'angkatan_mahasiswa' => 'sometimes|required',
            'kd_prodi' => 'sometimes|required',
        ]);

        $mahasiswa->update($validatedData);

        return response()->json([
            "success" => true,
            "message" => "Data Mahasiswa telah diubah.",
            "data" => $mahasiswa,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->json([
            "success" => true,
            "message" => "Data Mahasiswa berhasil dihapus.",
        ], 200);
    }
}
