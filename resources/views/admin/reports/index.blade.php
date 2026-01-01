@extends('layouts.app-admin')

@section('title', 'Laporan Buku Arsip')
@section('page-title', 'Laporan Buku Arsip')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-blue-800 bg-clip-text text-transparent">
                    Laporan Buku Arsip
                </h1>
                <p class="text-gray-600 mt-1">Daftar semua buku arsip dengan status: tersedia, dipinjam, atau hilang</p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center space-x-3">
                <a href="{{ route('admin.reports.export.pdf', array_merge(request()->all(), ['type' => 'archive-books'])) }}"
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white font-medium rounded-lg hover:from-green-700 hover:to-green-800 transition-colors duration-200 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Download PDF
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Filter Laporan</h3>
            <form method="GET" action="{{ route('admin.reports.index') }}" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <!-- Tanggal Mulai -->
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date"
                            value="{{ request('start_date', date('Y-m-d', strtotime('-30 days'))) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                    </div>

                    <!-- Tanggal Selesai -->
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                        <input type="date" id="end_date" name="end_date"
                            value="{{ request('end_date', date('Y-m-d')) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                    </div>

                    <!-- Jenis Arsip -->
                    <div>
                        <label for="archive_type_id" class="block text-sm font-medium text-gray-700 mb-1">Jenis
                            Arsip</label>
                        <select id="archive_type_id" name="archive_type_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                            <option value="">Semua Jenis</option>
                            @foreach ($archiveTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ request('archive_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} ({{ $type->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Buku</label>
                        <select id="status" name="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-colors duration-200">
                            <option value="">Semua Status</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia
                            </option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam
                            </option>
                            <option value="missing" {{ request('status') == 'missing' ? 'selected' : '' }}>Hilang</option>
                        </select>
                    </div>

                    <!-- Button Actions -->
                    <div class="flex items-end space-x-2">
                        <button type="submit" id="filterBtn"
                            class="flex-1 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-colors duration-200">
                            Terapkan Filter
                        </button>
                        <a href="{{ route('admin.reports.index') }}"
                            class="px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Report Table -->
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-lg">
            <!-- Table Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex flex-col md:flex-row md:items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">Daftar Buku Arsip</h3>
                    <div class="mt-2 md:mt-0 text-sm text-gray-600">
                        Periode:
                        <span
                            class="font-medium">{{ \Carbon\Carbon::parse(request('start_date', date('Y-m-d', strtotime('-30 days'))))->translatedFormat('d F Y') }}
                            -
                            {{ \Carbon\Carbon::parse(request('end_date', date('Y-m-d')))->translatedFormat('d F Y') }}</span>
                        | Total: <span class="font-medium">{{ $archiveBooks->total() }}</span> buku
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Jenis Arsip</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No. Buku / Tahun</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Rentang Regis</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Lokasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Catatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Terakhir Update</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($archiveBooks as $index => $book)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ ($archiveBooks->currentPage() - 1) * $archiveBooks->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">{{ $book->archiveType->name ?? '-' }}</div>
                                    <div class="text-sm text-gray-500">{{ $book->archiveType->code ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">Buku {{ $book->book_number }}</div>
                                    <div class="text-sm text-gray-500">Tahun {{ $book->year }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">
                                        {{ $book->start_registration_number }} - {{ $book->end_registration_number }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $book->end_registration_number - $book->start_registration_number + 1 }} dokumen
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusClasses = [
                                            'available' => 'bg-green-100 text-green-800',
                                            'borrowed' => 'bg-yellow-100 text-yellow-800',
                                            'missing' => 'bg-red-100 text-red-800',
                                        ];
                                        $statusTexts = [
                                            'available' => 'Tersedia',
                                            'borrowed' => 'Dipinjam',
                                            'missing' => 'Hilang',
                                        ];
                                    @endphp
                                    <span
                                        class="px-2 py-1 text-xs font-medium {{ $statusClasses[$book->status] ?? 'bg-gray-100 text-gray-800' }} rounded-full">
                                        {{ $statusTexts[$book->status] ?? $book->status }}
                                    </span>

                                    @if ($book->status == 'borrowed')
                                        @php
                                            $activeLoan = $book
                                                ->loanRequests()
                                                ->where('status', 'approved')
                                                ->whereNull('returned_at')
                                                ->first();
                                        @endphp
                                        @if ($activeLoan)
                                            <div class="text-xs text-gray-600 mt-1">
                                                Oleh: {{ $activeLoan->operator->name ?? '-' }}
                                            </div>
                                        @endif
                                    @endif

                                    @if ($book->status == 'missing' && $book->missing_since)
                                        <div class="text-xs text-red-600 mt-1">
                                            Hilang sejak: {{ $book->missing_since->translatedFormat('d M Y') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $book->location ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ Str::limit($book->notes, 50) }}</div>
                                    @if ($book->loanRequests->count() > 0)
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $book->loanRequests->count() }}x dipinjam
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $book->updated_at->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">{{ $book->updated_at->format('H:i') }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="text-gray-400">
                                        <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="mt-2 text-lg font-medium">Tidak ada data</p>
                                        <p class="text-sm">Tidak ditemukan buku arsip dengan filter yang diterapkan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col md:flex-row md:items-center justify-between">
                    <div class="text-sm text-gray-600 mb-4 md:mb-0">
                        Menampilkan <span
                            class="font-medium">{{ $archiveBooks->firstItem() ?? 0 }}-{{ $archiveBooks->lastItem() ?? 0 }}</span>
                        dari <span class="font-medium">{{ $archiveBooks->total() }}</span> buku arsip
                    </div>
                    <div class="flex items-center space-x-2">
                        {{ $archiveBooks->appends(request()->except('page'))->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set default dates
            const today = new Date();
            const thirtyDaysAgo = new Date();
            thirtyDaysAgo.setDate(today.getDate() - 30);

            // Set default values if not set by request
            if (!document.getElementById('start_date').value) {
                document.getElementById('start_date').value = thirtyDaysAgo.toISOString().split('T')[0];
            }
            if (!document.getElementById('end_date').value) {
                document.getElementById('end_date').value = today.toISOString().split('T')[0];
            }

            // Filter button loading state
            document.getElementById('filterBtn').addEventListener('click', function() {
                const originalText = this.textContent;
                this.innerHTML = `
                <svg class="animate-spin h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses...
            `;
                this.disabled = true;

                // Submit the form
                document.getElementById('filterForm').submit();
            });

            // Export buttons loading state
            document.querySelectorAll('a[href*="export"]').forEach(link => {
                link.addEventListener('click', function(e) {
                    const button = this;
                    const originalText = button.textContent;

                    button.innerHTML = `
                    <svg class="animate-spin h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    `;
                    button.disabled = true;

                    // Reset button after 5 seconds (in case of error)
                    setTimeout(() => {
                        button.innerHTML = originalText;
                        button.disabled = false;
                    }, 5000);
                });
            });
        });

        // Date validation
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');

        startDate.addEventListener('change', function() {
            if (this.value && endDate.value && this.value > endDate.value) {
                endDate.value = this.value;
            }
        });

        endDate.addEventListener('change', function() {
            if (this.value && startDate.value && this.value < startDate.value) {
                startDate.value = this.value;
            }
        });

        // Real-time status counter update animation
        const stats = {
            total: {{ $totalBooks }},
            available: {{ $availableCount }},
            borrowed: {{ $borrowedCount }},
            missing: {{ $missingCount }}
        };

        // Animate counters if they were loaded with AJAX (future enhancement)
        function animateCounter(element, targetValue) {
            const duration = 1500;
            const startValue = 0;
            const startTime = performance.now();

            function updateCounter(currentTime) {
                const elapsedTime = currentTime - startTime;
                const progress = Math.min(elapsedTime / duration, 1);

                // Easing function for smooth animation
                const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                const currentValue = Math.floor(easeOutQuart * targetValue);

                element.textContent = currentValue.toLocaleString('id-ID');

                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                }
            }

            requestAnimationFrame(updateCounter);
        }

        // Initialize tooltips (if using tooltip library)
        const statusBadges = document.querySelectorAll('[data-status]');
        statusBadges.forEach(badge => {
        badge.addEventListener('mouseenter', function() {
            const status = this.getAttribute('data-status');
            const tooltip = this.querySelector('.status-tooltip') || this;

            // Add custom tooltip if needed
            if (!this.querySelector('.status-tooltip')) {
                const tooltipText = {
                    'available': 'Buku tersedia dan siap dipinjam',
                    'borrowed': 'Buku sedang dipinjam',
                    'missing': 'Buku dilaporkan hilang'
                };

                const tooltip = document.createElement('div');
                tooltip.className =
                    'absolute hidden bg-gray-900 text-white text-xs px-2 py-1 rounded -mt-8 ml-2';
                tooltip.textContent = tooltipText[status] || 'Status tidak diketahui';
                this.appendChild(tooltip);

                setTimeout(() => {
                    tooltip.classList.remove('hidden');
                    tooltip.classList.add('block');
                }, 100);
            }
        });

        badge.addEventListener('mouseleave', function() {
            const tooltip = this.querySelector('.status-tooltip');
            if (tooltip) {
                tooltip.classList.remove('block');
                tooltip.classList.add('hidden');
            }
        });
        });
        });

        // Filter form submission with validation
        document.getElementById('filterForm').addEventListener('submit', function(e) {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;

            if (startDate && endDate && startDate > endDate) {
                e.preventDefault();
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai');
                document.getElementById('start_date').focus();
                return false;
            }

            // Validate date range (max 1 year)
            if (startDate && endDate) {
                const start = new Date(startDate);
                const end = new Date(endDate);
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                if (diffDays > 365) {
                    e.preventDefault();
                    alert('Maksimal periode filter adalah 1 tahun (365 hari)');
                    return false;
                }
            }

            return true;
        });

        // Print functionality
        function printReport() {
            const originalContent = document.body.innerHTML;
            const reportContent = document.querySelector('.space-y-6').innerHTML;

            document.body.innerHTML = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Laporan Buku Arsip - {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .print-header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 20px; }
                    .print-header h1 { margin: 0; font-size: 24px; }
                    .print-header .periode { font-size: 14px; color: #666; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
                    th { background-color: #f5f5f5; }
                    .no-data { text-align: center; padding: 40px; color: #999; }
                    .footer { margin-top: 40px; text-align: right; font-size: 12px; color: #666; }
                    @media print {
                        @page { margin: 0.5cm; }
                        body { margin: 1cm; }
                    }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <h1>Laporan Buku Arsip</h1>
                    <div class="periode">
                        Periode: {{ \Carbon\Carbon::parse(request('start_date', date('Y-m-d', strtotime('-30 days'))))->translatedFormat('d F Y') }}
                        - {{ \Carbon\Carbon::parse(request('end_date', date('Y-m-d')))->translatedFormat('d F Y') }}
                    </div>
                </div>
                ${reportContent}
                <div class="footer">
                    Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
                </div>
            </body>
            </html>
        `;

            window.print();
            document.body.innerHTML = originalContent;
            location.reload(); // Reload to restore JavaScript functionality
        }
    </script>

    <style>
        /* Custom styles for better UX */
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: .5;
            }
        }

        /* Smooth hover effects */
        tr {
            transition: all 0.2s ease-in-out;
        }

        tr:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Loading skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        /* Custom scrollbar for table */
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }

        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>

@endsection
