@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/pelayanan.css') }}">

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-particles"></div>
    <div class="hero-content">
        <h1 class="hero-title">Pelayanan Kami</h1>
        <p class="hero-subtitle">Memberikan pelayanan kesehatan terbaik dengan tenaga medis profesional dan fasilitas modern.</p>
        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-number" data-target="15">0</div>
                <div class="stat-label">Tahun Pengalaman</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-target="50">0</div>
                <div class="stat-label">Dokter Spesialis</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-target="100000">0</div>
                <div class="stat-label">Pasien Terlayani</div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Access Section -->
<section class="quick-access-section">
    <div class="container">
        <div class="quick-access-grid">
            <a href="#booking" class="quick-btn">
                <span class="quick-icon">📅</span>
                <span class="quick-text">Booking Online</span>
            </a>
            <a href="#jadwal" class="quick-btn">
                <span class="quick-icon">👨‍⚕️</span>
                <span class="quick-text">Jadwal Dokter</span>
            </a>
            <a href="#layanan" class="quick-btn">
                <span class="quick-icon">🏥</span>
                <span class="quick-text">Layanan Kami</span>
            </a>
            <a href="#emergency" class="quick-btn emergency">
                <span class="quick-icon">🚨</span>
                <span class="quick-text">IGD 24 Jam</span>
            </a>
        </div>
    </div>
</section>

<!-- Layanan Unggulan Section -->
<section class="layanan-section" id="layanan">
    <div class="container">
        <div class="section-header">
            <h2>Layanan Unggulan</h2>
            <p>Berbagai layanan kesehatan komprehensif untuk kebutuhan Anda dan keluarga</p>
        </div>
        
        <div class="layanan-grid">
            <!-- Card 1: Poli Umum -->
            <div class="layanan-card" data-aos="fade-up">
                <div class="card-icon">🩺</div>
                <h3>Poli Umum</h3>
                <p>Pelayanan kesehatan umum untuk berbagai keluhan dan pemeriksaan rutin dengan dokter berpengalaman.</p>
                <div class="card-features">
                    <span class="feature-badge">✓ Konsultasi</span>
                    <span class="feature-badge">✓ Pemeriksaan</span>
                    <span class="feature-badge">✓ Resep Obat</span>
                </div>
                <a href="#" class="btn-detail">Lihat Detail</a>
            </div>

            <!-- Card 2: Poli Gigi -->
            <div class="layanan-card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-icon">🦷</div>
                <h3>Poli Gigi</h3>
                <p>Perawatan gigi lengkap mulai dari pemeriksaan, pembersihan, hingga tindakan medis gigi lainnya.</p>
                <div class="card-features">
                    <span class="feature-badge">✓ Scaling</span>
                    <span class="feature-badge">✓ Tambal</span>
                    <span class="feature-badge">✓ Cabut Gigi</span>
                </div>
                <a href="#" class="btn-detail">Lihat Detail</a>
            </div>

            <!-- Card 3: Poli Anak -->
            <div class="layanan-card" data-aos="fade-up" data-aos-delay="200">
                <div class="card-icon">👶</div>
                <h3>Poli Anak</h3>
                <p>Layanan kesehatan khusus anak dengan dokter spesialis anak yang ramah dan berpengalaman.</p>
                <div class="card-features">
                    <span class="feature-badge">✓ Imunisasi</span>
                    <span class="feature-badge">✓ Tumbuh Kembang</span>
                    <span class="feature-badge">✓ Konsultasi</span>
                </div>
                <a href="#" class="btn-detail">Lihat Detail</a>
            </div>

            <!-- Card 4: Poli Jantung -->
            <div class="layanan-card" data-aos="fade-up" data-aos-delay="300">
                <div class="card-icon">❤️</div>
                <h3>Poli Jantung</h3>
                <p>Pemeriksaan dan penanganan penyakit jantung dengan peralatan medis canggih dan modern.</p>
                <div class="card-features">
                    <span class="feature-badge">✓ EKG</span>
                    <span class="feature-badge">✓ Echo</span>
                    <span class="feature-badge">✓ Treadmill</span>
                </div>
                <a href="#" class="btn-detail">Lihat Detail</a>
            </div>

            <!-- Card 5: Laboratorium -->
            <div class="layanan-card" data-aos="fade-up" data-aos-delay="400">
                <div class="card-icon">🔬</div>
                <h3>Laboratorium</h3>
                <p>Layanan pemeriksaan laboratorium lengkap dengan hasil akurat dan cepat untuk diagnosis tepat.</p>
                <div class="card-features">
                    <span class="feature-badge">✓ Darah Lengkap</span>
                    <span class="feature-badge">✓ Urine</span>
                    <span class="feature-badge">✓ Kimia Darah</span>
                </div>
                <a href="#" class="btn-detail">Lihat Detail</a>
            </div>

            <!-- Card 6: Farmasi -->
            <div class="layanan-card" data-aos="fade-up" data-aos-delay="500">
                <div class="card-icon">💊</div>
                <h3>Farmasi</h3>
                <p>Apotek lengkap dengan obat-obatan berkualitas dan konsultasi farmasis yang professional.</p>
                <div class="card-features">
                    <span class="feature-badge">✓ Obat Resep</span>
                    <span class="feature-badge">✓ OTC</span>
                    <span class="feature-badge">✓ Konsultasi</span>
                </div>
                <a href="#" class="btn-detail">Lihat Detail</a>
            </div>

            <!-- Card 7: Radiologi -->
            <div class="layanan-card" data-aos="fade-up" data-aos-delay="600">
                <div class="card-icon">📸</div>
                <h3>Radiologi</h3>
                <p>Pemeriksaan radiologi dengan teknologi digital untuk hasil yang lebih akurat dan cepat.</p>
                <div class="card-features">
                    <span class="feature-badge">✓ Rontgen</span>
                    <span class="feature-badge">✓ USG</span>
                    <span class="feature-badge">✓ CT Scan</span>
                </div>
                <a href="#" class="btn-detail">Lihat Detail</a>
            </div>

            <!-- Card 8: Fisioterapi -->
            <div class="layanan-card" data-aos="fade-up" data-aos-delay="700">
                <div class="card-icon">🏃</div>
                <h3>Fisioterapi</h3>
                <p>Terapi rehabilitasi medis untuk pemulihan fungsi tubuh dengan terapis berpengalaman.</p>
                <div class="card-features">
                    <span class="feature-badge">✓ Terapi Manual</span>
                    <span class="feature-badge">✓ Elektroterapi</span>
                    <span class="feature-badge">✓ Exercise</span>
                </div>
                <a href="#" class="btn-detail">Lihat Detail</a>
            </div>

            <!-- Card 9: Medical Check Up -->
            <div class="layanan-card" data-aos="fade-up" data-aos-delay="800">
                <div class="card-icon">📋</div>
                <h3>Medical Check Up</h3>
                <p>Paket pemeriksaan kesehatan menyeluruh untuk deteksi dini berbagai penyakit.</p>
                <div class="card-features">
                    <span class="feature-badge">✓ Paket Basic</span>
                    <span class="feature-badge">✓ Paket Premium</span>
                    <span class="feature-badge">✓ Paket Executive</span>
                </div>
                <a href="#" class="btn-detail">Lihat Detail</a>
            </div>
        </div>
    </div>
</section>

<!-- Prosedur Pelayanan Section -->
<section class="prosedur-section">
    <div class="container">
        <div class="section-header">
            <h2>Prosedur Pelayanan</h2>
            <p>Langkah mudah untuk mendapatkan pelayanan kesehatan di rumah sakit kami</p>
        </div>

        <div class="prosedur-timeline">
            <div class="prosedur-step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Pendaftaran Pasien</h3>
                    <p>Daftar sebagai pasien baru atau lama di loket pendaftaran dengan membawa identitas diri dan kartu BPJS (jika ada).</p>
                </div>
            </div>

            <div class="prosedur-step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Mendapat Nomor Antrian</h3>
                    <p>Setelah registrasi, Anda akan mendapatkan nomor antrian untuk pemeriksaan di poli yang dituju.</p>
                </div>
            </div>

            <div class="prosedur-step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Pemeriksaan di Poli</h3>
                    <p>Tunggu panggilan nomor antrian Anda dan lakukan pemeriksaan dengan dokter spesialis sesuai keluhan.</p>
                </div>
            </div>

            <div class="prosedur-step">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h3>Pengambilan Obat</h3>
                    <p>Ambil resep obat di apotek rumah sakit dengan menunjukkan bukti pemeriksaan dari dokter.</p>
                </div>
            </div>

            <div class="prosedur-step">
                <div class="step-number">5</div>
                <div class="step-content">
                    <h3>Pembayaran/Klaim BPJS</h3>
                    <p>Lakukan pembayaran di kasir atau klaim BPJS sesuai dengan jenis layanan yang Anda gunakan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Section -->
<section class="keunggulan-section">
    <div class="container">
        <div class="section-header">
            <h2>Mengapa Memilih Kami?</h2>
            <p>Komitmen kami untuk memberikan pelayanan kesehatan terbaik</p>
        </div>

        <div class="keunggulan-grid">
            <div class="keunggulan-card">
                <div class="keunggulan-icon">⭐</div>
                <h3>Dokter Berpengalaman</h3>
                <p>Tim medis profesional dengan pengalaman puluhan tahun di bidangnya</p>
            </div>
            <div class="keunggulan-card">
                <div class="keunggulan-icon">🏆</div>
                <h3>Fasilitas Modern</h3>
                <p>Peralatan medis canggih dan ruangan yang nyaman untuk kenyamanan pasien</p>
            </div>
            <div class="keunggulan-card">
                <div class="keunggulan-icon">⚡</div>
                <h3>Pelayanan Cepat</h3>
                <p>Sistem antrian yang efisien untuk meminimalkan waktu tunggu Anda</p>
            </div>
            <div class="keunggulan-card">
                <div class="keunggulan-icon">💰</div>
                <h3>Harga Terjangkau</h3>
                <p>Biaya kompetitif dengan berbagai pilihan metode pembayaran</p>
            </div>
            <div class="keunggulan-card">
                <div class="keunggulan-icon">🛡️</div>
                <h3>Standar Keamanan</h3>
                <p>Protokol kesehatan ketat dan sterilisasi maksimal untuk keamanan pasien</p>
            </div>
            <div class="keunggulan-card">
                <div class="keunggulan-icon">❤️</div>
                <h3>Perawatan Holistik</h3>
                <p>Pendekatan menyeluruh untuk kesehatan fisik dan mental pasien</p>
            </div>
        </div>
    </div>
</section>

<!-- Fasilitas & Jam Operasional Section -->
<section class="info-section">
    <div class="container">
        <div class="info-grid">
            <div class="info-card">
                <div class="info-icon">🕐</div>
                <h3>Jam Operasional</h3>
                <ul>
                    <li><strong>Senin - Jumat:</strong> 08.00 - 20.00 WIB</li>
                    <li><strong>Sabtu:</strong> 08.00 - 16.00 WIB</li>
                    <li><strong>Minggu:</strong> 08.00 - 12.00 WIB</li>
                    <li><strong>IGD:</strong> 24 Jam</li>
                </ul>
            </div>

            <div class="info-card">
                <div class="info-icon">🏥</div>
                <h3>Fasilitas Rumah Sakit</h3>
                <ul>
                    <li>Instalasi Gawat Darurat (IGD)</li>
                    <li>Ruang Rawat Inap</li>
                    <li>Ruang Operasi Modern</li>
                    <li>Ambulance 24 Jam</li>
                    <li>Parkir Luas & Aman</li>
                </ul>
            </div>

            <div class="info-card" id="jadwal">
                <div class="info-icon">👨‍⚕️</div>
                <h3>Jadwal Dokter</h3>
                <p>Lihat jadwal praktik dokter spesialis kami untuk merencanakan kunjungan Anda.</p>
                <a href="#" class="btn-jadwal">Lihat Jadwal Dokter</a>
            </div>
        </div>
    </div>
</section>

<!-- Testimoni Section -->
<section class="testimoni-section">
    <div class="container">
        <div class="section-header">
            <h2>Apa Kata Pasien Kami</h2>
            <p>Kepuasan pasien adalah prioritas utama kami</p>
        </div>

        <div class="testimoni-slider">
            <div class="testimoni-card">
                <div class="testimoni-rating">⭐⭐⭐⭐⭐</div>
                <p class="testimoni-text">"Pelayanan sangat memuaskan! Dokter dan perawat sangat ramah dan professional. Fasilitas juga sangat bersih dan nyaman."</p>
                <div class="testimoni-author">
                    <div class="author-avatar">👤</div>
                    <div class="author-info">
                        <h4>Ibu Siti Rahayu</h4>
                        <span>Pasien Poli Umum</span>
                    </div>
                </div>
            </div>

            <div class="testimoni-card">
                <div class="testimoni-rating">⭐⭐⭐⭐⭐</div>
                <p class="testimoni-text">"Sistem antrian yang bagus, tidak perlu menunggu lama. Dokter spesialisnya juga sangat kompeten dan menjelaskan dengan detail."</p>
                <div class="testimoni-author">
                    <div class="author-avatar">👤</div>
                    <div class="author-info">
                        <h4>Bapak Ahmad Santoso</h4>
                        <span>Pasien Poli Jantung</span>
                    </div>
                </div>
            </div>

            <div class="testimoni-card">
                <div class="testimoni-rating">⭐⭐⭐⭐⭐</div>
                <p class="testimoni-text">"Sangat puas dengan pelayanan di sini. Peralatan medis lengkap dan modern. Harga juga sangat terjangkau."</p>
                <div class="testimoni-author">
                    <div class="author-avatar">👤</div>
                    <div class="author-info">
                        <h4>Ibu Dewi Lestari</h4>
                        <span>Pasien Medical Check Up</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" id="emergency">
    <div class="container">
        <div class="cta-content">
            <h2>Butuh Bantuan atau Informasi Lebih Lanjut?</h2>
            <p>Tim kami siap membantu Anda 24/7. Hubungi kami sekarang untuk konsultasi dan informasi layanan.</p>
            <div class="cta-buttons">
                <a href="https://wa.me/628123456789" class="btn-whatsapp" target="_blank">
                    <span class="wa-icon">📱</span> Hubungi via WhatsApp
                </a>
                <a href="tel:+628123456789" class="btn-telepon">
                    <span class="phone-icon">📞</span> Telepon Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Booking Modal (Optional) -->
<div id="booking-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Booking Janji Temu</h2>
        <form class="booking-form">
            <input type="text" placeholder="Nama Lengkap" required>
            <input type="tel" placeholder="Nomor Telepon" required>
            <input type="email" placeholder="Email" required>
            <select required>
                <option value="">Pilih Layanan</option>
                <option>Poli Umum</option>
                <option>Poli Gigi</option>
                <option>Poli Anak</option>
                <option>Poli Jantung</option>
                <option>Medical Check Up</option>
            </select>
            <input type="date" required>
            <textarea placeholder="Keluhan/Keterangan" rows="4"></textarea>
            <button type="submit" class="btn-submit">Kirim Booking</button>
        </form>
    </div>
</div>

<script>
// Counter Animation
document.addEventListener('DOMContentLoaded', function() {
    const stats = document.querySelectorAll('.stat-number');
    
    const animateCounter = (element) => {
        const target = parseInt(element.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                element.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current).toLocaleString();
            }
        }, 16);
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    });
    
    stats.forEach(stat => observer.observe(stat));
});

// Smooth Scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
</script>

@endsection