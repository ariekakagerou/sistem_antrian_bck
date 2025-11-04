<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    use HasFactory;
    
    /**
     * Kolom yang bisa diisi
     */
    protected $fillable = [
        'kode',
        'nama_layanan',
        'deskripsi',
        'estimasi_waktu',
        'is_active'
    ];

    /**
     * Relasi ke model Antrian
     */
    public function antrians(): HasMany
    {
        return $this->hasMany(Antrian::class);
    }

    /**
     * Scope untuk layanan aktif
     */
    public function scopeLayananAktif($query)
    {
        return $query->where('is_active', true);
    }
}
