<link rel="stylesheet" href="/display-antrian.css">

@php
    $isPasien = false;
    if (auth()->check() && (auth()->user()->role === 'patient' || auth()->user()->role === 'pasien')) {
        $isPasien = true;
    }
@endphp

<div class="display-wrapper" wire:poll.5s="loadData">
    {{-- Header hanya untuk pasien --}}
    @if($isPasien)
        <div class="header">
            <div class="header-content">
                <div class="logo-section">
                    <svg class="rs-logo" viewBox="0 0 100 100" fill="none">
                        <circle cx="50" cy="50" r="45" fill="#2196F3"/>
                        <path d="M50 25 L50 75 M25 50 L75 50" stroke="white" stroke-width="8" stroke-linecap="round"/>
                    </svg>
                    <div class="hospital-info">
                        <span class="rs-name">RS SEHAT SELALU</span>
                        <span class="rs-tagline">Melayani Dengan Hati</span>
                    </div>
                </div>
                <div class="date-time-section">
                    <span x-data="{ date: '' }" x-init="setInterval(() =>{ let d = new Date(); date = d.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }); }, 1000)" x-text="date" class="date"></span>
                    <span x-data="{ time: '' }" x-init="setInterval(() =>{ let d = new Date(); time = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }); }, 1000)" x-text="time" class="clock"></span>
                </div>
            </div>
        </div>
    @endif
    <!-- Main Content -->
    <div class="main-content">
        <!-- Current Queue Section -->
        <div class="current-queue-section">
            <div class="section-badge">
                <span class="badge-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" fill="currentColor"/>
                    </svg>
                </span>
                Nomor Antrian Saat Ini
            </div>
            <div class="antrian-utama" id="mainAntrian">
                <div class="queue-number">
                    @if($currentAntrian)
                        {{ $currentAntrian->nomor_antrian }}
                    @else
                        -
                    @endif
                </div>
            </div>
            <div class="loket-info">
                @if($loketInfo)
                <div class="loket-card">
                    <div class="loket-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <div class="loket-details">
                        <span class="loket-label">{{ $loketInfo->nama_loket }}</span>
                        <span class="loket-status">
                            @if($currentAntrian && $currentAntrian->status === 'dipanggil')
                                Sedang Dilayani
                            @else
                                Menunggu
                            @endif
                        </span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Next Queue Section -->
        <div class="next-queue-section">
            <div class="section-badge secondary">
                <span class="badge-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM10 17L5 12L6.41 10.59L10 14.17L17.59 6.58L19 8L10 17Z" fill="currentColor"/>
                    </svg>
                </span>
                Antrian Berikutnya
            </div>
            <div class="next-queue-grid">
                @forelse($nextAntrians as $antrian)
                <div class="next-queue-card">
                    <div class="queue-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                            <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="queue-info">
                        <span class="queue-num">{{ $antrian->nomor_antrian }}</span>
                        <span class="queue-poli">{{ $antrian->loket->nama_loket ?? '-' }}</span>
                    </div>
                </div>
                @empty
                <div class="next-queue-card">
                    <div class="queue-info">
                        <span class="queue-num">-</span>
                        <span class="queue-poli">Tidak ada antrian</span>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-content">
            <div class="footer-text">Terima kasih atas kesabaran Anda</div>
            <div class="footer-divider"></div>
            <div class="footer-subtext">Semoga lekas sembuh dan sehat selalu</div>
        </div>
    </div>
</div>

<!-- Script untuk jam digital -->
<script>
window.addEventListener('DOMContentLoaded', () => {
    function updateDateTime() {
        const clockEl = document.querySelector('.clock');
        const dateEl = document.querySelector('.date');
        
        if(clockEl) {
            const d = new Date();
            clockEl.innerText = d.toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            });
        }
        
        if(dateEl) {
            const d = new Date();
            dateEl.innerText = d.toLocaleDateString('id-ID', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        }
    }
    
    setInterval(updateDateTime, 1000);
    updateDateTime();
});
</script>