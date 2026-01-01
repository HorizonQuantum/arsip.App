@extends('layouts.app-admin')

@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan Peminjaman')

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
                            <a href="{{ route('admin.loan-requests.index') }}" class="text-gray-600 hover:text-blue-600 ml-1">
                                Daftar Pengajuan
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
                Detail Pengajuan: {{ $loanRequest->request_code }}
            </h1>
            <p class="text-gray-600 mt-1">Informasi lengkap pengajuan peminjaman arsip</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-2">
            <a href="{{ route('admin.loan-requests.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
            @if($loanRequest->status == 'approved' || $loanRequest->status == 'returned')
                <a href="{{ route('admin.loan-requests.print', $loanRequest->id) }}" 
                   target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-purple-600 text-white font-medium rounded-lg hover:bg-purple-700 transition-colors duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak
                </a>
            @endif
        </div>
    </div>

    <!-- Status Banner -->
    <div class="rounded-2xl p-6 
        @if($loanRequest->status == 'pending')
            bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200
        @elseif($loanRequest->status == 'approved')
            bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200
        @elseif($loanRequest->status == 'rejected')
            bg-gradient-to-r from-red-50 to-pink-50 border border-red-200
        @else
            bg-gradient-to-r from-blue-50 to-cyan-50 border border-blue-200
        @endif">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div class="flex items-center">
                <div class="w-16 h-16 rounded-xl flex items-center justify-center mr-4
                    @if($loanRequest->status == 'pending')
                        bg-yellow-100 text-yellow-600
                    @elseif($loanRequest->status == 'approved')
                        bg-green-100 text-green-600
                    @elseif($loanRequest->status == 'rejected')
                        bg-red-100 text-red-600
                    @else
                        bg-blue-100 text-blue-600
                    @endif">
                    @if($loanRequest->status == 'pending')
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @elseif($loanRequest->status == 'approved')
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @elseif($loanRequest->status == 'rejected')
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    @else
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    @endif
                </div>
                <div>
                    @php
                        $statusText = [
                            'pending' => 'Menunggu Persetujuan',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            'returned' => 'Dikembalikan',
                        ];
                    @endphp
                    <h3 class="text-xl font-bold text-gray-800">{{ $statusText[$loanRequest->status] ?? $loanRequest->status }}</h3>
                    <div class="flex items-center mt-2 space-x-4">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-gray-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm text-gray-600">
                                Diajukan: {{ $loanRequest->created_at->translatedFormat('l, d F Y H:i') }}
                            </span>
                        </div>
                        @if($loanRequest->approved_at)
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-sm text-gray-600">
                                    Disetujui: {{ $loanRequest->approved_at->translatedFormat('l, d F Y H:i') }}
                                </span>
                            </div>
                        @endif
                        @if($loanRequest->returned_at)
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                </svg>
                                <span class="text-sm text-gray-600">
                                    Dikembalikan: {{ $loanRequest->returned_at->translatedFormat('l, d F Y H:i') }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="mt-4 md:mt-0">
                @if($loanRequest->status == 'pending')
                    <div class="flex space-x-2">
                        <form action="{{ route('admin.loan-requests.approve', $loanRequest->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    onclick="return confirm('Setujui pengajuan ini?')"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Setujui
                            </button>
                        </form>
                        
                        <button type="button" 
                                onclick="showRejectModal()"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Tolak
                        </button>
                    </div>
                @elseif($loanRequest->status == 'approved')
                    <form action="{{ route('admin.loan-requests.return', $loanRequest->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" 
                                onclick="return confirm('Konfirmasi pengembalian arsip ini?')"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                            Kembalikan Arsip
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Informasi Pengajuan -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informasi Dasar -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Informasi Pengajuan
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Informasi Operator -->
                    <div class="space-y-4">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Operator Pemohon</h4>
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <span class="font-semibold text-blue-600">
                                        {{ substr($loanRequest->operator->name, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $loanRequest->operator->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $loanRequest->operator->department ?? '-' }}</p>
                                    <p class="text-xs text-gray-500">NIP: {{ $loanRequest->operator->nip ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Nama Terkait</h4>
                            <p class="text-lg font-medium text-gray-800">{{ $loanRequest->related_name }}</p>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Tujuan Peminjaman</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-700">{{ $loanRequest->purpose }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informasi Arsip -->
                    <div class="space-y-4">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Jenis Arsip</h4>
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $loanRequest->archiveBook->archiveType->name }}</p>
                                    <p class="text-sm text-gray-600">Kode: {{ $loanRequest->archiveBook->archiveType->code }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Detail Buku Arsip</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Buku/Tahun:</span>
                                    <span class="font-medium text-gray-800">
                                        {{ $loanRequest->archiveBook->book_number }}/{{ $loanRequest->archiveBook->year }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Rentang No. Regis:</span>
                                    <span class="font-medium text-gray-800">
                                        {{ $loanRequest->archiveBook->start_registration_number }} - {{ $loanRequest->archiveBook->end_registration_number }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">No. Regis Tertentu:</span>
                                    <span class="font-mono font-bold text-gray-800 text-lg">{{ $loanRequest->registration_number }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Status Buku:</span>
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        @if($loanRequest->archiveBook->status == 'available')
                                            bg-green-100 text-green-800
                                        @elseif($loanRequest->archiveBook->status == 'borrowed')
                                            bg-blue-100 text-blue-800
                                        @else
                                            bg-red-100 text-red-800
                                        @endif">
                                        {{ $loanRequest->archiveBook->status_text }}
                                    </span>
                                </div>
                                @if($loanRequest->archiveBook->location)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Lokasi:</span>
                                        <span class="font-medium text-gray-800">{{ $loanRequest->archiveBook->location }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Timeline Proses
                </h3>
                
                <div class="space-y-4">
                    <!-- Step 1: Pengajuan -->
                    <div class="flex items-start">
                        <div class="flex flex-col items-center mr-4">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="w-0.5 h-8 bg-green-200 mt-1"></div>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-medium text-gray-800">Pengajuan Dibuat</p>
                                    <p class="text-sm text-gray-600">Oleh: {{ $loanRequest->operator->name }}</p>
                                </div>
                                <span class="text-sm text-gray-500">{{ $loanRequest->created_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 2: Status -->
                    <div class="flex items-start">
                        <div class="flex flex-col items-center mr-4">
                            <div class="w-8 h-8 
                                @if($loanRequest->status == 'pending')
                                    bg-yellow-100
                                @elseif($loanRequest->status == 'approved' || $loanRequest->status == 'returned')
                                    bg-green-100
                                @else
                                    bg-red-100
                                @endif rounded-full flex items-center justify-center">
                                @if($loanRequest->status == 'pending')
                                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                @elseif($loanRequest->status == 'approved' || $loanRequest->status == 'returned')
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="w-0.5 h-8 
                                @if(in_array($loanRequest->status, ['approved', 'rejected', 'returned']))
                                    bg-green-200
                                @else
                                    bg-gray-200
                                @endif mt-1"></div>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-medium text-gray-800">
                                        @if($loanRequest->status == 'pending')
                                            Menunggu Persetujuan
                                        @elseif($loanRequest->status == 'approved')
                                            Disetujui
                                        @elseif($loanRequest->status == 'rejected')
                                            Ditolak
                                        @else
                                            Dikembalikan
                                        @endif
                                    </p>
                                    @if($loanRequest->admin)
                                        <p class="text-sm text-gray-600">Oleh: {{ $loanRequest->admin->name }}</p>
                                    @endif
                                </div>
                                @if($loanRequest->approved_at || $loanRequest->status == 'rejected')
                                    <span class="text-sm text-gray-500">
                                        {{ ($loanRequest->approved_at ?? $loanRequest->updated_at)->format('d M Y, H:i') }}
                                    </span>
                                @endif
                            </div>
                            @if($loanRequest->admin_notes)
                                <div class="mt-2 bg-gray-50 p-3 rounded-lg">
                                    <p class="text-sm text-gray-600">{{ $loanRequest->admin_notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Step 3: Pengembalian (jika ada) -->
                    @if($loanRequest->status == 'returned')
                        <div class="flex items-start">
                            <div class="flex flex-col items-center mr-4">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-800">Arsip Dikembalikan</p>
                                        @if($loanRequest->admin)
                                            <p class="text-sm text-gray-600">Diterima oleh: {{ $loanRequest->admin->name }}</p>
                                        @endif
                                    </div>
                                    <span class="text-sm text-gray-500">{{ $loanRequest->returned_at->format('d M Y, H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    @elseif($loanRequest->status == 'approved')
                        <div class="flex items-start">
                            <div class="flex flex-col items-center mr-4">
                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-400">Menunggu Pengembalian</p>
                                        <p class="text-sm text-gray-400">Arsip masih dipinjam</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Sidebar Info -->
        <div class="space-y-6">
            <!-- Info Tambahan -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Info Tambahan
                </h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kode Pengajuan:</span>
                        <span class="font-mono font-medium text-gray-800">{{ $loanRequest->request_code }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">ID:</span>
                        <span class="font-medium text-gray-800">#{{ $loanRequest->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Durasi:</span>
                        <span class="font-medium text-gray-800">
                            {{ $loanRequest->created_at->diffForHumans() }}
                        </span>
                    </div>
                    @if($loanRequest->approved_at && $loanRequest->status != 'returned')
                        <div class="flex justify-between">
                            <span class="text-gray-600">Lama Peminjaman:</span>
                            <span class="font-medium text-gray-800">
                                {{ $loanRequest->approved_at->diffForHumans(null, true) }}
                            </span>
                        </div>
                    @endif
                    @if($loanRequest->archiveBook->notes)
                        <div class="mt-4">
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Catatan Arsip:</h4>
                            <div class="bg-gray-50 p-3 rounded">
                                <p class="text-sm text-gray-600">{{ $loanRequest->archiveBook->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl border border-blue-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
                
                <div class="space-y-3">
                    @if($loanRequest->status == 'pending')
                        <button type="button" 
                                onclick="showRejectModal()"
                                class="w-full flex items-center justify-center px-4 py-3 bg-white text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Tolak Pengajuan
                        </button>
                    @endif
                    
                    @if($loanRequest->status == 'approved')
                        <form action="{{ route('admin.loan-requests.return', $loanRequest->id) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" 
                                    onclick="return confirm('Konfirmasi pengembalian arsip?')"
                                    class="w-full flex items-center justify-center px-4 py-3 bg-white text-blue-600 border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                </svg>
                                Tandai Dikembalikan
                            </button>
                        </form>
                    @endif
                    
                    <a href="{{ route('admin.loan-requests.index', ['operator_id' => $loanRequest->operator_id]) }}" 
                       class="block text-center px-4 py-3 bg-white text-gray-700 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-300">
                        Lihat Semua Pengajuan Operator Ini
                    </a>
                    
                    @if($loanRequest->archiveBook)
                        <a href="#" 
                           class="block text-center px-4 py-3 bg-white text-gray-700 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-300">
                            Lihat Detail Buku Arsip
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <form action="{{ route('admin.loan-requests.reject', $loanRequest->id) }}" method="POST">
            @csrf
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    Tolak Pengajuan
                </h3>
                <p class="text-gray-600 mb-4">Yakin ingin menolak pengajuan <strong>{{ $loanRequest->request_code }}</strong>?</p>
                <div class="mb-4">
                    <label class="form-label">Alasan Penolakan <span class="text-red-600">*</span></label>
                    <textarea name="admin_notes" rows="4" class="form-input" placeholder="Berikan alasan penolakan..." required></textarea>
                    <p class="text-xs text-gray-500 mt-1">Alasan ini akan dikirim ke operator.</p>
                </div>
                <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                    <div class="flex">
                        <svg class="w-5 h-5 text-red-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        <p class="text-sm text-red-600">Tindakan ini tidak dapat dibatalkan. Status arsip akan tetap tersedia.</p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end space-x-2">
                <button type="button" onclick="closeRejectModal()" class="btn-secondary">
                    Batal
                </button>
                <button type="submit" class="btn-danger">
                    Tolak Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function showRejectModal() {
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
    
    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const modal = document.getElementById('rejectModal');
        if (event.target === modal) {
            closeRejectModal();
        }
    });
    
    // Keyboard shortcut to close modal
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeRejectModal();
        }
    });
</script>
@endsection