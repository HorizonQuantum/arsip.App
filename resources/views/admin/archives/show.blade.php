@extends('layouts.app-admin')

@section('title', 'Detail Arsip')
@section('page-title', 'Detail Buku Arsip')

@section('content')
<div class="space-y-6">
    <!-- Header dengan Breadcrumb -->
    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-2">
                    <li class="inline-flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-blue-600">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <a href="{{ route('admin.archives.index') }}" class="text-gray-600 hover:text-blue-600 ml-1">
                                Daftar Arsip
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-400 ml-1">Detail</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-blue-800 bg-clip-text text-transparent">
                Detail Buku Arsip: {{ $archiveBook->archiveType->name }} - Buku {{ $archiveBook->book_number }}/{{ $archiveBook->year }}
            </h1>
            <p class="text-gray-600 mt-1">Informasi lengkap buku arsip dan riwayat peminjaman</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-2">
            <a href="{{ route('admin.archives.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
            <a href="{{ route('admin.archives.edit', $archiveBook->id) }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <button type="button" 
                    onclick="showUpdateStatusModal()"
                    class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white font-medium rounded-lg hover:bg-yellow-700 transition-colors duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Ubah Status
            </button>
        </div>
    </div>

    <!-- Status Banner -->
    <div class="rounded-2xl p-6 
        @if($archiveBook->status == 'available')
            bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200
        @elseif($archiveBook->status == 'borrowed')
            bg-gradient-to-r from-blue-50 to-cyan-50 border border-blue-200
        @else
            bg-gradient-to-r from-red-50 to-pink-50 border border-red-200
        @endif">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div class="flex items-center">
                <div class="w-16 h-16 rounded-xl flex items-center justify-center mr-4
                    @if($archiveBook->status == 'available')
                        bg-green-100 text-green-600
                    @elseif($archiveBook->status == 'borrowed')
                        bg-blue-100 text-blue-600
                    @else
                        bg-red-100 text-red-600
                    @endif">
                    @if($archiveBook->status == 'available')
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @elseif($archiveBook->status == 'borrowed')
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    @else
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    @endif
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800">{{ $archiveBook->status_text }}</h3>
                    <div class="flex items-center mt-2 space-x-4">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-gray-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm text-gray-600">
                                Dibuat: {{ $archiveBook->created_at->translatedFormat('l, d F Y H:i') }}
                            </span>
                        </div>
                        @if($archiveBook->missing_since)
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                <span class="text-sm text-gray-600">
                                    Hilang sejak: {{ $archiveBook->missing_since->translatedFormat('d F Y') }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Utilization Rate -->
            <div class="mt-4 md:mt-0">
                <div class="text-center">
                    <div class="text-sm text-gray-600">Tingkat Penggunaan</div>
                    <div class="flex items-center justify-center mt-1">
                        <div class="w-32 bg-gray-200 rounded-full h-2.5 mr-3">
                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $utilizationRate }}%"></div>
                        </div>
                        <span class="text-lg font-bold text-gray-800">{{ $utilizationRate }}%</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $usedNumbers ?? '0' }} dari {{ $totalNumbers }} nomor pernah dipinjam
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Informasi Arsip -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informasi Dasar -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Informasi Buku Arsip
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Informasi Jenis -->
                    <div class="space-y-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-3">Jenis Arsip</h4>
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-bold text-gray-800">{{ $archiveBook->archiveType->name }}</p>
                                    <p class="text-sm text-gray-600">Kode: {{ $archiveBook->archiveType->code }}</p>
                                    @if($archiveBook->archiveType->description)
                                        <p class="text-sm text-gray-500 mt-1">{{ $archiveBook->archiveType->description }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-3">Detail Buku</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Nomor Buku:</span>
                                    <span class="font-bold text-gray-800">{{ $archiveBook->book_number }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tahun:</span>
                                    <span class="font-bold text-gray-800">{{ $archiveBook->year }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Lokasi:</span>
                                    <span class="font-bold text-gray-800">{{ $archiveBook->location ?? 'Tidak ditentukan' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tanggal Dibuat:</span>
                                    <span class="font-medium text-gray-800">{{ $archiveBook->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informasi Rentang Registrasi -->
                    <div class="space-y-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-3">Rentang Nomor Registrasi</h4>
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                                <div class="text-center mb-4">
                                    <div class="text-4xl font-bold text-gray-800">
                                        {{ $archiveBook->start_registration_number }} - {{ $archiveBook->end_registration_number }}
                                    </div>
                                    <p class="text-sm text-gray-600 mt-2">Rentang lengkap</p>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="text-center">
                                        <div class="text-sm text-gray-600">Nomor Awal</div>
                                        <div class="text-2xl font-bold text-gray-800">{{ $archiveBook->start_registration_number }}</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-sm text-gray-600">Nomor Akhir</div>
                                        <div class="text-2xl font-bold text-gray-800">{{ $archiveBook->end_registration_number }}</div>
                                    </div>
                                </div>
                                
                                <div class="mt-6 pt-6 border-t border-gray-200">
                                    <div class="text-center">
                                        <div class="text-sm text-gray-600">Total Arsip dalam Buku</div>
                                        <div class="text-3xl font-bold text-green-600">
                                            {{ $totalNumbers = $archiveBook->end_registration_number - $archiveBook->start_registration_number + 1 }}
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Setiap nomor mewakili satu dokumen arsip
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Notes Section -->
                @if($archiveBook->notes)
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h4 class="text-sm font-medium text-gray-500 mb-3">Catatan</h4>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <p class="text-gray-700">{{ $archiveBook->notes }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Statistik Peminjaman -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Statistik Peminjaman
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="stat-card">
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-600">Total Peminjaman</p>
                                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $borrowStats['total_borrows'] }}</p>
                                </div>
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-600">Belum Dikembalikan</p>
                                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $borrowStats['pending_returns'] }}</p>
                                </div>
                                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-600">Sudah Dikembalikan</p>
                                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $borrowStats['total_returns'] }}</p>
                                </div>
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-600">Tingkat Penggunaan</p>
                                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $utilizationRate }}%</p>
                                </div>
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Peminjaman Terbaru -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Riwayat Peminjaman Terbaru
                    </h3>
                    @if($archiveBook->loanRequests->count() > 0)
                        <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            Lihat semua riwayat →
                        </a>
                    @endif
                </div>
                
                @if($archiveBook->loanRequests->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Regis</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Operator</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Terkait</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($archiveBook->loanRequests->take(5) as $request)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $request->created_at->format('d M Y') }}</div>
                                            <div class="text-xs text-gray-500">{{ $request->created_at->format('H:i') }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="font-mono font-bold text-gray-800">{{ $request->registration_number }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $request->operator->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $request->operator->department ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $request->related_name }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'approved' => 'bg-green-100 text-green-800',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                    'returned' => 'bg-blue-100 text-blue-800',
                                                ];
                                                
                                                $statusTexts = [
                                                    'pending' => 'Menunggu',
                                                    'approved' => 'Disetujui',
                                                    'rejected' => 'Ditolak',
                                                    'returned' => 'Dikembalikan',
                                                ];
                                            @endphp
                                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $statusColors[$request->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ $statusTexts[$request->status] ?? $request->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <a href="{{ route('admin.loan-requests.show', $request->id) }}" 
                                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Belum ada riwayat peminjaman</h3>
                        <p class="mt-1 text-gray-500">Buku arsip ini belum pernah dipinjam.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column - Sidebar Info -->
        <div class="space-y-6">
            <!-- Quick Info -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Informasi Cepat
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-2">Kode Unik</h4>
                        <div class="font-mono text-sm bg-gray-100 p-3 rounded-lg">
                            {{ $archiveBook->archiveType->code }}-{{ $archiveBook->book_number }}-{{ $archiveBook->year }}
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-2">ID Database</h4>
                        <div class="text-sm font-medium text-gray-800">#{{ $archiveBook->id }}</div>
                    </div>
                    
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-2">Terakhir Diperbarui</h4>
                        <div class="text-sm text-gray-800">{{ $archiveBook->updated_at->diffForHumans() }}</div>
                        <div class="text-xs text-gray-500">{{ $archiveBook->updated_at->format('d M Y, H:i') }}</div>
                    </div>
                    
                    @if($archiveBook->missing_since)
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-red-800">Status: Hilang</p>
                                    <p class="text-sm text-red-600">Sejak {{ $archiveBook->missing_since->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl border border-blue-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
                
                <div class="space-y-3">
                    <a href="{{ route('admin.loan-requests.create') }}?archive_book_id={{ $archiveBook->id }}" 
                       class="block text-center px-4 py-3 bg-white text-blue-600 border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors duration-300">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/>
                        </svg>
                        Buat Peminjaman untuk Arsip Ini
                    </a>
                    
                    <button type="button" 
                            onclick="showCheckAvailabilityModal()"
                            class="w-full text-center px-4 py-3 bg-white text-green-600 border border-green-200 rounded-lg hover:bg-green-50 transition-colors duration-300">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Cek Ketersediaan Nomor
                    </button>
                    
                    <a href="{{ route('admin.archives.edit', $archiveBook->id) }}" 
                       class="block text-center px-4 py-3 bg-white text-gray-700 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-300">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Informasi Arsip
                    </a>
                    
                    @if($archiveBook->status != 'borrowed' && !$archiveBook->loanRequests()->exists())
                        <button type="button" 
                                onclick="confirmDelete()"
                                class="w-full text-center px-4 py-3 bg-white text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors duration-300">
                            <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus Buku Arsip
                        </button>
                    @endif
                </div>
            </div>

            <!-- Export Options -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Export Data</h3>
                
                <div class="space-y-3">
                    <button type="button" class="w-full flex items-center justify-center px-4 py-3 bg-white text-gray-700 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export ke Excel
                    </button>
                    
                    <button type="button" class="w-full flex items-center justify-center px-4 py-3 bg-white text-gray-700 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export ke PDF
                    </button>
                    
                    <button type="button" onclick="printPage()" class="w-full flex items-center justify-center px-4 py-3 bg-white text-gray-700 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak Halaman
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Update Status -->
<div id="updateStatusModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <form id="updateStatusForm" action="{{ route('admin.archives.update-status', $archiveBook->id) }}" method="POST">
            @csrf
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Ubah Status Arsip
                </h3>
                
                <div class="mb-4">
                    <label class="form-label">Status Baru <span class="text-red-600">*</span></label>
                    <select name="status" id="newStatus" class="form-input" required>
                        <option value="available" {{ $archiveBook->status == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="borrowed" {{ $archiveBook->status == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="missing" {{ $archiveBook->status == 'missing' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>
                
                <div id="missingDateField" class="mb-4 {{ $archiveBook->status == 'missing' ? '' : 'hidden' }}">
                    <label class="form-label">Tanggal Hilang</label>
                    <input type="date" 
                           name="missing_since" 
                           id="missingSince" 
                           class="form-input" 
                           value="{{ $archiveBook->missing_since ? $archiveBook->missing_since->format('Y-m-d') : date('Y-m-d') }}">
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Catatan Perubahan (Opsional)</label>
                    <textarea name="notes" 
                              id="statusNotes" 
                              rows="3" 
                              class="form-input" 
                              placeholder="Tambahkan catatan tentang perubahan status..."></textarea>
                </div>
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                    <div class="flex">
                        <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm text-blue-600">Catatan akan ditambahkan ke catatan arsip.</p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end space-x-2">
                <button type="button" onclick="closeUpdateStatusModal()" class="btn-secondary">
                    Batal
                </button>
                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal untuk Cek Ketersediaan -->
<div id="checkAvailabilityModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Cek Ketersediaan Nomor Registrasi
            </h3>
            
            <div class="mb-4">
                <label class="form-label">Masukkan Nomor Registrasi</label>
                <input type="number" 
                       id="checkNumber"
                       class="form-input" 
                       placeholder="Contoh: 25"
                       min="{{ $archiveBook->start_registration_number }}"
                       max="{{ $archiveBook->end_registration_number }}">
                <p class="mt-1 text-xs text-gray-500">
                    Rentang valid: {{ $archiveBook->start_registration_number }} - {{ $archiveBook->end_registration_number }}
                </p>
            </div>
            
            <div id="checkResult" class="hidden">
                <div class="border border-gray-200 rounded-lg p-4">
                    <h4 class="font-medium text-gray-800 mb-2">Hasil Pengecekan:</h4>
                    <div id="resultContent"></div>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end space-x-2">
            <button type="button" onclick="closeCheckAvailabilityModal()" class="btn-secondary">
                Batal
            </button>
            <button type="button" onclick="checkNumberAvailability()" class="btn-primary">
                Cek Ketersediaan
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Modal untuk update status
        const newStatusSelect = document.getElementById('newStatus');
        const missingDateField = document.getElementById('missingDateField');
        
        if (newStatusSelect) {
            newStatusSelect.addEventListener('change', function() {
                if (this.value === 'missing') {
                    missingDateField.classList.remove('hidden');
                } else {
                    missingDateField.classList.add('hidden');
                }
            });
        }
    });
    
    function showUpdateStatusModal() {
        document.getElementById('updateStatusModal').classList.remove('hidden');
    }
    
    function closeUpdateStatusModal() {
        document.getElementById('updateStatusModal').classList.add('hidden');
    }
    
    function showCheckAvailabilityModal() {
        document.getElementById('checkAvailabilityModal').classList.remove('hidden');
        document.getElementById('checkResult').classList.add('hidden');
        document.getElementById('checkNumber').value = '';
        document.getElementById('resultContent').innerHTML = '';
    }
    
    function closeCheckAvailabilityModal() {
        document.getElementById('checkAvailabilityModal').classList.add('hidden');
    }
    
    function checkNumberAvailability() {
        const checkNumber = parseInt(document.getElementById('checkNumber').value);
        const startNumber = {{ $archiveBook->start_registration_number }};
        const endNumber = {{ $archiveBook->end_registration_number }};
        
        if (!checkNumber) {
            alert('Silakan masukkan nomor registrasi.');
            return;
        }
        
        if (checkNumber < startNumber || checkNumber > endNumber) {
            document.getElementById('checkResult').classList.remove('hidden');
            document.getElementById('resultContent').innerHTML = `
                <div class="text-red-600">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        <div>
                            <p class="font-medium">Nomor tidak valid</p>
                            <p class="text-sm">Nomor ${checkNumber} tidak termasuk dalam rentang buku ini.</p>
                        </div>
                    </div>
                </div>
            `;
            return;
        }
        
        // Check if number has been borrowed before
        fetch(`/api/check-registration-number?archive_book_id={{ $archiveBook->id }}&number=${checkNumber}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('checkResult').classList.remove('hidden');
                
                if (data.previously_borrowed) {
                    document.getElementById('resultContent').innerHTML = `
                        <div class="text-yellow-600">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                <div>
                                    <p class="font-medium">Nomor pernah dipinjam</p>
                                    <p class="text-sm">Nomor ${checkNumber} telah dipinjam ${data.borrow_count} kali sebelumnya.</p>
                                    ${data.last_borrowed ? `<p class="text-sm">Terakhir dipinjam: ${data.last_borrowed}</p>` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    document.getElementById('resultContent').innerHTML = `
                        <div class="text-green-600">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="font-medium">Nomor tersedia</p>
                                    <p class="text-sm">Nomor ${checkNumber} belum pernah dipinjam sebelumnya.</p>
                                    <p class="text-sm mt-2">Status arsip: <span class="font-medium">{{ $archiveBook->status_text }}</span></p>
                                </div>
                            </div>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('checkResult').classList.remove('hidden');
                document.getElementById('resultContent').innerHTML = `
                    <div class="text-green-600">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-medium">Nomor valid</p>
                                <p class="text-sm">Nomor ${checkNumber} termasuk dalam rentang buku ini.</p>
                                <p class="text-sm mt-2">Status: <span class="font-medium">{{ $archiveBook->status_text }}</span></p>
                            </div>
                        </div>
                    </div>
                `;
            });
    }
    
    function confirmDelete() {
        const archiveName = "{{ $archiveBook->archiveType->name }} - Buku {{ $archiveBook->book_number }}/{{ $archiveBook->year }}";
        
        if (confirm(`Apakah Anda yakin ingin menghapus arsip:\n"${archiveName}"?\n\nTindakan ini tidak dapat dibatalkan.`)) {
            fetch(`{{ route('admin.archives.destroy', $archiveBook->id) }}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    window.location.href = "{{ route('admin.archives.index') }}";
                } else {
                    response.json().then(data => {
                        alert(data.error || 'Terjadi kesalahan saat menghapus arsip.');
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus arsip.');
            });
        }
    }
    
    function printPage() {
        window.print();
    }
    
    // Close modals when clicking outside
    document.addEventListener('click', function(event) {
        const modals = ['updateStatusModal', 'checkAvailabilityModal'];
        modals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (event.target === modal) {
                if (modalId === 'updateStatusModal') closeUpdateStatusModal();
                if (modalId === 'checkAvailabilityModal') closeCheckAvailabilityModal();
            }
        });
    });
    
    // Keyboard shortcut to close modals
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeUpdateStatusModal();
            closeCheckAvailabilityModal();
        }
    });
</script>

<style>
    @media print {
        nav, .flex.justify-between, .bg-gradient-to-r, button, .space-y-3:last-child, .bg-white.rounded-2xl.border:last-child {
            display: none !important;
        }
        
        .space-y-6 {
            margin-top: 0 !important;
        }
        
        .bg-white.rounded-2xl.border {
            border: 1px solid #e5e7eb !important;
            box-shadow: none !important;
            page-break-inside: avoid;
        }
        
        h1, h2, h3, h4 {
            color: #000 !important;
        }
    }
</style>
@endsection