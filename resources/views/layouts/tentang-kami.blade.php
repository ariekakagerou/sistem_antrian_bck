@extends('layouts.app')

@section('title', 'Tentang Kami - Rumah Sakit Sehat Selalu')

@section('content')
<link rel="stylesheet" href="{{ asset('css/tentang.css') }}">

<!-- ======= Hero Section with Parallax ======= -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-particles"></div>
    <div class="hero-content">
        <div class="hero-badge">Est. 1985</div>
        <h1 class="hero-title" data-aos="fade-down">Tentang Kami</h1>
        <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="100">Dedikasi 40 Tahun Melayani Kesehatan Masyarakat</p>
        <nav class="breadcrumb" data-aos="fade-up" data-aos-delay="200">
            <a href="{{ url('/') }}">Beranda</a>
            <span class="separator">&gt;</span>
            <span class="current">Tentang Kami</span>
        </nav>
    </div>
    <div class="scroll-indicator">
        <div class="mouse">
            <div class="wheel"></div>
        </div>
    </div>
</section>

<!-- ======= Stats Counter Section ======= -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card" data-aos="fade-up" data-aos-delay="0">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-number" data-count="40">0</div>
                <div class="stat-label">Tahun Pengalaman</div>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="stat-number" data-count="50">0</div>
                <div class="stat-label">Dokter Spesialis</div>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-icon">
                    <i class="fas fa-bed"></i>
                </div>
                <div class="stat-number" data-count="200">0</div>
                <div class="stat-label">Tempat Tidur</div>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-icon">
                    <i class="fas fa-smile"></i>
                </div>
                <div class="stat-number" data-count="50000">0</div>
                <div class="stat-label">Pasien Puas</div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Profil Section with Timeline ======= -->
<section class="profil-section">
    <div class="container">
        <div class="profil-content">
            <div class="profil-text" data-aos="fade-right">
                <div class="section-badge">Profil Kami</div>
                <h2 class="section-title">Rumah Sakit Sehat Selalu</h2>
                <div class="title-underline"></div>
                <p class="profil-description">
                    Rumah Sakit Sehat Selalu didirikan pada tahun 1985 dengan komitmen memberikan pelayanan kesehatan terbaik bagi masyarakat. 
                    Dengan fasilitas modern dan tim medis profesional, kami terus berinovasi dalam memberikan perawatan kesehatan yang berkualitas tinggi.
                </p>
                <p class="profil-description">
                    Kami memiliki lebih dari 200 tempat tidur, 50 dokter spesialis, dan berbagai fasilitas penunjang medis terkini. 
                    Kepercayaan dan kepuasan pasien adalah prioritas utama kami dalam setiap layanan yang diberikan.
                </p>
                <div class="profil-features">
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Akreditasi Paripurna</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>ISO 9001:2015 Certified</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>BPJS & Asuransi Partner</span>
                    </div>
                </div>
                <a href="#layanan" class="btn-primary">
                    <span>Pelajari Lebih Lanjut</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="profil-image" data-aos="fade-left">
                <div class="image-wrapper">
                    <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=600&h=400&fit=crop" alt="Rumah Sakit Sehat Selalu">
                    <div class="image-badge">
                        <i class="fas fa-award"></i>
                        <span>Terakreditasi</span>
                    </div>
                </div>
                <div class="floating-card">
                    <i class="fas fa-heartbeat"></i>
                    <div class="card-content">
                        <div class="card-number">98%</div>
                        <div class="card-text">Tingkat Kepuasan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Timeline Section ======= -->
<section class="timeline-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">Perjalanan Kami</div>
            <h2 class="section-title">Sejarah & Pencapaian</h2>
            <div class="title-underline center"></div>
        </div>
        <div class="timeline">
            <div class="timeline-item left" data-aos="fade-right">
                <div class="timeline-content">
                    <div class="timeline-year">1985</div>
                    <h3>Pendirian RS Sehat Selalu</h3>
                    <p>Memulai perjalanan dengan 50 tempat tidur dan komitmen melayani masyarakat</p>
                </div>
            </div>
            <div class="timeline-item right" data-aos="fade-left">
                <div class="timeline-content">
                    <div class="timeline-year">2000</div>
                    <h3>Ekspansi Fasilitas</h3>
                    <p>Penambahan gedung baru dengan kapasitas 200 tempat tidur dan peralatan modern</p>
                </div>
            </div>
            <div class="timeline-item left" data-aos="fade-right">
                <div class="timeline-content">
                    <div class="timeline-year">2010</div>
                    <h3>Akreditasi Internasional</h3>
                    <p>Meraih akreditasi JCI dan ISO 9001:2015 untuk standar pelayanan internasional</p>
                </div>
            </div>
            <div class="timeline-item right" data-aos="fade-left">
                <div class="timeline-content">
                    <div class="timeline-year">2025</div>
                    <h3>RS Digital & Smart Hospital</h3>
                    <p>Implementasi sistem digital terintegrasi dan AI untuk pelayanan optimal</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Visi Misi Section with Animation ======= -->
<section class="visi-misi-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">Komitmen Kami</div>
            <h2 class="section-title">Visi, Misi, dan Motto</h2>
            <div class="title-underline center"></div>
        </div>
        <div class="visi-misi-grid">
            <div class="visi-card card-blue" data-aos="flip-left" data-aos-delay="0">
                <div class="card-icon-wrapper">
                    <div class="card-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                </div>
                <h3 class="card-title">Visi</h3>
                <p class="card-text">
                    Menjadi rumah sakit terdepan yang memberikan pelayanan kesehatan berkualitas internasional 
                    dengan sentuhan pelayanan yang humanis dan terjangkau.
                </p>
                <div class="card-decoration"></div>
            </div>
            <div class="visi-card card-green" data-aos="flip-left" data-aos-delay="100">
                <div class="card-icon-wrapper">
                    <div class="card-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                </div>
                <h3 class="card-title">Misi</h3>
                <p class="card-text">
                    Memberikan layanan kesehatan yang profesional, aman, dan berkualitas dengan teknologi medis terkini 
                    serta mengutamakan kepuasan dan keselamatan pasien.
                </p>
                <div class="card-decoration"></div>
            </div>
            <div class="visi-card card-blue" data-aos="flip-left" data-aos-delay="200">
                <div class="card-icon-wrapper">
                    <div class="card-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                </div>
                <h3 class="card-title">Motto</h3>
                <p class="card-text">
                    "Sehat Selalu Bersama Kami" - Komitmen kami untuk selalu mendampingi kesehatan Anda 
                    dengan pelayanan terbaik dan penuh kasih sayang.
                </p>
                <div class="card-decoration"></div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Nilai-Nilai Section ======= -->
<section class="values-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">Nilai-Nilai Kami</div>
            <h2 class="section-title">Budaya Kerja RS Sehat Selalu</h2>
            <div class="title-underline center"></div>
        </div>
        <div class="values-grid">
            <div class="value-card" data-aos="zoom-in" data-aos-delay="0">
                <div class="value-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h4>Profesional</h4>
                <p>Komitmen memberikan layanan terbaik dengan standar internasional</p>
            </div>
            <div class="value-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="value-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>Integritas</h4>
                <p>Menjunjung tinggi kejujuran dan etika dalam setiap tindakan</p>
            </div>
            <div class="value-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="value-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h4>Inovasi</h4>
                <p>Terus berkembang dengan teknologi dan metode terkini</p>
            </div>
            <div class="value-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="value-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h4>Kolaborasi</h4>
                <p>Bekerja sama untuk hasil terbaik bagi pasien</p>
            </div>
        </div>
    </div>
</section>

<!-- ======= Struktur Manajemen Section ======= -->
<section class="manajemen-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">Tim Kami</div>
            <h2 class="section-title">Struktur Manajemen</h2>
            <div class="title-underline center"></div>
            <p class="section-subtitle">Tim profesional yang berdedikasi untuk kesehatan Anda</p>
        </div>
        <div class="manajemen-grid">
            <div class="manajemen-card" data-aos="fade-up" data-aos-delay="0">
                <div class="card-image">
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=300&h=300&fit=crop" alt="Direktur Utama">
                    <div class="card-overlay">
                        <div class="social-icons">
                            <a href="#"><i class="fas fa-envelope"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="card-info">
                    <h4 class="card-name">dr. Ahmad Santoso, Sp.PD</h4>
                    <p class="card-position">Direktur Utama</p>
                    <div class="card-divider"></div>
                </div>
            </div>
            <div class="manajemen-card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-image">
                    <img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=300&h=300&fit=crop" alt="Direktur Medis">
                    <div class="card-overlay">
                        <div class="social-icons">
                            <a href="#"><i class="fas fa-envelope"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="card-info">
                    <h4 class="card-name">dr. Siti Nurhaliza, Sp.A</h4>
                    <p class="card-position">Direktur Medis</p>
                    <div class="card-divider"></div>
                </div>
            </div>
            <div class="manajemen-card" data-aos="fade-up" data-aos-delay="200">
                <div class="card-image">
                    <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=300&h=300&fit=crop" alt="Direktur Keuangan">
                    <div class="card-overlay">
                        <div class="social-icons">
                            <a href="#"><i class="fas fa-envelope"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="card-info">
                    <h4 class="card-name">Budi Prasetyo, S.E., M.M.</h4>
                    <p class="card-position">Direktur Keuangan</p>
                    <div class="card-divider"></div>
                </div>
            </div>
            <div class="manajemen-card" data-aos="fade-up" data-aos-delay="300">
                <div class="card-image">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=300&h=300&fit=crop" alt="Manajer SDM">
                    <div class="card-overlay">
                        <div class="social-icons">
                            <a href="#"><i class="fas fa-envelope"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="card-info">
                    <h4 class="card-name">Dewi Lestari, S.Psi., M.M.</h4>
                    <p class="card-position">Manajer SDM</p>
                    <div class="card-divider"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Fasilitas & Layanan Section ======= -->
<section class="fasilitas-section" id="layanan">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">Layanan Kami</div>
            <h2 class="section-title">Fasilitas & Layanan Unggulan</h2>
            <div class="title-underline center"></div>
            <p class="section-subtitle">Layanan kesehatan lengkap dan terpercaya untuk Anda</p>
        </div>
        <div class="fasilitas-grid">
            <div class="fasilitas-card" data-aos="fade-up" data-aos-delay="0">
                <div class="fasilitas-icon">
                    <i class="fas fa-ambulance"></i>
                </div>
                <h4 class="fasilitas-title">IGD 24 Jam</h4>
                <p class="fasilitas-text">Instalasi Gawat Darurat siap melayani setiap saat dengan tim medis berpengalaman</p>
                <div class="card-badge">24/7</div>
            </div>
            <div class="fasilitas-card" data-aos="fade-up" data-aos-delay="100">
                <div class="fasilitas-icon">
                    <i class="fas fa-bed"></i>
                </div>
                <h4 class="fasilitas-title">Rawat Inap</h4>
                <p class="fasilitas-text">Ruang rawat inap nyaman dengan berbagai kelas sesuai kebutuhan pasien</p>
                <div class="card-badge">Premium</div>
            </div>
            <div class="fasilitas-card" data-aos="fade-up" data-aos-delay="200">
                <div class="fasilitas-icon">
                    <i class="fas fa-flask"></i>
                </div>
                <h4 class="fasilitas-title">Laboratorium</h4>
                <p class="fasilitas-text">Laboratorium lengkap dengan teknologi terkini untuk pemeriksaan akurat</p>
                <div class="card-badge">Modern</div>
            </div>
            <div class="fasilitas-card" data-aos="fade-up" data-aos-delay="300">
                <div class="fasilitas-icon">
                    <i class="fas fa-x-ray"></i>
                </div>
                <h4 class="fasilitas-title">Radiologi</h4>
                <p class="fasilitas-text">Layanan radiologi modern termasuk CT-Scan, MRI, dan USG 4D</p>
                <div class="card-badge">Hi-Tech</div>
            </div>
            <div class="fasilitas-card" data-aos="fade-up" data-aos-delay="400">
                <div class="fasilitas-icon">
                    <i class="fas fa-pills"></i>
                </div>
                <h4 class="fasilitas-title">Apotek</h4>
                <p class="fasilitas-text">Apotek lengkap dengan obat-obatan resmi dan apoteker profesional</p>
                <div class="card-badge">Tersertifikasi</div>
            </div>
            <div class="fasilitas-card" data-aos="fade-up" data-aos-delay="500">
                <div class="fasilitas-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <h4 class="fasilitas-title">Klinik Spesialis</h4>
                <p class="fasilitas-text">Berbagai klinik spesialis dengan dokter ahli di bidangnya</p>
                <div class="card-badge">Lengkap</div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Galeri Section with Lightbox Effect ======= -->
<section class="galeri-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">Galeri</div>
            <h2 class="section-title">Fasilitas Rumah Sakit</h2>
            <div class="title-underline center"></div>
            <p class="section-subtitle">Lihat fasilitas dan suasana Rumah Sakit Sehat Selalu</p>
        </div>
        <div class="galeri-grid">
            <div class="galeri-item" data-aos="zoom-in" data-aos-delay="0">
                <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?w=400&h=300&fit=crop" alt="Lobby Rumah Sakit">
                <div class="galeri-overlay">
                    <div class="overlay-content">
                        <i class="fas fa-search-plus"></i>
                        <p>Lobby Utama</p>
                    </div>
                </div>
            </div>
            <div class="galeri-item" data-aos="zoom-in" data-aos-delay="100">
                <img src="https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?w=400&h=300&fit=crop" alt="Ruang Rawat Inap">
                <div class="galeri-overlay">
                    <div class="overlay-content">
                        <i class="fas fa-search-plus"></i>
                        <p>Ruang Rawat Inap VIP</p>
                    </div>
                </div>
            </div>
            <div class="galeri-item" data-aos="zoom-in" data-aos-delay="200">
                <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=400&h=300&fit=crop" alt="Ruang Operasi">
                <div class="galeri-overlay">
                    <div class="overlay-content">
                        <i class="fas fa-search-plus"></i>
                        <p>Ruang Operasi Modern</p>
                    </div>
                </div>
            </div>
            <div class="galeri-item" data-aos="zoom-in" data-aos-delay="300">
                <img src="https://images.unsplash.com/photo-1666214280557-f1b5022eb634?w=400&h=300&fit=crop" alt="Ruang ICU">
                <div class="galeri-overlay">
                    <div class="overlay-content">
                        <i class="fas fa-search-plus"></i>
                        <p>Intensive Care Unit</p>
                    </div>
                </div>
            </div>
            <div class="galeri-item" data-aos="zoom-in" data-aos-delay="400">
                <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=400&h=300&fit=crop" alt="Laboratorium">
                <div class="galeri-overlay">
                    <div class="overlay-content">
                        <i class="fas fa-search-plus"></i>
                        <p>Laboratorium</p>
                    </div>
                </div>
            </div>
            <div class="galeri-item" data-aos="zoom-in" data-aos-delay="500">
                <img src="https://images.unsplash.com/photo-1579154204601-01588f351e67?w=400&h=300&fit=crop" alt="Apotek">
                <div class="galeri-overlay">
                    <div class="overlay-content">
                        <i class="fas fa-search-plus"></i>
                        <p>Apotek 24 Jam</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Lokasi & Kontak Section ======= -->
<section class="lokasi-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">Hubungi Kami</div>
            <h2 class="section-title">Lokasi & Kontak</h2>
            <div class="title-underline center"></div>
        </div>
        <div class="lokasi-content">
            <div class="map-container" data-aos="fade-right">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.2345!2d106.8456!3d-6.5944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMzUnNDAuMCJTIDEwNsKwNTAnNDQuMiJF!5e0!3m2!1sen!2sid!4v1234567890" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
            <div class="kontak-info" data-aos="fade-left">
                <div class="kontak-item">
                    <div class="kontak-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="kontak-text">
                        <h4>Alamat</h4>
                        <p>Jl. Sehat Sejahtera No. 123, Bogor, Jawa Barat 16151</p>
                    </div>
                </div>
                <div class="kontak-item">
                    <div class="kontak-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="kontak-text">
                        <h4>Telepon</h4>
                        <p>(0251) 8123456 / 0812-3456-7890</p>
                    </div>
                </div>
                <div class="kontak-item">
                    <div class="kontak-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="kontak-text">
                        <h4>Email</h4>
                        <p>info@rssehatselalu.co.id</p>
                    </div>
                </div>
                <div class="kontak-item">
                    <div class="kontak-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="kontak-text">
                        <h4>Jam Operasional</h4>
                        <p>IGD: 24 Jam<br>Poliklinik: 08.00 - 20.00 WIB</p>
                    </div>
                </div>
                <a href="{{ url('/kontak') }}" class="btn-contact">
                    <span>Hubungi Kami</span>
                    <i class="fas fa-paper-plane"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ======= CTA Section ======= -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2>Siap Untuk Memulai Perjalanan Kesehatan Anda?</h2>
            <p>Hubungi kami sekarang untuk konsultasi dan layanan kesehatan terbaik</p>
            <div class="cta-buttons">
                <a href="{{ url('/kontak') }}" class="btn-cta primary">
                    <i class="fas fa-phone-alt"></i>
                    <span>Hubungi Kami</span>
                </a>
                <a href="{{ url('/layanan') }}" class="btn-cta secondary">
                    <i class="fas fa-info-circle"></i>
                    <span>Lihat Layanan</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Font Awesome & AOS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<script>
// Initialize AOS
AOS.init({
    duration: 1000,
    once: true,
    offset: 100
});

// Counter Animation
const counters = document.querySelectorAll('.stat-number');
const speed = 200;

const countUp = (counter) => {
    const target = +counter.getAttribute('data-count');
    const count = +counter.innerText;
    const increment = target / speed;

    if (count < target) {
        counter.innerText = Math.ceil(count + increment);
        setTimeout(() => countUp(counter), 1);
    } else {
        counter.innerText = target.toLocaleString();
    }
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            countUp(entry.target);
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

counters.forEach(counter => observer.observe(counter));

// Parallax Effect
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const parallax = document.querySelector('.hero-section');
    if (parallax) {
        parallax.style.transform = `translateY(${scrolled * 0.5}px)`;
    }
});
</script>

@endsection