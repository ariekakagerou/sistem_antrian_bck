@php
// Get initials untuk avatar
$initials = collect(explode(' ', $namaPetugas))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->join('');

// Hitung persentase untuk progress bar
$selesaiHariIni = isset($loket['selesai_hari_ini']) ? (int) $loket['selesai_hari_ini'] : 0;
$targetHarian = isset($loket['target_harian']) ? (int) $loket['target_harian'] : 0;
$progressPercentage = $targetHarian > 0 ? min(100, max(0, (int) round(($selesaiHariIni / $targetHarian) * 100))) : 0;
$efisiensiRaw = isset($loket['efisiensi']) ? (int) $loket['efisiensi'] : 0;
$efisiensiPercentage = min(100, max(0, $efisiensiRaw));

// Notifikasi (kosong untuk sekarang, bisa ditambahkan jika diperlukan)
$notifications = [];
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas Loket - {{ $loket['nama'] }}</title>
    <link rel="stylesheet" href="/css/petugas.css">
</head>

<body>
    <div class="petugas-app" wire:poll.10s="loadData">
        <header class="header">
            <div class="header-left">
                <svg class="logo" viewBox="0 0 60 60">
                    <defs>
                        <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#4FC3F7;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#81C784;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <circle cx="30" cy="30" r="27" fill="url(#logoGradient)" />
                    <text x="50%" y="56%" text-anchor="middle" font-size="23" fill="#ffffff" dominant-baseline="middle" font-weight="bold">🏥</text>
                </svg>
                <div>
                    <span class="title-main">Dashboard Petugas Loket</span>
                    <div class="loket-badge">{{ $loket['nomor'] }}</div>
                </div>
            </div>
            <div class="header-right">
                <div class="notification-bell" onclick="toggleNotifications()">
                    <span class="bell-icon">🔔</span>
                    <span class="notification-badge">{{ count($notifications) }}</span>
                    <div class="notification-dropdown" id="notificationDropdown">
                        <div class="notification-header">
                            <span>Notifikasi</span>
                            <button class="mark-all-read">Tandai semua dibaca</button>
                        </div>
                        <div class="notification-list">
                            @foreach($notifications as $notif)
                            <div class="notification-item notification-{{ $notif['type'] }}">
                                <div class="notif-icon">
                                    @if($notif['type'] === 'info') ℹ
                                    @elseif($notif['type'] === 'warning') ⚠
                                    @else ✅
                                    @endif
                                </div>
                                <div class="notif-content">
                                    <p>{{ $notif['message'] }}</p>
                                    <small>{{ $notif['time'] }}</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="petugas-info">
                    <div class="petugas-avatar">{{ $initials }}</div>
                    <div class="petugas-details">
                        <span class="petugas-nama">{{ $namaPetugas }}</span>
                        <span class="petugas-role">Petugas Loket</span>
                    </div>
                </div>
                <a href="{{ route('logout') }}" class="logout-btn">
                    <span>🚪 Logout</span>
                </a>
            </div>
        </header>

        <div class="status-bar fade-in">
            <div class="status-item">
                <span class="status-icon">🕐</span>
                <span id="currentTime">Loading...</span>
            </div>
            <div class="status-item">
                <span class="status-icon">📅</span>
                <span>{{ date('l, d F Y') }}</span>
            </div>
            <div class="status-item status-online">
                <span class="pulse-dot"></span>
                <span>Online</span>
            </div>
        </div>

        <main>
            <section class="loket-info grid fade-in">
                <div class="loket-card">
                    <div class="loket-icon">🏥</div>
                    <span class="loket-label">Loket Aktif</span>
                    <span class="loket-nama">{{ $loket['nama'] }}</span>
                    <div class="loket-status-indicator">
                        <span class="status-dot active"></span>
                        <span>Aktif</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <span class="stat-label">Menunggu</span>
                    <span class="stat-value">{{ $loket['menunggu'] }}</span>
                    <span class="stat-trend">↗ Antrian</span>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📢</div>
                    <span class="stat-label">Dipanggil</span>
                    <span class="stat-value">{{ $loket['dipanggil'] }}</span>
                    <span class="stat-trend">Aktif Sekarang</span>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <span class="stat-label">Selesai Hari Ini</span>
                    <span class="stat-value">{{ $loket['selesai_hari_ini'] }}</span>
                    <div class="progress-mini">
                        <div class="progress-fill" data-width="{{ isset($progressPercentage) ? (int) $progressPercentage : 0 }}"></div>
                    </div>
                    <span class="stat-trend">Target: {{ $loket['target_harian'] }}</span>
                </div>
            </section>

            <section class="quick-actions fade-in">
                <button class="quick-btn" wire:click="refreshAntrian" title="F5 untuk refresh">
                    🔄 Refresh Data
                    <span class="shortcut-badge">F5</span>
                </button>
                <button class="quick-btn quick-btn-primary" wire:click="panggilSelanjutnya" title="Space untuk panggil">
                    ⭐ Panggil Berikutnya
                    <span class="shortcut-badge">SPACE</span>
                </button>
                <button class="quick-btn" wire:click="togglePauseMode">
                    ⏸ Mode Istirahat
                </button>
                <button class="quick-btn" wire:click="lihatRiwayat">
                    📊 Lihat Riwayat
                </button>
                <button class="quick-btn" wire:click="exportData">
                    📥 Export Data
                </button>
            </section>

            <section class="dipanggil-highlight fade-in">
                <div class="dipanggil-container">
                    <div class="dipanggil-title">🔔 Nomor Sedang Dipanggil</div>
                    <div class="nomor-dipanggil-wrapper">
                        <div class="nomor-dipanggil">{{ $loket['dipanggil'] }}</div>
                        <div class="wave-animation">
                            <div class="wave"></div>
                            <div class="wave"></div>
                            <div class="wave"></div>
                        </div>
                    </div>
                    <div class="dipanggil-info">
                        <p><span class="info-label">Pasien:</span> <strong>{{ $dipanggilAntrian ? ($dipanggilAntrian->nomor_antrian ?? '-') : '-' }}</strong></p>
                        <p><span class="info-label">Nomor Antrian:</span> {{ $loket['dipanggil'] }}</p>
                        <p><span class="info-label">Lokasi:</span> {{ $loket['nama'] }} - {{ $loket['nomor'] }}</p>
                    </div>
                    <div class="dipanggil-actions">
                        <button class="dipanggil-action-btn" wire:click="panggilUlang">
                            🔊 Panggil Ulang
                        </button>
                        <button class="dipanggil-action-btn success" wire:click="selesaiDipanggil">
                            ✅ Tandai Selesai
                        </button>
                    </div>
                    <div class="timer-display">
                        <span class="timer-icon">⏱</span>
                        <span class="timer-text">Durasi: <span id="callTimer">00:00</span></span>
                    </div>
                </div>
            </section>

            <section class="filter-search-section fade-in">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" placeholder="Cari nomor antrian atau nama pasien..." class="search-input" wire:model="searchQuery">
                </div>
                <div class="filter-options">
                    <select class="filter-select" wire:model="filterJenis">
                        <option value="all">Semua Jenis</option>
                        <option value="konsultasi">Konsultasi</option>
                        <option value="kontrol">Kontrol</option>
                        <option value="pemeriksaan">Pemeriksaan</option>
                    </select>
                    <select class="filter-select" wire:model="filterPrioritas">
                        <option value="all">Semua Prioritas</option>
                        <option value="urgent">Urgent</option>
                        <option value="normal">Normal</option>
                    </select>
                </div>
            </section>

            <section class="antrian-section fade-in">
                <div class="antrian-header">
                    <div class="antrian-title">Daftar Antrian</div>
                    <div class="filter-tabs">
                        <button class="filter-tab active" wire:click="filterStatus('all')">
                            <span class="tab-icon">📋</span>
                            Semua <span class="tab-count">{{ count($antrian) }}</span>
                        </button>
                        <button class="filter-tab" wire:click="filterStatus('menunggu')">
                            <span class="tab-icon">⏳</span>
                            Menunggu <span class="tab-count">{{ collect($antrian)->where('status', 'menunggu')->count() }}</span>
                        </button>
                        <button class="filter-tab" wire:click="filterStatus('dipanggil')">
                            <span class="tab-icon">📢</span>
                            Dipanggil <span class="tab-count">{{ collect($antrian)->where('status', 'dipanggil')->count() }}</span>
                        </button>
                        <button class="filter-tab" wire:click="filterStatus('selesai')">
                            <span class="tab-icon">✅</span>
                            Selesai <span class="tab-count">{{ collect($antrian)->where('status', 'selesai')->count() }}</span>
                        </button>
                    </div>
                </div>

                <div class="antrian-table-wrap">
                    <table class="antrian-table">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Nama Pasien</th>
                                <th>Jenis Layanan</th>
                                <th>Waktu Ambil</th>
                                <th>Prioritas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(empty($antrian))
                            <tr>
                                <td colspan="7" class="no-data">Tidak ada data antrian.</td>
                            </tr>
                            @else
                            @foreach($antrian as $row)
                            <tr class="row-{{ $row['status'] }} {{ $row['prioritas'] === 'urgent' ? 'row-urgent' : '' }}">
                                <td class="nomor-cell">
                                    {{ $row['nomor'] }}
                                    @if($row['prioritas'] === 'urgent')
                                    <span class="urgent-indicator" title="Pasien Prioritas">⚡</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="pasien-info">
                                        <span class="pasien-nama">{{ $row['pasien'] }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="jenis-badge">{{ $row['jenis'] }}</span>
                                </td>
                                <td class="waktu-cell">
                                    <span class="time-icon">🕐</span> {{ $row['waktu'] }}
                                    @if($row['status'] === 'selesai' && isset($row['durasi']))
                                    <br><small class="durasi-text">⏱ {{ $row['durasi'] }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="prioritas-badge prioritas-{{ $row['prioritas'] }}">
                                        {{ $row['prioritas'] === 'urgent' ? '🔴 Urgent' : '🟢 Normal' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $row['status'] }}">
                                        @if($row['status'] === 'menunggu')
                                        Menunggu
                                        @elseif($row['status'] === 'dipanggil')
                                        Dipanggil
                                        @else
                                        Selesai
                                        @endif
                                    </span>
                                </td>
                                <td class="aksi">
                                    @if($row['status'] === 'menunggu')
                                    <button class="aksi-btn panggil" wire:click="panggil({{ $row['id'] }})" title="Panggil pasien ini">
                                        📢 Panggil
                                    </button>
                                    <button class="aksi-btn lewati" wire:click="lewati({{ $row['id'] }})" title="Lewati sementara">
                                        ⏭ Lewati
                                    </button>
                                    <button class="aksi-btn info-btn" wire:click="lihatDetailPasien({{ $row['id'] }})" title="Lihat detail">
                                        ℹ
                                    </button>
                                    @elseif($row['status'] === 'dipanggil')
                                    <button class="aksi-btn selesai" wire:click="selesai({{ $row['id'] }})">
                                        ✅ Selesai
                                    </button>
                                    <button class="aksi-btn panggil" wire:click="panggilUlang({{ $row['id'] }})">
                                        🔊 Panggil Ulang
                                    </button>
                                    <button class="aksi-btn cancel" wire:click="batalkanPanggilan({{ $row['id'] }})">
                                        ❌ Batal
                                    </button>
                                    @else
                                    <button class="aksi-btn lewati" wire:click="lihatDetail({{ $row['id'] }})">
                                        👁 Detail
                                    </button>
                                    <button class="aksi-btn info-btn" wire:click="cetakStruk({{ $row['id'] }})">
                                        🖨 Cetak
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>

                    <div class="antrian-list-mobile">
                        @if(empty($antrian))
                        <div class="antrian-card-mobile no-data">Tidak ada data antrian.</div>
                        @else
                        @foreach($antrian as $row)
                        <div class="antrian-card-mobile row-{{ $row['status'] }} {{ $row['prioritas'] === 'urgent' ? 'card-urgent' : '' }}">
                            <div class="card-header-mobile">
                                <div class="nomor">
                                    {{ $row['nomor'] }}
                                    @if($row['prioritas'] === 'urgent')
                                    <span class="urgent-indicator">⚡</span>
                                    @endif
                                </div>
                                <span class="status-badge status-{{ $row['status'] }}">
                                    @if($row['status'] === 'menunggu')
                                    Menunggu
                                    @elseif($row['status'] === 'dipanggil')
                                    Dipanggil
                                    @else
                                    Selesai
                                    @endif
                                </span>
                            </div>
                            <div class="card-body-mobile">
                                <div class="info-row">
                                    <span class="info-icon">👤</span>
                                    <span>{{ $row['pasien'] }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-icon">📋</span>
                                    <span>{{ $row['jenis'] }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-icon">🕐</span>
                                    <span>{{ $row['waktu'] }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="prioritas-badge prioritas-{{ $row['prioritas'] }}">
                                        {{ $row['prioritas'] === 'urgent' ? '🔴 Urgent' : '🟢 Normal' }}
                                    </span>
                                </div>
                            </div>
                            <div class="aksi">
                                @if($row['status'] === 'menunggu')
                                <button class="aksi-btn panggil" wire:click="panggil({{ $row['id'] }})">
                                    📢 Panggil
                                </button>
                                <button class="aksi-btn lewati" wire:click="lewati({{ $row['id'] }})">
                                    ⏭ Lewati
                                </button>
                                @elseif($row['status'] === 'dipanggil')
                                <button class="aksi-btn selesai" wire:click="selesai({{ $row['id'] }})">
                                    ✅ Selesai
                                </button>
                                <button class="aksi-btn panggil" wire:click="panggilUlang({{ $row['id'] }})">
                                    🔊 Ulang
                                </button>
                                @else
                                <button class="aksi-btn lewati" wire:click="lihatDetail({{ $row['id'] }})">
                                    👁 Detail
                                </button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>

                <div class="pagination-section">
                    <button class="pagination-btn">← Previous</button>
                    <span class="pagination-info">Halaman 1 dari 1</span>
                    <button class="pagination-btn">Next →</button>
                </div>
            </section>

            <section class="stats-section fade-in">
                <div class="section-title-wrapper">
                    <div class="antrian-title">📊 Statistik & Performa Hari Ini</div>
                </div>
                <div class="stats-grid">
                    <div class="stat-mini-card">
                        <div class="stat-mini-header">
                            <span class="stat-mini-icon">✅</span>
                            <div class="stat-mini-label">Total Selesai</div>
                        </div>
                        <div class="stat-mini-value">{{ $loket['selesai_hari_ini'] }}</div>
                        <div class="stat-mini-footer">
                            <span class="stat-change positive">+5 dari kemarin</span>
                        </div>
                    </div>
                    <div class="stat-mini-card">
                        <div class="stat-mini-header">
                            <span class="stat-mini-icon">⏱</span>
                            <div class="stat-mini-label">Rata-rata Waktu</div>
                        </div>
                        <div class="stat-mini-value" style="font-size: 1.5rem;">{{ $loket['rata_waktu'] }}</div>
                        <div class="stat-mini-footer">
                            <span class="stat-change positive">-2 menit lebih cepat</span>
                        </div>
                    </div>
                    <div class="stat-mini-card">
                        <div class="stat-mini-header">
                            <span class="stat-mini-icon">⏳</span>
                            <div class="stat-mini-label">Sedang Menunggu</div>
                        </div>
                        <div class="stat-mini-value">{{ $loket['menunggu'] }}</div>
                        <div class="stat-mini-footer">
                            <span class="stat-change">Dalam antrian</span>
                        </div>
                    </div>
                    <div class="stat-mini-card">
                        <div class="stat-mini-header">
                            <span class="stat-mini-icon">📈</span>
                            <div class="stat-mini-label">Total Hari Ini</div>
                        </div>
                        <div class="stat-mini-value">{{ $loket['selesai_hari_ini'] + $loket['menunggu'] + 1 }}</div>
                        <div class="stat-mini-footer">
                            <span class="stat-change">Semua status</span>
                        </div>
                    </div>
                    <div class="stat-mini-card stat-performance">
                        <div class="stat-mini-header">
                            <span class="stat-mini-icon">🎯</span>
                            <div class="stat-mini-label">Tingkat Efisiensi</div>
                        </div>
                        <div class="performance-chart">
                            <div class="circular-progress" data-progress="{{ (int) $efisiensiPercentage }}">
                                <div class="progress-value">{{ $loket['efisiensi'] }}%</div>
                            </div>
                        </div>
                        <div class="stat-mini-footer">
                            <span class="stat-change positive">Performa Baik</span>
                        </div>
                    </div>
                    <div class="stat-mini-card stat-target">
                        <div class="stat-mini-header">
                            <span class="stat-mini-icon">🎯</span>
                            <div class="stat-mini-label">Progress Target</div>
                        </div>
                        <div class="target-progress">
                            <div class="progress-bar-wrapper">
                                <div class="progress-bar" data-width="{{ isset($progressPercentage) ? (int) $progressPercentage : 0 }}"></div>
                            </div>
                            <div class="target-text">{{ $loket['selesai_hari_ini'] }} / {{ $loket['target_harian'] }}</div>
                        </div>
                        <div class="stat-mini-footer">
                            <span class="stat-change">{{ $loket['target_harian'] - $loket['selesai_hari_ini'] }} lagi menuju target</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="tips-panel fade-in">
                <div class="tips-header">
                    <span class="tips-icon">💡</span>
                    <span class="tips-title">Tips & Keyboard Shortcuts</span>
                </div>
                <div class="tips-grid">
                    <div class="tip-item">
                        <kbd>SPACE</kbd>
                        <span>Panggil antrian berikutnya</span>
                    </div>
                    <div class="tip-item">
                        <kbd>F5</kbd>
                        <span>Refresh data antrian</span>
                    </div>
                    <div class="tip-item">
                        <kbd>ESC</kbd>
                        <span>Batalkan aksi</span>
                    </div>
                    <div class="tip-item">
                        <kbd>Ctrl + P</kbd>
                        <span>Cetak laporan</span>
                    </div>
                </div>
            </section>
        </main>

        <footer class="footer">
            <div class="footer-content">
                <div class="footer-main">
                    <span>💙 Sistem Antrian Digital RS Sehat Selalu 💚</span>
                </div>
                <div class="footer-info">
                    <small>Dashboard Petugas Loket - {{ date('d M Y') }}</small>
                    <small>Version 2.0.0</small>
                    <small>© 2025 RS Sehat Selalu</small>
                </div>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Helper: panggil method Livewire secara langsung jika tersedia
            function callLivewireMethod(methodName, ...args) {
                try {
                    if (window.Livewire) {
                        const root = document.querySelector('[wire\\:id]');
                        if (root) {
                            const componentId = root.getAttribute('wire:id');
                            const component = Livewire.find(componentId);
                            if (component && typeof component.call === 'function') {
                                component.call(methodName, ...args);
                                return true;
                            }
                        }
                        // Fallback: emit event jika listener disiapkan di komponen
                        if (typeof Livewire.emit === 'function') {
                            Livewire.emit(methodName, ...args);
                            return true;
                        }
                    }
                } catch (err) {
                    console.error('Livewire call error:', err);
                }
                return false;
            }

            // Real-time clock
            function updateClock() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                const currentTimeEl = document.getElementById('currentTime');
                if (currentTimeEl) currentTimeEl.textContent = timeString;
            }
            updateClock();
            setInterval(updateClock, 1000);

            // Call timer
            let callStartTime = Date.now();

            function updateCallTimer() {
                const elapsed = Math.floor((Date.now() - callStartTime) / 1000);
                const minutes = Math.floor(elapsed / 60);
                const seconds = elapsed % 60;
                const timerEl = document.getElementById('callTimer');
                if (timerEl) {
                    timerEl.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                }
            }
            setInterval(updateCallTimer, 1000);

            // Track Livewire in-flight messages to avoid overlapping requests
            let inFlightMessages = 0;
            if (window.Livewire && typeof Livewire.hook === 'function') {
                Livewire.hook('message.sent', () => { inFlightMessages++; });
                Livewire.hook('message.processed', () => { inFlightMessages = Math.max(0, inFlightMessages - 1); });
            }

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // SPACE - Panggil berikutnya
                if (e.code === 'Space' && !e.target.matches('input, textarea')) {
                    if (inFlightMessages > 0) return; // jangan antre request
                    const ok = callLivewireMethod('panggilSelanjutnya');
                    if (ok) e.preventDefault();
                }

                // F5 - Refresh (native behavior, tapi bisa dikustomisasi)
                if (e.key === 'F5') {
                    if (inFlightMessages > 0) return;
                    const ok = callLivewireMethod('refreshAntrian');
                    if (ok) e.preventDefault();
                }

                // ESC - Close notifications
                if (e.key === 'Escape') {
                    const dd = document.getElementById('notificationDropdown');
                    if (dd) dd.classList.remove('show');
                }
            });

            // Auto refresh sudah ditangani oleh Livewire polling

            // Animasi saat ada perubahan status
            const rows = document.querySelectorAll('.antrian-table tbody tr, .antrian-card-mobile');
            rows.forEach(row => {
                row.style.animation = 'fadeIn 0.5s ease-in';
            });

            // Terapkan progress dari data attribute agar lolos linter
            document.querySelectorAll('.progress-fill[data-width]').forEach(el => {
                const w = Number(el.getAttribute('data-width')) || 0;
                el.style.width = `${Math.max(0, Math.min(100, w))}%`;
            });
            document.querySelectorAll('.progress-bar[data-width]').forEach(el => {
                const w = Number(el.getAttribute('data-width')) || 0;
                el.style.width = `${Math.max(0, Math.min(100, w))}%`;
            });
            document.querySelectorAll('.circular-progress[data-progress]').forEach(el => {
                const p = Number(el.getAttribute('data-progress')) || 0;
                el.style.setProperty('--progress', `${Math.max(0, Math.min(100, p))}%`);
            });

            // Sound notification (optional - perlu audio file)
            function playNotificationSound() {
                // const audio = new Audio('/sounds/notification.mp3');
                // audio.play().catch(e => console.log('Audio play failed:', e));
                console.log('New queue notification');
            }

            // Konfirmasi sebelum logout
            const logoutBtn = document.querySelector('.logout-btn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function(e) {
                    if (!confirm('Apakah Anda yakin ingin logout?')) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                });
            }
        });

        // Toggle notification dropdown
        function toggleNotifications() {
            const dropdown = document.getElementById('notificationDropdown');
            if (dropdown) dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const notifBell = document.querySelector('.notification-bell');
            const dropdown = document.getElementById('notificationDropdown');
            if (notifBell && dropdown && !notifBell.contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });
    </script>
</body>

</html>