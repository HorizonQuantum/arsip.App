<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\ArchiveBook;
use App\Models\ArchiveType;
use App\Models\LoanRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LoanRequestController extends Controller
{
    /**
     * Display loan request form
     */
    public function create()
    {
        $archiveTypes = ArchiveType::orderBy('name')->get();
        $years = ArchiveBook::select('year')->distinct()->orderBy('year', 'desc')->get();
        
        return view('operator.form', compact('archiveTypes', 'years'));
    }

    /**
     * Store a new loan request
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'archive_type_id' => ['required', 'exists:archive_types,id'],
            'registration_number' => ['required', 'integer', 'min:1'],
            'year' => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
            'book_number' => ['nullable', 'string', 'max:50'],
            'purpose' => ['nullable', 'string', 'max:1000'],
            'related_name' => ['required', 'string', 'max:255'],
        ], [
            'archive_type_id.required' => 'Jenis arsip harus dipilih.',
            'registration_number.required' => 'Nomor registrasi harus diisi.',
            'registration_number.integer' => 'Nomor registrasi harus berupa angka.',
            'year.required' => 'Tahun pembukuan harus dipilih.',
            'related_name.required' => 'Nama terkait harus diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi.');
        }

        try {
            DB::beginTransaction();

            // Dapatkan kode jenis arsip
            $archiveType = ArchiveType::findOrFail($request->archive_type_id);
            
            // Hitung nomor buku berdasarkan sistem 150
            $bookNum = ceil($request->registration_number / 150);
            $start = (($bookNum - 1) * 150) + 1;
            $end = $bookNum * 150;
            
            // Format nomor buku
            $bookNumber = $request->book_number ?: "{$archiveType->code}-{$request->year}-" . str_pad($bookNum, 3, '0', STR_PAD_LEFT);

            // Cari atau buat buku arsip
            $archiveBook = ArchiveBook::firstOrCreate(
                [
                    'archive_type_id' => $request->archive_type_id,
                    'book_number' => $bookNumber,
                    'year' => $request->year,
                ],
                [
                    'start_registration_number' => $start,
                    'end_registration_number' => $end,
                    'status' => 'available',
                    'location' => "Gudang Arsip - Rak {$bookNum}",
                    'notes' => "Buku {$archiveType->name} tahun {$request->year}",
                ]
            );

            // Cek status buku
            if ($archiveBook->status !== 'available') {
                return redirect()->back()
                    ->with('error', "Buku arsip tidak dapat dipinjam. Status: {$archiveBook->status_text}")
                    ->withInput();
            }

            // Buat loan request
            $loanRequest = LoanRequest::create([
                'operator_id' => Auth::id(),
                'archive_book_id' => $archiveBook->id,
                'registration_number' => $request->registration_number,
                'related_name' => $request->related_name,
                'purpose' => $request->purpose,
                'status' => 'pending',
            ]);

            // Update status buku menjadi borrowed
            $archiveBook->update(['status' => 'borrowed']);

            // Kirim notifikasi WhatsApp
            $this->sendWhatsAppNotification($loanRequest);

            DB::commit();

            return redirect()->route('operator.loan-requests.index')
                ->with('success', 'Request peminjaman berhasil dikirim! Notifikasi telah dikirim ke admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Failed to create loan request: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Gagal mengirim request: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display all loan requests by operator
     */
    public function index(Request $request)
    {
        $archiveTypes = ArchiveType::orderBy('name')->get();
        $years = ArchiveBook::select('year')->distinct()->orderBy('year', 'desc')->get();

        $query = LoanRequest::where('operator_id', Auth::id())
            ->with(['archiveBook.archiveType', 'admin'])
            ->latest();

        // Filter berdasarkan status
        if ($request->has('status') && in_array($request->status, ['pending', 'approved', 'rejected', 'returned'])) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search - PERBAIKAN BESAR DI SINI
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('request_code', 'LIKE', "%{$search}%")
                ->orWhere('related_name', 'LIKE', "%{$search}%")
                ->orWhere('registration_number', 'LIKE', "%{$search}%")
                ->orWhereHas('archiveBook', function($q2) use ($search) {
                    $q2->where('book_number', 'LIKE', "%{$search}%")
                        ->orWhere('year', $search)
                        ->orWhereHas('archiveType', function($q3) use ($search) {
                            $q3->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('code', 'LIKE', "%{$search}%");
                        });
                });
            });
        }

        $loanRequests = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => LoanRequest::where('operator_id', Auth::id())->count(),
            'pending' => LoanRequest::where('operator_id', Auth::id())->where('status', 'pending')->count(),
            'approved' => LoanRequest::where('operator_id', Auth::id())->where('status', 'approved')->count(),
            'returned' => LoanRequest::where('operator_id', Auth::id())->where('status', 'returned')->count(),
        ];

        return view('operator.form', compact('loanRequests', 'stats', 'archiveTypes', 'years'));
    }

    /**
     * Display loan request detail
     */
    public function show($id)
    {
        $loanRequest = LoanRequest::where('operator_id', Auth::id())
            ->with([
                'archive.archiveBook.archiveType',
                'admin',
                'whatsappNotifications'
            ])
            ->findOrFail($id);

        return view('operator.loan-requests-show', compact('loanRequest'));
    }

    /**
     * Get books by type and year (AJAX)
     */
    public function getBooks(Request $request)
    {
        $books = ArchiveBook::where('archive_type_id', $request->archive_type_id)
            ->where('year', $request->year)
            ->orderBy('book_number')
            ->get()
            ->map(function($book) {
                return [
                    'id' => $book->id,
                    'text' => "Buku {$book->book_number} (No. Regis {$book->start_registration_number}-{$book->end_registration_number})",
                    'start' => $book->start_registration_number,
                    'end' => $book->end_registration_number,
                ];
            });

        return response()->json($books);
    }

    /**
     * Check archive availability (AJAX)
     */
    public function checkArchive(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'archive_type_id' => 'required|exists:archive_types,id',
            'registration_number' => 'required|integer|min:1',
            'year' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Validasi gagal'], 422);
        }

        // Hitung buku berdasarkan nomor registrasi
        $bookNum = ceil($request->registration_number / 150);
        $start = (($bookNum - 1) * 150) + 1;
        $end = $bookNum * 150;
        
        // Format nomor buku
        $archiveType = ArchiveType::find($request->archive_type_id);
        $expectedBookNumber = "{$archiveType->code}-{$request->year}-" . str_pad($bookNum, 3, '0', STR_PAD_LEFT);

        // Cari buku
        $archiveBook = ArchiveBook::where('archive_type_id', $request->archive_type_id)
            ->where('year', $request->year)
            ->where('book_number', $expectedBookNumber)
            ->first();

        if (!$archiveBook) {
            return response()->json([
                'exists' => false,
                'message' => 'Buku arsip tidak ditemukan.',
                'book' => [
                    'number' => $expectedBookNumber,
                    'start' => $start,
                    'end' => $end,
                    'calculated' => true,
                    'archive_type' => $archiveType->code,
                    'year' => $request->year
                ]
            ]);
        }

        return response()->json([
            'exists' => true,
            'book' => [
                'id' => $archiveBook->id,
                'number' => $archiveBook->book_number,
                'location' => $archiveBook->location,
                'status' => $archiveBook->status,
                'status_text' => $archiveBook->status_text,
                'start' => $archiveBook->start_registration_number,
                'end' => $archiveBook->end_registration_number,
                'notes' => $archiveBook->notes,
                'missing_since' => $archiveBook->missing_since
            ]
        ]);
    }

    /**
     * Get borrowed archives
     */
    public function borrowed()
    {
        $borrowedArchives = Archive::where('status', 'borrowed')
            ->with(['archiveBook.archiveType', 'loanRequests' => function($query) {
                $query->where('operator_id', Auth::id())
                      ->where('status', 'approved')
                      ->latest();
            }])
            ->whereHas('loanRequests', function($query) {
                $query->where('operator_id', Auth::id())
                      ->where('status', 'approved');
            })
            ->paginate(10);

        return view('operator.archives-borrowed', compact('borrowedArchives'));
    }

    /**
     * Search available archives
     */
    public function searchAvailable(Request $request)
    {
        $archives = Archive::with(['archiveBook.archiveType'])
            ->where('status', 'available')
            ->when($request->filled('search'), function($query) use ($request) {
                $query->where(function($q) use ($request) {
                    $q->where('related_name', 'LIKE', "%{$request->search}%")
                      ->orWhere('registration_number', $request->search)
                      ->orWhereHas('archiveBook', function($q2) use ($request) {
                          $q2->where('book_number', 'LIKE', "%{$request->search}%")
                             ->orWhere('year', $request->search)
                             ->orWhereHas('archiveType', function($q3) use ($request) {
                                 $q3->where('name', 'LIKE', "%{$request->search}%");
                             });
                      });
                });
            })
            ->paginate(15)
            ->withQueryString();

        return view('operator.archives-available', compact('archives'));
    }

    /**
     * Show missing archives
     */
    public function missing()
    {
        $missingArchives = Archive::where('status', 'missing')
            ->with(['archiveBook.archiveType'])
            ->paginate(10);

        return view('operator.archives-missing', compact('missingArchives'));
    }

    /**
     * Helper: Find or create archive book
     */
    private function findOrCreateArchiveBook($typeId, $year, $regNumber, $bookNumber = null)
    {
        // Hitung buku berdasarkan rentang 150
        $bookNum = ceil($regNumber / 150);
        $start = (($bookNum - 1) * 150) + 1;
        $end = $bookNum * 150;
        
        $bookNumber = $bookNumber ?: "B-" . str_pad($bookNum, 3, '0', STR_PAD_LEFT);

        $archiveBook = ArchiveBook::firstOrCreate(
            [
                'archive_type_id' => $typeId,
                'year' => $year,
                'book_number' => $bookNumber,
            ],
            [
                'start_registration_number' => $start,
                'end_registration_number' => $end,
                'location' => 'Gudang Arsip - Rak ' . $bookNum,
            ]
        );

        return $archiveBook;
    }

    /**
     * Helper: Find or create archive
     */
    private function findOrCreateArchive($bookId, $regNumber, $relatedName)
    {
        $archive = Archive::firstOrCreate(
            [
                'archive_book_id' => $bookId,
                'registration_number' => $regNumber,
            ],
            [
                'related_name' => $relatedName,
                'status' => 'available',
                'additional_info' => null,
            ]
        );

        return $archive;
    }

    /**
     * Helper: Send WhatsApp notification
     */
    private function sendWhatsAppNotification($loanRequest)
    {
        try {
            // Get admin phone numbers
            $admins = User::where('role', 'admin')
                ->where('is_active', true)
                ->whereNotNull('phone')
                ->get();

            foreach ($admins as $admin) {
                $message = $loanRequest->generateWhatsAppMessage();
                
                // Simpan notifikasi ke database
                \App\Models\WhatsAppNotification::create([
                    'loan_request_id' => $loanRequest->id,
                    'phone_number' => $admin->phone,
                    'message' => $message,
                    'status' => 'pending',
                ]);

                // TODO: Implement Fontee API call here
                // $this->sendViaFontee($admin->phone, $message);
            }

            return true;

        } catch (\Exception $e) {
            \Log::error('Failed to send WhatsApp notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Helper: Get status text
     */
    private function getStatusText($status)
    {
        $statuses = [
            'available' => 'Tersedia',
            'borrowed' => 'Dipinjam',
            'missing' => 'Hilang',
        ];

        return $statuses[$status] ?? $status;
    }

    /**
     * Export loan requests to PDF
     */
    public function export(Request $request)
    {
        $loanRequests = LoanRequest::where('operator_id', Auth::id())
            ->with(['archive.archiveBook.archiveType'])
            ->when($request->has('status'), function($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->has('start_date'), function($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->start_date);
            })
            ->when($request->has('end_date'), function($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->end_date);
            })
            ->latest()
            ->get();

        $data = [
            'loanRequests' => $loanRequests,
            'user' => Auth::user(),
            'date' => now()->format('d F Y'),
        ];

        // Return PDF view (install dompdf atau package lain untuk PDF)
        return view('operator.exports.loan-requests-pdf', $data);
        
        // Atau jika sudah install dompdf:
        // $pdf = \PDF::loadView('operator.exports.loan-requests-pdf', $data);
        // return $pdf->download('request-peminjaman-' . date('Y-m-d') . '.pdf');
    }
}