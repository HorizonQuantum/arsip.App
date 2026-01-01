<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArchiveBook;
use App\Models\LoanRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = $this->getDashboardStats();
        $recentActivities = $this->getRecentActivities(10);
        $chartData = $this->getChartData();
        $topOperators = $this->getTopOperators(5);
        $topArchives = $this->getTopArchives(5);

        return view('admin.app', compact(
            'stats',
            'recentActivities',
            'chartData',
            'topOperators',
            'topArchives'
        ));
    }

    private function getDashboardStats()
    {
        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');
        $thisMonth = now()->format('Y-m');

        return [
            // Total Counts
            'total_requests' => LoanRequest::count(),
            'pending_requests' => LoanRequest::where('status', 'pending')->count(),
            'approved_requests' => LoanRequest::where('status', 'approved')->count(),
            'returned_requests' => LoanRequest::where('status', 'returned')->count(),
            
            // Archive Stats
            'total_archives' => ArchiveBook::count(),
            'available_archives' => ArchiveBook::available()->count(),
            'borrowed_archives' => ArchiveBook::borrowed()->count(),
            'missing_archives' => ArchiveBook::missing()->count(),
            
            // User Stats
            'total_operators' => User::operators()->active()->count(),
            'total_admins' => User::admins()->active()->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            
            // Today's Stats
            'today_requests' => LoanRequest::whereDate('created_at', $today)->count(),
            'today_pending' => LoanRequest::whereDate('created_at', $today)
                ->where('status', 'pending')
                ->count(),
            'today_approved' => LoanRequest::whereDate('created_at', $today)
                ->where('status', 'approved')
                ->count(),
            
            // Monthly Stats
            'monthly_requests' => LoanRequest::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }

    private function getRecentActivities($limit = 10)
    {
        return LoanRequest::with(['operator', 'archiveBook.archiveType'])
            ->latest()
            ->limit($limit)
            ->get()
            ->map(function ($request) {
                return [
                    'id' => $request->id,
                    'request_code' => $request->request_code,
                    'operator_name' => $request->operator->name,
                    'archive_info' => $request->archiveBook->full_book,
                    'archive_type' => $request->archiveBook->archiveType->name,
                    'registration_number' => $request->registration_number,
                    'related_name' => $request->related_name,
                    'status' => $request->status,
                    'status_text' => $this->getStatusText($request->status),
                    'status_color' => $this->getStatusColor($request->status),
                    'created_at' => $request->created_at,
                    'time_ago' => $request->created_at->diffForHumans(),
                ];
            });
    }

    private function getChartData()
    {
        // Data for last 6 months
        $months = [];
        $data = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthYear = $date->format('Y-m');
            $monthName = $date->translatedFormat('M');
            
            $count = LoanRequest::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            
            $months[] = $monthName;
            $data[] = $count;
        }

        return [
            'months' => $months,
            'data' => $data,
            'total' => array_sum($data),
            'average' => count($data) > 0 ? array_sum($data) / count($data) : 0,
        ];
    }

    private function getTopOperators($limit = 5)
    {
        return User::operators()
            ->active()
            ->withCount(['loanRequests as total_requests' => function($query) {
                $query->where('status', '!=', 'rejected');
            }])
            ->withCount(['loanRequests as pending_requests' => function($query) {
                $query->where('status', 'pending');
            }])
            ->withCount(['loanRequests as approved_requests' => function($query) {
                $query->where('status', 'approved');
            }])
            ->orderByDesc('total_requests')
            ->limit($limit)
            ->get()
            ->map(function ($operator) {
                return [
                    'id' => $operator->id,
                    'name' => $operator->name,
                    'department' => $operator->department,
                    'photo_url' => $operator->photo_url,
                    'total_requests' => $operator->total_requests,
                    'pending_requests' => $operator->pending_requests,
                    'approved_requests' => $operator->approved_requests,
                    'efficiency' => $operator->total_requests > 0 
                        ? round(($operator->approved_requests / $operator->total_requests) * 100, 1)
                        : 0,
                ];
            });
    }

    private function getTopArchives($limit = 5)
    {
        return ArchiveBook::with(['archiveType'])
            ->withCount(['loanRequests as borrow_count' => function($query) {
                $query->where('status', 'approved');
            }])
            ->orderByDesc('borrow_count')
            ->limit($limit)
            ->get()
            ->map(function ($archive) {
                return [
                    'id' => $archive->id,
                    'full_book' => $archive->full_book,
                    'archive_type' => $archive->archiveType->name,
                    'year' => $archive->year,
                    'status' => $archive->status,
                    'status_text' => $archive->status_text,
                    'borrow_count' => $archive->borrow_count,
                    'location' => $archive->location,
                ];
            });
    }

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

    private function getStatusColor($status)
    {
        $colors = [
            'pending' => 'orange',
            'approved' => 'green',
            'rejected' => 'red',
            'returned' => 'blue',
        ];
        
        return $colors[$status] ?? 'gray';
    }

    // API Endpoints
    public function getStats(Request $request)
    {
        $stats = $this->getDashboardStats();
        return response()->json($stats);
    }

    public function getChartDataApi(Request $request)
    {
        $data = $this->getChartData();
        return response()->json($data);
    }

    public function getRecentActivitiesApi(Request $request)
    {
        $limit = $request->get('limit', 10);
        $activities = $this->getRecentActivities($limit);
        return response()->json($activities);
    }
}