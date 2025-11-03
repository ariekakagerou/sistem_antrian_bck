<?php

namespace App\Livewire\Display;

use Livewire\Component;
use App\Models\Antrian;
use App\Models\Loket;
use Carbon\Carbon;

class DisplayAntrian extends Component
{
    public $currentAntrian = null;
    public $nextAntrians = [];
    public $loketInfo = null;

    // Polling untuk auto-refresh setiap 5 detik
    protected $listeners = ['refreshData' => 'loadData'];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        // Ambil antrian yang sedang dipanggil saat ini (yang terbaru)
        $this->currentAntrian = Antrian::where('status', 'dipanggil')
            ->with('loket')
            ->latest('waktu_panggil')
            ->first();

        // Jika tidak ada yang dipanggil, ambil yang sedang menunggu terakhir
        if (!$this->currentAntrian) {
            $this->currentAntrian = Antrian::where('status', 'menunggu')
                ->with('loket')
                ->latest('created_at')
                ->first();
        }

        if ($this->currentAntrian) {
            $this->loketInfo = $this->currentAntrian->loket;
        }

        // Ambil antrian berikutnya (menunggu)
        $menunggu = Antrian::where('status', 'menunggu')
            ->with('loket')
            ->orderBy('created_at', 'asc')
            ->take(4)
            ->get();

        // Jika belum cukup 4, tambahkan yang sudah dipanggil (selain yang sekarang)
        if ($menunggu->count() < 4 && $this->currentAntrian) {
            $dipanggilLain = Antrian::where('status', 'dipanggil')
                ->where('id', '!=', $this->currentAntrian->id)
                ->with('loket')
                ->latest('waktu_panggil')
                ->take(4 - $menunggu->count())
                ->get();
            
            $this->nextAntrians = $menunggu->concat($dipanggilLain);
        } else {
            $this->nextAntrians = $menunggu;
        }
    }

    public function render()
    {
        // Pastikan data sudah dimuat sebelum render
        $this->loadData();
        
        return view('livewire.display.display-antrian');
    }
}
