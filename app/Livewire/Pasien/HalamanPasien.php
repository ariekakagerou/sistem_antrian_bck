<?php

namespace App\Livewire\Pasien;

use Livewire\Component;
use App\Models\Antrian;
use App\Models\Loket;
use Illuminate\Support\Facades\Auth;

class HalamanPasien extends Component
{
    public $dipilih = null;
    public $nomorAntrian = null;
    public $antrianAktif = null;
    public $lokets = [];
    public $layanan = [];
    public $infoLayanan = null;
    public $antrianSekarang = null;
    public $totalMenunggu = 0;
    public $estimasi = 15;
    public $riwayat = [];

    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $user = Auth::user();
        if ($user && $user->role !== 'patient' && $user->role !== 'pasien') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
        
        // Load lokets untuk pilihan layanan
        $this->lokets = Loket::all();
        
        // Map lokets ke format layanan
        $layananList = [];
        foreach ($this->lokets as $loket) {
            $icon = $this->getIconForLoket($loket->nama_loket);
            $layananList[] = [
                'kode' => strtolower(str_replace(' ', '_', $loket->nama_loket)),
                'id' => $loket->id,
                'label' => $loket->nama_loket,
                'icon' => $icon,
                'deskripsi' => $loket->deskripsi ?? 'Layanan ' . $loket->nama_loket
            ];
        }
        $this->layanan = $layananList;

        // Cek apakah user punya antrian aktif
        $this->loadAntrianAktif();
        $this->loadRiwayat();
    }

    public function getIconForLoket($namaLoket)
    {
        $namaLower = strtolower($namaLoket);
        if (str_contains($namaLower, 'umum')) return '🩺';
        if (str_contains($namaLower, 'gigi')) return '😁';
        if (str_contains($namaLower, 'farmasi')) return '💊';
        if (str_contains($namaLower, 'lab') || str_contains($namaLower, 'laboratorium')) return '🧪';
        if (str_contains($namaLower, 'anak')) return '👶';
        return '🏥';
    }

    public function loadAntrianAktif()
    {
        if (Auth::check()) {
            $this->antrianAktif = Antrian::whereHas('loket')
                ->where('status', '!=', 'selesai')
                ->latest('created_at')
                ->first();
            
            if ($this->antrianAktif) {
                $this->nomorAntrian = $this->antrianAktif->nomor_antrian;
                $loket = $this->antrianAktif->loket;
                $this->dipilih = strtolower(str_replace(' ', '_', $loket->nama_loket));
            }
        }
    }

    public function pilihLayanan($kode)
    {
        // Sanitize input
        $kode = strip_tags(trim($kode));
        
        // Validate kode exists in layanan list
        $loketData = null;
        foreach ($this->layanan as $l) {
            if ($l['kode'] === $kode && isset($l['id'])) {
                $loketData = $l;
                break;
            }
        }
        
        if (!$loketData) {
            session()->flash('error', 'Layanan tidak valid');
            return;
        }
        
        $this->dipilih = $kode;
        $this->infoLayanan = $loketData;
        
        // Load statistik antrian untuk loket ini
        $loketId = $loketData['id'];
        $loket = Loket::findOrFail($loketId);
        
        $this->antrianSekarang = Antrian::where('loket_id', $loketId)
            ->where('status', 'dipanggil')
            ->latest('waktu_panggil')
            ->value('nomor_antrian') ?? '-';
        
        $this->totalMenunggu = Antrian::where('loket_id', $loketId)
            ->where('status', 'menunggu')
            ->count();
        
        // Estimasi waktu: rata-rata 15 menit per antrian
        $this->estimasi = max(5, $this->totalMenunggu * 15); // Minimum 5 menit
    }

    public function ambilNomor()
    {
        // Authorization check
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu');
        }

        $user = Auth::user();
        if (!$user || ($user->role !== 'patient' && $user->role !== 'pasien')) {
            abort(403, 'Hanya pasien yang dapat mengambil antrian');
        }

        if (!$this->dipilih) {
            session()->flash('error', 'Pilih layanan terlebih dahulu');
            return;
        }

        // Cari loket berdasarkan kode yang dipilih
        $loketData = null;
        foreach ($this->layanan as $l) {
            if ($l['kode'] === $this->dipilih) {
                $loketData = $l;
                break;
            }
        }

        if (!$loketData || !isset($loketData['id'])) {
            session()->flash('error', 'Layanan tidak ditemukan');
            return;
        }

        $loket = Loket::findOrFail($loketData['id']);

        // Cek apakah user sudah punya antrian aktif
        $antrianAktif = Antrian::whereHas('loket')
            ->where('status', '!=', 'selesai')
            ->latest('created_at')
            ->first();

        if ($antrianAktif) {
            session()->flash('error', 'Anda sudah memiliki antrian aktif: ' . $antrianAktif->nomor_antrian);
            $this->loadAntrianAktif();
            return;
        }

        // Generate nomor antrian
        $nomorAntrian = $loket->generateNomorAntrian();

        // Buat antrian baru
        $antrian = Antrian::create([
            'loket_id' => $loket->id,
            'nomor_antrian' => $nomorAntrian,
            'status' => 'menunggu',
        ]);

        $this->nomorAntrian = $nomorAntrian;
        $this->antrianAktif = $antrian;
        $this->infoLayanan = $loketData;
        
        session()->flash('success', 'Nomor antrian ' . $nomorAntrian . ' berhasil diambil!');
        
        $this->loadAntrianAktif();
    }

    public function batalkanAntrian()
    {
        // Authorization check
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu');
        }

        if (!$this->antrianAktif) {
            session()->flash('error', 'Tidak ada antrian untuk dibatalkan');
            return;
        }

        // Reload antrian untuk memastikan data fresh
        $antrian = Antrian::findOrFail($this->antrianAktif->id);

        // Hanya bisa batalkan jika masih menunggu
        if ($antrian->status === 'menunggu') {
            $antrian->update(['status' => 'selesai']);
            $this->nomorAntrian = null;
            $this->antrianAktif = null;
            $this->dipilih = null;
            session()->flash('success', 'Antrian berhasil dibatalkan');
            $this->loadRiwayat();
        } else {
            session()->flash('error', 'Antrian yang sudah dipanggil tidak dapat dibatalkan');
        }
    }

    public function ambilNomorLagi()
    {
        $this->nomorAntrian = null;
        $this->antrianAktif = null;
        $this->dipilih = null;
        $this->infoLayanan = null;
    }

    public function loadRiwayat()
    {
        // Load riwayat antrian (selesai dan dipanggil) untuk user saat ini
        // Untuk demo, ambil semua antrian (bisa ditambahkan user_id jika diperlukan)
        $this->riwayat = Antrian::with('loket')
            ->whereIn('status', ['selesai', 'dipanggil'])
            ->latest('created_at')
            ->take(10)
            ->get()
            ->map(function($antrian) {
                return [
                    'nomor' => $antrian->nomor_antrian,
                    'layanan' => $antrian->loket->nama_loket,
                    'status' => $antrian->status,
                    'waktu' => $antrian->created_at->format('H:i'),
                    'tanggal' => $antrian->created_at->format('d M Y')
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.pasien.halaman-pasien');
    }
}
