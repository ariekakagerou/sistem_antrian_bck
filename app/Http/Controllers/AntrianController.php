<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AntrianController extends Controller
{
    /**
     * Menampilkan halaman informasi antrian
     */
    public function index()
    {
        // Ambil data layanan yang tersedia
        $layanan = Layanan::all();
        
        // Ambil antrian yang sedang aktif (menunggu atau diproses)
        $antrianAktif = Antrian::with('layanan')
            ->antrianAktif() // Menggunakan scope yang sudah diupdate
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Jika user sudah login, ambil riwayat antriannya
        $riwayatAntrian = [];
        if (auth()->check()) {
            $riwayatAntrian = Antrian::with('layanan')
                ->where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
        }

        return view('layouts.informasi-antrian', [
            'layanan' => $layanan,
            'antrianAktif' => $antrianAktif,
            'riwayatAntrian' => $riwayatAntrian
        ]);
    }

    /**
     * Menangani pengambilan nomor antrian
     */
    /**
     * Menyimpan antrian baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'poli' => 'required|in:umum,gigi,anak,kandungan,mata',
            'nama' => 'nullable|string|max:255'
        ]);

        // Generate nomor antrian
        $prefix = match($request->poli) {
            'umum' => 'A',
            'gigi' => 'A',
            'anak' => 'B',
            'kandungan' => 'C',
            'mata' => 'D',
            default => 'X'
        };

        // Cari nomor antrian terakhir untuk poli ini
        $lastAntrian = Antrian::where('nomor_antrian', 'like', $prefix.'-%')
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = 1;
        if ($lastAntrian) {
            $lastNumber = (int) substr($lastAntrian->nomor_antrian, 2);
            $nextNumber = $lastNumber + 1;
        }

        $nomorAntrian = $prefix . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Simpan ke database
        $antrian = new Antrian();
        $antrian->nomor_antrian = $nomorAntrian;
        $antrian->nama_pasien = $request->nama ?? 'Pasien';
        $antrian->poli = $request->poli;
        $antrian->status = 'menunggu';
        $antrian->save();

        // Redirect ke halaman yang sama dengan pesan sukses
        return redirect()->back()->with([
            'success' => 'Nomor antrian berhasil diambil!',
            'nomor_antrian' => $nomorAntrian,
            'poli' => $request->poli
        ]);
    }

    /**
     * @deprecated Gunakan store() sebagai gantinya
     */
    public function ambilAntrian(Request $request)
    {
        $request->validate([
            'layanan_id' => 'required|exists:layanan,id'
        ]);

        // Cek apakah user sudah mengambil antrian yang belum selesai
        $antrianAktif = Antrian::where('user_id', auth()->id())
            ->whereIn('status', ['menunggu', 'dipanggil'])
            ->exists();

        if ($antrianAktif) {
            return back()->with('error', 'Anda sudah memiliki antrian yang belum selesai');
        }

        // Ambil nomor antrian terakhir untuk layanan ini
        $nomorTerakhir = Antrian::where('layanan_id', $request->layanan_id)
            ->whereDate('created_at', now())
            ->max('nomor_antrian') ?? 0;

        // Buat antrian baru
        $antrian = Antrian::create([
            'user_id' => auth()->id(),
            'layanan_id' => $request->layanan_id,
            'nomor_antrian' => $nomorTerakhir + 1,
            'status' => 'menunggu',
            'tanggal' => now()
        ]);

        return redirect()->route('informasiantrian')
            ->with('success', 'Nomor antrian Anda: ' . $antrian->nomor_antrian);
    }

    /**
     * Menampilkan riwayat antrian user
     */
    public function riwayat()
    {
        $riwayat = Antrian::with('layanan')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('antrian.riwayat', compact('riwayat'));
    }
}
