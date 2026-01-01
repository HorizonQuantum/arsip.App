<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArchiveBook;
use App\Models\ArchiveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArchiveController extends Controller
{
    /**
     * Menampilkan daftar semua arsip
     */
    public function index(Request $request)
    {
        $query = ArchiveBook::with(['archiveType', 'loanRequests' => function($q) {
            $q->where('status', 'approved')->latest()->limit(5);
        }]);
        
        // Filter berdasarkan jenis arsip
        if ($request->has('archive_type_id') && $request->archive_type_id != 'all') {
            $query->where('archive_type_id', $request->archive_type_id);
        }
        
        // Filter berdasarkan status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan tahun
        if ($request->has('year') && $request->year != 'all') {
            $query->where('year', $request->year);
        }
        
        // Filter berdasarkan lokasi
        if ($request->has('location') && $request->location != 'all') {
            $query->where('location', 'LIKE', "%{$request->location}%");
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('book_number', 'LIKE', "%{$search}%")
                  ->orWhere('location', 'LIKE', "%{$search}%")
                  ->orWhere('notes', 'LIKE', "%{$search}%")
                  ->orWhereHas('archiveType', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('code', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'year_desc':
                $query->orderBy('year', 'desc');
                break;
            case 'year_asc':
                $query->orderBy('year', 'asc');
                break;
            case 'book_number':
                $query->orderBy('book_number', 'asc');
                break;
            default:
                $query->latest();
        }
        
        $archiveBooks = $query->paginate(20);
        
        // Statistics
        $stats = [
            'total' => ArchiveBook::count(),
            'available' => ArchiveBook::available()->count(),
            'borrowed' => ArchiveBook::borrowed()->count(),
            'missing' => ArchiveBook::missing()->count(),
        ];
        
        // Data untuk filter
        $archiveTypes = ArchiveType::all();
        $years = ArchiveBook::select('year')->distinct()->orderBy('year', 'desc')->pluck('year');
        $locations = ArchiveBook::select('location')->whereNotNull('location')->distinct()->pluck('location');
        
        return view('admin.archives.archives', compact(
            'archiveBooks', 
            'stats', 
            'archiveTypes', 
            'years',
            'locations'
        ));
    }
    
    /**
     * Menampilkan form untuk membuat arsip baru
     */
    public function create()
    {
        $archiveTypes = ArchiveType::all();
        return view('admin.archives.create', compact('archiveTypes'));
    }
    
    /**
     * Menyimpan arsip baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'archive_type_id' => 'required|exists:archive_types,id',
            'book_number' => 'required|string|max:50',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'start_registration_number' => 'required|integer|min:1',
            'end_registration_number' => 'required|integer|min:' . ($request->start_registration_number + 1),
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        
        // Cek duplikasi kombinasi archive_type_id, book_number, year
        $exists = ArchiveBook::where('archive_type_id', $request->archive_type_id)
            ->where('book_number', $request->book_number)
            ->where('year', $request->year)
            ->exists();
            
        if ($exists) {
            return back()->withErrors([
                'book_number' => 'Kombinasi jenis arsip, nomor buku, dan tahun sudah ada.'
            ])->withInput();
        }
        
        DB::beginTransaction();
        
        try {
            $archiveBook = new ArchiveBook();
            $archiveBook->archive_type_id = $request->archive_type_id;
            $archiveBook->book_number = $request->book_number;
            $archiveBook->year = $request->year;
            $archiveBook->start_registration_number = $request->start_registration_number;
            $archiveBook->end_registration_number = $request->end_registration_number;
            $archiveBook->location = $request->location;
            $archiveBook->notes = $request->notes;
            $archiveBook->status = 'available'; // Default status tersedia
            
            $archiveBook->save();
            
            DB::commit();
            
            return redirect()->route('admin.archives.show', $archiveBook->id)
                ->with('success', 'Buku arsip berhasil ditambahkan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }
    
    /**
     * Menampilkan detail arsip
     */
    public function show($id)
    {
        $archiveBook = ArchiveBook::with([
            'archiveType',
            'loanRequests' => function($query) {
                $query->with(['operator', 'admin'])->latest();
            }
        ])->findOrFail($id);
        
        // Hitung statistik peminjaman
        $borrowStats = [
            'total_borrows' => $archiveBook->loanRequests()->where('status', 'approved')->count(),
            'pending_returns' => $archiveBook->loanRequests()->where('status', 'approved')->count(),
            'total_returns' => $archiveBook->loanRequests()->where('status', 'returned')->count(),
            'recent_borrows' => $archiveBook->loanRequests()->where('status', 'approved')->count(),
        ];
        
        // Hitung efisiensi penggunaan (berapa banyak nomor registrasi yang pernah dipinjam)
        $totalNumbers = $archiveBook->end_registration_number - $archiveBook->start_registration_number + 1;
        $usedNumbers = $archiveBook->loanRequests()
            ->select('registration_number')
            ->distinct()
            ->count();
            
        $utilizationRate = $totalNumbers > 0 ? round(($usedNumbers / $totalNumbers) * 100, 1) : 0;
        
        return view('admin.archives.show', compact(
            'archiveBook', 
            'borrowStats',
            'utilizationRate',
            'totalNumbers',
        ));
    }
    
    /**
     * Menampilkan form untuk mengedit arsip
     */
    public function edit($id)
    {
        $archiveBook = ArchiveBook::findOrFail($id);
        $archiveTypes = ArchiveType::all();
        
        return view('admin.archives.edit', compact('archiveBook', 'archiveTypes'));
    }
    
    /**
     * Update arsip
     */
    public function update(Request $request, $id)
    {
        $archiveBook = ArchiveBook::findOrFail($id);
        
        $validated = $request->validate([
            'archive_type_id' => 'required|exists:archive_types,id',
            'book_number' => 'required|string|max:50',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'start_registration_number' => 'required|integer|min:1',
            'end_registration_number' => 'required|integer|min:' . ($request->start_registration_number + 1),
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        
        // Cek duplikasi kombinasi archive_type_id, book_number, year (kecuali untuk data ini sendiri)
        $exists = ArchiveBook::where('archive_type_id', $request->archive_type_id)
            ->where('book_number', $request->book_number)
            ->where('year', $request->year)
            ->where('id', '!=', $id)
            ->exists();
            
        if ($exists) {
            return back()->withErrors([
                'book_number' => 'Kombinasi jenis arsip, nomor buku, dan tahun sudah ada.'
            ])->withInput();
        }
        
        DB::beginTransaction();
        
        try {
            $archiveBook->archive_type_id = $request->archive_type_id;
            $archiveBook->book_number = $request->book_number;
            $archiveBook->year = $request->year;
            $archiveBook->start_registration_number = $request->start_registration_number;
            $archiveBook->end_registration_number = $request->end_registration_number;
            $archiveBook->location = $request->location;
            $archiveBook->notes = $request->notes;
            
            $archiveBook->save();
            
            DB::commit();
            
            return redirect()->route('admin.archives.show', $archiveBook->id)
                ->with('success', 'Buku arsip berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }
    
    /**
     * Hapus arsip
     */
    public function destroy($id)
    {
        $archiveBook = ArchiveBook::findOrFail($id);
        
        // Cek apakah arsip sedang dipinjam
        if ($archiveBook->status == 'borrowed') {
            return back()->with('error', 'Tidak dapat menghapus arsip yang sedang dipinjam.');
        }
        
        // Cek apakah ada riwayat peminjaman
        if ($archiveBook->loanRequests()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus arsip yang memiliki riwayat peminjaman.');
        }
        
        DB::beginTransaction();
        
        try {
            $archiveBook->delete();
            
            DB::commit();
            
            return redirect()->route('admin.archives.index')
                ->with('success', 'Buku arsip berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Update status arsip
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:available,borrowed,missing',
            'notes' => 'nullable|string',
            'missing_since' => 'nullable|date',
        ]);
        
        $archiveBook = ArchiveBook::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            $archiveBook->status = $request->status;
            
            if ($request->status == 'missing') {
                $archiveBook->missing_since = $request->missing_since ?? now();
            } else {
                $archiveBook->missing_since = null;
            }
            
            if ($request->notes) {
                $archiveBook->notes = $request->notes;
            }
            
            $archiveBook->save();
            
            DB::commit();
            
            return back()->with('success', 'Status arsip berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Cek ketersediaan arsip berdasarkan nomor registrasi
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'registration_number' => 'required|integer',
            'archive_type_id' => 'nullable|exists:archive_types,id',
        ]);
        
        $query = ArchiveBook::with('archiveType');
        
        if ($request->archive_type_id) {
            $query->where('archive_type_id', $request->archive_type_id);
        }
        
        // Cari buku yang mengandung nomor registrasi
        $archiveBooks = $query->where('start_registration_number', '<=', $request->registration_number)
            ->where('end_registration_number', '>=', $request->registration_number)
            ->get();
            
        if ($archiveBooks->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan buku arsip yang mengandung nomor registrasi tersebut.',
                'data' => []
            ]);
        }
        
        $result = $archiveBooks->map(function($book) use ($request) {
            return [
                'id' => $book->id,
                'full_book' => $book->full_book,
                'archive_type' => $book->archiveType->name,
                'status' => $book->status,
                'status_text' => $book->status_text,
                'location' => $book->location,
                'contains_number' => $book->containsRegistrationNumber($request->registration_number),
                'registration_range' => $book->start_registration_number . ' - ' . $book->end_registration_number,
            ];
        });
        
        return response()->json([
            'success' => true,
            'message' => 'Ditemukan ' . $archiveBooks->count() . ' buku arsip.',
            'data' => $result,
            'search_params' => [
                'registration_number' => $request->registration_number,
                'archive_type_id' => $request->archive_type_id,
            ]
        ]);
    }
}