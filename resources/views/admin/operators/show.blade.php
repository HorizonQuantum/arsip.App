@extends('layouts.app-admin')

@section('title', 'Detail Operator')
@section('page-title', 'Detail Operator')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-blue-800 bg-clip-text text-transparent">
                Detail Operator
            </h1>
            <p class="text-gray-600 mt-1">Informasi lengkap operator {{ $operator->name }}</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.operators.edit', $operator->id) }}" 
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white font-medium rounded-lg hover:from-yellow-600 hover:to-yellow-700 transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <a href="{{ route('admin.operators.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200">
                Kembali
            </a>
        </div>
    </div>

    <!-- Profile Section -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-6">
            <div class="flex flex-col md:flex-row items-start md:items-center space-y-6 md:space-y-0 md:space-x-6">
                <!-- Profile Photo -->
                <div class="flex-shrink-0">
                    <img class="h-32 w-32 rounded-full border-4 border-white shadow-lg" 
                         src="{{ $operator->photo_url }}" 
                         alt="{{ $operator->name }}">
                </div>
                
                <!-- Profile Info -->
                <div class="flex-1">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $operator->name }}</h2>
                            <div class="flex items-center mt-2 space-x-3">
                                <span class="px-3 py-1 text-sm font-medium rounded-full {{ $operator->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $operator->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <span class="px-3 py-1 text-sm font-medium bg-blue-100 text-blue-800 rounded-full">
                                    Operator
                                </span>
                            </div>
                        </div>
                        <div class="mt-4 md:mt-0 text-right">
                            <p class="text-sm text-gray-600">Bergabung sejak</p>
                            <p class="text-sm font-medium text-gray-900">
                                {{ $operator->created_at->translatedFormat('d F Y') }}
                            </p>
                        </div>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <div>
                                <p class="text-sm text-gray-600">Email</p>
                                <p class="text-sm font-medium text-gray-900">{{ $operator->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">NIP</p>
                                <p class="text-sm font-medium text-gray-900 font-mono">{{ $operator->nip }}</p>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div>
                                <p class="text-sm text-gray-600">Telepon</p>
                                <p class="text-sm font-medium text-gray-900">{{ $operator->phone ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Departemen</p>
                                <p class="text-sm font-medium text-gray-900">{{ $operator->department ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Position -->
                    <div class="mt-4">
                        <p class="text-sm text-gray-600">Jabatan</p>
                        <p class="text-sm font-medium text-gray-900">{{ $operator->position ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Total Request</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($totalRequests) }}</p>
                </div>
                <div class="bg-blue-400 p-3 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Disetujui</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($approvedRequests) }}</p>
                </div>
                <div class="bg-green-400 p-3 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Menunggu</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($pendingRequests) }}</p>
                </div>
                <div class="bg-yellow-400 p-3 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Ditolak</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($rejectedRequests) }}</p>
                </div>
                <div class="bg-red-400 p-3 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Aktivitas Terbaru</h3>
                <div class="mt-2 md:mt-0 text-sm text-gray-600">
                    {{ $recentRequests->count() }} aktivitas terbaru
                </div>
            </div>
        </div>
        
        <!-- Activities List -->
        @if($recentRequests->count() > 0)
        <div class="divide-y divide-gray-200">
            @foreach($recentRequests as $request)
            <div class="px-6 py-4 hover:bg-gray-50 transition-colors duration-200">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                @if($request->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($request->status == 'approved') bg-green-100 text-green-800
                                @elseif($request->status == 'rejected') bg-red-100 text-red-800
                                @else bg-blue-100 text-blue-800 @endif">
                                @if($request->status == 'pending') Menunggu
                                @elseif($request->status == 'approved') Disetujui
                                @elseif($request->status == 'rejected') Ditolak
                                @else Dikembalikan @endif
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ $request->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <p class="text-sm font-medium text-gray-900">
                            {{ $request->archiveBook->archiveType->name ?? 'Arsip' }} - 
                            Buku {{ $request->archiveBook->book_number }}/{{ $request->archiveBook->year }}
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            No. Regis: {{ $request->registration_number }} | 
                            Nama Terkait: {{ $request->related_name }}
                        </p>
                        @if($request->purpose)
                        <p class="text-sm text-gray-600 mt-1">
                            {{ Str::limit($request->purpose, 100) }}
                        </p>
                        @endif
                    </div>
                    <div class="ml-4">
                        <a href="{{ route('admin.loan-requests.show', $request->id) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 text-gray-400">
                <svg class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada aktivitas</h3>
            <p class="text-gray-500">Operator belum melakukan request peminjaman</p>
        </div>
        @endif
        
        <!-- View All Link -->
        @if($totalRequests > 0)
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <a href="{{ route('admin.reports.loan-requests', ['operator_id' => $operator->id]) }}" 
               class="text-blue-600 hover:text-blue-800 text-sm font-medium inline-flex items-center">
                Lihat semua aktivitas
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        @endif
    </div>
</div>
@endsection