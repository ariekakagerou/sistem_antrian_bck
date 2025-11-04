@extends('layouts.app')

@section('title', 'Informasi Antrian - Rumah Sakit')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/antrian.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
@endpush

@section('content')
<div class="antrian-container">
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="50" height="50" rx="10" fill="#10b981"/>
                    <path d="M25 10V40M10 25H40" stroke="white" stroke-width="4" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="header-text">
                <h1>Informasi Antrian Rumah Sakit</h1>
                <p>Pantau dan Ambil Nomor Antrian Anda Secara Online</p>
            </div>
        </div>
        <div class="clock" id="clock">{{ date('H:i:s') }}</div>
    </header>

    <!-- Form Pengambilan Nomor Antrian -->
    <div class="form-antrian-section">
        <div class="form-antrian-card">
            <div class="form-header">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                    <path d="M19 3H5C3.89 3 3 3.9 3 5V19C3 20.1 3.89 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM9 17H7V10H9V17ZM13 17H11V7H13V17ZM17 17H15V13H17V17Z" fill="#10b981"/>
                </svg>
                <h2>Ambil Nomor Antrian</h2>
                <p>Pilih poli dan dapatkan nomor antrian Anda</p>
            </div>
            
            <form id="formAntrian" class="form-antrian" action="{{ route('ambil.antrian') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="poli">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V5H19V19Z"/>
                        </svg>
                        Pilih Poli/Loket
                    </label>
                    <select name="poli" id="poli" class="form-control" required>
                        <option value="">-- Pilih Poli --</option>
                        <option value="umum">Poli Umum</option>
                        <option value="gigi">Poli Gigi</option>
                        <option value="anak">Poli Anak</option>
                        <option value="kandungan">Poli Kandungan</option>
                        <option value="mata">Poli Mata</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nama">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z"/>
                        </svg>
                        Nama Pasien (Opsional)
                    </label>
                    <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama Anda">
                </div>

                <button type="submit" class="btn-ambil-antrian">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/>
                    </svg>
                    Ambil Nomor Antrian
                </button>
            </form>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <label for="poliFilter">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                <path d="M3 5h14M3 10h14M3 15h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Filter Poli/Loket:
        </label>
        <select id="poliFilter" class="filter-select">
            <option value="all">Semua Poli</option>
            <option value="umum">Poli Umum</option>
            <option value="gigi">Poli Gigi</option>
            <option value="anak">Poli Anak</option>
            <option value="kandungan">Poli Kandungan</option>
            <option value="mata">Poli Mata</option>
        </select>
    </div>

    <!-- Current Queue Display -->
    <div class="current-queue">
        <div class="queue-label">Nomor Antrian Dipanggil</div>
        <div class="queue-number pulse-animation" id="currentQueue">A-045</div>
        <div class="queue-info">
            <div class="info-item">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                </svg>
                <span>Loket 3 - Poli Umum</span>
            </div>
            <div class="info-item">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                </svg>
                <span id="lastCallTime">{{ date('H:i:s') }}</span>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="statistics">
        <h2 class="section-title">Statistik Hari Ini</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="white">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="stat-value">127</div>
                    <div class="stat-label">Total Pasien</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="white">
                        <path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="stat-value">82</div>
                    <div class="stat-label">Sudah Dilayani</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="white">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="stat-value">45</div>
                    <div class="stat-label">Masih Menunggu</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="white">
                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="stat-value">~15 mnt</div>
                    <div class="stat-label">Waktu Tunggu Rata-rata</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Queue List -->
    <div class="queue-section">
        <h2 class="section-title">Daftar Antrian Berikutnya</h2>
        <div class="queue-table-wrapper">
            <table class="queue-table">
                <thead>
                    <tr>
                        <th>No Antrian</th>
                        <th>Nama Pasien</th>
                        <th>Poli/Loket</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="queueTableBody">
                    <tr class="status-serving" data-poli="umum">
                        <td class="queue-number-cell">A-045</td>
                        <td>Ahmad Fauzi</td>
                        <td>Poli Umum - Loket 3</td>
                        <td><span class="badge badge-serving">Sedang Dilayani</span></td>
                    </tr>
                    <tr class="status-next" data-poli="umum">
                        <td class="queue-number-cell">A-046</td>
                        <td>Siti Nurhaliza</td>
                        <td>Poli Umum - Loket 3</td>
                        <td><span class="badge badge-next">Berikutnya</span></td>
                    </tr>
                    <tr class="status-waiting" data-poli="gigi">
                        <td class="queue-number-cell">A-047</td>
                        <td>Budi Santoso</td>
                        <td>Poli Gigi - Loket 2</td>
                        <td><span class="badge badge-waiting">Menunggu</span></td>
                    </tr>
                    <tr class="status-waiting" data-poli="anak">
                        <td class="queue-number-cell">B-023</td>
                        <td>Dewi Lestari</td>
                        <td>Poli Anak - Loket 1</td>
                        <td><span class="badge badge-waiting">Menunggu</span></td>
                    </tr>
                    <tr class="status-waiting" data-poli="umum">
                        <td class="queue-number-cell">A-048</td>
                        <td>Rini Puspitasari</td>
                        <td>Poli Umum - Loket 3</td>
                        <td><span class="badge badge-waiting">Menunggu</span></td>
                    </tr>
                    <tr class="status-waiting" data-poli="kandungan">
                        <td class="queue-number-cell">C-015</td>
                        <td>Yuni Rahayu</td>
                        <td>Poli Kandungan - Loket 4</td>
                        <td><span class="badge badge-waiting">Menunggu</span></td>
                    </tr>
                    <tr class="status-waiting" data-poli="umum">
                        <td class="queue-number-cell">A-049</td>
                        <td>Agus Setiawan</td>
                        <td>Poli Umum - Loket 3</td>
                        <td><span class="badge badge-waiting">Menunggu</span></td>
                    </tr>
                    <tr class="status-waiting" data-poli="mata">
                        <td class="queue-number-cell">D-008</td>
                        <td>Linda Wijaya</td>
                        <td>Poli Mata - Loket 5</td>
                        <td><span class="badge badge-waiting">Menunggu</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Success -->
<div id="successModal" class="modal">
    <div class="modal-content">
        <div class="modal-icon">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" fill="#10b981"/>
                <path d="M9 12L11 14L15 10" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <h2>Nomor Antrian Berhasil Diambil!</h2>
        <div class="modal-queue-number" id="modalQueueNumber">A-050</div>
        <p class="modal-message">
            <strong id="modalPoliName">Poli Umum</strong><br>
            Harap menunggu panggilan Anda
        </p>
        <button class="btn-close-modal" onclick="closeModal()">Tutup</button>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Update Clock
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
    }
    
    setInterval(updateClock, 1000);
    updateClock();

    // Pulse animation for current queue
    setInterval(() => {
        const currentQueue = document.getElementById('currentQueue');
        currentQueue.classList.remove('pulse-animation');
        void currentQueue.offsetWidth; // Trigger reflow
        currentQueue.classList.add('pulse-animation');
    }, 3000);

    // Simulate queue update with animation
    function updateQueue() {
        const currentQueue = document.getElementById('currentQueue');
        const lastCallTime = document.getElementById('lastCallTime');
        
        currentQueue.classList.add('bounce-animation');
        
        setTimeout(() => {
            currentQueue.classList.remove('bounce-animation');
        }, 600);
        
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        lastCallTime.textContent = `${hours}:${minutes}:${seconds}`;
    }

    setInterval(updateQueue, 10000);

    // Filter functionality
    document.getElementById('poliFilter').addEventListener('change', function(e) {
        const filterValue = e.target.value.toLowerCase();
        const queueRows = document.querySelectorAll('#queueTableBody tr');
        
        queueRows.forEach(row => {
            const poliData = row.getAttribute('data-poli');
            
            if (filterValue === 'all' || poliData === filterValue) {
                row.style.display = 'table-row';
                row.classList.add('fade-in');
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Form submission handler
    document.getElementById('formAntrian').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const poli = document.getElementById('poli').value;
        const nama = document.getElementById('nama').value || 'Pasien';
        
        if (!poli) {
            alert('Silakan pilih poli terlebih dahulu!');
            return;
        }

        // Generate queue number
        const prefix = poli === 'umum' ? 'A' : 
                      poli === 'gigi' ? 'A' :
                      poli === 'anak' ? 'B' :
                      poli === 'kandungan' ? 'C' : 'D';
        
        const queueNumber = prefix + '-' + String(Math.floor(Math.random() * 100) + 50).padStart(3, '0');
        
        // Get poli name
        const poliNames = {
            'umum': 'Poli Umum',
            'gigi': 'Poli Gigi',
            'anak': 'Poli Anak',
            'kandungan': 'Poli Kandungan',
            'mata': 'Poli Mata'
        };
        
        // Show modal
        document.getElementById('modalQueueNumber').textContent = queueNumber;
        document.getElementById('modalPoliName').textContent = poliNames[poli];
        document.getElementById('successModal').style.display = 'flex';
        
        // Reset form
        this.reset();
        
        // In production, you would send this to the server
        // fetch(this.action, {
        //     method: 'POST',
        //     body: new FormData(this),
        //     headers: {
        //         'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value
        //     }
        // }).then(response => response.json())
        //   .then(data => { /* handle response */ });
    });

    // Close modal function
    function closeModal() {
        document.getElementById('successModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('successModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>
@endpush