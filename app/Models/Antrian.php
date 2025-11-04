<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Antrian extends Model
{
    use HasFactory;

    // Nama tabel (opsional)
    protected $table = 'antrians';

    // Kolom yang bisa diisi lewat create() atau update()
    protected $fillable = [
        'user_id',
        'layanan_id',
        'loket_id',
        'nomor_antrian',
        'status',
        'tanggal',
        'waktu_panggil',
    ];

    // Guarded untuk mencegah mass assignment pada kolom lain
    protected $guarded = ['id', 'created_at', 'updated_at'];
    
    // Cast untuk type safety
    protected $casts = [
        'waktu_panggil' => 'datetime',
        'tanggal' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke model User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Layanan
     */
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    /**
     * Relasi ke model Loket
     */
    public function loket(): BelongsTo
    {
        return $this->belongsTo(Loket::class);
    }

    /**
     * Scope untuk antrian aktif (menunggu atau dipanggil)
     */
    public function scopeAntrianAktif($query)
    {
        return $query->whereIn('status', ['menunggu', 'dipanggil']);
    }

    /**
     * Scope untuk antrian hari ini
     */
    public function scopeHariIni($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Scope untuk memfilter antrian berdasarkan status
     * Contoh penggunaan: Antrian::status('menunggu')->get();
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Ubah status antrian menjadi dipanggil
     * 
     * @throws \Exception Jika status tidak valid
     */
    public function panggil()
    {
        if ($this->status !== 'menunggu') {
            throw new \Exception('Hanya antrian dengan status menunggu yang dapat dipanggil');
        }
        
        $this->update([
            'status' => 'dipanggil',
            'waktu_panggil' => now(),
        ]);
    }

    /**
     * Ubah status antrian menjadi selesai
     * 
     * @throws \Exception Jika status tidak valid
     */
    public function selesai(): void
    {
        if (!in_array($this->status, ['menunggu', 'dipanggil'])) {
            throw new \Exception('Antrian harus dalam status menunggu atau dipanggil untuk diselesaikan');
        }
        
        $this->update(['status' => 'selesai']);
    }
}
