<div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 p-4 md:p-8" wire:poll.5s="loadData" x-data="{ time: new Date().toLocaleTimeString('id-ID') }" x-init="setInterval(() => time = new Date().toLocaleTimeString('id-ID'), 1000)">
    <!-- Header -->
    <header class="max-w-7xl mx-auto mb-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="text-center md:text-left mb-4 md:mb-0">
                <h1 class="text-3xl md:text-4xl font-bold text-white">LOKET PELAYANAN</h1>
                <p class="text-blue-300 text-lg">Rumah Sakit Sehat Selalu</p>
            </div>
            <div class="bg-black/30 text-white px-6 py-3 rounded-lg text-center">
                <div class="text-3xl md:text-4xl font-mono font-bold" x-text="time"></div>
                <div class="text-blue-300">{{ now()->translatedFormat('l, d F Y') }}</div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto">
        <!-- Current Queue -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-xl overflow-hidden mb-8">
            <div class="p-6 text-center">
                <h2 class="text-2xl font-bold text-white mb-2">SEDANG DILAYANI</h2>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 mb-4">
                    @if($currentAntrian)
                        <div class="text-8xl md:text-9xl font-bold text-white" style="text-shadow: 0 0 20px rgba(255,255,255,0.5);">
                            {{ $currentAntrian->nomor_antrian }}
                        </div>
                        <div class="text-2xl text-blue-100 mt-4">
                            {{ $currentAntrian->nama_pasien ?? 'Nama Pasien' }}
                        </div>
                        <div class="text-xl text-blue-200">
                            {{ $loketInfo->nama_loket ?? 'Loket' }}
                        </div>
                    @else
                        <div class="text-4xl text-white/70 py-8">Tidak ada antrian aktif</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Next Queues -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Current Queue Card -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    ANTRIAN SAAT INI
                </h2>
            </div>
            <div class="p-6 md:p-8 text-center">
                @if($currentAntrian)
                    <div class="mb-6">
                        <div class="text-7xl md:text-9xl font-bold text-blue-600 leading-none" id="currentQueueNumber">
                            {{ $currentAntrian->nomor_antrian }}
                        </div>
                        <div class="mt-4 text-2xl font-semibold text-gray-700">
                            {{ $currentAntrian->nama_pasien ?? 'Nama Pasien' }}
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 rounded-xl p-4 inline-flex items-center justify-center space-x-3">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <p class="text-sm text-gray-500">Loket</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $loketInfo->nama_loket ?? '-' }}</p>
                        </div>
                    </div>
                @else
                    <div class="py-12">
                        <div class="text-gray-400 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-medium text-gray-700">Tidak ada antrian aktif</h3>
                        <p class="mt-1 text-gray-500">Silakan menunggu antrian berikutnya</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Next Queue Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                    </svg>
                    ANTRIAN BERIKUTNYA
                </h2>
            </div>
            <div class="p-4">
                @if(count($nextAntrians) > 0)
                    <div class="space-y-3">
                        @foreach($nextAntrians as $antrian)
                            <div class="bg-gray-50 rounded-lg p-4 flex items-center space-x-4 hover:bg-blue-50 transition-colors">
                                <div class="bg-blue-100 text-blue-600 p-3 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="text-xl font-bold text-gray-800">{{ $antrian->nomor_antrian }}</div>
                                    <div class="text-sm text-gray-500">{{ $antrian->loket->nama_loket ?? 'Layanan Umum' }}</div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ $antrian->status === 'dipanggil' ? 'Dipanggil' : 'Menunggu' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="text-gray-400 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <p class="text-gray-500">Tidak ada antrian berikutnya</p>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-12 max-w-7xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <p class="text-gray-600">
                        <span class="hidden md:inline">•</span> Mohon menunggu nomor antrian Anda dipanggil
                    </p>
                </div>
                <div class="flex items-center justify-center space-x-6">
                    <div class="flex items-center text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Buka Setiap Hari 08:00 - 20:00 WIB</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>

@push('scripts')
<script>
    // Animation for queue number
    document.addEventListener('livewire:load', function() {
        const queueNumber = document.getElementById('currentQueueNumber');
        if (queueNumber) {
            queueNumber.classList.add('animate-pulse');
            setTimeout(() => {
                queueNumber.classList.remove('animate-pulse');
            }, 2000);
        }
    });

    // Auto refresh every 30 seconds
    setInterval(() => {
        Livewire.emit('refreshData');
    }, 30000);
</script>
@endpush