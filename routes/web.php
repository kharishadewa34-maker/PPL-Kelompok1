<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantAccountController;
use App\Http\Controllers\TenantBillController;
use App\Http\Controllers\TenantComplaintController;
use App\Http\Controllers\TenantController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/admin', DashboardController::class)
        ->middleware(EnsureUserRole::class.':admin')->name('admin.dashboard');
    Route::get('/admin/tagihan', [BillController::class, 'index'])->middleware(EnsureUserRole::class.':admin')->name('admin.bills.index');
    Route::middleware(EnsureUserRole::class.':admin')->prefix('admin/tagihan')->name('admin.bills.')->group(function (): void {
        Route::get('/masa-sewa/{lease}/buat', [BillController::class, 'create'])->name('create');
        Route::post('/masa-sewa/{lease}', [BillController::class, 'store'])->name('store');
    });
    Route::prefix('admin/keluhan')->name('admin.complaints.')->middleware(EnsureUserRole::class.':admin')->group(function (): void {
        Route::get('/', [ComplaintController::class, 'index'])->name('index');
        Route::get('/{complaint}', [ComplaintController::class, 'show'])->name('show');
        Route::post('/{complaint}/tindak-lanjut', [ComplaintController::class, 'followup'])->name('followup.store');
        Route::patch('/{complaint}/status', [ComplaintController::class, 'updateStatus'])->name('status.update');
    });
    Route::prefix('admin')->name('admin.')->middleware(EnsureUserRole::class.':admin')->group(function (): void {
        Route::get('laporan', ReportController::class)->name('reports.index');
        Route::get('pembayaran', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('pembayaran/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::get('pembayaran/{payment}/bukti', [PaymentController::class, 'proof'])->name('payments.proof');
        Route::patch('pembayaran/{payment}', [PaymentController::class, 'verify'])->name('payments.verify');
        Route::resource('kamar', RoomController::class)
            ->parameters(['kamar' => 'room'])
            ->names('rooms')
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('fasilitas', FacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->names('facilities')
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('penghuni', TenantController::class)
            ->parameters(['penghuni' => 'tenant'])
            ->names('tenants')
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::get('penghuni/{tenant}/akun', [TenantAccountController::class, 'create'])->name('tenants.account.create');
        Route::post('penghuni/{tenant}/akun', [TenantAccountController::class, 'store'])->name('tenants.account.store');
        Route::prefix('penghuni/{tenant}/masa-sewa')->name('tenants.leases.')->controller(LeaseController::class)->scopeBindings()->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{lease}/edit', 'edit')->name('edit');
            Route::patch('/{lease}', 'update')->name('update');
        });
    });
    Route::get('/penghuni', [DashboardController::class, 'tenant'])
        ->middleware(EnsureUserRole::class.':penghuni')->name('penghuni.dashboard');
    Route::get('/penghuni/tagihan', [TenantBillController::class, 'index'])
        ->middleware(EnsureUserRole::class.':penghuni')->name('penghuni.bills.index');
    Route::prefix('penghuni')->name('penghuni.')->middleware(EnsureUserRole::class.':penghuni')->group(function (): void {
        Route::get('pembayaran', [PaymentController::class, 'mine'])->name('payments.index');
        Route::get('tagihan/{bill}', [TenantBillController::class, 'show'])->name('bills.show');
        Route::get('tagihan/{bill}/bayar', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('tagihan/{bill}/bayar', [PaymentController::class, 'store'])->name('payments.store');
    });
    Route::prefix('penghuni/keluhan')->name('penghuni.complaints.')->middleware(EnsureUserRole::class.':penghuni')->controller(TenantComplaintController::class)->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{complaint}', 'show')->whereNumber('complaint')->name('show');
    });
});
