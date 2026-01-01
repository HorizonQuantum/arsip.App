{{-- resources/views/operator/loan-request-create.blade.php --}}
@extends('layouts.app')

@section('title', 'Request Peminjaman Arsip')
@section('page-title', 'Sistem Arsip Digital - Operator')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-gray-50 to-blue-50">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60"
            xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC"
            fill-opacity="0.05"%3E%3Cpath
            d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"
            /%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

        @include('components.navbar-operator')

        <!-- Notification Toast Container -->
        <div class="fixed top-4 right-4 z-50 space-y-3 max-w-sm w-full">
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition:enter="transform ease-out duration-300 transition"
                    x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                    x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="bg-gradient-to-r from-teal-50 to-green-50 border-l-4 border-teal-500 rounded-r-lg shadow-lg overflow-hidden">
                    <div class="p-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3 w-0 flex-1">
                                <p class="text-sm font-medium text-teal-800">Berhasil!</p>
                                <p class="mt-1 text-sm text-teal-700">{{ session('success') }}</p>
                            </div>
                            <div class="ml-4 flex-shrink-0 flex">
                                <button @click="show = false"
                                    class="inline-flex text-teal-400 hover:text-teal-500 focus:outline-none">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition:enter="transform ease-out duration-300 transition"
                    x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                    x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="bg-gradient-to-r from-red-50 to-orange-50 border-l-4 border-red-500 rounded-r-lg shadow-lg overflow-hidden">
                    <div class="p-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3 w-0 flex-1">
                                <p class="text-sm font-medium text-red-800">Error!</p>
                                <p class="mt-1 text-sm text-red-700">{{ session('error') }}</p>
                            </div>
                            <div class="ml-4 flex-shrink-0 flex">
                                <button @click="show = false"
                                    class="inline-flex text-red-400 hover:text-red-500 focus:outline-none">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <main class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-10">
                <h1
                    class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent mb-3">
                    Request Peminjaman Arsip
                </h1>
                <p class="text-gray-600 max-w-2xl">
                    Formulir pengajuan peminjaman arsip dari gudang penyimpanan.
                    Request akan dikirim ke Admin via notifikasi WhatsApp.
                </p>
            </div>

            <!-- Form Card -->
            <div class="relative group mb-8">
                <div
                    class="absolute -inset-1 bg-gradient-to-r from-blue-400 to-teal-400 rounded-2xl blur opacity-20 group-hover:opacity-30 transition duration-700">
                </div>
                <div class="relative bg-white/95 backdrop-blur-sm rounded-2xl shadow-soft-xl border border-gray-100/50 p-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Formulir Peminjaman
                    </h2>

                    <form method="POST" action="{{ route('operator.loan-requests.store') }}" class="space-y-6"
                        id="loanRequestForm">
                        @csrf

                        <!-- Row 1 -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    <span class="text-red-500">*</span> Jenis Arsip
                                </label>
                                <div class="relative group/input">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg blur opacity-0 group-hover/input:opacity-20 transition duration-700">
                                    </div>
                                    <select name="archive_type_id" id="archive_type_id" required
                                        class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300">
                                        <option value="">Pilih jenis arsip</option>
                                        @foreach ($archiveTypes as $type)
                                            <option value="{{ $type->id }}"
                                                {{ old('archive_type_id') == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }} ({{ $type->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('archive_type_id')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    <span class="text-red-500">*</span> Nomor Registrasi
                                </label>
                                <div class="relative group/input">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg blur opacity-0 group-hover/input:opacity-20 transition duration-700">
                                    </div>
                                    <input type="number" name="registration_number" id="registration_number" required
                                        min="1" value="{{ old('registration_number') }}"
                                        class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                        placeholder="Contoh: 128">
                                </div>
                                @error('registration_number')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 2 -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    <span class="text-red-500">*</span> Tahun Pembukuan
                                </label>
                                <div class="relative group/input">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg blur opacity-0 group-hover/input:opacity-20 transition duration-700">
                                    </div>
                                    <select name="year" id="year" required
                                        class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300">
                                        <option value="">Pilih tahun</option>
                                        @foreach ($years as $yearItem)
                                            <option value="{{ $yearItem->year }}"
                                                {{ old('year') == $yearItem->year ? 'selected' : '' }}>
                                                {{ $yearItem->year }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('year')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    Nomor Buku (Otomatis/Opsional)
                                </label>
                                <div class="relative group/input">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg blur opacity-0 group-hover/input:opacity-20 transition duration-700">
                                    </div>
                                    <input type="text" name="book_number" id="book_number" readonly
                                        class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400 bg-gray-50"
                                        placeholder="Akan terisi otomatis">
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Berdasarkan sistem pembukuan (rentang 150 per buku)
                                </p>
                            </div>
                        </div>

                        <!-- Row 3 -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    <span class="text-red-500">*</span> Nama Terkait
                                </label>
                                <div class="relative group/input">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg blur opacity-0 group-hover/input:opacity-20 transition duration-700">
                                    </div>
                                    <input type="text" name="related_name" id="related_name" required
                                        value="{{ old('related_name') }}"
                                        class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                        placeholder="Nama lengkap pemilik arsip">
                                </div>
                                @error('related_name')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    Status Arsip
                                </label>
                                <div id="archiveStatus" class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg">
                                    <span class="text-gray-500">Pilih jenis arsip dan nomor registrasi terlebih
                                        dahulu</span>
                                </div>
                            </div>
                        </div>

                        <!-- Textarea -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                Keterangan / Keperluan
                            </label>
                            <div class="relative group/input">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg blur opacity-0 group-hover/input:opacity-20 transition duration-700">
                                </div>
                                <textarea name="purpose" rows="3"
                                    class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400 resize-none"
                                    placeholder="Jelaskan keperluan peminjaman arsip ini...">{{ old('purpose') }}</textarea>
                            </div>
                            @error('purpose')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Info Box -->
                        <div
                            class="bg-gradient-to-r from-blue-50/50 to-teal-50/50 border border-blue-200/50 rounded-xl p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <h4 class="font-medium text-blue-800 mb-1">Proses Peminjaman</h4>
                                    <ul class="text-sm text-blue-700 space-y-1">
                                        <li class="flex items-center">
                                            <div class="w-1.5 h-1.5 bg-blue-400 rounded-full mr-2"></div>
                                            <span>Request dikirim ke Admin via WhatsApp</span>
                                        </li>
                                        <li class="flex items-center">
                                            <div class="w-1.5 h-1.5 bg-teal-400 rounded-full mr-2"></div>
                                            <span>Admin mencari arsip di gudang penyimpanan</span>
                                        </li>
                                        <li class="flex items-center">
                                            <div class="w-1.5 h-1.5 bg-purple-400 rounded-full mr-2"></div>
                                            <span>Status dapat dipantau di menu "Arsip Dipinjam"</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submitBtn"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 transition-all duration-300 shadow-md hover:shadow-xl transform hover:-translate-y-0.5 active:scale-95">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                                Kirim Request ke Admin
                            </span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Archive Info Card -->
            <div id="archiveInfo" class="hidden relative group mb-8">
                <div
                    class="absolute -inset-1 bg-gradient-to-r from-green-400 to-teal-400 rounded-2xl blur opacity-20 group-hover:opacity-30 transition duration-700">
                </div>
                <div
                    class="relative bg-white/95 backdrop-blur-sm rounded-2xl shadow-soft-xl border border-gray-100/50 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Informasi Arsip
                    </h3>
                    <div id="archiveDetails" class="space-y-3">
                        <!-- Details will be populated by JavaScript -->
                    </div>
                </div>
            </div>

            <!-- Quick Guide -->
            <div class="relative group">
                <div
                    class="absolute -inset-1 bg-gradient-to-r from-teal-500 to-green-500 rounded-2xl blur opacity-0 group-hover:opacity-25 transition duration-700">
                </div>
                <div class="relative bg-white/95 backdrop-blur-sm rounded-2xl border border-gray-100/50 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Panduan Singkat
                    </h3>

                    <div class="space-y-5">
                        <div class="flex items-start space-x-4 group/step hover:scale-[1.02] transition duration-300">
                            <div class="relative flex-shrink-0">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full blur opacity-0 group-hover/step:opacity-30 transition duration-300">
                                </div>
                                <div
                                    class="relative w-10 h-10 bg-gradient-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center shadow-inner transition duration-300 group-hover/step:scale-110">
                                    <span class="text-blue-600 font-bold">1</span>
                                </div>
                            </div>
                            <div>
                                <p
                                    class="text-sm font-medium text-gray-800 group-hover/step:text-blue-600 transition duration-300">
                                    Isi Form Lengkap</p>
                                <p class="text-xs text-gray-600 mt-1">Pastikan data arsip sesuai dengan dokumen fisik</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 group/step hover:scale-[1.02] transition duration-300">
                            <div class="relative flex-shrink-0">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-teal-500 to-teal-600 rounded-full blur opacity-0 group-hover/step:opacity-30 transition duration-300">
                                </div>
                                <div
                                    class="relative w-10 h-10 bg-gradient-to-br from-teal-100 to-teal-200 rounded-full flex items-center justify-center shadow-inner transition duration-300 group-hover/step:scale-110">
                                    <span class="text-teal-600 font-bold">2</span>
                                </div>
                            </div>
                            <div>
                                <p
                                    class="text-sm font-medium text-gray-800 group-hover/step:text-teal-600 transition duration-300">
                                    Cek Ketersediaan</p>
                                <p class="text-xs text-gray-600 mt-1">Sistem akan mengecek status arsip secara otomatis</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 group/step hover:scale-[1.02] transition duration-300">
                            <div class="relative flex-shrink-0">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full blur opacity-0 group-hover/step:opacity-30 transition duration-300">
                                </div>
                                <div
                                    class="relative w-10 h-10 bg-gradient-to-br from-purple-100 to-purple-200 rounded-full flex items-center justify-center shadow-inner transition duration-300 group-hover/step:scale-110">
                                    <span class="text-purple-600 font-bold">3</span>
                                </div>
                            </div>
                            <div>
                                <p
                                    class="text-sm font-medium text-gray-800 group-hover/step:text-purple-600 transition duration-300">
                                    Kirim Request</p>
                                <p class="text-xs text-gray-600 mt-1">Notifikasi akan dikirim ke Admin via WhatsApp</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        .shadow-soft-xl {
            box-shadow: 0 20px 27px 0 rgba(0, 0, 0, 0.05);
        }

        .border-gray-100\/50 {
            border-color: rgba(243, 244, 246, 0.5);
        }

        .bg-white\/95 {
            background-color: rgba(255, 255, 255, 0.95);
        }

        .backdrop-blur-sm {
            backdrop-filter: blur(8px);
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const archiveTypeSelect = document.getElementById('archive_type_id');
            const yearSelect = document.getElementById('year');
            const regNumberInput = document.getElementById('registration_number');
            const bookNumberInput = document.getElementById('book_number');
            const relatedNameInput = document.getElementById('related_name');
            const archiveStatusDiv = document.getElementById('archiveStatus');
            const archiveInfoDiv = document.getElementById('archiveInfo');
            const archiveDetailsDiv = document.getElementById('archiveDetails');
            const submitBtn = document.getElementById('submitBtn');
            const loanRequestForm = document.getElementById('loanRequestForm');

            // Data untuk debugging
            const archiveTypesData = {!! $archiveTypes->map(function ($type) {
                    return [
                        'id' => $type->id,
                        'name' => $type->name,
                        'code' => $type->code,
                    ];
                })->values()->toJson() !!};

            console.log('Archive Types Data:', archiveTypesData);

            // Fungsi untuk mendapatkan kode arsip dari select
            function getArchiveTypeCode() {
                const selectedId = archiveTypeSelect.value;
                if (!selectedId) return '';

                const type = archiveTypesData.find(t => t.id == selectedId);
                return type ? type.code : '';
            }

            // Calculate book number based on registration number
            function calculateBookNumber(regNumber) {
                if (!regNumber || regNumber < 1) return '';

                const bookNum = Math.ceil(regNumber / 150);
                const archiveTypeCode = getArchiveTypeCode();
                const year = yearSelect.value;

                // Format yang sesuai dengan database: KK-2023-001, AL-2023-001
                if (archiveTypeCode && year) {
                    return `${archiveTypeCode}-${year}-${String(bookNum).padStart(3, '0')}`;
                }

                return "B-" + String(bookNum).padStart(3, '0');
            }

            // Update book number when registration number changes
            regNumberInput.addEventListener('input', function() {
                const regNumber = parseInt(this.value);
                if (regNumber && regNumber >= 1) {
                    bookNumberInput.value = calculateBookNumber(regNumber);
                } else {
                    bookNumberInput.value = '';
                }
            });

            // Check archive availability
            function checkArchiveAvailability() {
                const archiveTypeId = archiveTypeSelect.value;
                const year = yearSelect.value;
                const regNumber = regNumberInput.value;

                if (!archiveTypeId || !year || !regNumber) {
                    archiveStatusDiv.innerHTML =
                        '<span class="text-gray-500">Pilih jenis arsip, tahun, dan nomor registrasi terlebih dahulu</span>';
                    archiveInfoDiv.classList.add('hidden');
                    enableSubmitButton();
                    return;
                }

                // Update book number display
                const calculatedBookNumber = calculateBookNumber(regNumber);
                if (calculatedBookNumber) {
                    bookNumberInput.value = calculatedBookNumber;
                }

                // Show loading
                archiveStatusDiv.innerHTML = `
            <div class="flex items-center">
                <svg class="animate-spin w-4 h-4 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-gray-600">Mengecek ketersediaan buku arsip...</span>
            </div>
        `;

                // Make AJAX request
                fetch('{{ route('operator.loan-requests.check') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            archive_type_id: parseInt(archiveTypeId),
                            registration_number: parseInt(regNumber),
                            year: parseInt(year)
                        })
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('API Response:', data);

                        if (data.error) {
                            archiveStatusDiv.innerHTML = `
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-red-600">${data.error}</span>
                        </div>
                    `;
                            archiveInfoDiv.classList.add('hidden');
                            enableSubmitButton();
                            return;
                        }

                        if (data.exists) {
                            const statusClass = data.book.status === 'available' ?
                                'bg-green-100 text-green-800' :
                                data.book.status === 'borrowed' ? 'bg-yellow-100 text-yellow-800' :
                                'bg-red-100 text-red-800';

                            archiveStatusDiv.innerHTML = `
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 ${data.book.status === 'available' ? 'text-green-600' : data.book.status === 'borrowed' ? 'text-yellow-600' : 'text-red-600'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                ${data.book.status === 'available' ? 
                                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>' :
                                  data.book.status === 'borrowed' ?
                                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>' :
                                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>'
                                }
                            </svg>
                            <div>
                                <span class="font-medium ${data.book.status === 'available' ? 'text-green-700' : data.book.status === 'borrowed' ? 'text-yellow-700' : 'text-red-700'}">
                                    Buku Arsip Ditemukan
                                </span>
                                <p class="text-sm text-gray-600 mt-1">Status: ${data.book.status_text}</p>
                            </div>
                        </div>
                    `;

                            // Show book details - TIDAK ADA data.archive LAGI
                            let detailsHtml = `
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500">Nomor Buku</p>
                                <p class="font-medium text-gray-800">${data.book.number}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Status Buku</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusClass}">
                                    ${data.book.status_text}
                                </span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Rentang No. Regis</p>
                                <p class="font-medium text-gray-800">${data.book.start} - ${data.book.end}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Lokasi</p>
                                <p class="font-medium text-gray-800">${data.book.location || 'Gudang Arsip'}</p>
                            </div>
                        </div>
                    `;

                            if (data.book.notes) {
                                detailsHtml += `
                            <div class="mt-3">
                                <p class="text-xs text-gray-500">Catatan</p>
                                <p class="text-sm text-gray-700">${data.book.notes}</p>
                            </div>
                        `;
                            }

                            if (data.book.status === 'missing' && data.book.missing_since) {
                                detailsHtml += `
                            <div class="mt-3 bg-red-50 border-l-4 border-red-400 p-3">
                                <p class="text-sm text-red-700">
                                    <strong>⚠ Buku Hilang:</strong> Dicatat hilang sejak ${data.book.missing_since}
                                </p>
                            </div>
                        `;
                            }

                            archiveDetailsDiv.innerHTML = detailsHtml;
                            archiveInfoDiv.classList.remove('hidden');

                            // TIDAK ADA auto-fill related name karena tidak ada data.archive.related_name
                            // User harus manual isi nama terkait

                            // Enable/disable submit button based on status
                            if (data.book.status === 'available') {
                                enableSubmitButton();
                            } else {
                                disableSubmitButton(`Buku ${data.book.status_text.toLowerCase()}`);
                            }

                        } else {
                            // Buku tidak ditemukan
                            archiveStatusDiv.innerHTML = `
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <div>
                                <span class="font-medium text-yellow-700">Buku Arsip Tidak Ditemukan</span>
                                <p class="text-sm text-gray-600 mt-1">${data.message}</p>
                            </div>
                        </div>
                    `;

                            // Show book info if available
                            if (data.book) {
                                const isCalculated = data.book.calculated || false;

                                let detailsHtml = `
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-700">${data.message}</p>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-xs text-gray-500">Buku Arsip</p>
                                        <p class="font-medium text-gray-800">${data.book.number}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Rentang No. Regis</p>
                                        <p class="font-medium text-gray-800">${data.book.start} - ${data.book.end}</p>
                                    </div>
                                </div>
                        `;

                                if (isCalculated) {
                                    detailsHtml += `
                                <div class="bg-blue-50 border-l-4 border-blue-400 p-3">
                                    <p class="text-sm text-blue-700">
                                        <strong>Info:</strong> Buku arsip akan dibuat otomatis
                                    </p>
                                </div>
                            `;
                                }

                                detailsHtml += `
                                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                                    <p class="text-sm text-yellow-700">
                                        <strong>Perhatian:</strong> Buku ini ${isCalculated ? 'belum tercatat dalam sistem' : 'tidak ditemukan'}. Pastikan dokumen fisik tersedia di gudang.
                                    </p>
                                </div>
                            </div>
                        `;

                                archiveDetailsDiv.innerHTML = detailsHtml;
                                archiveInfoDiv.classList.remove('hidden');
                            } else {
                                archiveInfoDiv.classList.add('hidden');
                            }

                            // Enable submit for new books
                            enableSubmitButton();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        archiveStatusDiv.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-red-600">Error: Gagal memeriksa ketersediaan. Silakan coba lagi.</span>
                    </div>
                `;
                        archiveInfoDiv.classList.add('hidden');
                        enableSubmitButton();
                    });
            }

            // Helper functions for button state
            function enableSubmitButton() {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.add('hover:from-blue-700', 'hover:to-blue-800', 'hover:shadow-xl',
                    'hover:-translate-y-0.5');
                submitBtn.title = '';
            }

            function disableSubmitButton(reason = '') {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('hover:from-blue-700', 'hover:to-blue-800', 'hover:shadow-xl',
                    'hover:-translate-y-0.5');
                if (reason) {
                    submitBtn.title = `Tidak dapat dipinjam: ${reason}`;
                }
            }

            // Trigger check when any of the required fields change
            archiveTypeSelect.addEventListener('change', function() {
                if (regNumberInput.value) {
                    const regNumber = parseInt(regNumberInput.value);
                    if (regNumber && regNumber >= 1) {
                        bookNumberInput.value = calculateBookNumber(regNumber);
                    }
                }
                checkArchiveAvailability();
            });

            yearSelect.addEventListener('change', function() {
                if (regNumberInput.value) {
                    const regNumber = parseInt(regNumberInput.value);
                    if (regNumber && regNumber >= 1) {
                        bookNumberInput.value = calculateBookNumber(regNumber);
                    }
                }
                checkArchiveAvailability();
            });

            regNumberInput.addEventListener('change', checkArchiveAvailability);

            // Form submission with loading state
            loanRequestForm.addEventListener('submit', function(e) {
                // Basic validation
                if (!archiveTypeSelect.value || !yearSelect.value || !regNumberInput.value || !
                    relatedNameInput.value) {
                    e.preventDefault();
                    alert('Harap lengkapi semua field yang wajib diisi!');
                    return;
                }

                // Show loading
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = `
            <svg class="animate-spin w-5 h-5 mr-2 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Mengirim Request...
        `;
                submitBtn.disabled = true;
            });

            // Check on page load if there are old values
            if (archiveTypeSelect.value && yearSelect.value && regNumberInput.value) {
                checkArchiveAvailability();
            }

            // Debug info
            console.log('Konsep Baru: Sistem berbasis BUKU (bukan arsip per individu)');
            console.log('1. Kartu Keluarga (KK) - 2023 - No. 128 → Cari buku: KK-2023-001');
            console.log('2. Kartu Keluarga (KK) - 2023 - No. 210 → Cari buku: KK-2023-002');
            console.log('3. Akta Lahir (AL) - 2023 - No. 165 → Cari buku: AL-2023-002');
        });
    </script>
@endsection