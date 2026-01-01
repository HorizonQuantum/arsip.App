@extends('layouts.app-admin')

@section('title', 'Daftar Pengajuan Peminjaman')
@section('page-title', 'Daftar Pengajuan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-blue-800 bg-clip-text text-transparent">
                Daftar Pengajuan Peminjaman
            </h1>
            <p class="text-gray-600 mt-1">Monitoring semua pengajuan peminjaman arsip</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-2">
            <a href="{{ route('admin.loan-requests.create') }}" 
               class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-md hover:shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Pengajuan Manual
            </a>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-lg">
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                Daftar Pengajuan Terkini
            </h2>
        </div>
        
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode & Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Arsip</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Registrasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemohon & Nama Terkait</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($loanRequests as $index => $request)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ ($loanRequests->currentPage() - 1) * $loanRequests->perPage() + $index + 1 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $request->request_code }}</div>
                                <div class="text-xs text-gray-500">{{ $request->created_at->format('d M Y, H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-800">{{ $request->archiveBook->archiveType->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $request->archiveBook->full_book }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-mono font-medium text-gray-900">{{ $request->registration_number }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $request->operator->name }}</div>
                                <div class="text-xs text-gray-500">{{ $request->related_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        'approved' => 'bg-green-100 text-green-800 border-green-200',
                                        'rejected' => 'bg-red-100 text-red-800 border-red-200',
                                        'returned' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    ];
                                    
                                    $statusTexts = [
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        'returned' => 'Dikembalikan',
                                    ];
                                @endphp
                                <span class="px-3 py-1.5 text-xs font-medium rounded-full border {{ $statusColors[$request->status] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                                    {{ $statusTexts[$request->status] ?? $request->status }}
                                </span>
                                @if($request->approved_at)
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $request->approved_at->format('d M Y, H:i') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('admin.loan-requests.show', $request->id) }}" 
                                       class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors duration-200" 
                                       title="Detail">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    
                                    @if($request->status == 'pending')
                                        <button type="button" 
                                                onclick="approveRequest({{ $request->id }})"
                                                class="text-green-600 hover:text-green-800 p-1.5 rounded-lg hover:bg-green-50 transition-colors duration-200" 
                                                title="Setujui">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </button>
                                        
                                        <button type="button" 
                                                onclick="rejectRequest({{ $request->id }})"
                                                class="text-red-600 hover:text-red-800 p-1.5 rounded-lg hover:bg-red-50 transition-colors duration-200" 
                                                title="Tolak">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    @endif
                                    
                                    @if($request->status == 'approved')
                                        <button type="button" 
                                                onclick="returnRequest({{ $request->id }})"
                                                class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors duration-200" 
                                                title="Kembalikan Arsip">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                            </svg>
                                        </button>
                                    @endif
                                    
                                    @if($request->status == 'approved' || $request->status == 'returned')
                                        <a href="{{ route('admin.loan-requests.print', $request->id) }}" 
                                           target="_blank"
                                           class="text-purple-600 hover:text-purple-800 p-1.5 rounded-lg hover:bg-purple-50 transition-colors duration-200" 
                                           title="Cetak">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-600">
                                <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="mt-2 text-lg">Tidak ada data pengajuan</p>
                                <p class="text-sm text-gray-500">Mulai dengan membuat pengajuan baru</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($loanRequests->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col md:flex-row md:items-center justify-between">
                    <div class="text-sm text-gray-600 mb-4 md:mb-0">
                        Menampilkan <span class="font-medium">{{ $loanRequests->firstItem() }}-{{ $loanRequests->lastItem() }}</span> 
                        dari <span class="font-medium">{{ $loanRequests->total() }}</span> pengajuan
                    </div>
                    <div class="flex items-center space-x-2">
                        {{ $loanRequests->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal untuk Approve -->
<div id="approveModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <form id="approveForm" method="POST">
            @csrf
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Setujui Pengajuan</h3>
                <div class="mb-4">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="admin_notes" rows="3" class="form-input" placeholder="Tambahkan catatan jika perlu..."></textarea>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end space-x-2">
                <button type="button" onclick="closeApproveModal()" class="btn-secondary">
                    Batal
                </button>
                <button type="submit" class="btn-success">
                    Setujui
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal untuk Reject -->
<div id="rejectModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <form id="rejectForm" method="POST">
            @csrf
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Tolak Pengajuan</h3>
                <div class="mb-4">
                    <label class="form-label">Alasan Penolakan <span class="text-red-600">*</span></label>
                    <textarea name="admin_notes" rows="3" class="form-input" placeholder="Berikan alasan penolakan..." required></textarea>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end space-x-2">
                <button type="button" onclick="closeRejectModal()" class="btn-secondary">
                    Batal
                </button>
                <button type="submit" class="btn-danger">
                    Tolak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal untuk Return -->
<div id="returnModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <form id="returnForm" method="POST">
            @csrf
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Kembalikan Arsip</h3>
                <p class="text-gray-600 mb-4">Konfirmasi pengembalian arsip ini?</p>
                <div class="mb-4">
                    <label class="form-label">Catatan Pengembalian (Opsional)</label>
                    <textarea name="admin_notes" rows="3" class="form-input" placeholder="Tambahkan catatan pengembalian..."></textarea>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end space-x-2">
                <button type="button" onclick="closeReturnModal()" class="btn-secondary">
                    Batal
                </button>
                <button type="submit" class="btn-success">
                    Kembalikan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Row actions
        const detailButtons = document.querySelectorAll('a[title="Detail"]');
        detailButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                // Detail link sudah diatur dengan href
            });
        });
    });

    let currentRequestId = null;

    function approveRequest(id) {
        currentRequestId = id;
        const form = document.getElementById('approveForm');
        form.action = `/admin/loan-requests/${id}/approve`;
        document.getElementById('approveModal').classList.remove('hidden');
    }

    function rejectRequest(id) {
        currentRequestId = id;
        const form = document.getElementById('rejectForm');
        form.action = `/admin/loan-requests/${id}/reject`;
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function returnRequest(id) {
        currentRequestId = id;
        const form = document.getElementById('returnForm');
        form.action = `/admin/loan-requests/${id}/return`;
        document.getElementById('returnModal').classList.remove('hidden');
    }

    function closeApproveModal() {
        document.getElementById('approveModal').classList.add('hidden');
        currentRequestId = null;
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
        currentRequestId = null;
    }

    function closeReturnModal() {
        document.getElementById('returnModal').classList.add('hidden');
        currentRequestId = null;
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const approveModal = document.getElementById('approveModal');
        const rejectModal = document.getElementById('rejectModal');
        const returnModal = document.getElementById('returnModal');
        
        if (event.target === approveModal) closeApproveModal();
        if (event.target === rejectModal) closeRejectModal();
        if (event.target === returnModal) closeReturnModal();
    });
</script>
@endsection