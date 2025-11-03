<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Loket;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    /**
     * Menampilkan semua antrian dari semua loket (opsional)
     * GET /api/antrian
     */
    public function index()
    {
        $antrians = Antrian::with('loket')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $antrians
        ]);
    }

    /**
     * Mengambil nomor antrian baru untuk loket tertentu
     * POST /api/antrian/{loket_id}
     */
    public function store($loket_id)
    {
        $loket = Loket::find($loket_id);
        if (!$loket) {
            return response()->json([
                'success' => false,
                'message' => 'Loket tidak ditemukan'
            ], 404);
        }

        // Gunakan fungsi dari model Loket
        $nomor = $loket->generateNomorAntrian();

        $antrian = Antrian::create([
            'loket_id' => $loket->id,
            'nomor_antrian' => $nomor,
            'status' => 'menunggu'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nomor antrian berhasil diambil',
            'data' => $antrian
        ], 201);
    }

    /**
     * Update status antrian (dipanggil / selesai)
     * PUT /api/antrian/{id}/status
     */
    public function updateStatus(Request $request, $id)
    {
        $antrian = Antrian::find($id);
        if (!$antrian) {
            return response()->json([
                'success' => false,
                'message' => 'Antrian tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|in:menunggu,dipanggil,selesai'
        ]);

        // Update status antrian
        if ($validated['status'] === 'dipanggil') {
            $antrian->panggil();
        } elseif ($validated['status'] === 'selesai') {
            $antrian->selesai();
        } else {
            $antrian->update(['status' => 'menunggu']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status antrian diperbarui',
            'data' => $antrian
        ]);
    }

    /**
     * Menampilkan antrian yang sedang dipanggil dari semua loket
     * GET /api/antrian/dipanggil
     */
    public function sedangDipanggil()
    {
        $data = Antrian::with('loket')
            ->where('status', 'dipanggil')
            ->orderBy('waktu_panggil', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Menampilkan antrian menunggu berdasarkan loket
     * GET /api/antrian/menunggu/{loket_id}
     */
    public function menungguPerLoket($loket_id)
    {
        $data = Antrian::where('loket_id', $loket_id)
            ->where('status', 'menunggu')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
