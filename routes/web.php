<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Operator\DashboardController;
use App\Http\Controllers\Operator\LoanRequestController;
use App\Http\Controllers\Operator\OperatorController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ArchiveController as AdminArchiveController;
use App\Http\Controllers\Admin\LoanRequestController as AdminLoanRequestController;
use App\Http\Controllers\Admin\OperatorController as AdminOperatorController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ArchiveTypeController as AdminArchiveTypeController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;

use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return $user->isAdmin() 
            ? redirect()->route('admin.dashboard')
            : redirect()->route('operator.loan-requests.create');
    }
    return redirect()->route('auth.form');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showAuthForm'])->name('auth.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profile routes (accessible by all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// Operator routes
Route::prefix('operator')
    ->middleware(['auth', 'operator'])
    ->name('operator.')
    ->group(function () {
        
        // Loan Requests
        Route::prefix('loan-requests')->name('loan-requests.')->group(function () {
            Route::get('/', [LoanRequestController::class, 'index'])->name('index');
            Route::get('/create', [LoanRequestController::class, 'create'])->name('create');
            Route::post('/', [LoanRequestController::class, 'store'])->name('store');
            Route::get('/{id}', [LoanRequestController::class, 'show'])->name('show');
            Route::post('/check', [LoanRequestController::class, 'checkArchive'])->name('check');
            Route::get('/books', [LoanRequestController::class, 'getBooks'])->name('books');
            Route::get('/export', [LoanRequestController::class, 'export'])->name('export');
        });

        // Archives
        Route::prefix('archives')->name('archives.')->group(function () {
            Route::get('/borrowed', [LoanRequestController::class, 'borrowed'])->name('borrowed');
            Route::get('/available', [LoanRequestController::class, 'searchAvailable'])->name('available');
            Route::get('/missing', [LoanRequestController::class, 'missing'])->name('missing');
        });

        // Other operator pages (jika masih ada)
        Route::get('/all-archive-old', [OperatorController::class, 'showArchive'])->name('all-archive-old');
        Route::get('/borrowed-old', [OperatorController::class, 'showBorrowed'])->name('borrowed-old');
        Route::get('/profile-old', [OperatorController::class, 'showProfile'])->name('profile-old');
        Route::put('/profile/update', [OperatorController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [OperatorController::class, 'updatePassword'])->name('profile.password');
        Route::post('/profile/photo', [OperatorController::class, 'updatePhoto'])->name('profile.photo');
    });

// Admin routes
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Loan Requests Management
        Route::prefix('loan-requests')->name('loan-requests.')->group(function () {
            Route::get('/', [AdminLoanRequestController::class, 'index'])->name('index');
            Route::get('/pending', [AdminLoanRequestController::class, 'pending'])->name('pending');
            Route::get('/approved', [AdminLoanRequestController::class, 'approved'])->name('approved');
            Route::get('/rejected', [AdminLoanRequestController::class, 'rejected'])->name('rejected');
            Route::get('/returned', [AdminLoanRequestController::class, 'returned'])->name('returned');
            Route::get('/create', [AdminLoanRequestController::class, 'create'])->name('create');
            Route::post('/', [AdminLoanRequestController::class, 'store'])->name('store');
            Route::get('/{id}', [AdminLoanRequestController::class, 'show'])->name('show');
            Route::post('/{id}/approve', [AdminLoanRequestController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [AdminLoanRequestController::class, 'reject'])->name('reject');
            Route::post('/{id}/return', [AdminLoanRequestController::class, 'return'])->name('return');
            Route::post('/manual-entry', [AdminLoanRequestController::class, 'manualEntry'])->name('manual-entry');
            Route::get('/{id}/print', [AdminLoanRequestController::class, 'print'])->name('print');
            Route::get('/export/excel', [AdminLoanRequestController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [AdminLoanRequestController::class, 'exportPdf'])->name('export.pdf');
        });
        
        // Archive Books Management
        Route::prefix('archives')->name('archives.')->group(function () {
            Route::get('/', [AdminArchiveController::class, 'index'])->name('index');
            Route::get('/create', [AdminArchiveController::class, 'create'])->name('create');
            Route::post('/', [AdminArchiveController::class, 'store'])->name('store');
            Route::get('/{id}', [AdminArchiveController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [AdminArchiveController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AdminArchiveController::class, 'update'])->name('update');
            Route::delete('/{id}', [AdminArchiveController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/status', [AdminArchiveController::class, 'updateStatus'])->name('update-status');
            Route::get('/check-availability', [AdminArchiveController::class, 'checkAvailability'])->name('check-availability');
            Route::get('/export/excel', [AdminArchiveController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [AdminArchiveController::class, 'exportPdf'])->name('export.pdf');
        });
        
        // Archive Types Management
        Route::prefix('archive-types')->name('archive-types.')->group(function () {
            Route::get('/', [AdminArchiveTypeController::class, 'index'])->name('index');
            Route::post('/', [AdminArchiveTypeController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AdminArchiveTypeController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AdminArchiveTypeController::class, 'update'])->name('update');
            Route::delete('/{id}', [AdminArchiveTypeController::class, 'destroy'])->name('destroy');
        });
        
        // Operators Management
        Route::prefix('operators')->name('operators.')->group(function () {
            Route::get('/', [AdminOperatorController::class, 'index'])->name('index');
            Route::get('/create', [AdminOperatorController::class, 'create'])->name('create');
            Route::post('/', [AdminOperatorController::class, 'store'])->name('store');
            Route::get('/{id}', [AdminOperatorController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [AdminOperatorController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AdminOperatorController::class, 'update'])->name('update');
            Route::delete('/{id}', [AdminOperatorController::class, 'destroy'])->name('destroy');
            Route::put('/{id}/status', [AdminOperatorController::class, 'toggleStatus'])->name('toggle-status');
            Route::put('/{id}/reset-password', [AdminOperatorController::class, 'resetPassword'])->name('reset-password');
            Route::get('/export/excel', [AdminOperatorController::class, 'exportExcel'])->name('export.excel');
        });
        
        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [AdminReportController::class, 'index'])->name('index');
            Route::get('/statistics', [AdminReportController::class, 'statistics'])->name('statistics');
            Route::get('/loan-requests', [AdminReportController::class, 'loanRequests'])->name('loan-requests');
            Route::get('/archive-usage', [AdminReportController::class, 'archiveUsage'])->name('archive-usage');
            Route::get('/operator-activity', [AdminReportController::class, 'operatorActivity'])->name('operator-activity');
            Route::get('/export/excel', [AdminReportController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [AdminReportController::class, 'exportPdf'])->name('export.pdf');
        });
        
        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [AdminSettingController::class, 'index'])->name('index');
            Route::put('/profile', [AdminSettingController::class, 'updateProfile'])->name('update-profile');
            Route::put('/password', [AdminSettingController::class, 'updatePassword'])->name('update-password');
            Route::put('/system', [AdminSettingController::class, 'updateSystem'])->name('update-system');
            Route::post('/photo', [AdminSettingController::class, 'updatePhoto'])->name('update-photo');
            Route::delete('/photo', [AdminSettingController::class, 'deletePhoto'])->name('delete-photo');
        });
        
        // API Endpoints for Dashboard
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('/dashboard/stats', [AdminDashboardController::class, 'getStats'])->name('dashboard.stats');
            Route::get('/dashboard/chart', [AdminDashboardController::class, 'getChartData'])->name('dashboard.chart');
            Route::get('/dashboard/activities', [AdminDashboardController::class, 'getRecentActivities'])->name('dashboard.activities');
        });
    });

// Redirect root to admin dashboard if authenticated as admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
});