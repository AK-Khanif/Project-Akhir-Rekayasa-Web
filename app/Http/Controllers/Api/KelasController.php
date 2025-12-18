<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KelasController extends Controller
{
    // GET /api/kelas
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Kelas::all()
        ]);
    }

    // POST /api/kelas
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kelas' => 'required|string|max:50',
            'tingkat'    => 'required|string|max:20',
            'jurusan'    => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $kelas = Kelas::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Kelas berhasil ditambahkan',
            'data' => $kelas
        ], 201);
    }

    // GET /api/kelas/{id}
    public function show($id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json([
                'status' => false,
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $kelas
        ]);
    }

    // PUT /api/kelas/{id}
    public function update(Request $request, $id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json([
                'status' => false,
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_kelas' => 'required|string|max:50',
            'tingkat'    => 'required|string|max:20',
            'jurusan'    => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $kelas->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Kelas berhasil diperbarui',
            'data' => $kelas
        ]);
    }

    // DELETE /api/kelas/{id}
    public function destroy($id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json([
                'status' => false,
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }

        $kelas->delete();

        return response()->json([
            'status' => true,
            'message' => 'Kelas berhasil dihapus'
        ]);
    }
}
