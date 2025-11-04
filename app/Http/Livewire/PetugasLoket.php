<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Antrian;
use App\Models\Loket;
use Illuminate\Support\Facades\Auth;

class PetugasLoket extends Component
{
    use WithPagination;

    public $antrianAktif;
    public $antrianBerikutnya;
    public $riwayatAntrian;
    public $loket;
    public $search = '';
    public $filterStatus = '';
    protected $queryString = ['search' => ['except' => ''], 'filterStatus' => ['except' => '']];

    protected $listeners = [
        'antrianDiperbarui' => 'perbaruiData',
        'refreshComponent' => '$refresh',
        'antrianDipanggil' => 'handleAntrianDipanggil'
    ];

    public function mount()
    {
        $this->perbaruiData();
    }

    public function perbaruiData()
    {
        $this->antrianAktif = Antrian::where('status', 'diproses')
            ->where('loket_id', auth()->user()->loket_id)
            ->latest()
            ->first();

        $this->antrianBerikutnya = Antrian::where('status', 'menunggu')
            ->orderBy('created_at', 'asc')
            ->first();

        $this->riwayatAntrian = Antrian::where('status', 'selesai')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        $this->loket = Loket::find(auth()->user()->loket_id) ?? (object)[
            'status' => 'offline',
            'nama_loket' => 'Loket ' . auth()->user()->loket_id
        ];
    }

    public function panggil($antrianId)
    {
        $antrian = Antrian::findOrFail($antrianId);
        
        // If there's an active queue, mark it as skipped first
        if ($this->antrianAktif) {
            $this->lewatiAntrian($this->antrianAktif->id);
        }
        
        $antrian->update([
            'status' => 'diproses',
            'loket_id' => auth()->user()->loket_id,
            'user_id' => auth()->id(),
            'waktu_panggil' => now(),
        ]);

        $this->emit('queue-called', [
            'nomor_antrian' => $antrian->nomor_antrian,
            'loket' => $this->loket->nama_loket ?? 'Loket',
        ]);

        $this->perbaruiData();
    }

    public function selesaiAntrian($antrianId)
    {
        $antrian = Antrian::findOrFail($antrianId);
        $antrian->update([
            'status' => 'selesai',
            'waktu_selesai' => now(),
        ]);

        $this->perbaruiData();
    }

    public function lewatiAntrian($antrianId)
    {
        $antrian = Antrian::findOrFail($antrianId);
        $antrian->update([
            'status' => 'dilewati',
            'waktu_selesai' => now(),
        ]);

        $this->perbaruiData();
    }

    public function toggleStatusLoket()
    {
        $loket = Loket::find(auth()->user()->loket_id);
        if ($loket) {
            $newStatus = $loket->status === 'online' ? 'offline' : 'online';
            $loket->update(['status' => $newStatus]);
            $this->loket->status = $newStatus;
            
            $this->dispatchBrowserEvent('notify', [
                'type' => 'success',
                'message' => 'Status loket berhasil diubah menjadi ' . $newStatus
            ]);
        }
    }

    public function handleAntrianDipanggil($data)
    {
        $this->dispatchBrowserEvent('play-sound', $data);
    }

    public function render()
    {
        $antrian = Antrian::query()
            ->when($this->filterStatus, function($query) {
                $query->where('status', $this->filterStatus);
            }, function($query) {
                $query->whereIn('status', ['menunggu', 'diproses']);
            })
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('nomor_antrian', 'like', '%' . $this->search . '%')
                      ->orWhere('nama_pasien', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByRaw("CASE 
                WHEN status = 'diproses' THEN 1 
                WHEN status = 'menunggu' THEN 2 
                ELSE 3 
            END")
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return view('livewire.petugas.loket', [
            'antrian' => $antrian
        ]);
    }
}
