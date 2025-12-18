<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // GET /api/guru
    public function index()
    {
        $guru = Guru::all();

        return response()->json([
            'status' => true,
            'data' => $guru
        ]);
    }

    // POST /api/guru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nip' => 'required|unique:guru',
            'alamat' => 'required'
        ]);

        $guru = Guru::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data guru berhasil ditambahkan',
            'data' => $guru
        ], 201);
    }

    // GET /api/guru/{id}
    public function show($id)
    {
        $guru = Guru::find($id);

        if (!$guru) {
            return response()->json([
                'status' => false,
                'message' => 'Data guru tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $guru
        ]);
    }

    // PUT /api/guru/{id}
    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);

        if (!$guru) {
            return response()->json([
                'status' => false,
                'message' => 'Data guru tidak ditemukan'
            ], 404);
        }

        $guru->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data guru berhasil diupdate',
            'data' => $guru
        ]);
    }

    // DELETE /api/guru/{id}
    public function destroy($id)
    {
        $guru = Guru::find($id);

        if (!$guru) {
            return response()->json([
                'status' => false,
                'message' => 'Data guru tidak ditemukan'
            ], 404);
        }

        $guru->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data guru berhasil dihapus'
        ]);
    }
}
