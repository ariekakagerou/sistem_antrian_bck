<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loket;
use Illuminate\Http\Request;

class LoketController extends Controller
{
    /**
     * Menampilkan semua loket yang tersedia
     * GET /api/loket
     */
    public function index()
    {
        $lokets = Loket::all();
        return response()->json([
            'success' => true,
            'data' => $lokets
        ]);
    }

    /**
     * Menambahkan loket baru
     * POST /api/loket
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_loket' => 'required|string|max:100',
            'deskripsi'  => 'nullable|string',
        ]);

        $loket = Loket::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Loket berhasil ditambahkan',
            'data' => $loket
        ], 201);
    }

    /**
     * Menampilkan detail satu loket
     * GET /api/loket/{id}
     */
    public function show($id)
    {
        $loket = Loket::find($id);
        if (!$loket) {
            return response()->json([
                'success' => false,
                'message' => 'Loket tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $loket
        ]);
    }

    /**
     * Mengedit data loket
     * PUT /api/loket/{id}
     */
    public function update(Request $request, $id)
    {
        $loket = Loket::find($id);
        if (!$loket) {
            return response()->json([
                'success' => false,
                'message' => 'Loket tidak ditemukan'
            ], 404);
        }

        $loket->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Loket berhasil diperbarui',
            'data' => $loket
        ]);
    }

    /**
     * Menghapus loket
     * DELETE /api/loket/{id}
     */
    public function destroy($id)
    {
        $loket = Loket::find($id);
        if (!$loket) {
            return response()->json([
                'success' => false,
                'message' => 'Loket tidak ditemukan'
            ], 404);
        }

        $loket->delete();

        return response()->json([
            'success' => true,
            'message' => 'Loket berhasil dihapus'
        ]);
    }
}
