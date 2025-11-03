@extends('layouts.app')

@section('title', 'Janji Dokter')

@section('content')
<link rel="stylesheet" href="{{ asset('css/janji.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Hero Section dengan Animasi -->
<section class="hero-section">
    <div class="hero-overlay">
        <div class="hero-content">
            <div class="hero-badge">Layanan Terpercaya</div>
            <h1 class="animate-slide-up">Buat Janji dengan Dokter</h1>
            <p class="animate-slide-up delay-1">Kemudahan bertemu dengan dokter pilihan Anda di RS Sehat Selalu</p>
            <div class="breadcrumb animate-slide-up delay-2">
                <a href="{{ url('/') }}"><i class="fas fa-home"></i> Beranda</a>
                <span>/</span>
                <span>Janji Dokter</span>
            </div>
        </div>
        <div class="hero-decoration">
            <div class="circle-decoration circle-1"></div>
            <div class="circle-decoration circle-2"></div>
            <div class="circle-decoration circle-3"></div>
        </div>
    </div>
</section>

<!-- Quick Stats Section -->
<section class="quick-stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-target="25">0</h3>
                    <p>Dokter Spesialis</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-target="1500">0</h3>
                    <p>Pasien per Bulan</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-target="24">0</h3>
                    <p>Jam Layanan</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-target="98">0</h3>
                    <p>Kepuasan Pasien</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section dengan Tab -->
<section class="filter-section">
    <div class="container">
        <h2>Cari Dokter Anda</h2>
        <div class="filter-tabs">
            <button class="filter-tab active" data-filter="all">
                <i class="fas fa-th"></i> Semua Dokter
            </button>
            <button class="filter-tab" data-filter="umum">
                <i class="fas fa-user-md"></i> Dokter Umum
            </button>
            <button class="filter-tab" data-filter="anak">
                <i class="fas fa-baby"></i> Spesialis Anak
            </button>
            <button class="filter-tab" data-filter="kandungan">
                <i class="fas fa-venus"></i> Kandungan
            </button>
            <button class="filter-tab" data-filter="jantung">
                <i class="fas fa-heartbeat"></i> Jantung
            </button>
            <button class="filter-tab" data-filter="ortopedi">
                <i class="fas fa-bone"></i> Ortopedi
            </button>
            <button class="filter-tab" data-filter="gigi">
                <i class="fas fa-tooth"></i> Gigi
            </button>
        </div>
        
        <div class="search-bar-container">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="searchDoctor" placeholder="Ketik nama dokter atau spesialisasi...">
            </div>
            <div class="filter-options">
                <select id="dayFilter" class="filter-select">
                    <option value="">Pilih Hari</option>
                    <option value="senin">Senin</option>
                    <option value="selasa">Selasa</option>
                    <option value="rabu">Rabu</option>
                    <option value="kamis">Kamis</option>
                    <option value="jumat">Jumat</option>
                    <option value="sabtu">Sabtu</option>
                </select>
                <select id="timeFilter" class="filter-select">
                    <option value="">Pilih Waktu</option>
                    <option value="pagi">Pagi (08:00-12:00)</option>
                    <option value="siang">Siang (12:00-15:00)</option>
                    <option value="sore">Sore (15:00-18:00)</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Dokter dengan Card Modern -->
<section class="doctors-section">
    <div class="container">
        <div class="section-header">
            <h2>Tim Dokter Kami</h2>
            <p>Dokter berpengalaman dan profesional siap melayani Anda</p>
        </div>
        
        <div class="doctors-grid" id="doctorsGrid">
            <!-- Dokter 1 -->
            <div class="doctor-card-enhanced" data-specialty="penyakit-dalam" data-days="senin,rabu,jumat" data-time="pagi">
                <div class="card-ribbon">
                    <span>Tersedia Hari Ini</span>
                </div>
                <div class="doctor-header">
                    <div class="doctor-avatar">
                        <img src="https://via.placeholder.com/150" alt="Dr. Ahmad Hidayat">
                        <div class="online-indicator"></div>
                    </div>
                    <div class="doctor-rating">
                        <i class="fas fa-star"></i>
                        <span>4.9</span>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Ahmad Hidayat, Sp.PD</h3>
                    <p class="specialty-badge">
                        <i class="fas fa-stethoscope"></i> Spesialis Penyakit Dalam
                    </p>
                    <div class="doctor-meta">
                        <span><i class="fas fa-graduation-cap"></i> 15 Tahun</span>
                        <span><i class="fas fa-users"></i> 2.500+ Pasien</span>
                    </div>
                </div>
                <div class="schedule-compact">
                    <div class="schedule-item">
                        <i class="fas fa-calendar-day"></i>
                        <span>Sen, Rab, Jum</span>
                    </div>
                    <div class="schedule-item">
                        <i class="fas fa-clock"></i>
                        <span>08:00 - 14:00</span>
                    </div>
                </div>
                <div class="card-actions">
                    <button class="btn-detail" onclick="showDoctorDetail('Dr. Ahmad Hidayat, Sp.PD')">
                        <i class="fas fa-info-circle"></i> Detail
                    </button>
                    <button class="btn-book" onclick="selectDoctor('Dr. Ahmad Hidayat, Sp.PD')">
                        <i class="fas fa-calendar-plus"></i> Buat Janji
                    </button>
                </div>
            </div>

            <!-- Dokter 2 -->
            <div class="doctor-card-enhanced" data-specialty="anak" data-days="selasa,kamis,sabtu" data-time="pagi,siang">
                <div class="doctor-header">
                    <div class="doctor-avatar">
                        <img src="https://via.placeholder.com/150" alt="Dr. Siti Nurhaliza">
                        <div class="online-indicator"></div>
                    </div>
                    <div class="doctor-rating">
                        <i class="fas fa-star"></i>
                        <span>4.8</span>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Siti Nurhaliza, Sp.A</h3>
                    <p class="specialty-badge">
                        <i class="fas fa-baby"></i> Spesialis Anak
                    </p>
                    <div class="doctor-meta">
                        <span><i class="fas fa-graduation-cap"></i> 12 Tahun</span>
                        <span><i class="fas fa-users"></i> 3.200+ Pasien</span>
                    </div>
                </div>
                <div class="schedule-compact">
                    <div class="schedule-item">
                        <i class="fas fa-calendar-day"></i>
                        <span>Sel, Kam, Sab</span>
                    </div>
                    <div class="schedule-item">
                        <i class="fas fa-clock"></i>
                        <span>09:00 - 15:00</span>
                    </div>
                </div>
                <div class="card-actions">
                    <button class="btn-detail" onclick="showDoctorDetail('Dr. Siti Nurhaliza, Sp.A')">
                        <i class="fas fa-info-circle"></i> Detail
                    </button>
                    <button class="btn-book" onclick="selectDoctor('Dr. Siti Nurhaliza, Sp.A')">
                        <i class="fas fa-calendar-plus"></i> Buat Janji
                    </button>
                </div>
            </div>

            <!-- Dokter 3 -->
            <div class="doctor-card-enhanced" data-specialty="kandungan" data-days="senin,selasa,rabu,kamis,jumat" data-time="pagi,siang,sore">
                <div class="card-ribbon">
                    <span>Paling Populer</span>
                </div>
                <div class="doctor-header">
                    <div class="doctor-avatar">
                        <img src="https://via.placeholder.com/150" alt="Dr. Budi Santoso">
                        <div class="online-indicator"></div>
                    </div>
                    <div class="doctor-rating">
                        <i class="fas fa-star"></i>
                        <span>5.0</span>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Budi Santoso, Sp.OG</h3>
                    <p class="specialty-badge">
                        <i class="fas fa-venus"></i> Spesialis Kandungan
                    </p>
                    <div class="doctor-meta">
                        <span><i class="fas fa-graduation-cap"></i> 18 Tahun</span>
                        <span><i class="fas fa-users"></i> 4.100+ Pasien</span>
                    </div>
                </div>
                <div class="schedule-compact">
                    <div class="schedule-item">
                        <i class="fas fa-calendar-day"></i>
                        <span>Senin - Jumat</span>
                    </div>
                    <div class="schedule-item">
                        <i class="fas fa-clock"></i>
                        <span>10:00 - 16:00</span>
                    </div>
                </div>
                <div class="card-actions">
                    <button class="btn-detail" onclick="showDoctorDetail('Dr. Budi Santoso, Sp.OG')">
                        <i class="fas fa-info-circle"></i> Detail
                    </button>
                    <button class="btn-book" onclick="selectDoctor('Dr. Budi Santoso, Sp.OG')">
                        <i class="fas fa-calendar-plus"></i> Buat Janji
                    </button>
                </div>
            </div>

            <!-- Dokter 4 -->
            <div class="doctor-card-enhanced" data-specialty="jantung" data-days="rabu,kamis,jumat" data-time="pagi">
                <div class="doctor-header">
                    <div class="doctor-avatar">
                        <img src="https://via.placeholder.com/150" alt="Dr. Ratna Dewi">
                        <div class="online-indicator"></div>
                    </div>
                    <div class="doctor-rating">
                        <i class="fas fa-star"></i>
                        <span>4.9</span>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Ratna Dewi, Sp.JP</h3>
                    <p class="specialty-badge">
                        <i class="fas fa-heartbeat"></i> Spesialis Jantung
                    </p>
                    <div class="doctor-meta">
                        <span><i class="fas fa-graduation-cap"></i> 20 Tahun</span>
                        <span><i class="fas fa-users"></i> 2.800+ Pasien</span>
                    </div>
                </div>
                <div class="schedule-compact">
                    <div class="schedule-item">
                        <i class="fas fa-calendar-day"></i>
                        <span>Rab, Kam, Jum</span>
                    </div>
                    <div class="schedule-item">
                        <i class="fas fa-clock"></i>
                        <span>08:00 - 12:00</span>
                    </div>
                </div>
                <div class="card-actions">
                    <button class="btn-detail" onclick="showDoctorDetail('Dr. Ratna Dewi, Sp.JP')">
                        <i class="fas fa-info-circle"></i> Detail
                    </button>
                    <button class="btn-book" onclick="selectDoctor('Dr. Ratna Dewi, Sp.JP')">
                        <i class="fas fa-calendar-plus"></i> Buat Janji
                    </button>
                </div>
            </div>

            <!-- Dokter 5 -->
            <div class="doctor-card-enhanced" data-specialty="ortopedi" data-days="senin,rabu,sabtu" data-time="siang,sore">
                <div class="doctor-header">
                    <div class="doctor-avatar">
                        <img src="https://via.placeholder.com/150" alt="Dr. Hendra Gunawan">
                        <div class="online-indicator"></div>
                    </div>
                    <div class="doctor-rating">
                        <i class="fas fa-star"></i>
                        <span>4.7</span>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Hendra Gunawan, Sp.OT</h3>
                    <p class="specialty-badge">
                        <i class="fas fa-bone"></i> Spesialis Ortopedi
                    </p>
                    <div class="doctor-meta">
                        <span><i class="fas fa-graduation-cap"></i> 14 Tahun</span>
                        <span><i class="fas fa-users"></i> 1.900+ Pasien</span>
                    </div>
                </div>
                <div class="schedule-compact">
                    <div class="schedule-item">
                        <i class="fas fa-calendar-day"></i>
                        <span>Sen, Rab, Sab</span>
                    </div>
                    <div class="schedule-item">
                        <i class="fas fa-clock"></i>
                        <span>13:00 - 18:00</span>
                    </div>
                </div>
                <div class="card-actions">
                    <button class="btn-detail" onclick="showDoctorDetail('Dr. Hendra Gunawan, Sp.OT')">
                        <i class="fas fa-info-circle"></i> Detail
                    </button>
                    <button class="btn-book" onclick="selectDoctor('Dr. Hendra Gunawan, Sp.OT')">
                        <i class="fas fa-calendar-plus"></i> Buat Janji
                    </button>
                </div>
            </div>

            <!-- Dokter 6 -->
            <div class="doctor-card-enhanced" data-specialty="gigi" data-days="selasa,kamis,jumat" data-time="pagi,siang">
                <div class="doctor-header">
                    <div class="doctor-avatar">
                        <img src="https://via.placeholder.com/150" alt="Dr. Maya Safitri">
                        <div class="online-indicator"></div>
                    </div>
                    <div class="doctor-rating">
                        <i class="fas fa-star"></i>
                        <span>4.8</span>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Maya Safitri, Sp.KG</h3>
                    <p class="specialty-badge">
                        <i class="fas fa-tooth"></i> Spesialis Gigi
                    </p>
                    <div class="doctor-meta">
                        <span><i class="fas fa-graduation-cap"></i> 10 Tahun</span>
                        <span><i class="fas fa-users"></i> 2.200+ Pasien</span>
                    </div>
                </div>
                <div class="schedule-compact">
                    <div class="schedule-item">
                        <i class="fas fa-calendar-day"></i>
                        <span>Sel, Kam, Jum</span>
                    </div>
                    <div class="schedule-item">
                        <i class="fas fa-clock"></i>
                        <span>09:00 - 14:00</span>
                    </div>
                </div>
                <div class="card-actions">
                    <button class="btn-detail" onclick="showDoctorDetail('Dr. Maya Safitri, Sp.KG')">
                        <i class="fas fa-info-circle"></i> Detail
                    </button>
                    <button class="btn-book" onclick="selectDoctor('Dr. Maya Safitri, Sp.KG')">
                        <i class="fas fa-calendar-plus"></i> Buat Janji
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Jadwal Interaktif -->
<section class="schedule-interactive-section">
    <div class="container">
        <div class="section-header">
            <h2>Jadwal Praktik Dokter</h2>
            <p>Lihat ketersediaan dokter berdasarkan hari</p>
        </div>
        
        <div class="day-selector">
            <button class="day-btn active" data-day="all">Semua</button>
            <button class="day-btn" data-day="senin">Senin</button>
            <button class="day-btn" data-day="selasa">Selasa</button>
            <button class="day-btn" data-day="rabu">Rabu</button>
            <button class="day-btn" data-day="kamis">Kamis</button>
            <button class="day-btn" data-day="jumat">Jumat</button>
            <button class="day-btn" data-day="sabtu">Sabtu</button>
        </div>

        <div class="schedule-timeline">
            <div class="timeline-header">
                <div class="timeline-row">
                    <div class="doctor-name-col">Dokter</div>
                    <div class="time-slots">
                        <span>08:00</span>
                        <span>10:00</span>
                        <span>12:00</span>
                        <span>14:00</span>
                        <span>16:00</span>
                        <span>18:00</span>
                    </div>
                </div>
            </div>
            <div class="timeline-body" id="timelineBody">
                <!-- Will be populated by JavaScript -->
            </div>
        </div>
    </div>
</section>

<!-- Formulir Booking Modern -->
<section class="booking-section" id="bookingSection">
    <div class="container">
        <div class="booking-wrapper">
            <div class="booking-sidebar">
                <div class="booking-info-card">
                    <h3>Informasi Penting</h3>
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Konfirmasi otomatis via SMS/WhatsApp</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Datang 15 menit sebelum jadwal</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Bawa kartu identitas & BPJS</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Pembatalan H-1 sebelumnya</span>
                        </li>
                    </ul>
                </div>
                
                <div class="booking-help-card">
                    <i class="fas fa-headset"></i>
                    <h4>Butuh Bantuan?</h4>
                    <p>Hubungi customer service kami</p>
                    <a href="tel:02112345678" class="help-btn">
                        <i class="fas fa-phone"></i> (021) 1234-5678
                    </a>
                </div>
            </div>

            <div class="booking-form-container">
                <h2>Buat Janji Temu</h2>
                <p class="form-subtitle">Lengkapi formulir di bawah ini untuk membuat janji dengan dokter</p>
                
                <form id="bookingForm" class="booking-form">
                    <div class="form-step active" data-step="1">
                        <h3 class="step-title">
                            <span class="step-number">1</span>
                            Informasi Pasien
                        </h3>
                        
                        <div class="form-grid">
                            <div class="form-field">
                                <label>Nama Lengkap <span class="required">*</span></label>
                                <div class="input-group">
                                    <i class="fas fa-user"></i>
                                    <input type="text" id="patientName" required placeholder="Masukkan nama lengkap">
                                </div>
                            </div>
                            
                            <div class="form-field">
                                <label>Nomor Telepon <span class="required">*</span></label>
                                <div class="input-group">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" id="patientPhone" required placeholder="08xx-xxxx-xxxx">
                                </div>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-field">
                                <label>Email</label>
                                <div class="input-group">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" id="patientEmail" placeholder="email@contoh.com">
                                </div>
                            </div>
                            
                            <div class="form-field">
                                <label>Tanggal Lahir <span class="required">*</span></label>
                                <div class="input-group">
                                    <i class="fas fa-calendar"></i>
                                    <input type="date" id="birthDate" required>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn-next" onclick="nextStep(2)">
                            Lanjut <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="form-step" data-step="2">
                        <h3 class="step-title">
                            <span class="step-number">2</span>
                            Pilih Dokter & Jadwal
                        </h3>
                        
                        <div class="form-field">
                            <label>Pilih Dokter <span class="required">*</span></label>
                            <div class="input-group">
                                <i class="fas fa-user-md"></i>
                                <select id="doctorSelect" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    <option value="Dr. Ahmad Hidayat, Sp.PD">Dr. Ahmad Hidayat, Sp.PD - Penyakit Dalam</option>
                                    <option value="Dr. Siti Nurhaliza, Sp.A">Dr. Siti Nurhaliza, Sp.A - Anak</option>
                                    <option value="Dr. Budi Santoso, Sp.OG">Dr. Budi Santoso, Sp.OG - Kandungan</option>
                                    <option value="Dr. Ratna Dewi, Sp.JP">Dr. Ratna Dewi, Sp.JP - Jantung</option>
                                    <option value="Dr. Hendra Gunawan, Sp.OT">Dr. Hendra Gunawan, Sp.OT - Ortopedi</option>
                                    <option value="Dr. Maya Safitri, Sp.KG">Dr. Maya Safitri, Sp.KG - Gigi</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-field">
                                <label>Tanggal Janji <span class="required">*</span></label>
                                <div class="input-group">
                                    <i class="fas fa-calendar-alt"></i>
                                    <input type="date" id="appointmentDate" required>
                                </div>
                            </div>
                            
                            <div class="form-field">
                                <label>Waktu Janji <span class="required">*</span></label>
                                <div class="input-group">
                                    <i class="fas fa-clock"></i>
                                    <input type="time" id="appointmentTime" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-field">
                            <label>Catatan / Keluhan</label>
                            <div class="input-group">
                                <i class="fas fa-notes-medical"></i>
                                <textarea id="notes" rows="4" placeholder="Jelaskan keluhan atau catatan khusus (opsional)"></textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn-back" onclick="prevStep(1)">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </button>
                            <button type="submit" class="btn-submit-booking">
                                <i class="fas fa-check-circle"></i> Konfirmasi Janji
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Modal Detail Dokter -->
<div class="modal-overlay" id="doctorModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-body" id="modalBody">
            <!-- Content will be populated by JavaScript -->
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast-container" id="toastContainer"></div>

<!-- Floating Action Button -->
<button class="fab" onclick="scrollToBooking()">
    <i class="fas fa-calendar-plus"></i>
</button>

<script>
// Counter Animation
function animateCounter() {
    const counters = document.querySelectorAll('.stat-number');
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target + (target === 98 ? '%' : '+');
            }
        };
        updateCounter();
    });
}

// Filter Tabs
document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        const filter = this.getAttribute('data-filter');
        filterDoctors(filter);
    });
});

function filterDoctors(specialty) {
    const cards = document.querySelectorAll('.doctor-card-enhanced');
    cards.forEach(card => {
        if (specialty === 'all' || card.getAttribute('data-specialty').includes(specialty)) {
            card.style.display = 'block';
            card.classList.add('fade-in');
        } else {
            card.style.display = 'none';
        }
    });
}

// Search Functionality
document.getElementById('searchDoctor').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.doctor-card-enhanced');
    
    cards.forEach(card => {
        const doctorName = card.querySelector('h3').textContent.toLowerCase();
        const specialty = card.querySelector('.specialty-badge').textContent.toLowerCase();
        
        if (doctorName.includes(searchTerm) || specialty.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Day Filter
document.querySelectorAll('.day-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.day-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const day = this.getAttribute('data-day');
        updateTimeline(day);
    });
});

// Update Timeline
function updateTimeline(day) {
    const doctors = [
        { name: 'Dr. Ahmad Hidayat, Sp.PD', days: 'senin,rabu,jumat', time: '08:00-14:00', start: 8, end: 14 },
        { name: 'Dr. Siti Nurhaliza, Sp.A', days: 'selasa,kamis,sabtu', time: '09:00-15:00', start: 9, end: 15 },
        { name: 'Dr. Budi Santoso, Sp.OG', days: 'senin,selasa,rabu,kamis,jumat', time: '10:00-16:00', start: 10, end: 16 },
        { name: 'Dr. Ratna Dewi, Sp.JP', days: 'rabu,kamis,jumat', time: '08:00-12:00', start: 8, end: 12 },
        { name: 'Dr. Hendra Gunawan, Sp.OT', days: 'senin,rabu,sabtu', time: '13:00-18:00', start: 13, end: 18 },
        { name: 'Dr. Maya Safitri, Sp.KG', days: 'selasa,kamis,jumat', time: '09:00-14:00', start: 9, end: 14 }
    ];
    
    const timelineBody = document.getElementById('timelineBody');
    timelineBody.innerHTML = '';
    
    doctors.forEach(doctor => {
        if (day === 'all' || doctor.days.includes(day)) {
            const row = document.createElement('div');
            row.className = 'timeline-row';
            
            const leftPosition = ((doctor.start - 8) / 10) * 100;
            const width = ((doctor.end - doctor.start) / 10) * 100;
            
            row.innerHTML = `
                <div class="doctor-name-col">
                    <strong>${doctor.name}</strong>
                </div>
                <div class="time-slots">
                    <div class="time-bar" style="left: ${leftPosition}%; width: ${width}%;">
                        ${doctor.time}
                    </div>
                </div>
            `;
            timelineBody.appendChild(row);
        }
    });
}

// Select Doctor
function selectDoctor(doctorName) {
    document.getElementById('doctorSelect').value = doctorName;
    scrollToBooking();
}

// Show Doctor Detail Modal
function showDoctorDetail(doctorName) {
    const modal = document.getElementById('doctorModal');
    const modalBody = document.getElementById('modalBody');
    
    // Sample detail data
    const doctorDetails = {
        'Dr. Ahmad Hidayat, Sp.PD': {
            photo: 'https://via.placeholder.com/200',
            specialty: 'Spesialis Penyakit Dalam',
            experience: '15 Tahun',
            education: 'Universitas Indonesia',
            rating: '4.9',
            patients: '2.500+',
            description: 'Berpengalaman dalam menangani berbagai penyakit dalam seperti diabetes, hipertensi, dan gangguan metabolik.',
            expertise: ['Diabetes', 'Hipertensi', 'Kolesterol', 'Gangguan Tiroid'],
            schedule: 'Senin, Rabu, Jumat (08:00 - 14:00)'
        }
    };
    
    const doctor = doctorDetails[doctorName] || doctorDetails['Dr. Ahmad Hidayat, Sp.PD'];
    
    modalBody.innerHTML = `
        <div class="modal-header">
            <img src="${doctor.photo}" alt="${doctorName}">
            <div>
                <h2>${doctorName}</h2>
                <p class="modal-specialty">${doctor.specialty}</p>
                <div class="modal-rating">
                    <i class="fas fa-star"></i>
                    <span>${doctor.rating}</span>
                    <span class="modal-patients">(${doctor.patients} Pasien)</span>
                </div>
            </div>
        </div>
        <div class="modal-details">
            <div class="detail-item">
                <i class="fas fa-graduation-cap"></i>
                <div>
                    <strong>Pendidikan</strong>
                    <p>${doctor.education}</p>
                </div>
            </div>
            <div class="detail-item">
                <i class="fas fa-briefcase"></i>
                <div>
                    <strong>Pengalaman</strong>
                    <p>${doctor.experience}</p>
                </div>
            </div>
            <div class="detail-item">
                <i class="fas fa-calendar-check"></i>
                <div>
                    <strong>Jadwal Praktik</strong>
                    <p>${doctor.schedule}</p>
                </div>
            </div>
        </div>
        <div class="modal-section">
            <h3>Tentang Dokter</h3>
            <p>${doctor.description}</p>
        </div>
        <div class="modal-section">
            <h3>Keahlian</h3>
            <div class="expertise-tags">
                ${doctor.expertise.map(exp => `<span class="expertise-tag">${exp}</span>`).join('')}
            </div>
        </div>
        <button class="btn-book-modal" onclick="selectDoctor('${doctorName}'); closeModal();">
            <i class="fas fa-calendar-plus"></i> Buat Janji dengan Dokter Ini
        </button>
    `;
    
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    const modal = document.getElementById('doctorModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Form Steps
let currentStep = 1;

function nextStep(step) {
    // Validate current step
    const currentStepEl = document.querySelector(`.form-step[data-step="${currentStep}"]`);
    const inputs = currentStepEl.querySelectorAll('input[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value) {
            isValid = false;
            input.classList.add('error');
            showToast('Mohon lengkapi semua field yang wajib diisi', 'error');
        } else {
            input.classList.remove('error');
        }
    });
    
    if (!isValid) return;
    
    document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.remove('active');
    currentStep = step;
    document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');
}

function prevStep(step) {
    document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.remove('active');
    currentStep = step;
    document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');
}

// Form Submission
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        name: document.getElementById('patientName').value,
        phone: document.getElementById('patientPhone').value,
        email: document.getElementById('patientEmail').value,
        birthDate: document.getElementById('birthDate').value,
        doctor: document.getElementById('doctorSelect').value,
        date: document.getElementById('appointmentDate').value,
        time: document.getElementById('appointmentTime').value,
        notes: document.getElementById('notes').value
    };
    
    // Simulate API call
    showToast('Memproses janji temu...', 'info');
    
    setTimeout(() => {
        showToast('Janji temu berhasil dibuat! Konfirmasi akan dikirim ke nomor Anda.', 'success');
        this.reset();
        currentStep = 1;
        document.querySelector('.form-step[data-step="2"]').classList.remove('active');
        document.querySelector('.form-step[data-step="1"]').classList.add('active');
    }, 1500);
});

// Toast Notification
function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icon = type === 'success' ? 'check-circle' : 
                 type === 'error' ? 'exclamation-circle' : 
                 'info-circle';
    
    toast.innerHTML = `
        <i class="fas fa-${icon}"></i>
        <span>${message}</span>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => toast.classList.add('show'), 100);
    
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

// Scroll to Booking
function scrollToBooking() {
    document.getElementById('bookingSection').scrollIntoView({ 
        behavior: 'smooth',
        block: 'start'
    });
}

// Set minimum date
document.getElementById('appointmentDate').min = new Date().toISOString().split('T')[0];
document.getElementById('birthDate').max = new Date().toISOString().split('T')[0];

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    animateCounter();
    updateTimeline('all');
    
    // Show/hide FAB on scroll
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const fab = document.querySelector('.fab');
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 300) {
            fab.classList.add('show');
        } else {
            fab.classList.remove('show');
        }
        
        lastScroll = currentScroll;
    });
});

// Close modal on outside click
document.getElementById('doctorModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endsection