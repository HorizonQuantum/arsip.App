@extends('layouts.app-admin')

@section('title', 'Tambah Arsip Baru')
@section('page-title', 'Tambah Arsip Baru')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-blue-800 bg-clip-text text-transparent">
                Tambah Buku Arsip Baru
            </h1>
            <p class="text-gray-600 mt-1">Tambahkan buku arsip baru ke dalam sistem</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.archives.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <!-- Info Banner -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl border border-blue-200 p-6">
        <div class="flex items-start">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Informasi Penting</h3>
                <div class="space-y-2 text-gray-600">
                    <p>Pastikan data yang dimasukkan sesuai dengan fisik buku arsip.</p>
                    <div class="flex flex-wrap gap-2 mt-3">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                            Status: Tersedia (Default)
                        </span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                            Sistem akan otomatis generate kode
                        </span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                            Kombinasi unik diperlukan
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Form Tambah Arsip Baru
            </h2>
        </div>
        
        <form action="{{ route('admin.archives.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="space-y-8">
                <!-- Section 1: Informasi Dasar -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            Informasi Dasar Buku Arsip
                        </span>
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Jenis Arsip -->
                        <div>
                            <label class="form-label">
                                Jenis Arsip <span class="text-red-600">*</span>
                                <span class="text-xs text-gray-500 ml-1">(Wajib diisi)</span>
                            </label>
                            <select name="archive_type_id" id="archive_type_id" class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400" required>
                                <option value="">-- Pilih Jenis Arsip --</option>
                                @foreach($archiveTypes as $type)
                                    <option value="{{ $type->id }}" 
                                            {{ old('archive_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }} ({{ $type->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('archive_type_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Nomor Buku -->
                        <div>
                            <label class="form-label">
                                Nomor Buku <span class="text-red-600">*</span>
                            </label>
                            <input type="text" 
                                   name="book_number" 
                                   id="book_number"
                                   value="{{ old('book_number') }}"
                                   class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                   placeholder="Contoh: 001, A, I, dll."
                                   required>
                            @error('book_number')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">
                                Nomor urut atau kode buku sesuai fisik
                            </p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <!-- Tahun -->
                        <div>
                            <label class="form-label">
                                Tahun <span class="text-red-600">*</span>
                            </label>
                            <input type="number" 
                                   name="year" 
                                   id="year"
                                   value="{{ old('year', date('Y')) }}"
                                   class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                   min="1900" 
                                   max="{{ date('Y') + 1 }}"
                                   required>
                            @error('year')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">
                                Tahun pembuatan/penyimpanan arsip
                            </p>
                        </div>
                        
                        <!-- Lokasi -->
                        <div>
                            <label class="form-label">Lokasi Penyimpanan</label>
                            <input type="text" 
                                   name="location" 
                                   id="location"
                                   value="{{ old('location') }}"
                                   class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                   placeholder="Contoh: Rak A1, Lemari 3, Ruang Arsip">
                            @error('location')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">
                                Tempat fisik buku arsip disimpan
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Rentang Nomor Registrasi -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Rentang Nomor Registrasi
                        </span>
                    </h3>
                    
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
                        <div class="flex items-center text-sm text-gray-600 mb-4">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Setiap buku arsip memiliki rentang nomor registrasi yang berurutan
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Start Registration Number -->
                            <div>
                                <label class="form-label">
                                    Nomor Awal <span class="text-red-600">*</span>
                                </label>
                                <input type="number" 
                                       name="start_registration_number" 
                                       id="start_registration_number"
                                       value="{{ old('start_registration_number') }}"
                                       class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                       min="1"
                                       placeholder="Contoh: 1"
                                       required>
                                @error('start_registration_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Separator -->
                            <div class="flex items-center justify-center">
                                <div class="text-gray-400 font-medium">s/d</div>
                            </div>
                            
                            <!-- End Registration Number -->
                            <div>
                                <label class="form-label">
                                    Nomor Akhir <span class="text-red-600">*</span>
                                </label>
                                <input type="number" 
                                       name="end_registration_number" 
                                       id="end_registration_number"
                                       value="{{ old('end_registration_number') }}"
                                       class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                       min="2"
                                       placeholder="Contoh: 100"
                                       required>
                                @error('end_registration_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Calculated Info -->
                        <div id="registrationInfo" class="mt-6 hidden">
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="text-center">
                                        <div class="text-sm text-gray-600">Nomor Awal</div>
                                        <div id="infoStart" class="text-2xl font-bold text-gray-800"></div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-sm text-gray-600">Nomor Akhir</div>
                                        <div id="infoEnd" class="text-2xl font-bold text-gray-800"></div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-sm text-gray-600">Total Arsip</div>
                                        <div id="infoTotal" class="text-2xl font-bold text-green-600"></div>
                                    </div>
                                </div>
                                <div class="mt-4 text-center">
                                    <div class="text-sm text-gray-600">Rentang Valid:</div>
                                    <div id="infoRange" class="font-mono text-lg font-medium text-gray-800"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Warning Messages -->
                        <div id="registrationWarning" class="mt-4 hidden">
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-yellow-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                    <div>
                                        <p id="warningMessage" class="text-sm text-yellow-800"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Informasi Tambahan -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Informasi Tambahan
                        </span>
                    </h3>
                    
                    <!-- Notes -->
                    <div>
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="notes" 
                                  id="notes"
                                  rows="4" 
                                  class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                  placeholder="Tambahkan catatan tentang buku arsip ini...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">
                            Catatan khusus tentang kondisi, sejarah, atau informasi penting lainnya
                        </p>
                    </div>
                </div>

                <!-- Section 4: Preview & Summary -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Ringkasan Buku Arsip
                        </span>
                    </h3>
                    
                    <div id="summaryPreview" class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                        <div class="text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p>Lengkapi form untuk melihat ringkasan buku arsip</p>
                        </div>
                        
                        <div id="summaryContent" class="hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Left Column -->
                                <div class="space-y-4">
                                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                                        <h4 class="font-medium text-gray-800 mb-2">Informasi Buku</h4>
                                        <div class="space-y-2">
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Jenis Arsip:</span>
                                                <span id="summaryType" class="font-medium"></span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Buku:</span>
                                                <span id="summaryBook" class="font-medium"></span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Tahun:</span>
                                                <span id="summaryYear" class="font-medium"></span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Lokasi:</span>
                                                <span id="summaryLocation" class="font-medium"></span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Status:</span>
                                                <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                                    Tersedia
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Right Column -->
                                <div class="space-y-4">
                                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                                        <h4 class="font-medium text-gray-800 mb-2">Rentang Registrasi</h4>
                                        <div class="space-y-2">
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Nomor Awal:</span>
                                                <span id="summaryStart" class="font-mono font-bold"></span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Nomor Akhir:</span>
                                                <span id="summaryEnd" class="font-mono font-bold"></span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Total Arsip:</span>
                                                <span id="summaryTotal" class="text-lg font-bold text-green-600"></span>
                                            </div>
                                            <div class="mt-3 pt-3 border-t border-gray-200">
                                                <div class="text-center">
                                                    <div class="text-sm text-gray-600">Rentang Lengkap</div>
                                                    <div id="summaryRange" class="font-mono text-lg font-bold text-gray-800"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                                        <h4 class="font-medium text-gray-800 mb-2">Informasi Kombinasi</h4>
                                        <div class="text-center">
                                            <div class="text-sm text-gray-600 mb-1">Kombinasi Unik</div>
                                            <div id="summaryCombination" class="font-mono text-sm bg-gray-100 p-2 rounded"></div>
                                            <p class="text-xs text-gray-500 mt-2">
                                                Kombinasi Jenis-Buku-Tahun harus unik
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Duplicate Warning -->
                            <div id="duplicateWarning" class="mt-4 bg-red-50 border border-red-200 rounded-lg p-4 hidden">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-red-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-red-800">Perhatian!</p>
                                        <p id="duplicateMessage" class="text-sm text-red-600"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="pt-6 border-t border-gray-200">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        <div class="mb-4 md:mb-0">
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Pastikan semua data sudah benar sebelum disimpan
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <button type="button" onclick="window.history.back()" class="btn-secondary">
                                Batal
                            </button>
                            <button type="submit" id="submitBtn" class="btn-primary">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                Simpan Buku Arsip
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Script untuk Archive Types Data -->
<script>
    const archiveTypes = [
        @foreach($archiveTypes as $type)
        {
            id: {{ $type->id }},
            name: "{{ addslashes($type->name) }}",
            code: "{{ addslashes($type->code) }}"
        },
        @endforeach
    ];
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('archive_type_id');
        const bookNumberInput = document.getElementById('book_number');
        const yearInput = document.getElementById('year');
        const locationInput = document.getElementById('location');
        const startInput = document.getElementById('start_registration_number');
        const endInput = document.getElementById('end_registration_number');
        const notesInput = document.getElementById('notes');
        
        const registrationInfo = document.getElementById('registrationInfo');
        const registrationWarning = document.getElementById('registrationWarning');
        const warningMessage = document.getElementById('warningMessage');
        
        const summaryPreview = document.getElementById('summaryPreview');
        const summaryContent = document.getElementById('summaryContent');
        const duplicateWarning = document.getElementById('duplicateWarning');
        const duplicateMessage = document.getElementById('duplicateMessage');
        const submitBtn = document.getElementById('submitBtn');
        
        // Registration number validation
        function validateRegistrationNumbers() {
            const start = parseInt(startInput.value) || 0;
            const end = parseInt(endInput.value) || 0;
            
            if (start > 0 && end > 0) {
                if (end > start) {
                    // Valid range
                    registrationInfo.classList.remove('hidden');
                    registrationWarning.classList.add('hidden');
                    
                    const total = end - start + 1;
                    
                    // Update info display
                    document.getElementById('infoStart').textContent = start;
                    document.getElementById('infoEnd').textContent = end;
                    document.getElementById('infoTotal').textContent = total;
                    document.getElementById('infoRange').textContent = `${start} - ${end}`;
                    
                    // Check if range is too large (warning)
                    if (total > 1000) {
                        registrationWarning.classList.remove('hidden');
                        warningMessage.textContent = 'Rentang sangat besar. Pastikan data sudah benar.';
                    }
                    
                    return true;
                } else {
                    // Invalid: end <= start
                    registrationInfo.classList.add('hidden');
                    registrationWarning.classList.remove('hidden');
                    warningMessage.textContent = 'Nomor akhir harus lebih besar dari nomor awal';
                    return false;
                }
            } else {
                registrationInfo.classList.add('hidden');
                registrationWarning.classList.add('hidden');
                return false;
            }
        }
        
        // Update summary
        function updateSummary() {
            const hasType = typeSelect.value !== '';
            const hasBook = bookNumberInput.value.trim() !== '';
            const hasYear = yearInput.value.trim() !== '';
            const hasStart = startInput.value.trim() !== '';
            const hasEnd = endInput.value.trim() !== '';
            const hasLocation = locationInput.value.trim() !== '';
            
            const allRequired = hasType && hasBook && hasYear && hasStart && hasEnd;
            
            if (allRequired) {
                summaryContent.classList.remove('hidden');
                summaryPreview.querySelector('.text-center').classList.add('hidden');
                
                // Get selected type name
                const selectedTypeId = parseInt(typeSelect.value);
                const selectedType = archiveTypes.find(t => t.id === selectedTypeId);
                const typeName = selectedType ? selectedType.name : '-';
                
                // Update summary values
                document.getElementById('summaryType').textContent = typeName;
                document.getElementById('summaryBook').textContent = bookNumberInput.value;
                document.getElementById('summaryYear').textContent = yearInput.value;
                document.getElementById('summaryLocation').textContent = hasLocation ? locationInput.value : '-';
                document.getElementById('summaryStart').textContent = startInput.value;
                document.getElementById('summaryEnd').textContent = endInput.value;
                
                // Calculate total
                const start = parseInt(startInput.value) || 0;
                const end = parseInt(endInput.value) || 0;
                const total = end - start + 1;
                document.getElementById('summaryTotal').textContent = total > 0 ? total : '-';
                document.getElementById('summaryRange').textContent = `${start} - ${end}`;
                
                // Show combination
                document.getElementById('summaryCombination').textContent = 
                    `${selectedType?.code || '-'} | ${bookNumberInput.value} | ${yearInput.value}`;
                
                // Check for possible duplicates
                checkForDuplicates();
                
            } else {
                summaryContent.classList.add('hidden');
                summaryPreview.querySelector('.text-center').classList.remove('hidden');
                duplicateWarning.classList.add('hidden');
            }
        }
        
        // Check for possible duplicates
        function checkForDuplicates() {
            const typeId = typeSelect.value;
            const bookNumber = bookNumberInput.value;
            const year = yearInput.value;
            
            if (!typeId || !bookNumber || !year) {
                return;
            }
            
            // Here you could make an AJAX call to check for duplicates
            // For now, we'll just show a generic message if all fields are filled
            duplicateWarning.classList.add('hidden');
            
            // You can implement AJAX duplicate check here:
            /*
            fetch('/admin/archives/check-duplicate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    archive_type_id: typeId,
                    book_number: bookNumber,
                    year: year
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    duplicateWarning.classList.remove('hidden');
                    duplicateMessage.textContent = 'Kombinasi ini sudah ada dalam sistem.';
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    duplicateWarning.classList.add('hidden');
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            });
            */
        }
        
        // Event listeners
        startInput.addEventListener('input', function() {
            validateRegistrationNumbers();
            updateSummary();
        });
        
        endInput.addEventListener('input', function() {
            validateRegistrationNumbers();
            updateSummary();
        });
        
        // Listen to all form inputs for summary updates
        const formInputs = [typeSelect, bookNumberInput, yearInput, locationInput, startInput, endInput, notesInput];
        formInputs.forEach(input => {
            input.addEventListener('input', updateSummary);
            input.addEventListener('change', updateSummary);
        });
        
        // Auto-validate when page loads if there are old values
        if (startInput.value || endInput.value) {
            validateRegistrationNumbers();
        }
        
        // Initial update
        updateSummary();
        
        // Form submission validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            // Validate registration numbers
            const start = parseInt(startInput.value) || 0;
            const end = parseInt(endInput.value) || 0;
            
            if (end <= start) {
                event.preventDefault();
                alert('Nomor akhir harus lebih besar dari nomor awal.');
                endInput.focus();
                return;
            }
            
            // Check if combination already exists (simulate)
            // In real implementation, this should be server-side validation
            const typeId = typeSelect.value;
            const bookNumber = bookNumberInput.value.trim();
            const year = yearInput.value.trim();
            
            if (!typeId || !bookNumber || !year) {
                event.preventDefault();
                alert('Harap lengkapi semua field yang wajib diisi.');
                return;
            }
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Menyimpan...
            `;
        });
    });
    
    // Helper function to format numbers
    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
</script>
@endsection