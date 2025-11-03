{{-- Link to CSS --}}
<link rel="stylesheet" href="{{ asset('css/homepage.css') }}">

{{-- ===== HERO SECTION WITH PARALLAX ==== --}}
<section class="hero-section-modern">
  <div class="hero-bg-shapes">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
  </div>
  
  <div class="hero-content">
    <div class="hero-emoji animate-float">🌅</div>
    <h1 class="hero-title">
      <span class="hero-title-line">Selamat Datang di</span>
      <span class="hero-title-highlight">Rumah Sakit Sehat Sentosa</span>
    </h1>
    <p class="hero-subtitle">Kami siap melayani dengan sepenuh hati untuk kesehatan Anda dan keluarga</p>
    
    <div class="hero-cta-group">
      <a href="{{ url('/pelayanan') }}" class="btn btn-primary">
        <span>Lihat Layanan Kami</span>
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
          <path d="M7.5 15L12.5 10L7.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
      <a href="{{ url('/jadwal-dokter') }}" class="btn btn-ghost">
        <span>Cek Jadwal Dokter</span>
      </a>
    </div>
    
    {{-- Quick Info Cards --}}
    <div class="hero-quick-info">
      <div class="quick-info-card">
        <div class="quick-info-icon">🕐</div>
        <div class="quick-info-text">
          <strong>Buka 24/7</strong>
          <span>Siap Melayani</span>
        </div>
      </div>
      <div class="quick-info-card">
        <div class="quick-info-icon">📞</div>
        <div class="quick-info-text">
          <strong>(021) 555-0100</strong>
          <span>Hubungi Kami</span>
        </div>
      </div>
      <div class="quick-info-card">
        <div class="quick-info-icon">🚑</div>
        <div class="quick-info-text">
          <strong>IGD Aktif</strong>
          <span>Respon Cepat</span>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== STATS COUNTER SECTION ===== --}}
<section class="stats-section">
  <div class="container-custom">
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">👨‍⚕️</div>
        <div class="stat-number" data-count="20">0</div>
        <div class="stat-label">Dokter Profesional</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🏥</div>
        <div class="stat-number" data-count="10">0</div>
        <div class="stat-label">Poli Aktif</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">👨‍👩‍👧‍👦</div>
        <div class="stat-number" data-count="5000">0</div>
        <div class="stat-label">Pasien / Tahun</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-number" data-count="39">0</div>
        <div class="stat-label">Tahun Pengalaman</div>
      </div>
    </div>
  </div>
</section>

{{-- ===== ABOUT SECTION ===== --}}
<section class="about-section">
  <div class="container-custom">
    <div class="section-header">
      <div class="section-emoji">🏥</div>
      <h2 class="section-title">Sekilas tentang RS Sehat Sentosa</h2>
      <p class="section-subtitle">Berdiri sejak 1985, berkomitmen pada pelayanan profesional dan manusiawi—menjadi rujukan keluarga Indonesia untuk kesehatan yang lebih baik.</p>
    </div>
    
    <div class="about-content">
      <div class="about-card vision-mission">
        <div class="vm-item">
          <div class="vm-icon">🎯</div>
          <div class="vm-content">
            <h3>Visi</h3>
            <p>RS rujukan Indonesia dengan pelayanan penuh empati & teknologi modern</p>
          </div>
        </div>
        <div class="vm-item">
          <div class="vm-icon">🚀</div>
          <div class="vm-content">
            <h3>Misi</h3>
            <p>Perawatan paripurna & pengembangan SDM unggul</p>
          </div>
        </div>
      </div>
      
      <div class="about-features">
        <div class="feature-item">
          <div class="feature-icon">✅</div>
          <span>Akreditasi Nasional</span>
        </div>
        <div class="feature-item">
          <div class="feature-icon">✅</div>
          <span>Tim Medis Berpengalaman</span>
        </div>
        <div class="feature-item">
          <div class="feature-icon">✅</div>
          <span>Teknologi Medis Modern</span>
        </div>
        <div class="feature-item">
          <div class="feature-icon">✅</div>
          <span>Pelayanan 24 Jam</span>
        </div>
      </div>
    </div>
    
    <div class="text-center">
      <a href="{{ url('/tentang-kami') }}" class="btn btn-outline">Baca Selengkapnya →</a>
    </div>
  </div>
</section>

{{-- ===== SERVICES SECTION ===== --}}
<section class="services-section">
  <div class="container-custom">
    <div class="section-header">
      <h2 class="section-title">Layanan Unggulan Kami</h2>
      <p class="section-subtitle">Pelayanan kesehatan terpadu dengan standar internasional</p>
    </div>
    
    <div class="services-grid">
      <div class="service-card" data-aos="fade-up" data-aos-delay="0">
        <div class="service-icon">🩺</div>
        <h3 class="service-title">Poli Umum</h3>
        <p class="service-desc">Pemeriksaan & konsultasi kesehatan umum</p>
        <div class="service-hover-content">
          <span>Konsultasi lengkap dengan dokter berpengalaman</span>
        </div>
      </div>
      
      <div class="service-card" data-aos="fade-up" data-aos-delay="100">
        <div class="service-icon">🦷</div>
        <h3 class="service-title">Poli Gigi</h3>
        <p class="service-desc">Perawatan & kesehatan gigi profesional</p>
        <div class="service-hover-content">
          <span>Layanan scaling, tambal, cabut & orthodonti</span>
        </div>
      </div>
      
      <div class="service-card" data-aos="fade-up" data-aos-delay="200">
        <div class="service-icon">❤️</div>
        <h3 class="service-title">Poli Jantung</h3>
        <p class="service-desc">Konsultasi & pemeriksaan jantung</p>
        <div class="service-hover-content">
          <span>EKG, echocardiografi & treadmill test</span>
        </div>
      </div>
      
      <div class="service-card" data-aos="fade-up" data-aos-delay="300">
        <div class="service-icon">🔬</div>
        <h3 class="service-title">Laboratorium</h3>
        <p class="service-desc">Pemeriksaan lab lengkap & akurat</p>
        <div class="service-hover-content">
          <span>Hasil cepat dengan teknologi modern</span>
        </div>
      </div>
      
      <div class="service-card" data-aos="fade-up" data-aos-delay="400">
        <div class="service-icon">💊</div>
        <h3 class="service-title">Farmasi</h3>
        <p class="service-desc">Obat resep & konsultasi farmasi</p>
        <div class="service-hover-content">
          <span>Apotek lengkap dengan farmasis profesional</span>
        </div>
      </div>
      
      <div class="service-card" data-aos="fade-up" data-aos-delay="500">
        <div class="service-icon">🏥</div>
        <h3 class="service-title">Rawat Inap</h3>
        <p class="service-desc">Ruangan nyaman & fasilitas modern</p>
        <div class="service-hover-content">
          <span>Kelas VIP, I, II, III dengan perawatan 24/7</span>
        </div>
      </div>
    </div>
    
    <div class="text-center">
      <a href="{{ url('/pelayanan') }}" class="btn btn-primary">Lihat Selengkapnya</a>
    </div>
  </div>
</section>

{{-- ===== DOCTOR SCHEDULE SECTION ===== --}}
<section class="schedule-section">
  <div class="container-custom">
    <div class="section-header">
      <h2 class="section-title">Jadwal Dokter Hari Ini</h2>
      <p class="section-subtitle">{{ date('l, d F Y') }}</p>
    </div>
    
    <div class="schedule-wrapper">
      <div class="schedule-table-container">
        <table class="schedule-table">
          <thead>
            <tr>
              <th>Nama Dokter</th>
              <th>Spesialis</th>
              <th>Jam Praktek</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr class="schedule-row">
              <td>
                <div class="doctor-cell">
                  <div class="doctor-avatar">AH</div>
                  <span>dr. Ahmad Hidayat</span>
                </div>
              </td>
              <td><span class="specialty-badge">Penyakit Dalam</span></td>
              <td><span class="time-badge">08:00 - 12:00</span></td>
              <td><span class="status-badge status-available">Tersedia</span></td>
            </tr>
            <tr class="schedule-row">
              <td>
                <div class="doctor-cell">
                  <div class="doctor-avatar">SN</div>
                  <span>dr. Siti Nurhaliza</span>
                </div>
              </td>
              <td><span class="specialty-badge">Anak</span></td>
              <td><span class="time-badge">09:00 - 13:00</span></td>
              <td><span class="status-badge status-available">Tersedia</span></td>
            </tr>
            <tr class="schedule-row">
              <td>
                <div class="doctor-cell">
                  <div class="doctor-avatar">RD</div>
                  <span>dr. Ratna Dewi</span>
                </div>
              </td>
              <td><span class="specialty-badge">Jantung</span></td>
              <td><span class="time-badge">13:00 - 16:00</span></td>
              <td><span class="status-badge status-busy">Sedang Praktek</span></td>
            </tr>
            <tr class="schedule-row">
              <td>
                <div class="doctor-cell">
                  <div class="doctor-avatar">BS</div>
                  <span>dr. Budi Santoso</span>
                </div>
              </td>
              <td><span class="specialty-badge">Kandungan</span></td>
              <td><span class="time-badge">16:00 - 20:00</span></td>
              <td><span class="status-badge status-upcoming">Akan Datang</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    
    <div class="text-center">
      <a href="{{ url('/jadwal-dokter') }}" class="btn btn-primary">Lihat Jadwal Lengkap</a>
    </div>
  </div>
</section>

{{-- ===== GALLERY SECTION ===== --}}
<section class="gallery-section">
  <div class="container-custom">
    <div class="section-header">
      <h2 class="section-title">Galeri Fasilitas</h2>
      <p class="section-subtitle">Fasilitas modern untuk kenyamanan Anda</p>
    </div>
    
    <div class="gallery-grid">
      <div class="gallery-card">
        <div class="gallery-icon">🏥</div>
        <div class="gallery-overlay">
          <h3>Gedung Utama</h3>
          <p>Fasilitas modern & nyaman</p>
        </div>
      </div>
      <div class="gallery-card">
        <div class="gallery-icon">🧑‍⚕️</div>
        <div class="gallery-overlay">
          <h3>Ruang Praktek</h3>
          <p>Konsultasi privat & steril</p>
        </div>
      </div>
      <div class="gallery-card">
        <div class="gallery-icon">💊</div>
        <div class="gallery-overlay">
          <h3>Apotek</h3>
          <p>Obat lengkap & terpercaya</p>
        </div>
      </div>
      <div class="gallery-card">
        <div class="gallery-icon">🚑</div>
        <div class="gallery-overlay">
          <h3>Ambulans</h3>
          <p>Siaga 24 jam</p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== TESTIMONIAL SECTION ===== --}}
<section class="testimonial-section">
  <div class="container-custom">
    <div class="section-header">
      <h2 class="section-title">Testimoni Pasien</h2>
      <p class="section-subtitle">Apa kata mereka tentang kami</p>
    </div>
    
    <div class="testimonial-slider">
      <div class="testimonial-card">
        <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
        <p class="testimonial-text">"Pelayanan sangat memuaskan, dokter dan perawat sangat profesional. Proses administrasi juga cepat dan mudah. Highly recommended!"</p>
        <div class="testimonial-author">
          <div class="author-avatar">BS</div>
          <div class="author-info">
            <strong>Budi Santoso</strong>
            <span>Pasien Umum</span>
          </div>
        </div>
      </div>
      
      <div class="testimonial-card">
        <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
        <p class="testimonial-text">"Dokter anak di sini sangat ramah dan sabar dalam menangani anak saya. Fasilitas ruang tunggu juga nyaman dan bersih sekali."</p>
        <div class="testimonial-author">
          <div class="author-avatar">SN</div>
          <div class="author-info">
            <strong>Siti Nurhaliza</strong>
            <span>Poli Anak</span>
          </div>
        </div>
      </div>
      
      <div class="testimonial-card">
        <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
        <p class="testimonial-text">"Peralatan medis yang modern dan hasil lab yang cepat. Saya merasa sangat terbantu dengan pelayanan rumah sakit ini."</p>
        <div class="testimonial-author">
          <div class="author-avatar">RW</div>
          <div class="author-info">
            <strong>Rudi Wijaya</strong>
            <span>Pasien Laboratorium</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== CTA SECTION ===== --}}
<section class="cta-section">
  <div class="container-custom">
    <div class="cta-content">
      <h2 class="cta-title">Butuh Bantuan Segera?</h2>
      <p class="cta-subtitle">Tim kami siap melayani Anda 24 jam setiap hari</p>
      <div class="cta-buttons">
        <a href="tel:+622155550100" class="btn btn-white">
          <span>📞 Hubungi Kami</span>
        </a>
        <a href="{{ url('/emergency') }}" class="btn btn-outline-white">
          <span>🚑 IGD 24 Jam</span>
        </a>
      </div>
    </div>
  </div>
</section>

{{-- JavaScript for Animations --}}
<script>
// Counter Animation
function animateCounter(element) {
  const target = parseInt(element.getAttribute('data-count'));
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
}

// Intersection Observer for Counter
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const counters = entry.target.querySelectorAll('.stat-number');
      counters.forEach(counter => {
        if (counter.textContent === '0') {
          animateCounter(counter);
        }
      });
      counterObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

document.addEventListener('DOMContentLoaded', () => {
  const statsSection = document.querySelector('.stats-section');
  if (statsSection) {
    counterObserver.observe(statsSection);
  }
  
  // Parallax effect for hero shapes
  document.addEventListener('mousemove', (e) => {
    const shapes = document.querySelectorAll('.shape');
    const x = e.clientX / window.innerWidth;
    const y = e.clientY / window.innerHeight;
    
    shapes.forEach((shape, index) => {
      const speed = (index + 1) * 20;
      shape.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
    });
  });
  
  // Scroll animations
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-in');
      }
    });
  }, observerOptions);
  
  document.querySelectorAll('.service-card, .gallery-card, .testimonial-card').forEach(el => {
    observer.observe(el);
  });
});
</script>