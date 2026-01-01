@extends('layouts.app')

@section('title', 'Arsip Dipinjam')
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

        <!-- Main Content -->
        <main class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between">
                    <div>
                        <h1
                            class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent mb-2">
                            Arsip Sedang Dipinjam
                        </h1>
                        <p class="text-gray-600">
                            Daftar arsip yang sedang dipinjam oleh staff. Pantau status dan tenggat waktu pengembalian.
                        </p>
                    </div>
                </div>
            </div>

            <form method="GET" action="{{ route('operator.borrowed-old') }}">
                <div class="relative group mb-8">
                    <div
                        class="absolute -inset-1 bg-gradient-to-r from-blue-400 to-teal-400 rounded-2xl blur opacity-20 group-hover:opacity-30 transition duration-1000">
                    </div>
                    <div
                        class="relative bg-white/95 backdrop-blur-sm rounded-2xl shadow-soft-xl border border-gray-100/50 p-6">
                        <div class="grid md:grid-cols-5 gap-4">

                            <!-- Search Input -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Arsip</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" name="q" value="{{ request('q') }}"
                                        class="pl-10 w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300"
                                        placeholder="Cari nama atau nomor registrasi">
                                </div>
                            </div>

                            <!-- Jenis Arsip -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Arsip</label>
                                <select name="type"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300">
                                    <option value="">Semua Jenis</option>
                                    @foreach ($archiveTypes as $type)
                                        <option value="{{ $type->id }}" @selected(request('type') == $type->id)>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tahun -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                                <select name="year"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition-all duration-300">
                                    <option value="">Semua Tahun</option>
                                    @for ($y = now()->year; $y >= 2015; $y--)
                                        <option value="{{ $y }}" @selected(request('year') == $y)>{{ $y }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Tombol Submit -->
                            <div class="flex items-end">
                                <button type="submit"
                                    class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-teal-500 text-white font-medium rounded-lg hover:from-blue-600 hover:to-teal-600 focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 transition-all duration-300 shadow-md hover:shadow-lg">
                                    Cari Arsip
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </form>

            <!-- Main Table -->
            <div class="relative group">
                <div
                    class="absolute -inset-1 bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl blur opacity-0 group-hover:opacity-20 transition duration-500">
                </div>
                <div
                    class="relative bg-white/95 backdrop-blur-sm rounded-2xl border border-gray-100/50 overflow-hidden transition-all duration-300 group-hover:shadow-neon">
                    <!-- Table Header -->
                    <div class="px-6 py-4 border-b border-gray-100/50 bg-gradient-to-r from-gray-50 to-gray-100/50">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-800">Daftar Arsip Sedang Dipinjam</h2>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center">
                                            <span>Jenis Arsip</span>
                                            <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                            </svg>
                                        </div>
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nomor Registrasi
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tahun
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Buku
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($archiveBook as $archive)
                                    <!-- Row 1 -->
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div
                                                    class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ $archive->archiveType->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $archive->archiveType->code }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $archive->start_registration_number }} -
                                                {{ $archive->end_registration_number }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $archive->year }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                                {{ $archive->book_number }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-yellow-800">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7" />
                                                </svg>
                                                {{ $archive->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Footer -->
                    <div class="px-6 py-4 border-t border-gray-100/50 bg-gradient-to-r from-gray-50 to-gray-100/50">
                        <div class="flex flex-col md:flex-row md:items-center justify-between space-y-4 md:space-y-0">
                            <div class="text-sm text-gray-600">
                                Menampilkan 5 dari 47 arsip dipinjam
                            </div>
                            <div class="flex items-center space-x-2">
                                <button
                                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    Previous
                                </button>
                                <button
                                    class="px-3 py-1.5 bg-gradient-to-r from-orange-600 to-orange-700 text-white rounded-lg text-sm font-medium hover:from-orange-700 hover:to-orange-800 transition-all">
                                    1
                                </button>
                                <button
                                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    2
                                </button>
                                <button
                                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    3
                                </button>
                                <span class="text-gray-400">...</span>
                                <button
                                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    10
                                </button>
                                <button
                                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    Next
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="relative mt-12 py-6 border-t border-gray-100/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-sm text-gray-600 mb-4 md:mb-0">
                        © 2024 Sistem Arsip Digital - Disdukcapil. All rights reserved.
                    </div>
                    <div class="flex items-center space-x-6 text-sm text-gray-600">
                        <a href="#" class="hover:text-blue-600 transition-colors">Help Center</a>
                        <a href="#" class="hover:text-blue-600 transition-colors">Terms of Service</a>
                        <a href="#" class="hover:text-blue-600 transition-colors">Privacy Policy</a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Floating Action Button -->
        <div class="fixed bottom-6 right-6">
            <button
                class="w-14 h-14 bg-gradient-to-br from-blue-600 to-teal-500 text-white rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
            </button>
        </div>

        <!-- Modal for Details -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden" id="detailModal">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-semibold text-gray-800">Detail Peminjaman</h3>
                            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-6">
                            <!-- Archive Info -->
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-2">Informasi Arsip</h4>
                                    <div class="space-y-2">
                                        <p class="text-sm"><span class="font-medium">Nomor:</span> KK-2023-128</p>
                                        <p class="text-sm"><span class="font-medium">Jenis:</span> Kartu Keluarga</p>
                                        <p class="text-sm"><span class="font-medium">Buku:</span> B-008 (101-150)</p>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-2">Informasi Peminjam</h4>
                                    <div class="space-y-2">
                                        <p class="text-sm"><span class="font-medium">Nama:</span> Staff A</p>
                                        <p class="text-sm"><span class="font-medium">Bagian:</span> Bagian Umum</p>
                                        <p class="text-sm"><span class="font-medium">Kontak:</span>
                                            staff.a@disdukcapil.go.id</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Loan Timeline -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-3">Timeline Peminjaman</h4>
                                <div class="flex items-center justify-between text-sm">
                                    <div class="text-center">
                                        <div class="w-3 h-3 bg-blue-500 rounded-full mx-auto mb-1"></div>
                                        <p class="font-medium">Pinjam</p>
                                        <p class="text-gray-500">15 Jan 2024</p>
                                    </div>
                                    <div class="flex-1 h-0.5 bg-gray-200"></div>
                                    <div class="text-center">
                                        <div class="w-3 h-3 bg-yellow-500 rounded-full mx-auto mb-1"></div>
                                        <p class="font-medium">Tenggat</p>
                                        <p class="text-gray-500">22 Jan 2024</p>
                                    </div>
                                    <div class="flex-1 h-0.5 bg-gray-200"></div>
                                    <div class="text-center">
                                        <div class="w-3 h-3 bg-gray-300 rounded-full mx-auto mb-1"></div>
                                        <p class="font-medium">Kembali</p>
                                        <p class="text-gray-500">-</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Purpose -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-2">Keperluan Peminjaman</h4>
                                <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg">
                                    Untuk keperluan verifikasi data penduduk dalam rangka pelayanan administrasi
                                    kependudukan.
                                </p>
                            </div>
                        </div>

                        <div class="mt-8 flex space-x-3">
                            <button onclick="closeDetailModal()"
                                class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                                Tutup
                            </button>
                            <button
                                class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300">
                                Kirim Reminder
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function openDetailModal() {
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('detailModal').addEventListener('click', function(e) {
            if (e.target.id === 'detailModal') {
                closeDetailModal();
            }
        });

        // Extend loan function
        function extendLoan(archiveId, borrowerName) {
            if (confirm(`Perpanjang peminjaman untuk ${borrowerName}?`)) {
                alert('Peminjaman berhasil diperpanjang!');
            }
        }
    </script>
@endsection
