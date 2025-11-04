<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $layanans = [
            [
                'kode' => 'UMUM',
                'nama_layanan' => 'Poli Umum',
                'deskripsi' => 'Pelayanan kesehatan umum untuk berbagai keluhan',
                'estimasi_waktu' => 15,
                'is_active' => true
            ],
            [
                'kode' => 'GIGI',
                'nama_layanan' => 'Poli Gigi',
                'deskripsi' => 'Pelayanan kesehatan gigi dan mulut',
                'estimasi_waktu' => 30,
                'is_active' => true
            ],
            [
                'kode' => 'MATA',
                'nama_layanan' => 'Poli Mata',
                'deskripsi' => 'Pelayanan kesehatan mata',
                'estimasi_waktu' => 20,
                'is_active' => true
            ],
            [
                'kode' => 'ANAK',
                'nama_layanan' => 'Poli Anak',
                'deskripsi' => 'Pelayanan kesehatan khusus anak-anak',
                'estimasi_waktu' => 20,
                'is_active' => true
            ],
            [
                'kode' => 'KB',
                'nama_layanan' => 'Keluarga Berencana',
                'deskripsi' => 'Pelayanan konsultasi dan alat kontrasepsi',
                'estimasi_waktu' => 30,
                'is_active' => true
            ]
        ];

        foreach ($layanans as $layanan) {
            Layanan::create($layanan);
        }
    }
}
