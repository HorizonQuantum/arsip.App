@extends('layouts.app-admin')

@section('title', 'Daftar Arsip')
@section('page-title', 'Manajemen Arsip')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-blue-800 bg-clip-text text-transparent">
                    Daftar Arsip
                </h1>
                <p class="text-gray-600 mt-1">Manajemen semua buku arsip dalam sistem</p>
            </div>
            <div class="mt-4 md:mt-0 flex space-x-2">
                <a href="{{ route('admin.archives.create') }}"
                    class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Arsip Baru
                </a>
            </div>
        </div>

        <!-- Search & Filter Section -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <form method="GET" action="{{ route('admin.archives.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Search -->
                    <div class="lg:col-span-2">
                        <label class="form-label">Pencarian</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari berdasarkan nomor buku, lokasi, jenis arsip..."
                            class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400">
                    </div>

                    <!-- Jenis Arsip Filter -->
                    <div>
                        <label class="form-label">Jenis Arsip</label>
                        <select name="archive_type_id"
                            class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400">
                            <option value="all" {{ request('archive_type_id') == 'all' ? 'selected' : '' }}>Semua Jenis
                            </option>
                            @foreach ($archiveTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ request('archive_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="form-label">Status</label>
                        <select name="status"
                            class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400">
                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia
                            </option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam
                            </option>
                            <option value="missing" {{ request('status') == 'missing' ? 'selected' : '' }}>Hilang</option>
                        </select>
                    </div>

                    <!-- Tahun Filter -->
                    <div>
                        <label class="form-label">Tahun</label>
                        <select name="year"
                            class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400">
                            <option value="all" {{ request('year') == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Lokasi Filter -->
                    <div>
                        <label class="form-label">Lokasi</label>
                        <select name="location"
                            class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400">
                            <option value="all" {{ request('location') == 'all' ? 'selected' : '' }}>Semua Lokasi
                            </option>
                            @foreach ($locations as $location)
                                <option value="{{ $location }}"
                                    {{ request('location') == $location ? 'selected' : '' }}>
                                    {{ $location }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort By -->
                    <div>
                        <label class="form-label mb-1 block">Urutkan</label>
                        <select name="sort"
                            class="w-full h-11 px-4 bg-white border border-gray-300 rounded-xl
               text-gray-700
               focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400
               transition">
                            <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Terbaru
                            </option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                            <option value="year_desc" {{ request('sort') == 'year_desc' ? 'selected' : '' }}>Tahun ↓
                            </option>
                            <option value="year_asc" {{ request('sort') == 'year_asc' ? 'selected' : '' }}>Tahun ↑</option>
                            <option value="book_number" {{ request('sort') == 'book_number' ? 'selected' : '' }}>No. Buku
                            </option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="lg:col-span-2 flex items-end gap-3">
                        <button type="submit"
                            class="w-full h-11 rounded-xl bg-blue-600 text-white font-medium
               flex items-center justify-center
               hover:bg-blue-700 active:scale-[0.98]
               transition">
                            <i class="fas fa-search mr-2"></i> Terapkan
                        </button>

                        <a href="{{ route('admin.archives.index') }}"
                            class="w-full h-11 rounded-xl border border-gray-300 text-gray-700 font-medium
               flex items-center justify-center
               hover:bg-gray-100 active:scale-[0.98]
               transition">
                            <i class="fas fa-redo mr-2"></i> Reset
                        </a>
                    </div>

                    <!-- Quick Check Availability -->
                    <div>
                        <label class="form-label mb-1 block">Cek No. Registrasi</label>
                        <button type="button" onclick="showCheckAvailabilityModal()"
                            class="w-full h-11 rounded-xl bg-emerald-600 text-white font-medium
               flex items-center justify-center
               hover:bg-emerald-700 active:scale-[0.98]
               transition">
                            <i class="fas fa-check mr-2"></i> Cek
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <!-- Table Section -->
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-lg">
            <!-- Table Header -->
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-gray-100">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Daftar Buku Arsip
                    </h2>
                    <div class="text-sm text-gray-600">
                        Total: <span class="font-medium">{{ $archiveBooks->total() }}</span> buku
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            @if ($archiveBooks->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Tidak ada buku arsip</h3>
                    <p class="mt-1 text-gray-500">Mulai dengan menambahkan buku arsip baru.</p>
                    <div class="mt-6">
                        <a href="{{ route('admin.archives.create') }}" class="btn-primary">
                            <i class="fas fa-plus mr-2"></i> Tambah Arsip Baru
                        </a>
                    </div>
                </div>
            @else
                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jenis & Buku Arsip</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tahun & Rentang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Lokasi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Terakhir Dipinjam</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($archiveBooks as $index => $archive)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ ($archiveBooks->currentPage() - 1) * $archiveBooks->perPage() + $index + 1 }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $archive->archiveType->name }}</div>
                                                <div class="text-sm text-gray-500">Buku {{ $archive->book_number }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $archive->year }}</div>
                                        <div class="text-xs text-gray-500 font-mono">
                                            {{ $archive->start_registration_number }} -
                                            {{ $archive->end_registration_number }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Total:
                                            {{ $archive->end_registration_number - $archive->start_registration_number + 1 }}
                                            arsip
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusColors = [
                                                'available' => 'bg-green-100 text-green-800 border-green-200',
                                                'borrowed' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                'missing' => 'bg-red-100 text-red-800 border-red-200',
                                            ];

                                            $statusTexts = [
                                                'available' => 'Tersedia',
                                                'borrowed' => 'Dipinjam',
                                                'missing' => 'Hilang',
                                            ];
                                        @endphp
                                        <span
                                            class="px-3 py-1.5 text-xs font-medium rounded-full border {{ $statusColors[$archive->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $statusTexts[$archive->status] ?? $archive->status }}
                                        </span>
                                        @if ($archive->missing_since)
                                            <div class="text-xs text-gray-500 mt-1">
                                                Hilang sejak: {{ $archive->missing_since->format('d M Y') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $archive->location ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($archive->loanRequests->isNotEmpty())
                                            @php
                                                $latestBorrow = $archive->loanRequests->first();
                                            @endphp
                                            <div class="text-sm text-gray-900">
                                                {{ $latestBorrow->created_at->format('d M Y') }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                Oleh: {{ $latestBorrow->operator->name }}
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-500">Belum pernah dipinjam</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('admin.archives.show', $archive->id) }}"
                                                class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors duration-200"
                                                title="Detail">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('admin.archives.edit', $archive->id) }}"
                                                class="text-green-600 hover:text-green-800 p-1.5 rounded-lg hover:bg-green-50 transition-colors duration-200"
                                                title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            <button type="button"
                                                onclick="showUpdateStatusModal({{ $archive->id }}, '{{ $archive->status }}')"
                                                class="text-yellow-600 hover:text-yellow-800 p-1.5 rounded-lg hover:bg-yellow-50 transition-colors duration-200"
                                                title="Ubah Status">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            @if ($archive->status != 'borrowed' && !$archive->loanRequests()->exists())
                                                <button type="button"
                                                    onclick="confirmDelete({{ $archive->id }}, '{{ $archive->archiveType->name }} - Buku {{ $archive->book_number }}/{{ $archive->year }}')"
                                                    class="text-red-600 hover:text-red-800 p-1.5 rounded-lg hover:bg-red-50 transition-colors duration-200"
                                                    title="Hapus">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($archiveBooks->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        <div class="flex flex-col md:flex-row md:items-center justify-between">
                            <div class="text-sm text-gray-600 mb-4 md:mb-0">
                                Menampilkan <span
                                    class="font-medium">{{ $archiveBooks->firstItem() }}-{{ $archiveBooks->lastItem() }}</span>
                                dari <span class="font-medium">{{ $archiveBooks->total() }}</span> buku arsip
                            </div>
                            <div class="flex items-center space-x-2">
                                {{ $archiveBooks->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Modal untuk Cek Ketersediaan -->
    <div id="checkAvailabilityModal"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Cek Ketersediaan Arsip
                </h3>

                <form id="checkAvailabilityForm">
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">Nomor Registrasi <span class="text-red-600">*</span></label>
                            <input type="number" id="checkRegNumber"
                                class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400"
                                placeholder="Masukkan nomor registrasi" required>
                        </div>

                        <div>
                            <label class="form-label">Jenis Arsip (Opsional)</label>
                            <select id="checkArchiveType"
                                class="relative w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300 placeholder-gray-400">
                                <option value="">Semua Jenis</option>
                                @foreach ($archiveTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>

                <div id="checkResults" class="mt-6 hidden">
                    <h4 class="font-medium text-gray-800 mb-2">Hasil Pencarian:</h4>
                    <div id="resultsContent" class="space-y-3"></div>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 rounded-b-xl flex justify-end gap-3">
                <button type="button" onclick="closeCheckAvailabilityModal()"
                    class="h-11 px-5 rounded-xl border border-gray-300 text-gray-700 font-medium
               hover:bg-gray-100 active:scale-[0.98]
               transition">
                    Batal
                </button>

                <button type="button" onclick="checkAvailability()"
                    class="h-11 px-5 rounded-xl bg-blue-600 text-white font-medium
               hover:bg-blue-700 active:scale-[0.98]
               transition">
                    Cek Ketersediaan
                </button>
            </div>

        </div>
    </div>

    <!-- Modal untuk Update Status -->
    <div id="updateStatusModal"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
            <form id="updateStatusForm">
                @csrf
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Ubah Status Arsip</h3>

                    <div class="mb-4">
                        <label class="form-label">Status Baru <span class="text-red-600">*</span></label>
                        <select id="newStatus" class="form-input" required>
                            <option value="available">Tersedia</option>
                            <option value="borrowed">Dipinjam</option>
                            <option value="missing">Hilang</option>
                        </select>
                    </div>

                    <div id="missingDateField" class="mb-4 hidden">
                        <label class="form-label">Tanggal Hilang</label>
                        <input type="date" id="missingSince" class="form-input" value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea id="statusNotes" rows="3" class="form-input" placeholder="Tambahkan catatan..."></textarea>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end space-x-2">
                    <button type="button" onclick="closeUpdateStatusModal()" class="btn-secondary">
                        Batal
                    </button>
                    <button type="button" onclick="submitStatusUpdate()" class="btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Modal untuk update status
            const newStatusSelect = document.getElementById('newStatus');
            const missingDateField = document.getElementById('missingDateField');

            newStatusSelect.addEventListener('change', function() {
                if (this.value === 'missing') {
                    missingDateField.classList.remove('hidden');
                } else {
                    missingDateField.classList.add('hidden');
                }
            });
        });

        let currentArchiveId = null;
        let currentArchiveStatus = null;

        function showCheckAvailabilityModal() {
            document.getElementById('checkAvailabilityModal').classList.remove('hidden');
            document.getElementById('checkResults').classList.add('hidden');
            document.getElementById('resultsContent').innerHTML = '';
            document.getElementById('checkRegNumber').value = '';
            document.getElementById('checkArchiveType').value = '';
        }

        function closeCheckAvailabilityModal() {
            document.getElementById('checkAvailabilityModal').classList.add('hidden');
        }

        function showUpdateStatusModal(archiveId, currentStatus) {
            currentArchiveId = archiveId;
            currentArchiveStatus = currentStatus;

            const form = document.getElementById('updateStatusForm');
            const newStatusSelect = document.getElementById('newStatus');
            const missingDateField = document.getElementById('missingDateField');

            // Set current status
            newStatusSelect.value = currentStatus;

            // Show/hide missing date field
            if (currentStatus === 'missing') {
                missingDateField.classList.remove('hidden');
            } else {
                missingDateField.classList.add('hidden');
            }

            document.getElementById('updateStatusModal').classList.remove('hidden');
        }

        function closeUpdateStatusModal() {
            document.getElementById('updateStatusModal').classList.add('hidden');
            currentArchiveId = null;
            currentArchiveStatus = null;
        }

        function checkAvailability() {
            const regNumber = document.getElementById('checkRegNumber').value;
            const archiveTypeId = document.getElementById('checkArchiveType').value;

            if (!regNumber) {
                alert('Silakan masukkan nomor registrasi.');
                return;
            }

            fetch('/admin/archives/check-availability', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        registration_number: regNumber,
                        archive_type_id: archiveTypeId || null
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const resultsDiv = document.getElementById('resultsContent');
                    resultsDiv.innerHTML = '';

                    if (data.success) {
                        document.getElementById('checkResults').classList.remove('hidden');

                        if (data.data.length === 0) {
                            resultsDiv.innerHTML = `
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex">
                                <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-red-800">Arsip tidak ditemukan</p>
                                    <p class="text-sm text-red-600">Nomor registrasi ${regNumber} tidak ditemukan dalam sistem.</p>
                                </div>
                            </div>
                        </div>
                    `;
                        } else {
                            data.data.forEach(archive => {
                                const statusColor = archive.status === 'available' ? 'green' :
                                    archive.status === 'borrowed' ? 'blue' : 'red';

                                resultsDiv.innerHTML += `
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h5 class="font-medium text-gray-800">${archive.archive_type}</h5>
                                        <p class="text-sm text-gray-600">${archive.full_book}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-medium bg-${statusColor}-100 text-${statusColor}-800 rounded-full">
                                        ${archive.status_text}
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-sm">
                                    <div>
                                        <span class="text-gray-600">Lokasi:</span>
                                        <span class="font-medium">${archive.location || '-'}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Rentang:</span>
                                        <span class="font-medium">${archive.registration_range}</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <a href="/admin/archives/${archive.id}" class="text-sm text-blue-600 hover:text-blue-800">
                                        Lihat detail →
                                    </a>
                                </div>
                            </div>
                        `;
                            });
                        }
                    } else {
                        resultsDiv.innerHTML = `
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex">
                            <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-red-800">Error</p>
                                <p class="text-sm text-red-600">${data.message}</p>
                            </div>
                        </div>
                    </div>
                `;
                        document.getElementById('checkResults').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memeriksa ketersediaan.');
                });
        }

        function submitStatusUpdate() {
            const newStatus = document.getElementById('newStatus').value;
            const notes = document.getElementById('statusNotes').value;
            const missingSince = document.getElementById('missingSince').value;

            fetch(`/admin/archives/${currentArchiveId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: newStatus,
                        notes: notes,
                        missing_since: newStatus === 'missing' ? missingSince : null
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Status berhasil diperbarui.');
                        location.reload();
                    } else {
                        alert('Terjadi kesalahan: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memperbarui status.');
                });
        }

        function confirmDelete(archiveId, archiveName) {
            if (confirm(
                    `Apakah Anda yakin ingin menghapus arsip:\n"${archiveName}"?\n\nTindakan ini tidak dapat dibatalkan.`
                )) {
                fetch(`/admin/archives/${archiveId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                            location.reload();
                        } else {
                            alert('Terjadi kesalahan saat menghapus arsip.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menghapus arsip.');
                    });
            }
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const modals = ['checkAvailabilityModal', 'updateStatusModal'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (event.target === modal) {
                    if (modalId === 'checkAvailabilityModal') closeCheckAvailabilityModal();
                    if (modalId === 'updateStatusModal') closeUpdateStatusModal();
                }
            });
        });
    </script>
@endsection
