<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Loket;
use App\Models\Antrian;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the staff dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get the currently logged-in user
        $user = Auth::user();
        
        // Get the first available counter or create a default one
        $loket = Loket::first();
        
        if (!$loket) {
            // If no counter exists, create a default one
            $loket = Loket::create([
                'nama_loket' => 'Loket 1',
                'deskripsi' => 'Loket Utama',
                'is_online' => true,
            ]);
        }
        
        // Get active queues for this counter
        $antrianAktif = Antrian::where('status', 'diproses')
            ->where('loket_id', $loket->id)
            ->orderBy('created_at', 'desc')
            ->first();
            
        // Get waiting queues with pagination
        $antrian = Antrian::where('status', 'menunggu')
            ->orderBy('created_at', 'asc')
            ->paginate(10);
            
        // Get the next queue in line (first in the waiting list)
        $antrianSelanjutnya = Antrian::where('status', 'menunggu')
            ->orderBy('created_at', 'asc')
            ->first();
            
        // Get completed queues for the sidebar
        $antrianSelesai = Antrian::where('status', 'selesai')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();
            
        // For backward compatibility
        $antrianMenunggu = $antrian->getCollection();

        return view('livewire.petugas.petugas-loket', [
            'loket' => [
                'id' => $loket->id,
                'nomor' => $loket->nama_loket,
                'deskripsi' => $loket->deskripsi,
                'is_online' => $loket->is_online,
            ],
            'antrianAktif' => $antrianAktif,
            'antrian' => $antrian,
            'antrianMenunggu' => $antrianMenunggu,
            'antrianSelesai' => $antrianSelesai,
            'antrianSelanjutnya' => $antrianSelanjutnya,
            'user' => $user,
        ]);
    }
}
