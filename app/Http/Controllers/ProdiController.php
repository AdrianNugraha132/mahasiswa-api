<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        $prodi = Prodi::all();

        return response()->json([
            'message' => 'Data Prodi',
            'data' => $prodi,
        ], 200);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kd_prodi' => 'required|string|max:5|unique:prodis,kd_prodi',
            'nama_prodi' => 'required|string|max:50',
        ]);

        try {
            $prodi = Prodi::create($validatedData);
            return response()->json([
                'message' => 'Data Prodi berhasil ditambahkan',
                'data' => $prodi,
            ], 201);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Gagal menambahkan data.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Prodi $prodi)
    {
        return response()->json([
            "success" => true,
            "message" => "Detail Data Prodi.",
            "data" => $prodi,
        ], 200);
    }

    public function update(Request $request, Prodi $prodi)
    {
        $validatedData = $request->validate([
            'nama_prodi' => 'sometimes|required|string|max:50',
        ]);

        $prodi->update($validatedData);

        return response()->json([
            "success" => true,
            "message" => "Data Prodi telah diubah.",
            "data" => $prodi,
        ], 200);
    }

    public function destroy(Prodi $prodi)
    {
        $prodi->delete();

        return response()->json([
            "success" => true,
            "message" => "Data Prodi berhasil dihapus.",
        ], 200);
    }
}
