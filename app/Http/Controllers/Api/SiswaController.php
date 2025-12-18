<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // ======================
    // GET ALL SISWA
    // ======================
    public function index()
    {
        $siswa = Siswa::all();

        return response()->json([
            'status' => true,
            'data' => $siswa
        ]);
    }

    // ======================
    // CREATE SISWA
    // ======================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:100',
            'nis'    => 'required|unique:siswa,nis',
            'kelas'  => 'required|string|max:50',
            'alamat' => 'nullable|string'
        ]);

        $siswa = Siswa::create($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Data siswa berhasil ditambahkan',
            'data'    => $siswa
        ], 201);
    }

    // ======================
    // DETAIL SISWA
    // ======================
    public function show($id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Data siswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $siswa
        ]);
    }

    // ======================
    // UPDATE SISWA
    // ======================
    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Data siswa tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama'   => 'required|string|max:100',
            'nis'    => 'required|unique:siswa,nis,' . $id,
            'kelas'  => 'required|string|max:50',
            'alamat' => 'nullable|string'
        ]);

        $siswa->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Data siswa berhasil diupdate',
            'data'    => $siswa
        ]);
    }

    // ======================
    // DELETE SISWA
    // ======================
    public function destroy($id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Data siswa tidak ditemukan'
            ], 404);
        }

        $siswa->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data siswa berhasil dihapus'
        ]);
    }
}
