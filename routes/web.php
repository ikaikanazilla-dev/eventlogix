<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminGudang\CategoryController;
use App\Http\Controllers\AdminGudang\DashboardController as AdminDashboardController;
use App\Http\Controllers\AdminGudang\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ConditionLogController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\KoordinatorEvent\DashboardController as KoordinatorDashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LogisticRequestController;
use App\Http\Controllers\Manajer\DashboardController as ManajerDashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PetugasLapangan\DashboardController as PetugasDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// Authenticated Routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Role-based redirect helper
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->role->dashboardRoute());
    })->name('dashboard');

    // Role Dashboards
    Route::middleware('role:admin_gudang')->prefix('admin-gudang')->name('admin-gudang.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::patch('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    });

    Route::middleware('role:koordinator_event')->prefix('koordinator-event')->name('koordinator-event.')->group(function () {
        Route::get('/dashboard', [KoordinatorDashboardController::class, 'index'])->name('dashboard');
    });

    Route::middleware('role:petugas_lapangan')->prefix('petugas-lapangan')->name('petugas-lapangan.')->group(function () {
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    });

    Route::middleware('role:manajer')->prefix('manajer')->name('manajer.')->group(function () {
        Route::get('/dashboard', [ManajerDashboardController::class, 'index'])->name('dashboard');
    });

    // Inventory & Stock Management
    Route::resource('inventory', InventoryController::class);
    Route::post('/inventory/{item}/adjust-stock', [InventoryController::class, 'adjustStock'])
        ->middleware('role:admin_gudang')
        ->name('inventory.adjust-stock');

    // Events Management
    Route::resource('events', EventController::class);

    // Logistics Requests Workflow
    Route::resource('logistics', LogisticRequestController::class)->except(['destroy']);
    Route::post('/logistics/{logistic}/submit', [LogisticRequestController::class, 'submit'])->name('logistics.submit');
    Route::post('/logistics/{logistic}/stock-check', [LogisticRequestController::class, 'stockCheck'])
        ->middleware('role:admin_gudang,manajer')
        ->name('logistics.stock-check');
    Route::post('/logistics/{logistic}/approve', [LogisticRequestController::class, 'approve'])
        ->middleware('role:admin_gudang,manajer')
        ->name('logistics.approve');
    Route::post('/logistics/{logistic}/reject', [LogisticRequestController::class, 'reject'])
        ->middleware('role:admin_gudang,manajer')
        ->name('logistics.reject');
    Route::post('/logistics/{logistic}/transition', [LogisticRequestController::class, 'transition'])
        ->middleware('role:admin_gudang')
        ->name('logistics.transition');

    // Borrowings & Returns
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/{borrowing}', [BorrowingController::class, 'show'])->name('borrowings.show');
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'processReturn'])
        ->middleware('role:admin_gudang,petugas_lapangan')
        ->name('borrowings.return');

    // Distributions & Surat Jalan
    Route::get('/distributions', [DistributionController::class, 'index'])->name('distributions.index');
    Route::get('/distributions/create', [DistributionController::class, 'create'])
        ->middleware('role:admin_gudang')
        ->name('distributions.create');
    Route::post('/distributions', [DistributionController::class, 'store'])
        ->middleware('role:admin_gudang')
        ->name('distributions.store');
    Route::get('/distributions/{distribution}', [DistributionController::class, 'show'])->name('distributions.show');
    Route::post('/distributions/{distribution}/status', [DistributionController::class, 'updateStatus'])
        ->middleware('role:admin_gudang,petugas_lapangan')
        ->name('distributions.status');
    Route::get('/distributions/{distribution}/surat-jalan', [DistributionController::class, 'suratJalan'])
        ->name('distributions.surat-jalan');
    Route::get('/distributions/{distribution}/surat-jalan/pdf', [DistributionController::class, 'suratJalanPdf'])
        ->name('distributions.surat-jalan.pdf');

    // Condition Monitoring
    Route::get('/conditions', [ConditionLogController::class, 'index'])->name('conditions.index');
    Route::post('/conditions', [ConditionLogController::class, 'store'])
        ->middleware('role:admin_gudang,petugas_lapangan')
        ->name('conditions.store');

    // Reports & Exports
    Route::middleware('role:admin_gudang,manajer')->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel', [ReportController::class, 'exportExcel'])->name('export.excel');
    });

    // Notifications & Activity Logs
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('role:admin_gudang,manajer')
        ->name('activity-logs.index');

    // Profile & Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
