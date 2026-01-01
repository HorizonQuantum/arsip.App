@extends('layouts.app-admin')

@section('title', 'Entry Manual Peminjaman')
@section('page-title', 'Entry Manual Peminjaman')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-blue-800 bg-clip-text text-transparent">
                    Entry Manual Peminjaman Arsip
                </h1>
                <p class="text-gray-600 mt-1">Tambah peminjaman arsip secara manual (offline system)</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('admin.loan-requests.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Peminjaman Manual (Offline)</h3>
                    <p class="text-gray-600">
                        Gunakan form ini untuk mencatat peminjaman arsip yang dilakukan secara manual/tanpa sistem.
                        Peminjaman akan otomatis berstatus "Disetujui" dan arsip akan ditandai sebagai "Dipinjam".
                    </p>
                    <div class="flex flex-wrap gap-2 mt-3">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                            Status: Disetujui
                        </span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                            Arsip: Dipinjam
                        </span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                            Admin: {{ auth()->user()->name }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Form Entry Manual
                </h2>
            </div>

            <form action="{{ route('admin.loan-requests.manual-entry') }}" method="POST" class="p-6">
                @csrf

                <div class="space-y-6">
                    <!-- Section 1: Informasi Operator -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Informasi Operator
                            </span>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Operator Selection -->
                            <div>
                                <label class="form-label">
                                    Pilih Operator <span class="text-red-600">*</span>
                                </label>
                                <select name="operator_id" id="operator_id"
                                    class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                    required>
                                    <option value="">-- Pilih Operator --</option>
                                    @foreach ($operators as $operator)
                                        <option value="{{ $operator->id }}"
                                            {{ old('operator_id') == $operator->id ? 'selected' : '' }}>
                                            {{ $operator->name }}
                                            @if ($operator->department)
                                                - {{ $operator->department }}
                                            @endif
                                            ({{ $operator->nip ?? 'No NIP' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('operator_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Operator Info Preview -->
                            <div>
                                <label class="form-label">Informasi Operator</label>
                                <div id="operatorInfo" class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    <div class="text-center text-gray-500">
                                        <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <p class="text-sm">Pilih operator untuk melihat detail</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Informasi Arsip -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                Informasi Arsip
                            </span>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Archive Book Selection -->
                            <div>
                                <label class="form-label">
                                    Pilih Buku Arsip <span class="text-red-600">*</span>
                                </label>
                                <select name="archive_book_id" id="archive_book_id"
                                    class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                    required>
                                    <option value="">-- Pilih Buku Arsip --</option>
                                    @foreach ($archiveBooks as $book)
                                        <option value="{{ $book->id }}" data-type="{{ $book->archiveType->name }}"
                                            data-year="{{ $book->year }}"
                                            data-start="{{ $book->start_registration_number }}"
                                            data-end="{{ $book->end_registration_number }}"
                                            data-status="{{ $book->status }}"
                                            {{ old('archive_book_id') == $book->id ? 'selected' : '' }}>
                                            {{ $book->archiveType->name }} -
                                            Buku {{ $book->book_number }}/{{ $book->year }}
                                            ({{ $book->start_registration_number }}-{{ $book->end_registration_number }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('archive_book_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">
                                    Hanya menampilkan arsip dengan status "Tersedia"
                                </p>
                            </div>

                            <!-- Registration Number -->
                            <div>
                                <label class="form-label">
                                    Nomor Registrasi <span class="text-red-600">*</span>
                                </label>
                                <input type="number" name="registration_number" id="registration_number"
                                    value="{{ old('registration_number') }}"
                                    class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                    placeholder="Masukkan nomor registrasi" required>
                                @error('registration_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <div id="registrationRange" class="mt-1 text-sm text-gray-600 hidden">
                                    Rentang valid: <span id="validRange" class="font-semibold"></span>
                                </div>
                                <div id="registrationError" class="mt-1 text-sm text-red-600 hidden"></div>
                            </div>
                        </div>

                        <!-- Archive Info Preview -->
                        <div id="archiveInfo" class="mt-4 hidden">
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="font-medium text-gray-800" id="archiveType"></h4>
                                        <div class="grid grid-cols-2 gap-4 mt-2">
                                            <div>
                                                <span class="text-sm text-gray-600">Buku/Tahun:</span>
                                                <p class="font-medium" id="archiveBookYear"></p>
                                            </div>
                                            <div>
                                                <span class="text-sm text-gray-600">Status:</span>
                                                <span id="archiveStatus"
                                                    class="inline-block px-2 py-1 text-xs font-medium rounded-full"></span>
                                            </div>
                                            <div>
                                                <span class="text-sm text-gray-600">Rentang No. Regis:</span>
                                                <p class="font-medium" id="archiveRange"></p>
                                            </div>
                                            <div>
                                                <span class="text-sm text-gray-600">Lokasi:</span>
                                                <p class="font-medium" id="archiveLocation">{{ $book->location ?? '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-500">Total Arsip</div>
                                        <div class="text-2xl font-bold text-gray-800" id="totalArchives"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Detail Peminjaman -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Detail Peminjaman
                            </span>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Related Name -->
                            <div>
                                <label class="form-label">
                                    Nama Terkait <span class="text-red-600">*</span>
                                </label>
                                <input type="text" name="related_name" value="{{ old('related_name') }}"
                                    class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                    placeholder="Nama orang/instansi terkait arsip" required>
                                @error('related_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Borrowed Date -->
                            <div>
                                <label class="form-label">
                                    Tanggal Peminjaman <span class="text-red-600">*</span>
                                </label>
                                <input type="date" name="borrowed_date"
                                    value="{{ old('borrowed_date', date('Y-m-d')) }}"
                                    class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                    max="{{ date('Y-m-d') }}" required>
                                @error('borrowed_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">
                                    Tanggal ketika arsip dipinjam secara manual
                                </p>
                            </div>
                        </div>

                        <!-- Purpose -->
                        <div class="mt-6">
                            <label class="form-label">
                                Tujuan Peminjaman <span class="text-red-600">*</span>
                            </label>
                            <textarea name="purpose" rows="3"
                                class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                placeholder="Jelaskan tujuan peminjaman arsip..." required>{{ old('purpose') }}</textarea>
                            @error('purpose')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Admin Notes -->
                        <div class="mt-6">
                            <label class="form-label">Catatan Admin (Opsional)</label>
                            <textarea name="admin_notes" rows="3"
                                class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                placeholder="Tambahkan catatan atau keterangan tambahan...">{{ old('admin_notes') }}</textarea>
                            @error('admin_notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Section 4: Preview & Summary -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                Ringkasan Peminjaman
                            </span>
                        </h3>

                        <div id="summaryPreview" class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                            <div class="text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p>Lengkapi form untuk melihat ringkasan peminjaman</p>
                            </div>

                            <div id="summaryContent" class="hidden">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Left Column -->
                                    <div class="space-y-4">
                                        <div class="bg-white rounded-lg border border-gray-200 p-4">
                                            <h4 class="font-medium text-gray-800 mb-2">Informasi Operator</h4>
                                            <div class="flex items-center">
                                                <div
                                                    class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                    <span id="summaryOperatorInitial"
                                                        class="font-semibold text-blue-600"></span>
                                                </div>
                                                <div>
                                                    <p id="summaryOperatorName" class="font-medium text-gray-800"></p>
                                                    <p id="summaryOperatorDept" class="text-sm text-gray-600"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bg-white rounded-lg border border-gray-200 p-4">
                                            <h4 class="font-medium text-gray-800 mb-2">Detail Peminjaman</h4>
                                            <div class="space-y-2">
                                                <div class="flex justify-between">
                                                    <span class="text-gray-600">Nama Terkait:</span>
                                                    <span id="summaryRelatedName" class="font-medium"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-gray-600">Tanggal Pinjam:</span>
                                                    <span id="summaryBorrowedDate" class="font-medium"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-gray-600">Status:</span>
                                                    <span
                                                        class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                                        Disetujui
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Column -->
                                    <div class="space-y-4">
                                        <div class="bg-white rounded-lg border border-gray-200 p-4">
                                            <h4 class="font-medium text-gray-800 mb-2">Informasi Arsip</h4>
                                            <div class="space-y-2">
                                                <div class="flex justify-between">
                                                    <span class="text-gray-600">Jenis Arsip:</span>
                                                    <span id="summaryArchiveType" class="font-medium"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-gray-600">Buku/Tahun:</span>
                                                    <span id="summaryBookYear" class="font-medium"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-gray-600">No. Registrasi:</span>
                                                    <span id="summaryRegNumber" class="font-mono font-bold"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-gray-600">Status Arsip:</span>
                                                    <span id="summaryArchiveStatus"
                                                        class="px-2 py-1 text-xs font-medium rounded-full"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bg-white rounded-lg border border-gray-200 p-4">
                                            <h4 class="font-medium text-gray-800 mb-2">Tujuan Peminjaman</h4>
                                            <p id="summaryPurpose" class="text-gray-600 text-sm line-clamp-3"></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Warning Message -->
                                <div id="summaryWarning"
                                    class="mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4 hidden">
                                    <div class="flex">
                                        <svg class="w-5 h-5 text-yellow-600 mr-2 flex-shrink-0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                        </svg>
                                        <div>
                                            <p class="text-sm text-yellow-800 font-medium">Perhatian!</p>
                                            <p id="warningMessage" class="text-sm text-yellow-600"></p>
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
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Peminjaman akan otomatis disetujui dan arsip ditandai "Dipinjam"
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <button type="button" onclick="window.history.back()"
                                    class="h-11 px-5 rounded-xl border border-gray-300 text-gray-700 font-medium
               hover:bg-gray-100 active:scale-[0.98]
               transition">
                                    Batal
                                </button>

                                <button type="submit" id="submitBtn"
                                    class="h-11 px-6 rounded-xl bg-blue-600 text-white font-medium
               flex items-center justify-center
               hover:bg-blue-700 active:scale-[0.98]
               transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                    </svg>
                                    Simpan Entry Manual
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Script untuk Operator Data -->
    <script>
        const operatorData = {!! json_encode(
            $operators->map(function ($op) {
                return [
                    'id' => $op->id,
                    'name' => $op->name,
                    'department' => $op->department,
                    'nip' => $op->nip,
                    'position' => $op->position,
                    'phone' => $op->phone,
                    'email' => $op->email,
                    'initial' => strtoupper(substr($op->name, 0, 1)),
                ];
            }),
        ) !!};
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const operatorSelect = document.getElementById('operator_id');
            const operatorInfo = document.getElementById('operatorInfo');
            const archiveSelect = document.getElementById('archive_book_id');
            const regNumberInput = document.getElementById('registration_number');
            const regRangeInfo = document.getElementById('registrationRange');
            const validRangeSpan = document.getElementById('validRange');
            const regError = document.getElementById('registrationError');
            const archiveInfo = document.getElementById('archiveInfo');
            const summaryPreview = document.getElementById('summaryPreview');
            const summaryContent = document.getElementById('summaryContent');
            const summaryWarning = document.getElementById('summaryWarning');
            const warningMessage = document.getElementById('warningMessage');
            const submitBtn = document.getElementById('submitBtn');

            let selectedArchive = null;

            // Operator selection handler
            operatorSelect.addEventListener('change', function() {
                const selectedId = this.value;
                const operator = operatorData.find(op => op.id == selectedId);

                if (operator) {
                    operatorInfo.innerHTML = `
                    <div class="flex items-start">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                            <span class="font-semibold text-blue-600">${operator.initial}</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-800">${operator.name}</h4>
                            <div class="space-y-1 mt-1">
                                ${operator.department ? `<p class="text-sm text-gray-600">${operator.department}</p>` : ''}
                                ${operator.position ? `<p class="text-sm text-gray-600">${operator.position}</p>` : ''}
                                ${operator.nip ? `<p class="text-xs text-gray-500">NIP: ${operator.nip}</p>` : ''}
                                ${operator.phone ? `<p class="text-xs text-gray-500">Telp: ${operator.phone}</p>` : ''}
                            </div>
                        </div>
                    </div>
                `;

                    // Update summary
                    document.getElementById('summaryOperatorInitial').textContent = operator.initial;
                    document.getElementById('summaryOperatorName').textContent = operator.name;
                    document.getElementById('summaryOperatorDept').textContent = operator.department || '-';
                } else {
                    operatorInfo.innerHTML = `
                    <div class="text-center text-gray-500">
                        <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <p class="text-sm">Pilih operator untuk melihat detail</p>
                    </div>
                `;
                }

                updateSummary();
            });

            // Archive selection handler
            archiveSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];

                if (selectedOption.value) {
                    selectedArchive = {
                        type: selectedOption.dataset.type,
                        year: selectedOption.dataset.year,
                        start: parseInt(selectedOption.dataset.start),
                        end: parseInt(selectedOption.dataset.end),
                        status: selectedOption.dataset.status
                    };

                    // Show archive info
                    archiveInfo.classList.remove('hidden');
                    document.getElementById('archiveType').textContent = selectedArchive.type;
                    document.getElementById('archiveBookYear').textContent =
                        `Buku ${selectedOption.text.split(' - ')[1]?.split('(')[0] || ''}`;
                    document.getElementById('archiveRange').textContent =
                        `${selectedArchive.start} - ${selectedArchive.end}`;
                    document.getElementById('totalArchives').textContent = selectedArchive.end -
                        selectedArchive.start + 1;

                    // Set status badge
                    const statusBadge = document.getElementById('archiveStatus');
                    if (selectedArchive.status === 'available') {
                        statusBadge.className =
                            'inline-block px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full';
                        statusBadge.textContent = 'Tersedia';
                    } else if (selectedArchive.status === 'borrowed') {
                        statusBadge.className =
                            'inline-block px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full';
                        statusBadge.textContent = 'Dipinjam';
                    } else {
                        statusBadge.className =
                            'inline-block px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full';
                        statusBadge.textContent = 'Hilang';
                    }

                    // Show registration range
                    regRangeInfo.classList.remove('hidden');
                    validRangeSpan.textContent = `${selectedArchive.start} - ${selectedArchive.end}`;

                    // Validate registration number if already filled
                    if (regNumberInput.value) {
                        validateRegistrationNumber();
                    }

                    // Update summary
                    document.getElementById('summaryArchiveType').textContent = selectedArchive.type;
                    document.getElementById('summaryBookYear').textContent =
                        `${selectedOption.text.split(' - ')[1]?.split('(')[0] || ''}`;
                    document.getElementById('summaryArchiveStatus').textContent = statusBadge.textContent;
                    document.getElementById('summaryArchiveStatus').className = statusBadge.className;

                } else {
                    selectedArchive = null;
                    archiveInfo.classList.add('hidden');
                    regRangeInfo.classList.add('hidden');
                    regError.classList.add('hidden');
                }

                updateSummary();
            });

            // Registration number validation
            regNumberInput.addEventListener('input', validateRegistrationNumber);

            function validateRegistrationNumber() {
                if (!selectedArchive || !regNumberInput.value) {
                    regError.classList.add('hidden');
                    return;
                }

                const regNumber = parseInt(regNumberInput.value);
                const isValid = regNumber >= selectedArchive.start && regNumber <= selectedArchive.end;

                if (isValid) {
                    regError.classList.add('hidden');
                    regNumberInput.classList.remove('border-red-300', 'focus:border-red-500', 'focus:ring-red-500');
                    regNumberInput.classList.add('border-green-300', 'focus:border-green-500',
                        'focus:ring-green-500');
                } else {
                    regError.classList.remove('hidden');
                    regError.textContent =
                        `Nomor registrasi harus antara ${selectedArchive.start} dan ${selectedArchive.end}`;
                    regNumberInput.classList.add('border-red-300', 'focus:border-red-500', 'focus:ring-red-500');
                    regNumberInput.classList.remove('border-green-300', 'focus:border-green-500',
                        'focus:ring-green-500');
                }

                // Update summary
                document.getElementById('summaryRegNumber').textContent = regNumberInput.value || '-';
                updateSummary();
            }

            // Real-time form validation for summary
            const formInputs = document.querySelectorAll('input, select, textarea');
            formInputs.forEach(input => {
                input.addEventListener('input', updateSummary);
                input.addEventListener('change', updateSummary);
            });

            function updateSummary() {
                // Check if all required fields have values
                const hasOperator = operatorSelect.value !== '';
                const hasArchive = archiveSelect.value !== '';
                const hasRegNumber = regNumberInput.value.trim() !== '';
                const hasRelatedName = document.querySelector('[name="related_name"]').value.trim() !== '';
                const hasPurpose = document.querySelector('[name="purpose"]').value.trim() !== '';
                const hasBorrowedDate = document.querySelector('[name="borrowed_date"]').value !== '';

                const allRequiredFilled = hasOperator && hasArchive && hasRegNumber &&
                    hasRelatedName && hasPurpose && hasBorrowedDate;

                // Update summary content visibility
                if (allRequiredFilled) {
                    summaryContent.classList.remove('hidden');
                    summaryPreview.querySelector('.text-center').classList.add('hidden');

                    // Update summary values
                    document.getElementById('summaryRelatedName').textContent =
                        document.querySelector('[name="related_name"]').value;
                    document.getElementById('summaryBorrowedDate').textContent =
                        document.querySelector('[name="borrowed_date"]').value;
                    document.getElementById('summaryPurpose').textContent =
                        document.querySelector('[name="purpose"]').value;

                    // Check for warnings
                    let warnings = [];

                    // Check if registration number is valid
                    if (selectedArchive && regNumberInput.value) {
                        const regNumber = parseInt(regNumberInput.value);
                        if (regNumber < selectedArchive.start || regNumber > selectedArchive.end) {
                            warnings.push('Nomor registrasi di luar rentang yang valid');
                        }
                    }

                    // Check if archive is not available
                    if (selectedArchive && selectedArchive.status !== 'available') {
                        warnings.push('Arsip tidak dalam status "Tersedia"');
                    }

                    // Show warnings if any
                    if (warnings.length > 0) {
                        summaryWarning.classList.remove('hidden');
                        warningMessage.textContent = warnings.join(', ');
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    } else {
                        summaryWarning.classList.add('hidden');
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }

                } else {
                    summaryContent.classList.add('hidden');
                    summaryPreview.querySelector('.text-center').classList.remove('hidden');
                    summaryWarning.classList.add('hidden');
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }

            // Initial update
            updateSummary();
        });
    </script>
@endsection
