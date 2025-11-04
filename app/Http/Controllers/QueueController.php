<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Loket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QueueController extends Controller
{
    public function index()
    {
        $lokets = Loket::with(['antrians' => function($query) {
            $query->where('status', '!=', 'selesai')
                  ->orderBy('created_at', 'asc');
        }])->get();

        $userQueue = null;
        if (Auth::check()) {
            $userQueue = Antrian::where('user_id', Auth::id())
                               ->whereIn('status', ['menunggu', 'dipanggil'])
                               ->with('loket')
                               ->first();
        }

        return view('queues.index', compact('lokets', 'userQueue'));
    }

    public function takeQueue(Request $request)
    {
        $request->validate([
            'loket_id' => 'required|exists:lokets,id',
            'nama' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:20',
        ]);

        // Cari nomor antrian terakhir untuk loket ini
        $lastQueue = Antrian::where('loket_id', $request->loket_id)
                           ->whereDate('created_at', now())
                           ->max('nomor_antrian') ?? 0;

        $antrian = Antrian::create([
            'loket_id' => $request->loket_id,
            'nomor_antrian' => $lastQueue + 1,
            'nama' => $request->nama,
            'nomor_hp' => $request->nomor_hp,
            'status' => 'menunggu',
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Antrian berhasil diambil',
            'data' => [
                'nomor_antrian' => $antrian->loket->kode . '-' . str_pad($antrian->nomor_antrian, 3, '0', STR_PAD_LEFT),
                'loket' => $antrian->loket->nama,
                'waktu' => $antrian->created_at->format('H:i:s'),
                'estimasi' => $antrian->created_at->addMinutes(15)->format('H:i')
            ]
        ]);
    }

    public function myQueues()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $queues = Antrian::where('user_id', Auth::id())
                        ->with('loket')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        return view('queues.history', compact('queues'));
    }

    public function checkQueue()
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $queue = Antrian::where('user_id', Auth::id())
                       ->whereIn('status', ['menunggu', 'dipanggil'])
                       ->with('loket')
                       ->first();

        return response()->json([
            'has_queue' => $queue ? true : false,
            'queue' => $queue ? [
                'nomor_antrian' => $queue->loket->kode . '-' . str_pad($queue->nomor_antrian, 3, '0', STR_PAD_LEFT),
                'loket' => $queue->loket->nama,
                'status' => $queue->status,
                'waktu' => $queue->created_at->format('H:i:s')
            ] : null
        ]);
    }
}
