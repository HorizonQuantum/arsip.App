@extends('layouts.app-admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-blue-800 bg-clip-text text-transparent">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
            <p class="text-gray-600 mt-1">Ringkasan aktivitas sistem arsip digital</p>
        </div>
        <div class="mt-4 md:mt-0">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                </svg>
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Pengajuan -->
        <div class="bg-gradient-to-br from-white to-blue-50 rounded-2xl border border-blue-100/50 p-6 shadow-lg hover:shadow-xl transition-all duration-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Pengajuan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_requests'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Semua waktu</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Arsip Tersedia -->
        <div class="bg-gradient-to-br from-white to-green-50 rounded-2xl border border-green-100/50 p-6 shadow-lg hover:shadow-xl transition-all duration-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Arsip Tersedia</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['available_archives'] }}</p>
                    <div class="flex items-center mt-1">
                        <div class="w-full bg-gray-200 rounded-full h-1.5">
                            @php
                                $totalArchives = $stats['available_archives'] + $stats['borrowed_archives'];
                                $availablePercentage = $totalArchives > 0 ? ($stats['available_archives'] / $totalArchives) * 100 : 0;
                            @endphp
                            <div class="bg-green-600 h-1.5 rounded-full" style="width: {{ $availablePercentage }}%"></div>
                        </div>
                        <span class="text-xs text-gray-500 ml-2">{{ number_format($availablePercentage, 1) }}%</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-green-100 to-green-200 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Operator Aktif -->
        <div class="bg-gradient-to-br from-white to-purple-50 rounded-2xl border border-purple-100/50 p-6 shadow-lg hover:shadow-xl transition-all duration-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Operator Aktif</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_operators'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Total admin: {{ $stats['total_admins'] }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-purple-100 to-purple-200 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Approval -->
        <div class="bg-gradient-to-br from-white to-orange-50 rounded-2xl border border-orange-100/50 p-6 shadow-lg hover:shadow-xl transition-all duration-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Pending Approval</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['pending_requests'] }}</p>
                    @if($stats['pending_requests'] > 0)
                        <p class="text-xs text-orange-600 mt-1 font-medium">
                            Perlu tindakan segera
                        </p>
                    @else
                        <p class="text-xs text-green-600 mt-1 font-medium">
                            Semua sudah diproses
                        </p>
                    @endif
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-orange-100 to-orange-200 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Pengajuan Hari Ini -->
        <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Pengajuan Hari Ini</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['today_requests'] }}</p>
                </div>
            </div>
        </div>

        <!-- Disetujui -->
        <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Disetujui</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['approved_requests'] }}</p>
                </div>
            </div>
        </div>

        <!-- Dikembalikan -->
        <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Dikembalikan</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['returned_requests'] }}</p>
                </div>
            </div>
        </div>

        <!-- Arsip Hilang -->
        <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Arsip Hilang</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['missing_archives'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100/50 p-6 shadow-lg">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Aktivitas Terbaru</h3>
                <a href="{{ route('admin.loan-requests.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    Lihat semua →
                </a>
            </div>
            <div class="space-y-4">
                @forelse($recentActivities as $activity)
                    <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg transition-all duration-300">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $activity['status'] == 'approved' ? 'bg-green-100 text-green-600' : 
                               ($activity['status'] == 'pending' ? 'bg-orange-100 text-orange-600' : 
                               ($activity['status'] == 'rejected' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600')) }}">
                            @if($activity['status'] == 'approved')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            @elseif($activity['status'] == 'pending')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-800">
                                <span class="font-medium">{{ $activity['operator_name'] }}</span> 
                                @if($activity['status'] == 'pending')
                                    mengajukan peminjaman arsip 
                                @elseif($activity['status'] == 'approved')
                                    peminjaman arsip disetujui
                                @elseif($activity['status'] == 'rejected')
                                    peminjaman arsip ditolak
                                @else
                                    mengembalikan arsip
                                @endif
                                <span class="font-medium">{{ $activity['archive_info'] }}</span>
                            </p>
                            <div class="flex items-center mt-1">
                                <span class="text-xs text-gray-500">{{ $activity['time_ago'] }}</span>
                                <span class="mx-2 text-gray-300">•</span>
                                <span class="text-xs px-2 py-0.5 rounded-full 
                                    {{ $activity['status'] == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($activity['status'] == 'pending' ? 'bg-orange-100 text-orange-800' : 
                                       ($activity['status'] == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                    {{ $activity['status_text'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="mt-2 text-gray-600">Belum ada aktivitas</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Top Operators -->
        <div class="bg-white rounded-2xl border border-gray-100/50 p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Operator Teraktif</h3>
            <div class="space-y-4">
                @forelse($topOperators as $operator)
                    <div class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg transition-all duration-300">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg flex items-center justify-center">
                            <img src="{{ $operator['photo_url'] }}" alt="{{ $operator['name'] }}" class="w-8 h-8 rounded-full">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $operator['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ $operator['department'] ?? 'Tidak ada departemen' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-800">{{ $operator['total_requests'] }}</p>
                            <p class="text-xs text-gray-500">pengajuan</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="mt-2 text-gray-600">Belum ada data operator</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="bg-white rounded-2xl border border-gray-100/50 p-6 shadow-lg">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Statistik Pengajuan 6 Bulan Terakhir</h3>
            <button id="refreshChart" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-redo-alt mr-1"></i> Refresh
            </button>
        </div>
        <div class="h-64">
            <canvas id="requestsChart"></canvas>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl border border-blue-100/50 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.loan-requests.index') }}" class="group p-4 bg-white rounded-xl border border-gray-200 hover:border-blue-300 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800 group-hover:text-blue-700">Proses Pengajuan</p>
                        <p class="text-xs text-gray-600">{{ $stats['pending_requests'] }} menunggu persetujuan</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.archives.create') }}" class="group p-4 bg-white rounded-xl border border-gray-200 hover:border-green-300 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-green-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800 group-hover:text-green-700">Tambah Arsip</p>
                        <p class="text-xs text-gray-600">Buku arsip baru</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.operators.create') }}" class="group p-4 bg-white rounded-xl border border-gray-200 hover:border-purple-300 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-purple-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800 group-hover:text-purple-700">Tambah Operator</p>
                        <p class="text-xs text-gray-600">Manajemen pengguna</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Top Archives -->
    <div class="bg-white rounded-2xl border border-gray-100/50 p-6 shadow-lg">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Arsip Paling Sering Dipinjam</h3>
            <a href="{{ route('admin.archives.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                Lihat semua →
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buku Arsip</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Dipinjam</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($topArchives as $archive)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $archive['full_book'] }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-600">{{ $archive['archive_type'] }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-600">{{ $archive['year'] }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $archive['status'] == 'available' ? 'bg-green-100 text-green-800' : 
                                       ($archive['status'] == 'borrowed' ? 'bg-blue-100 text-blue-800' : 
                                       'bg-red-100 text-red-800') }}">
                                    {{ $archive['status_text'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <span class="text-sm font-bold text-gray-900">{{ $archive['borrow_count'] }}</span>
                                    <span class="text-xs text-gray-500 ml-1">kali</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-600">
                                <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                <p class="mt-2">Belum ada data arsip</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ChartJS Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize chart
        const chartData = @json($chartData);
        
        const ctx = document.getElementById('requestsChart').getContext('2d');
        const requestsChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.months,
                datasets: [{
                    label: 'Pengajuan Peminjaman',
                    data: chartData.data,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: 'rgb(59, 130, 246)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgb(59, 130, 246)',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return `Pengajuan: ${context.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            color: '#6b7280',
                            callback: function(value) {
                                if (value % 1 === 0) {
                                    return value;
                                }
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280'
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });

        // Refresh chart button
        const refreshBtn = document.getElementById('refreshChart');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function() {
                this.classList.add('animate-spin');
                
                // Fetch updated chart data
                fetch('/admin/api/dashboard/chart')
                    .then(response => response.json())
                    .then(data => {
                        requestsChart.data.labels = data.months;
                        requestsChart.data.datasets[0].data = data.data;
                        requestsChart.update();
                    })
                    .catch(error => console.error('Error refreshing chart:', error))
                    .finally(() => {
                        setTimeout(() => {
                            this.classList.remove('animate-spin');
                        }, 1000);
                    });
            });
        }

        // Auto-refresh stats every 60 seconds
        function updateStats() {
            fetch('/admin/api/dashboard/stats')
                .then(response => response.json())
                .then(data => {
                    // You can update specific stats here if needed
                    console.log('Stats updated:', data);
                })
                .catch(error => console.error('Error updating stats:', error));
        }

        // Uncomment to enable auto-refresh
        // setInterval(updateStats, 60000);
    });
</script>
@endsection