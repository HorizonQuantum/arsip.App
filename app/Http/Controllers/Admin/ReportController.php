<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArchiveBook;
use App\Models\ArchiveType;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Display reports index page untuk Archive Books
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate   = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $status    = $request->input('status'); // borrowed, available, missing
        $archiveTypeId = $request->input('archive_type_id');
        
        // Query untuk Archive Books
        $archiveBooks = ArchiveBook::with(['archiveType', 'loanRequests.operator'])
            ->when($status, function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($archiveTypeId, function ($query) use ($archiveTypeId) {
                return $query->where('archive_type_id', $archiveTypeId);
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('created_at', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        // Statistics
        $totalBooks = ArchiveBook::count();
        $borrowedCount = ArchiveBook::where('status', 'borrowed')->count();
        $availableCount = ArchiveBook::where('status', 'available')->count();
        $missingCount = ArchiveBook::where('status', 'missing')->count();
        
        // Get all archive types for filter dropdown
        $archiveTypes = ArchiveType::orderBy('name')->get();
        
        $statuses = [
            'borrowed' => 'Dipinjam',
            'available' => 'Tersedia',
            'missing' => 'Hilang',
        ];
        
        return view('admin.reports.index', compact(
            'archiveBooks',
            'startDate',
            'endDate',
            'status',
            'archiveTypeId',
            'archiveTypes',
            'statuses',
            'totalBooks',
            'borrowedCount',
            'availableCount',
            'missingCount'
        ));
    }
    
    /**
     * Export reports to PDF
     */
    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $type = $request->input('type', 'archive-books');
        
        $data = [];
        $title = '';
        $additionalData = [];
        
        switch ($type) {
            case 'archive-books':
                $status = $request->input('status', '');
                $archiveTypeId = $request->input('archive_type_id', '');
                
                $query = ArchiveBook::with(['archiveType'])
                    ->when($status, function ($query) use ($status) {
                        return $query->where('status', $status);
                    })
                    ->when($archiveTypeId, function ($query) use ($archiveTypeId) {
                        return $query->where('archive_type_id', $archiveTypeId);
                    })
                    ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                        return $query->whereBetween('created_at', [
                            $startDate . ' 00:00:00',
                            $endDate . ' 23:59:59'
                        ]);
                    });
                
                $archiveBooks = $query->orderBy('created_at', 'desc')->get();
                $data = $archiveBooks;
                $title = 'Laporan Buku Arsip';
                
                // Statistics
                $totalBooks = $archiveBooks->count();
                $borrowedCount = $archiveBooks->where('status', 'borrowed')->count();
                $availableCount = $archiveBooks->where('status', 'available')->count();
                $missingCount = $archiveBooks->where('status', 'missing')->count();
                
                $additionalData = [
                    'archiveBooks' => $archiveBooks,
                    'total_books' => $totalBooks,
                    'borrowed_count' => $borrowedCount,
                    'available_count' => $availableCount,
                    'missing_count' => $missingCount,
                    'selected_status' => $status,
                    'status_text' => $this->getBookStatusText($status)
                ];
                break;
                
            case 'borrowed-archive-books':
                $archiveBooks = ArchiveBook::with(['archiveType', 'loanRequests.operator'])
                    ->where('status', 'borrowed')
                    ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                        return $query->whereBetween('created_at', [
                            $startDate . ' 00:00:00',
                            $endDate . ' 23:59:59'
                        ]);
                    })
                    ->orderBy('updated_at', 'desc')
                    ->get();
                
                $data = $archiveBooks;
                $title = 'Laporan Buku Arsip yang Dipinjam';
                
                // Get loan requests untuk buku yang dipinjam
                $loanRequests = [];
                foreach ($archiveBooks as $book) {
                    $activeLoan = $book->loanRequests()
                        ->where('status', 'approved')
                        ->whereNull('returned_at')
                        ->with('operator')
                        ->first();
                    
                    if ($activeLoan) {
                        $loanRequests[$book->id] = $activeLoan;
                    }
                }
                
                $additionalData = [
                    'archiveBooks' => $archiveBooks,
                    'loanRequests' => $loanRequests,
                    'total_borrowed' => $archiveBooks->count(),
                ];
                break;
                
            // Tambahkan case lainnya jika perlu
        }
        
        // Add institution info
        $institution = [
            'name' => config('app.name', 'Sistem Arsip Digital'),
            'logo' => $this->getInstitutionLogo(),
            'address' => config('app.institution_address', 'Jl. Contoh No. 123, Kota Contoh'),
            'phone' => config('app.institution_phone', '(021) 1234-5678'),
            'website' => config('app.url', 'https://example.com')
        ];
        
        // Tambahkan variabel umum
        $additionalData['generated_at'] = Carbon::now()->translatedFormat('d F Y H:i:s');
        $additionalData['period_text'] = Carbon::parse($startDate)->translatedFormat('d F Y') . ' - ' . 
                                        Carbon::parse($endDate)->translatedFormat('d F Y');
        
        $pdf = PDF::loadView('admin.reports.pdf.' . $type, array_merge(
            compact('data', 'title', 'startDate', 'endDate', 'type'),
            $additionalData,
            ['institution' => $institution]
        ));
        
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'defaultFont' => 'sans-serif',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'dpi' => 150,
            'defaultPaperSize' => 'a4',
            'fontHeightRatio' => 0.9
        ]);
        
        $filename = 'laporan_' . $type . '_' . date('Ymd_His') . '.pdf';
        
        return $pdf->download($filename);
    }
    
    /**
     * Get book status text in Indonesian
     */
    private function getBookStatusText($status)
    {
        $statuses = [
            '' => 'Semua Status',
            'borrowed' => 'Dipinjam',
            'available' => 'Tersedia',
            'missing' => 'Hilang'
        ];
        
        return $statuses[$status] ?? 'Semua Status';
    }
    
    /**
     * Get institution logo path
     */
    private function getInstitutionLogo()
    {
        $logoPaths = [
            storage_path('app/public/images/logo.png'),
            public_path('images/logo.png'),
            storage_path('app/public/logo.png'),
            public_path('logo.png'),
        ];
        
        foreach ($logoPaths as $logoPath) {
            if (file_exists($logoPath)) {
                $imageData = file_get_contents($logoPath);
                $mimeType = mime_content_type($logoPath);
                return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
            }
        }
        
        return null;
    }
}