@php
    $namaPasien = auth()->check() ? auth()->user()->fullname : 'Pasien';
@endphp

<div class="pasien-app">
    <!-- HEADER -->
    <header class="pasien-header">
        <div class="header-left">
            <svg class="pasien-logo" viewBox="0 0 70 70">
                <circle cx="35" cy="35" r="33" fill="#4FC3F7" />
                <text x="50%" y="54%" text-anchor="middle" font-size="23" fill="#fff" dominant-baseline="middle">🏥</text>
            </svg>
            <span class="nama-rs">Rumah Sakit Sehat Selalu</span>
        </div>
        <div class="header-greet">
            Selamat Datang, <b>{{ $namaPasien }}</b>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="pasien-main">
        
        @if(!$nomorAntrian)
            <!-- PILIH LAYANAN -->
            <div class="section-title mt-8">Pilih Layanan</div>
            
            <div class="layanan-grid">
                @forelse($layanan as $l)
                <div class="layanan-card @if($dipilih === $l['kode']) selected @endif"
                     wire:click="pilihLayanan('{{ $l['kode'] }}')" 
                     tabindex="0"
                     role="button"
                     aria-label="Pilih {{ $l['label'] }}">
                    <div class="layanan-icon">{{ $l['icon'] }}</div>
                    <div class="layanan-label">{{ $l['label'] }}</div>
                </div>
                @empty
                <div class="layanan-card">
                    <div class="layanan-label">Tidak ada layanan tersedia</div>
                </div>
                @endforelse
            </div>

            @if($dipilih && $infoLayanan)
                <!-- INFO LAYANAN TERPILIH -->
                <div class="info-layanan">
                    <div class="info-icon">{{ $infoLayanan['icon'] }}</div>
                    <div class="info-detail">
                        <div class="info-title">{{ $infoLayanan['label'] }}</div>
                        <div class="info-desc">{{ $infoLayanan['deskripsi'] }}</div>
                        <div class="info-stats">
                            <span class="info-stat-item">
                                <strong>Antrian Sekarang:</strong> {{ $antrianSekarang }}
                            </span>
                            <span class="info-stat-item">
                                <strong>Menunggu:</strong> {{ $totalMenunggu }} orang
                            </span>
                        </div>
                    </div>
                </div>

                <button class="ambil-btn mt-16" wire:click="ambilNomor" type="button">
                    <span>Ambil Nomor Antrian</span>
                </button>
            @endif
            
        @else
            <!-- NOMOR ANTRIAN AKTIF -->
            <div class="nomor-section">
                <div class="nomor-label">Nomor Antrian Anda</div>
                <div class="nomor-utama animate-pulse">{{ $nomorAntrian }}</div>
                <div class="nomor-estimasi">
                    Estimasi waktu tunggu: ±{{ $estimasi }} menit
                </div>
                
                <!-- INFO TAMBAHAN -->
                <div class="antrian-info">
                    <div class="antrian-info-item">
                        <div class="antrian-info-icon">📋</div>
                        <div class="antrian-info-text">
                            <div class="antrian-info-label">Layanan</div>
                            <div class="antrian-info-value">{{ $infoLayanan['label'] ?? 'Poli Umum' }}</div>
                        </div>
                    </div>
                    <div class="antrian-info-item">
                        <div class="antrian-info-icon">⏰</div>
                        <div class="antrian-info-text">
                            <div class="antrian-info-label">Waktu Ambil</div>
                            <div class="antrian-info-value">{{ date('H:i') }}</div>
                        </div>
                    </div>
                    <div class="antrian-info-item">
                        <div class="antrian-info-icon">👥</div>
                        <div class="antrian-info-text">
                            <div class="antrian-info-label">Antrian Sekarang</div>
                            <div class="antrian-info-value">{{ $antrianSekarang }}</div>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="antrian-actions">
                    <button class="btn-secondary" wire:click="batalkanAntrian" type="button">
                        Batalkan Antrian
                    </button>
                    <button class="btn-secondary" wire:click="ambilNomorLagi" type="button">
                        Ambil Nomor Lagi
                    </button>
                </div>
            </div>
        @endif

        <!-- RIWAYAT ANTRIAN -->
        <div class="riwayat-section mt-24">
            <div class="riwayat-title">Riwayat Antrian</div>
            
            @if(count($riwayat) > 0)
                <div class="riwayat-table-wrap">
                    <table class="riwayat-table">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Layanan</th>
                                <th>Status</th>
                                <th>Waktu</th>
                                <th class="hide-mobile">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayat as $row)
                            <tr>
                                <td><strong>{{ $row['nomor'] }}</strong></td>
                                <td>{{ $row['layanan'] }}</td>
                                <td>
                                    <span class="stat stat-{{ $row['status'] }}">
                                        @if($row['status']==='menunggu') 
                                            ⏳ Menunggu 
                                        @elseif($row['status']==='dipanggil') 
                                            🔔 Dipanggil 
                                        @else 
                                            ✓ Selesai 
                                        @endif
                                    </span>
                                </td>
                                <td>{{ $row['waktu'] }}</td>
                                <td class="hide-mobile">{{ $row['tanggal'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="riwayat-kosong">
                    <div class="riwayat-kosong-icon">📋</div>
                    <div class="riwayat-kosong-text">Belum ada riwayat antrian</div>
                </div>
            @endif
        </div>

        <!-- INFORMASI TAMBAHAN -->
        <div class="info-cards">
            <div class="info-card">
                <div class="info-card-icon">🕐</div>
                <div class="info-card-content">
                    <div class="info-card-title">Jam Operasional</div>
                    <div class="info-card-text">Senin - Jumat: 08:00 - 20:00<br>Sabtu - Minggu: 08:00 - 14:00</div>
                </div>
            </div>
            <div class="info-card">
                <div class="info-card-icon">📞</div>
                <div class="info-card-content">
                    <div class="info-card-title">Hubungi Kami</div>
                    <div class="info-card-text">Telepon: (021) 1234-5678<br>WhatsApp: 0812-3456-7890</div>
                </div>
            </div>
            <div class="info-card">
                <div class="info-card-icon">📍</div>
                <div class="info-card-content">
                    <div class="info-card-title">Alamat</div>
                    <div class="info-card-text">Jl. Sehat Sentosa No. 123<br>Bogor, Jawa Barat</div>
                </div>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="pasien-footer">
        <div class="footer-text">💙 Terima kasih telah menggunakan layanan Rumah Sakit Sehat Selalu 💚</div>
    </footer>
</div>

<style>
/* Additional styles untuk fitur baru */
.info-layanan {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    padding: 1.5rem 2rem;
    max-width: 680px;
    width: 90vw;
    margin: 2rem auto;
    box-shadow: 0 4px 24px rgba(79, 195, 247, 0.15);
    border: 2px solid rgba(129, 199, 132, 0.3);
}

.info-icon {
    font-size: 3rem;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.1));
}

.info-detail {
    flex: 1;
}

.info-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #37474F;
    margin-bottom: 0.3rem;
}

.info-desc {
    color: #607D8B;
    margin-bottom: 1rem;
    font-size: 0.95rem;
}

.info-stats {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.info-stat-item {
    font-size: 0.9rem;
    color: #37474F;
}

.antrian-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
    margin: 2rem auto;
    max-width: 600px;
}

.antrian-info-item {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    box-shadow: 0 2px 12px rgba(79, 195, 247, 0.1);
}

.antrian-info-icon {
    font-size: 2rem;
}

.antrian-info-text {
    flex: 1;
}

.antrian-info-label {
    font-size: 0.85rem;
    color: #607D8B;
    margin-bottom: 0.2rem;
}

.antrian-info-value {
    font-size: 1.1rem;
    font-weight: 700;
    color: #37474F;
}

.antrian-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.btn-secondary {
    background: rgba(255, 255, 255, 0.95);
    color: #4FC3F7;
    padding: 0.9rem 2rem;
    border: 2px solid #4FC3F7;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    outline: none;
}

.btn-secondary:hover {
    background: #4FC3F7;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(79, 195, 247, 0.3);
}

.riwayat-kosong {
    text-align: center;
    padding: 3rem 1rem;
    color: #90A4AE;
}

.riwayat-kosong-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.riwayat-kosong-text {
    font-size: 1.1rem;
}

.info-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    max-width: 900px;
    width: 90vw;
    margin: 3rem auto 2rem auto;
}

.info-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 1.5rem;
    display: flex;
    gap: 1rem;
    box-shadow: 0 4px 20px rgba(79, 195, 247, 0.1);
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 32px rgba(79, 195, 247, 0.2);
}

.info-card-icon {
    font-size: 2.5rem;
}

.info-card-content {
    flex: 1;
}

.info-card-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #37474F;
    margin-bottom: 0.5rem;
}

.info-card-text {
    font-size: 0.9rem;
    color: #607D8B;
    line-height: 1.6;
}

.hide-mobile {
    display: table-cell;
}

@media (max-width: 700px) {
    .info-layanan {
        flex-direction: column;
        text-align: center;
        padding: 1.2rem;
    }
    
    .info-stats {
        justify-content: center;
    }
    
    .antrian-info {
        grid-template-columns: 1fr;
    }
    
    .info-cards {
        grid-template-columns: 1fr;
    }
    
    .hide-mobile {
        display: none;
    }
}
</style>