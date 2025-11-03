<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    use HasFactory;

    // Nama tabel (opsional)
    protected $table = 'antrians';

    // Kolom yang bisa diisi lewat create() atau update()
    protected $fillable = [
        'loket_id',
        'nomor_antrian',
        'status',
        'waktu_panggil',
    ];

    // Guarded untuk mencegah mass assignment pada kolom lain
    protected $guarded = ['id', 'created_at', 'updated_at'];
    
    // Cast untuk type safety
    protected $casts = [
        'waktu_panggil' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi: Setiap Antrian milik satu Loket
     */
    public function loket()
    {
        return $this->belongsTo(Loket::class, 'loket_id');
    }

    /**
     * Scope untuk memfilter antrian berdasarkan status
     * Contoh penggunaan:
     *    Antrian::status('menunggu')->get();
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk antrian aktif (menunggu atau dipanggil)
     */
    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['menunggu', 'dipanggil']);
    }

    /**
     * Ubah status antrian menjadi dipanggil
     */
    public function panggil()
    {
        // Validasi status sebelum update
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
     */
    public function selesai()
    {
        // Validasi status sebelum update
        if (!in_array($this->status, ['menunggu', 'dipanggil'])) {
            throw new \Exception('Antrian harus dalam status menunggu atau dipanggil untuk diselesaikan');
        }
        
        $this->update([
            'status' => 'selesai',
        ]);
    }
}
