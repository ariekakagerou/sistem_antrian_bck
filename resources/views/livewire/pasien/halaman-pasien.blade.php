<div class="min-h-screen bg-gradient-to-b from-blue-50 to-white py-8 px-4 sm:px-6 lg:px-8" x-data="{ time: new Date().toLocaleTimeString('id-ID') }" x-init="setInterval(() => time = new Date().toLocaleTimeString('id-ID'), 1000)">
    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-full mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                Selamat Datang, {{ auth()->user()->fullname ?? 'Pasien' }}
            </h1>
            <p class="text-gray-600">Silakan pilih layanan yang Anda butuhkan</p>
            <div class="mt-4 text-sm text-gray-500">
                <span x-text="time"></span> • {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        @if(!$nomorAntrian)
            <!-- Service Selection -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8 border border-gray-100">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Pilih Layanan
                    </h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
                    @forelse($layanan as $item)
                        <div 
                            wire:click="pilihLayanan('{{ $item['kode'] }}')"
                            class="group relative overflow-hidden border-2 rounded-xl p-6 text-center cursor-pointer transition-all duration-300 {{ $dipilih === $item['kode'] ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-200' : 'border-gray-200 hover:border-blue-300 hover:bg-blue-50 hover:shadow-md' }}"
                            x-data="{ hover: false }"
                            @mouseenter="hover = true"
                            @mouseleave="hover = false"
                        >
                            <div class="relative z-10">
                                <div class="text-4xl mb-3 transition-transform duration-300 group-hover:scale-110">
                                    {{ $item['icon'] }}
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $item['label'] }}</h3>
                                <p class="text-sm text-gray-600">{{ $item['deskripsi'] }}</p>
                            </div>
                            <div x-show="hover || $wire.dipilih === '{{ $item['kode'] }}'" 
                                 class="absolute inset-0 bg-gradient-to-br from-blue-50 to-blue-100 opacity-50">
                            </div>
                    @empty
                        <div class="col-span-3 py-12 text-center bg-gray-50 rounded-xl">
                            <div class="text-gray-300 mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-700 mb-1">Tidak Ada Layanan Tersedia</h3>
                            <p class="text-gray-500 max-w-md mx-auto">Mohon maaf, saat ini tidak ada layanan yang tersedia. Silakan coba lagi nanti.</p>
                        </div>
                    @endforelse
                </div>

                @if($dipilih && $infoLayanan)
                    <div class="p-6 bg-gray-50 border-t border-gray-200">
                        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100">
                            <div class="flex flex-col md:flex-row md:items-center">
                                <div class="md:w-1/4 text-center md:text-left mb-4 md:mb-0">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 text-blue-600 text-2xl mb-3 md:mb-0">
                                        {{ $infoLayanan['icon'] }}
                                    </div>
                                </div>
                                <div class="md:w-3/4 md:pl-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $infoLayanan['label'] }}</h3>
                                    <p class="text-gray-600 mb-4">{{ $infoLayanan['deskripsi'] }}</p>
                                    
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <span class="text-gray-500">Antrian Sekarang</span>
                                            <p class="font-medium">{{ $antrianSekarang ?? 'A001' }}</p>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Jumlah Antrian</span>
                                            <p class="font-medium">{{ $totalMenunggu }} orang menunggu</p>
                                        </div>
                                        <div class="col-span-2">
                                            <span class="text-gray-500">Estimasi Waktu Tunggu</span>
                                            <p class="font-medium">±{{ $estimasi }} menit</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-6">
                                <button 
                                    wire:click="ambilNomor"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg flex items-center justify-center transition-colors"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Ambil Nomor Antrian
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <!-- Queue Number Card -->
            <div class="max-w-2xl mx-auto" x-data="{ showPrint: false }">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8 border border-gray-100">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-center text-white">
                        <h2 class="text-2xl font-bold mb-1">NOMOR ANTRIAN ANDA</h2>
                        <p class="text-blue-100 text-sm">Silakan tunggu hingga nomor Anda dipanggil</p>
                    </div>
                    
                    <!-- Queue Number -->
                    <div class="p-8 text-center">
                        <div class="inline-block bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 mb-8 shadow-inner">
                            <div class="text-7xl md:text-8xl font-black text-blue-600 leading-none tracking-tight" 
                                 id="queueNumber"
                                 x-data="{ 
                                     animate: false,
                                     init() {
                                         this.animate = true;
                                         setTimeout(() => this.animate = false, 2000);
                                     }
                                 }"
                                 :class="{ 'animate-bounce': animate }">
                                {{ $nomorAntrian }}
                            </div>
                            <div class="mt-2 text-blue-500 font-medium">{{ $infoLayanan['label'] ?? 'Layanan' }}</div>
                        </div>
                        
                        <!-- Queue Info -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                <div class="text-gray-500 text-xs uppercase font-medium mb-1">Loket</div>
                                <div class="font-semibold text-gray-800">{{ $infoLayanan['label'] ?? '-' }}</div>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                <div class="text-gray-500 text-xs uppercase font-medium mb-1">Waktu</div>
                                <div class="font-semibold text-gray-800">{{ now()->format('H:i') }} WIB</div>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                <div class="text-gray-500 text-xs uppercase font-medium mb-1">Antrian Saat Ini</div>
                                <div class="font-semibold text-gray-800">{{ $antrianSekarang ?? '-' }}</div>
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div class="bg-blue-50 border-2 border-blue-100 rounded-xl p-4 mb-8">
                            <div class="flex items-center justify-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Perkiraan waktu tunggu:</p>
                                    <p class="text-lg font-bold text-blue-700">{{ $estimasi }} menit</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="space-y-3">
                            <button 
                                @click="showPrint = true"
                                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-3 px-6 rounded-xl flex items-center justify-center transition-all duration-300 transform hover:scale-[1.02] shadow-md hover:shadow-lg"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak / Simpan Nomor Antrian
                            </button>
                            
                            <button 
                                @click="window.location.reload()"
                                class="w-full bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-medium py-3 px-6 rounded-xl flex items-center justify-center transition-colors"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Perbarui Status Antrian
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Print View (Hidden by default) -->
                <div x-show="showPrint" 
                     class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click.self="showPrint = false">
                    <div class="bg-white rounded-2xl p-6 w-full max-w-md">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Cetak Nomor Antrian</h3>
                            <button @click="showPrint = false" class="text-gray-400 hover:text-gray-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="text-center p-6 border-2 border-dashed border-gray-200 rounded-xl mb-6">
                            <div class="text-5xl font-black text-blue-600 mb-2">{{ $nomorAntrian }}</div>
                            <div class="text-gray-600">{{ $infoLayanan['label'] ?? 'Layanan' }}</div>
                            <div class="text-sm text-gray-500 mt-4">{{ now()->format('d/m/Y H:i') }} WIB</div>
                        </div>
                        <div class="flex space-x-3">
                            <button 
                                @click="window.print()"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg flex items-center justify-center"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak
                            </button>
                            <button 
                                @click="showPrint = false"
                                class="flex-1 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2 px-4 rounded-lg"
                            >
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
                    </div>
                </div>
                
                <!-- Queue History -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6">
                        <h2 class="text-xl font-semibold text-white flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Riwayat Antrian
                        </h2>
                    </div>
                    
                    <div class="divide-y divide-gray-100">
                        @if(count($riwayat) > 0)
                            <div class="overflow-hidden
                                <div class="min-w-full align-middle">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Antrian</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layanan</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($riwayat as $item)
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900">#{{ $item['nomor'] ?? '-' }}</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm text-gray-900">{{ $item['layanan'] ?? '-' }}</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                        {{ $item['status'] === 'selesai' ? 'bg-green-100 text-green-800' : 
                                                           ($item['status'] === 'diproses' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                                        {{ $item['status'] === 'selesai' ? 'Selesai' : 
                                                           ($item['status'] === 'diproses' ? 'Diproses' : 'Menunggu') }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500">
                                                    {{ $item['waktu'] ?? '-' }}
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @else
                            <div class="py-12 text-center">
                                <div class="text-gray-300 mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-medium text-gray-700 mb-1">Belum Ada Riwayat</h3>
                                <p class="text-gray-500">Anda belum memiliki riwayat antrian</p>
                            </div>
                        @endif
                    </div>
                    
                    @if(count($riwayat) > 0)
                    <div class="bg-gray-50 px-6 py-3 border-t border-gray-100">
                        <div class="flex justify-between items-center text-sm text-gray-500">
                            <span>Menampilkan {{ count($riwayat) }} dari {{ count($riwayat) }} antrian</span>
                            <button class="text-blue-600 hover:text-blue-800 font-medium">Lihat Semua</button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        @endif
        
        <!-- Footer -->
        <footer class="mt-12 pt-8 border-t border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Jam Operasional</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Senin - Jumat: 08:00 - 20:00 WIB
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Sabtu - Minggu: 08:00 - 14:00 WIB
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Kontak</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            (021) 1234-5678
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            0812-3456-7890
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Lokasi</h3>
                    <div class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 mt-0.5 text-blue-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="text-gray-600">Jl. Sehat Sentosa No. 123, Bogor, Jawa Barat 16111</span>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-200 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} Rumah Sakit Sehat Selalu. Semua hak dilindungi.
            </div>
        </footer>
    </div>
</div>

@push('scripts')
<script>
    // Animation for queue number
    document.addEventListener('livewire:load', function() {
        const queueNumber = document.getElementById('queueNumber');
        if (queueNumber) {
            // Add animation class
            queueNumber.classList.add('animate-bounce');
            
            // Remove animation after 2 seconds
            setTimeout(() => {
                queueNumber.classList.remove('animate-bounce');
            }, 2000);
        }
    });
    
    // Auto refresh every 30 seconds
    setInterval(() => {
        Livewire.emit('refreshData');
    }, 30000);
</script>

<!-- Print styles -->
<style type="text/css" media="print">
    @page { size: auto; margin: 0mm; }
    body { 
        -webkit-print-color-adjust: exact;
        padding: 20px;
    }
    .no-print { 
        display: none !important; 
    }
    .print-only { 
        display: block !important; 
    }
</style>
@endpush