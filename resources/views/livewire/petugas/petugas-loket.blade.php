@extends('layouts.livewire')

@section('content')
<div>
    <!-- Header with Enhanced Design -->
    <header class="bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-lg relative z-10">
        <div class="max-w-7xl mx-auto px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4 animate-fade-in-left">
                    <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        {{-- Judul dihapus sesuai permintaan --}}
                    </div>
                </div>
                <div class="flex items-center space-x-4 animate-fade-in-right">
                    <div class="bg-white/20 px-4 py-2 rounded-lg flex items-center backdrop-blur-sm">
                        <span class="inline-block w-3 h-3 rounded-full {{ $loket['is_online'] ? 'bg-green-400' : 'bg-red-400' }} mr-2"></span>
                        <span class="font-semibold">Loket {{ $loket['nomor'] ?? '1' }} - {{ $loket['is_online'] ? 'Online' : 'Offline' }}</span>
                    </div>
                    <div class="hidden md:block text-sm bg-white/10 px-4 py-2 rounded-lg backdrop-blur-sm">
                        <div x-data="{ time: new Date().toLocaleTimeString('id-ID') }" 
                             x-init="setInterval(() => time = new Date().toLocaleTimeString('id-ID'), 1000)"
                             x-text="time" class="font-bold text-lg"></div>
                        <div class="text-blue-100 text-xs">{{ now()->translatedFormat('l, d F Y') }}</div>
                    </div>
                    <button wire:click="logout" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg flex items-center transition-all duration-300 hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="font-semibold">Keluar</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 pb-24 pt-6 sm:px-6 lg:px-8 relative z-10 overflow-x-hidden" x-data="{ activeTab: 'antrian' }">
        <!-- Enhanced Stats Cards with Animations -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="stats-card animate-fade-in-up delay-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-label">Antrian Hari Ini</p>
                        <p class="stat-value">{{ $loket['total_antrian'] ?? 0 }}</p>
                        <div class="flex items-center text-sm text-green-600 font-semibold mt-2">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                            </svg>
                            Total Pasien
                        </div>
                    </div>
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="stats-card animate-fade-in-up delay-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-label">Terselesaikan</p>
                        <p class="stat-value text-green-600">{{ $loket['antrian_selesai'] ?? 0 }}</p>
                        <div class="flex items-center text-sm text-gray-600 font-semibold mt-2">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Selesai Dilayani
                        </div>
                    </div>
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="stats-card animate-fade-in-up delay-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-label">Rata-rata Waktu</p>
                        <p class="stat-value text-yellow-600">{{ $loket['waktu_rata_rata'] ?? '0:00' }}</p>
                        <div class="flex items-center text-sm text-gray-600 font-semibold mt-2">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            Per Pasien
                        </div>
                    </div>
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="stats-card animate-fade-in-up delay-400">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="stat-label">Menunggu</p>
                        <p class="stat-value text-purple-600">{{ $loket['menunggu'] ?? 0 }}</p>
                        <div class="flex items-center text-sm text-orange-600 font-semibold mt-2">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                            </svg>
                            Dalam Antrian
                        </div>
                    </div>
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Current Queue - Left Section -->
            <div class="lg:col-span-2">
                <!-- Active Queue Display -->
                <div class="bg-white shadow rounded-lg overflow-hidden animate-fade-in-up delay-500">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-indigo-50 to-purple-50">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-bold text-gray-900 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                                </svg>
                                Antrian Saat Ini
                            </h2>
                            <div class="flex items-center space-x-2">
                                <span class="animate-pulse inline-block w-2 h-2 bg-red-500 rounded-full"></span>
                                <span class="text-sm font-semibold text-gray-700">LIVE</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($antrianAktif)
                            <div class="text-center py-8 relative">
                                <!-- Decorative Background -->
                                <div class="absolute inset-0 flex items-center justify-center opacity-5">
                                    <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                
                                <div class="relative z-10">
                                    <div class="inline-block bg-gradient-to-r from-indigo-500 to-purple-500 rounded-2xl p-8 mb-6 shadow-2xl">
                                        <div class="text-6xl font-bold text-white mb-2">
                                            {{ $antrianAktif['nomor'] ?? '-' }}
                                        </div>
                                        <div class="text-sm text-indigo-100 font-semibold uppercase tracking-wider">Nomor Antrian</div>
                                    </div>
                                    
                                    <div class="bg-gray-50 rounded-xl p-6 mb-6 border border-gray-200">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div class="text-center">
                                                <div class="text-sm text-gray-500 font-semibold mb-1">Nama Pasien</div>
                                                <div class="text-lg font-bold text-gray-900">{{ $antrianAktif['pasien'] ?? 'Nama Pasien' }}</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="text-sm text-gray-500 font-semibold mb-1">Jenis Layanan</div>
                                                <div class="text-lg font-bold text-indigo-600">{{ $antrianAktif['jenis'] ?? 'Umum' }}</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="text-sm text-gray-500 font-semibold mb-1">Waktu Daftar</div>
                                                <div class="text-lg font-bold text-gray-900">{{ $antrianAktif->waktu_daftar ? \Carbon\Carbon::parse($antrianAktif->waktu_daftar)->format('H:i') : '-' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-center space-x-4">
                                        <button wire:click="panggilAntrianSelanjutnya" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-bold flex items-center shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Panggil Berikutnya
                                        </button>
                                        <button wire:click="lewatiAntrian" class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-4 rounded-xl font-bold flex items-center shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                                            </svg>
                                            Lewati
                                        </button>
                                        <button wire:click="selesaiAntrian" class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-xl font-bold flex items-center shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Selesai
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-16">
                                <div class="inline-block bg-gray-100 rounded-full p-8 mb-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak Ada Antrian Aktif</h3>
                                <p class="text-gray-500 mb-8">Klik tombol di bawah untuk memanggil antrian berikutnya</p>
                                <button wire:click="panggilAntrianSelanjutnya" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-10 py-4 rounded-xl font-bold flex items-center mx-auto shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Panggil Antrian Berikutnya
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Queue List Table -->
                <div class="mt-6 bg-white shadow rounded-lg overflow-hidden animate-fade-in-up delay-600">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                        <div class="flex justify-between items-center flex-wrap gap-4">
                            <h2 class="text-lg font-bold text-gray-900 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Daftar Antrian
                            </h2>
                            <div class="flex space-x-3">
                                <div class="relative">
                                    <select wire:model.live="filterStatus" class="block appearance-none bg-white border-2 border-gray-300 text-gray-700 py-2.5 px-4 pr-10 rounded-xl font-semibold leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300 hover:border-indigo-400">
                                        <option value="all">Semua Status</option>
                                        <option value="menunggu">Menunggu</option>
                                        <option value="dipanggil">Dipanggil</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="dilewati">Dilewati</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-700">
                                        <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="relative">
                                    <input type="text" wire:model.live.debounce.300ms="searchQuery" placeholder="Cari pasien..." class="block w-full px-4 py-2.5 pl-10 border-2 border-gray-300 rounded-xl font-semibold focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300 hover:border-indigo-400">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">No. Antrian</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nama</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Layanan</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Waktu Daftar</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @if(isset($antrian) && is_array($antrian))
                                    @foreach($antrian as $item)
                                        <tr class="hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 transition-all duration-200">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-lg flex items-center justify-center">
                                                        <span class="text-white font-bold">{{ substr($item->nomor_antrian, -2) }}</span>
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="text-sm font-bold text-gray-900">{{ $item['nomor'] ?? '' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-10 w-10 bg-gray-200 rounded-full flex items-center justify-center">
                                                        <svg class="h-6 w-6 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                                        </svg>
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="text-sm font-bold text-gray-900">{{ $item->pasien }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="text-sm text-gray-900 font-semibold">{{ $item->jenis }}</div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center text-sm text-gray-500 font-medium">
                                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    {{ \Carbon\Carbon::parse($item->waktu_daftar)->format('H:i') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $statusColors = [
                                                        'menunggu' => 'bg-yellow-100 text-yellow-800',
                                                        'dipanggil' => 'bg-blue-100 text-blue-800',
                                                        'selesai' => 'bg-green-100 text-green-800',
                                                        'dilewati' => 'bg-red-100 text-red-800'
                                                    ];
                                                    $color = $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800';
                                                @endphp
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                @if($item->status === 'menunggu')
                                                    <button wire:click="panggil({{ $item['id'] }})" class="text-blue-600 hover:text-blue-900 font-bold mr-3 hover:underline">Panggil</button>
                                                @elseif($item->status === 'dipanggil')
                                                    <button wire:click="selesaiAntrian({{ $item->id }})" class="text-green-600 hover:text-green-900 font-bold mr-3 hover:underline">Selesai</button>
                                                    <button wire:click="lewatiAntrian({{ $item->id }})" class="text-yellow-600 hover:text-yellow-900 font-bold hover:underline">Lewati</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{-- Pagination dihapus karena data sudah di-fetch sebagai array --}}
                    </div>
                </div>
            </div>

            <!-- Right Panel -->
            <div class="space-y-6">
                <!-- Next Queue Card -->
                <div class="bg-white shadow rounded-lg overflow-hidden animate-fade-in-right delay-500">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-emerald-50">
                        <h2 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Antrian Selanjutnya
                        </h2>
                    </div>
                    <div class="p-6">
                        @if($antrianSelanjutnya)
                            <div class="text-center bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border-2 border-green-200">
                                <div class="inline-block bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl p-6 mb-4 shadow-lg">
                                    <div class="text-4xl font-bold text-white mb-1">
                                        {{ $antrianSelanjutnya['nomor'] ?? 'Tidak ada' }}
                                    </div>
                                    <div class="text-xs text-green-100 font-semibold uppercase tracking-wider">Berikutnya</div>
                                </div>
                                <div class="mb-4">
                                    <div class="text-sm text-gray-500 font-semibold mb-1">Nama Pasien</div>
                                    <p class="text-lg font-bold text-gray-900">{{ $antrianSelanjutnya->pasien }}</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $antrianSelanjutnya->nama_pasien ?? 'Tidak ada data' }}</p>
                                </div>
                                <div class="mb-6">
                                    <div class="text-sm text-gray-500 font-semibold mb-1">Jenis Layanan</div>
                                    <p class="text-sm font-bold text-green-600">{{ $antrianSelanjutnya->jenis_layanan ?? '-' }}</p>
                                </div>
                                <button wire:click="panggilAntrian({{ $antrianSelanjutnya->id ?? 'null' }})" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                                    </svg>
                                    Panggil Sekarang
                                </button>
                            </div>
                        @else
                            <div class="text-center py-8 bg-gray-50 rounded-xl border-2 border-dashed border-gray-300">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                <p class="text-gray-500 font-semibold">Tidak ada antrian selanjutnya</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Statistics Card -->
                <div class="bg-white shadow rounded-lg overflow-hidden animate-fade-in-right delay-600">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-pink-50">
                        <h2 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                            </svg>
                            Statistik Hari Ini
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-5">
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-xl border border-blue-200">
                                <div class="flex justify-between items-center text-sm text-gray-700 font-bold mb-2">
                                    <span>Total Antrian</span>
                                    <span class="text-blue-600 text-lg">{{ $loket['total_antrian'] ?? 0 }}</span>
                                </div>
                                <div class="w-full bg-blue-200 rounded-full h-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ min(($loket['antrian_selesai'] ?? 0) / max(($loket['total_antrian'] ?? 1), 1) * 100, 100) }}%"></div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-4 rounded-xl border border-green-200">
                                <div class="flex justify-between items-center text-sm text-gray-700 font-bold mb-2">
                                    <span>Selesai</span>
                                    <span class="text-green-600 text-lg">{{ $loket['antrian_selesai'] ?? 0 }}</span>
                                </div>
                                <div class="w-full bg-green-200 rounded-full h-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-green-500 to-emerald-500 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ min(($loket['antrian_selesai'] ?? 0) / max(($loket['total_antrian'] ?? 1), 1) * 100, 100) }}%"></div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-4 rounded-xl border border-yellow-200">
                                <div class="flex justify-between items-center text-sm text-gray-700 font-bold mb-2">
                                    <span>Dilewati</span>
                                    <span class="text-yellow-600 text-lg">{{ $loket['antrian_dilewati'] ?? 0 }}</span>
                                </div>
                                <div class="w-full bg-yellow-200 rounded-full h-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-yellow-500 to-orange-500 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ min(($loket['antrian_dilewati'] ?? 0) / max(($loket['total_antrian'] ?? 1), 1) * 100, 100) }}%"></div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-4 rounded-xl border border-purple-200">
                                <div class="flex justify-between items-center text-sm text-gray-700 font-bold mb-2">
                                    <span>Rata-rata Waktu</span>
                                    <span class="text-purple-600 text-lg">{{ $loket['waktu_rata_rata'] ?? '0:00' }}</span>
                                </div>
                                <div class="w-full bg-purple-200 rounded-full h-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ min(($loket['efisiensi'] ?? 0), 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Counter Information Card -->
                <div class="bg-white shadow rounded-lg overflow-hidden animate-fade-in-right delay-700">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-indigo-50 to-blue-50">
                        <h2 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            Informasi Loket
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                <span class="text-gray-600 font-semibold flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
                                    </svg>
                                    Nama Loket
                                </span>
                                <span class="font-bold text-gray-900">{{ $loket['nama'] ?? 'Loket ' . ($loket['nomor'] ?? '1') }}</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                <span class="text-gray-600 font-semibold flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Status
                                </span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold {{ ($loket['status'] ?? 'offline') === 'online' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    <span class="h-2 w-2 rounded-full {{ ($loket['status'] ?? 'offline') === 'online' ? 'bg-green-500' : 'bg-red-500' }} mr-2"></span>
                                    {{ ucfirst($loket['status'] ?? 'offline') }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                <span class="text-gray-600 font-semibold flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    Jam Operasional
                                </span>
                                <span class="font-bold text-gray-900">{{ $loket['waktu_buka'] ?? '08:00' }} - {{ $loket['waktu_tutup'] ?? '16:00' }}</span>
                            </div>
                            <div class="flex justify-between items-center py-3">
                                <span class="text-gray-600 font-semibold flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    Petugas
                                </span>
                                <span class="font-bold text-gray-900">{{ $namaPetugas ?? 'Tidak ada' }}</span>
                            </div>
                            <div class="pt-4 mt-4 border-t border-gray-200">
                                <button wire:click="toggleStatusLoket" class="w-full flex items-center justify-center px-6 py-3 border-2 border-transparent rounded-xl shadow-lg text-sm font-bold text-white transition-all duration-300 hover:scale-105 {{ ($loket['status'] ?? 'offline') === 'online' ? 'bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800' : 'bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700' }}">
                                    @if(($loket['status'] ?? 'offline') === 'online')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        Tutup Loket
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                        </svg>
                                        Buka Loket
                                    @endif
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Enhanced Live Status Bar -->
    <div class="fixed bottom-0 left-0 right-0 bg-gradient-to-r from-gray-900 to-gray-800 text-white p-2 text-sm shadow-2xl z-40 border-t-2 border-indigo-500">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span class="inline-flex items-center px-3 py-1 bg-green-600/90 backdrop-blur-sm rounded-full font-bold text-xs text-white shadow-md">
                    <span class="inline-block w-2 h-2 rounded-full bg-white/90 mr-2 animate-pulse"></span>
                    <span class="text-white/95 font-semibold tracking-wide">TERHUBUNG</span>
                </span>
                <div class="hidden md:block">
                    <span class="font-semibold">Loket: {{ $loket['nomor'] ?? '1' }} - {{ $loket['nama'] ?? 'Loket ' . ($loket['nomor'] ?? '1') }}</span>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="hidden md:flex items-center">
                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold">Petugas: {{ $namaPetugas ?? 'Tidak ada' }}</span>
                </div>
                <div class="flex items-center bg-white/10 px-3 py-1 rounded-lg">
                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-mono font-bold" x-data="{ time: new Date().toLocaleTimeString('id-ID') }" 
                          x-init="setInterval(() => time = new Date().toLocaleTimeString('id-ID'), 1000)"
                          x-text="time"></span>
                </div>
            </div>
        </div>

@endsection