<?php

namespace App\Livewire\Petugas;

use Livewire\Component;
use App\Models\Antrian;
use App\Models\Loket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PetugasLoket extends Component
{
    public $loket = null;
    public $antrian = [];
    public $loketId = null;
    public $namaPetugas = '';
    public $searchQuery = '';
    public $filterJenis = 'all';
    public $filterPrioritas = 'all';
    public $filterStatus = 'all';

    // Polling untuk auto-refresh setiap 10 detik
    protected $listeners = ['refreshData' => 'loadData'];

    protected function getDefaultLoketData()
    {
        return [
            'id' => 1,
            'nomor' => '1',
            'nama' => 'Loket 1',
            'selesai_hari_ini' => 0,
            'target_harian' => 100,
            'efisiensi' => 0,
            'waktu_rata_rata' => '00:00',
            'rata_waktu' => '0 menit',
            'antrian_selanjutnya' => 'Tidak ada',
            'antrian_terakhir' => 'Tidak ada',
            'status' => 'online',
            'menunggu' => 0,
            'dipanggil' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'is_online' => true,
            'waktu_buka' => now()->format('H:i'),
            'waktu_tutup' => '22:00',
            'total_antrian' => 0,
            'antrian_selesai' => 0,
            'antrian_dilewati' => 0,
            'waktu_tunggu_rata' => 0
        ];
    }


    public function mount()
    {
        try {
            // Pastikan session auth tersedia
            if (!Auth::check()) {
                return redirect()->route('login');
            }

            // Cek role user
            $user = Auth::user();
            if (!in_array($user->role, ['petugas', 'admin'])) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }
            
            $this->namaPetugas = $user->fullname ?? 'Petugas';
            
            // Inisialisasi data default terlebih dahulu
            $this->loket = $this->getDefaultLoketData();
            $this->loketId = 1; // Default value
            
            // Coba dapatkan data dari database
            try {
                $loketDb = Loket::first();
                if ($loketDb) {
                    $this->loket = array_merge($this->loket, [
                        'id' => $loketDb->id ?? 1,
                        'nomor' => $loketDb->nomor ?? '1',
                        'nama' => $loketDb->nama ?? 'Loket 1',
                        'status' => ($loketDb->status ?? false) ? 'online' : 'offline',
                        'created_at' => $loketDb->created_at ?? now(),
                        'updated_at' => $loketDb->updated_at ?? now()
                    ]);
                    $this->loketId = $loketDb->id;
                }
            } catch (\Exception $dbError) {
                \Log::error('Database error in mount: ' . $dbError->getMessage());
                // Tetap lanjut dengan data default
            }
            
            // Pastikan loadData tidak throw exception
            try {
                $this->loadData();
            } catch (\Exception $loadError) {
                \Log::error('Error in loadData: ' . $loadError->getMessage());
                $this->antrian = [];
            }
            
        } catch (\Exception $e) {
            \Log::error('Critical error in mount: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            // Pastikan data default selalu ada
            $this->loket = $this->getDefaultLoketData();
            $this->loketId = 1;
            $this->antrian = [];
        }
    }

    public function loadData()
    {
        if (!$this->loketId) {
            $this->antrian = [];
            return;
        }

        $query = Antrian::where('loket_id', $this->loketId)
            ->with('loket')
            ->orderBy('created_at', 'desc');

        // Filter status
        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        // Search
        if ($this->searchQuery) {
            $query->where('nomor_antrian', 'like', '%' . $this->searchQuery . '%');
        }

        $this->antrian = $query->get()->map(function($antrian) {
            return [
                'id' => $antrian->id,
                'nomor' => $antrian->nomor_antrian,
                'waktu' => $antrian->created_at->format('H:i'),
                'status' => $antrian->status,
                'pasien' => 'Pasien ' . $antrian->nomor_antrian, // Bisa ditambahkan user_id jika diperlukan
                'jenis' => 'Konsultasi', // Default, bisa ditambahkan field jenis
                'prioritas' => 'normal', // Default, bisa ditambahkan field prioritas
                'waktu_panggil' => $antrian->waktu_panggil ? $antrian->waktu_panggil->format('H:i:s') : null,
            ];
        })->toArray();
    }

    public function updatedSearchQuery()
    {
        // Sanitize search query
        $this->searchQuery = strip_tags(trim($this->searchQuery));
        $this->searchQuery = substr($this->searchQuery, 0, 50); // Limit length
        
        $this->loadData();
    }

    public function updatedFilterJenis()
    {
        $this->loadData();
    }

    public function updatedFilterPrioritas()
    {
        $this->loadData();
    }

    public function filterStatus($status)
    {
        $this->filterStatus = $status;
        $this->loadData();
    }

    public function panggil($antrianId)
    {
        // Authorization check
        if (!Auth::check() || !in_array(Auth::user()->role, ['petugas', 'admin'])) {
            abort(403, 'Unauthorized action');
        }

        $antrian = Antrian::findOrFail($antrianId);
        
        // Verifikasi antrian milik loket yang dikelola petugas
        if ($antrian->loket_id !== $this->loketId) {
            abort(403, 'Anda tidak memiliki akses ke antrian ini.');
        }
        
        if ($antrian->status === 'menunggu') {
            $antrian->panggil();
            $this->loadData();
            session()->flash('success', 'Antrian ' . $antrian->nomor_antrian . ' dipanggil');
        }
    }

    public function panggilSelanjutnya()
    {
        $antrian = Antrian::where('loket_id', $this->loketId)
            ->where('status', 'menunggu')
            ->orderBy('created_at', 'asc')
            ->first();

        if ($antrian) {
            $antrian->panggil();
            $this->loadData();
            session()->flash('success', 'Antrian ' . $antrian->nomor_antrian . ' dipanggil');
        } else {
            session()->flash('info', 'Tidak ada antrian menunggu');
        }
    }

    public function selesai($antrianId)
    {
        // Authorization check
        if (!Auth::check() || !in_array(Auth::user()->role, ['petugas', 'admin'])) {
            abort(403, 'Unauthorized action');
        }

        $antrian = Antrian::findOrFail($antrianId);
        
        // Verifikasi antrian milik loket yang dikelola petugas
        if ($antrian->loket_id !== $this->loketId) {
            abort(403, 'Anda tidak memiliki akses ke antrian ini.');
        }
        
        $antrian->selesai();
        $this->loadData();
        session()->flash('success', 'Antrian ' . $antrian->nomor_antrian . ' selesai');
    }

    public function panggilUlang($antrianId)
    {
        // Authorization check
        if (!Auth::check() || !in_array(Auth::user()->role, ['petugas', 'admin'])) {
            abort(403, 'Unauthorized action');
        }

        $antrian = Antrian::findOrFail($antrianId);
        
        // Verifikasi antrian milik loket yang dikelola petugas
        if ($antrian->loket_id !== $this->loketId) {
            abort(403, 'Anda tidak memiliki akses ke antrian ini.');
        }
        
        if ($antrian->status === 'dipanggil') {
            $antrian->update(['waktu_panggil' => now()]);
            $this->loadData();
            session()->flash('success', 'Antrian ' . $antrian->nomor_antrian . ' dipanggil ulang');
        }
    }

    public function batalkanPanggilan($antrianId)
    {
        // Authorization check
        if (!Auth::check() || !in_array(Auth::user()->role, ['petugas', 'admin'])) {
            abort(403, 'Unauthorized action');
        }

        $antrian = Antrian::findOrFail($antrianId);
        
        // Verifikasi antrian milik loket yang dikelola petugas
        if ($antrian->loket_id !== $this->loketId) {
            abort(403, 'Anda tidak memiliki akses ke antrian ini.');
        }
        
        if ($antrian->status === 'dipanggil') {
            $antrian->update(['status' => 'menunggu', 'waktu_panggil' => null]);
            $this->loadData();
            session()->flash('success', 'Panggilan dibatalkan');
        }
    }

    public function refreshAntrian()
    {
        $this->loadData();
    }

    public function selesaiDipanggil()
    {
        $antrian = Antrian::where('loket_id', $this->loketId)
            ->where('status', 'dipanggil')
            ->first();

        if ($antrian) {
            $antrian->selesai();
            $this->loadData();
            session()->flash('success', 'Antrian selesai');
        }
    }



    public function render()
    {
        try {
            // Pastikan data dasar tersedia
            if (!$this->loketId) $this->loketId = 1;
            if (empty($this->loket)) $this->loket = $this->getDefaultLoketData();
            
            // Pastikan array antrian terdefinisi
            if (!is_array($this->antrian)) {
                $this->antrian = [];
            }
            
            // Hitung statistik dengan error handling
            try {
                $this->hitungStatistik();
            } catch (\Exception $e) {
                \Log::error('Error in hitungStatistik: ' . $e->getMessage());
                // Tetap lanjut dengan data default
                $this->loket['menunggu'] = $this->loket['menunggu'] ?? 0;
                $this->loket['dipanggil'] = $this->loket['dipanggil'] ?? 0;
            }
            
            // Dapatkan data antrian yang sedang dipanggil
            $dipanggilAntrian = null;
            try {
                $dipanggilAntrian = Antrian::where('loket_id', $this->loketId)
                    ->where('status', 'dipanggil')
                    ->latest('waktu_panggil')
                    ->first();
            } catch (\Exception $e) {
                \Log::error('Error getting dipanggilAntrian: ' . $e->getMessage());
                $dipanggilAntrian = null;
            }
            
            // Gabungkan data default dengan data yang ada
            $loketData = array_merge($this->getDefaultLoketData(), $this->loket);
            
            // Pastikan semua key yang diperlukan ada
            $viewData = [
                'loket' => $loketData,
                'antrian' => is_array($this->antrian) ? $this->antrian : [],
                'namaPetugas' => $this->namaPetugas ?? 'Petugas',
                'dipanggilAntrian' => $dipanggilAntrian
            ];
            
            return view('livewire.petugas.petugas-loket', $viewData);
            
        } catch (\Exception $e) {
            \Log::error('Error in render: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            // Return view dengan data default jika terjadi error
            return view('livewire.petugas.petugas-loket', [
                'loket' => [
                    'id' => 1,
                    'nomor' => '1',
                    'nama' => 'Loket 1',
                    'selesai_hari_ini' => 0,
                    'target_harian' => 100,
                    'efisiensi' => 0,
                    'waktu_rata_rata' => '00:00',
                    'rata_waktu' => '0 menit',
                    'antrian_selanjutnya' => 'Tidak ada',
                    'antrian_terakhir' => 'Tidak ada',
                    'status' => 'online',
                    'menunggu' => 0,
                    'dipanggil' => 0
                ],
                'antrian' => [],
                'namaPetugas' => $this->namaPetugas,
                'dipanggilAntrian' => null
            ]);
        }
    }

    protected function hitungStatistik()
    {
        if (!$this->loketId) {
            return;
        }
        
        try {
            // Hitung statistik antrian
            $menunggu = Antrian::where('loket_id', $this->loketId)
                ->where('status', 'menunggu')
                ->count();
                
            $dipanggil = Antrian::where('loket_id', $this->loketId)
                ->where('status', 'dipanggil')
                ->latest('waktu_panggil')
                ->first();
                
            $selesaiHariIni = Antrian::where('loket_id', $this->loketId)
                ->where('status', 'selesai')
                ->whereDate('updated_at', today())
                ->count();

            // Pastikan target_harian ada di array loket
            $targetHarian = isset($this->loket['target_harian']) ? $this->loket['target_harian'] : 100;
            
            // Hitung rata-rata waktu layanan (dalam menit)
            $rataWaktu = 0;
            try {
                if ($selesaiHariIni > 0) {
                    // Hitung waktu layanan rata-rata dari database
                    $waktuLayanan = Antrian::where('loket_id', $this->loketId)
                        ->where('status', 'selesai')
                        ->whereDate('updated_at', today())
                        ->whereNotNull('waktu_panggil')
                        ->selectRaw('AVG(EXTRACT(EPOCH FROM (updated_at - waktu_panggil))/60) as avg_time')
                        ->value('avg_time');
                    
                    // Gunakan 5 menit sebagai default jika tidak ada data
                    $rataWaktu = $waktuLayanan ? (int) round($waktuLayanan) : 5;
                }
                
                // Pastikan $rataWaktu adalah integer
                $rataWaktu = max(0, (int)$rataWaktu);
                
                // Update data loket
                $this->loket['menunggu'] = $menunggu;
                $this->loket['selesai_hari_ini'] = $selesaiHariIni;
                $this->loket['efisiensi'] = min(100, (int) (($selesaiHariIni / max(1, $targetHarian)) * 100));
                $this->loket['rata_waktu'] = $rataWaktu . ' menit';
                $this->loket['waktu_rata_rata'] = sprintf('%02d:%02d', floor($rataWaktu / 60), $rataWaktu % 60);
                
            } catch (\Exception $e) {
                // Log error dan set nilai default
                \Log::error('Error in hitungStatistik: ' . $e->getMessage());
                $this->loket['rata_waktu'] = '0 menit';
                $this->loket['waktu_rata_rata'] = '00:00';
            }
            
            // Update antrian selanjutnya
            $antrianSelanjutnya = Antrian::where('loket_id', $this->loketId)
                ->where('status', 'menunggu')
                ->orderBy('created_at', 'asc')
                ->first();
                
            $this->loket['antrian_selanjutnya'] = $antrianSelanjutnya ? $antrianSelanjutnya->nomor_antrian : 'Tidak ada';
            
            // Update antrian terakhir dipanggil
            $this->loket['antrian_terakhir'] = $dipanggil ? $dipanggil->nomor_antrian : 'Tidak ada';
            
        } catch (\Exception $e) {
            \Log::error('Error in hitungStatistik: ' . $e->getMessage());
        }
    }
}