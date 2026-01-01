<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoanRequest;
use App\Models\ArchiveBook;
use App\Models\User;
use App\Models\ArchiveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanRequestController extends Controller
{
    /**
     * Menampilkan semua pengajuan peminjaman
     */
    public function index(Request $request)
    {
        $query = LoanRequest::with(['operator', 'archiveBook.archiveType', 'admin'])
            ->latest();
        
        // Filter berdasarkan status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan tanggal
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Filter berdasarkan operator
        if ($request->has('operator_id')) {
            $query->where('operator_id', $request->operator_id);
        }
        
        // Filter berdasarkan jenis arsip
        if ($request->has('archive_type_id')) {
            $archiveTypeId = $request->archive_type_id;
            $query->whereHas('archiveBook', function($q) use ($archiveTypeId) {
                $q->where('archive_type_id', $archiveTypeId);
            });
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('request_code', 'LIKE', "%{$search}%")
                  ->orWhere('related_name', 'LIKE', "%{$search}%")
                  ->orWhere('registration_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('operator', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('archiveBook', function($q) use ($search) {
                      $q->where('book_number', 'LIKE', "%{$search}%")
                        ->orWhereHas('archiveType', function($q) use ($search) {
                            $q->where('name', 'LIKE', "%{$search}%");
                        });
                  });
            });
        }
        
        $loanRequests = $query->paginate(20);
        
        // Statistics
        $stats = [
            'total' => LoanRequest::count(),
            'pending' => LoanRequest::where('status', 'pending')->count(),
            'approved' => LoanRequest::where('status', 'approved')->count(),
            'rejected' => LoanRequest::where('status', 'rejected')->count(),
            'returned' => LoanRequest::where('status', 'returned')->count(),
        ];
        
        // Data untuk filter
        $operators = User::operators()->active()->get();
        $archiveTypes = ArchiveType::all();
        
        return view('admin.requests.requests', compact(
            'loanRequests', 
            'stats', 
            'operators', 
            'archiveTypes'
        ));
    }
    
    /**
     * Menampilkan form untuk membuat pengajuan manual
     */
    public function create()
    {
        $operators = User::operators()->active()->get();
        $archiveBooks = ArchiveBook::available()->with('archiveType')->get();
        
        return view('admin.requests.create', compact('operators', 'archiveBooks'));
    }
    
    /**
     * Menyimpan pengajuan manual
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:users,id',
            'archive_book_id' => 'required|exists:archive_books,id',
            'registration_number' => 'required|integer',
            'related_name' => 'required|string|max:255',
            'purpose' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);
        
        // Cek apakah nomor registrasi valid untuk buku arsip yang dipilih
        $archiveBook = ArchiveBook::find($request->archive_book_id);
        if (!$archiveBook->containsRegistrationNumber($request->registration_number)) {
            return back()->withErrors([
                'registration_number' => 'Nomor registrasi tidak valid untuk buku arsip yang dipilih. Rentang valid: ' . 
                    $archiveBook->start_registration_number . ' - ' . $archiveBook->end_registration_number
            ])->withInput();
        }
        
        // Cek apakah arsip tersedia
        if ($archiveBook->status != 'available') {
            return back()->withErrors([
                'archive_book_id' => 'Arsip tidak tersedia. Status: ' . $archiveBook->status_text
            ])->withInput();
        }
        
        DB::beginTransaction();
        
        try {
            $loanRequest = new LoanRequest();
            $loanRequest->operator_id = $request->operator_id;
            $loanRequest->archive_book_id = $request->archive_book_id;
            $loanRequest->registration_number = $request->registration_number;
            $loanRequest->related_name = $request->related_name;
            $loanRequest->purpose = $request->purpose;
            $loanRequest->status = $request->status;
            $loanRequest->admin_notes = $request->admin_notes;
            
            if ($request->status == 'approved') {
                $loanRequest->admin_id = auth()->id();
                $loanRequest->approved_at = now();
                
                // Update status buku arsip
                $archiveBook->status = 'borrowed';
                $archiveBook->save();
            }
            
            $loanRequest->save();
            
            DB::commit();
            
            return redirect()->route('admin.loan-requests.index')
                ->with('success', 'Pengajuan berhasil dibuat.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }
    
    /**
     * Menampilkan detail pengajuan
     */
    public function show($id)
    {
        $loanRequest = LoanRequest::with([
            'operator', 
            'archiveBook.archiveType', 
            'admin',
        ])->findOrFail($id);
        
        return view('admin.requests.show', compact('loanRequest'));
    }
    
    /**
     * Menyetujui pengajuan
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'nullable|string',
        ]);
        
        $loanRequest = LoanRequest::findOrFail($id);
        
        if ($loanRequest->status != 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status pending yang dapat disetujui.');
        }
        
        DB::beginTransaction();
        
        try {
            $loanRequest->approve(auth()->id(), $request->admin_notes);
            
            DB::commit();
            
            return redirect()->route('admin.loan-requests.show', $id)
                ->with('success', 'Pengajuan berhasil disetujui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Menolak pengajuan
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string',
        ]);
        
        $loanRequest = LoanRequest::findOrFail($id);
        
        if ($loanRequest->status != 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status pending yang dapat ditolak.');
        }
        
        DB::beginTransaction();
        
        try {
            $loanRequest->reject(auth()->id(), $request->admin_notes);
            
            DB::commit();
            
            return redirect()->route('admin.loan-requests.show', $id)
                ->with('success', 'Pengajuan berhasil ditolak.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Mengembalikan arsip
     */
    public function return(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'nullable|string',
        ]);
        
        $loanRequest = LoanRequest::findOrFail($id);
        
        if ($loanRequest->status != 'approved') {
            return back()->with('error', 'Hanya pengajuan dengan status approved yang dapat dikembalikan.');
        }
        
        DB::beginTransaction();
        
        try {
            $loanRequest->returnArchive();
            
            // Update admin notes jika ada
            if ($request->admin_notes) {
                $loanRequest->admin_notes = $request->admin_notes;
                $loanRequest->save();
            }
            
            DB::commit();
            
            return redirect()->route('admin.loan-requests.show', $id)
                ->with('success', 'Arsip berhasil dikembalikan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Entry manual untuk peminjaman offline
     */
    public function manualEntry(Request $request)
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:users,id',
            'archive_book_id' => 'required|exists:archive_books,id',
            'registration_number' => 'required|integer',
            'related_name' => 'required|string|max:255',
            'purpose' => 'required|string',
            'borrowed_date' => 'required|date',
            'admin_notes' => 'nullable|string',
        ]);
        
        // Cek apakah nomor registrasi valid
        $archiveBook = ArchiveBook::find($request->archive_book_id);
        if (!$archiveBook->containsRegistrationNumber($request->registration_number)) {
            return back()->withErrors([
                'registration_number' => 'Nomor registrasi tidak valid untuk buku arsip yang dipilih.'
            ])->withInput();
        }
        
        DB::beginTransaction();
        
        try {
            $loanRequest = new LoanRequest();
            $loanRequest->operator_id = $request->operator_id;
            $loanRequest->archive_book_id = $request->archive_book_id;
            $loanRequest->registration_number = $request->registration_number;
            $loanRequest->related_name = $request->related_name;
            $loanRequest->purpose = $request->purpose;
            $loanRequest->status = 'approved';
            $loanRequest->admin_id = auth()->id();
            $loanRequest->admin_notes = $request->admin_notes;
            $loanRequest->approved_at = $request->borrowed_date;
            $loanRequest->created_at = $request->borrowed_date;
            
            $loanRequest->save();
            
            // Update status buku arsip
            $archiveBook->status = 'borrowed';
            $archiveBook->save();
            
            DB::commit();
            
            return redirect()->route('admin.loan-requests.index')
                ->with('success', 'Entry manual berhasil disimpan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }
    
    /**
     * Print surat peminjaman
     */
    public function print($id)
    {
        $loanRequest = LoanRequest::with([
            'operator', 
            'archiveBook.archiveType', 
            'admin'
        ])->findOrFail($id);
        
        return view('admin.loan-requests.print', compact('loanRequest'));
    }
    
    /**
     * Helper: Get status badge color
     */
    private function getStatusColor($status)
    {
        $colors = [
            'pending' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            'returned' => 'blue',
        ];
        
        return $colors[$status] ?? 'gray';
    }
    
    /**
     * Helper: Get status text
     */
    private function getStatusText($status)
    {
        $statuses = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'returned' => 'Dikembalikan',
        ];
        
        return $statuses[$status] ?? $status;
    }
}