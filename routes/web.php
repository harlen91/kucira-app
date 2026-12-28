<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\PublicStatusController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SaaS\LandingPageController;
use App\Http\Controllers\SaaS\SubscriptionController;
use App\Http\Controllers\SaaS\SuperAdminController;

/*
|--------------------------------------------------------------------------
| Public SaaS Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::get('/register', [LandingPageController::class, 'showRegister'])->name('register.show');
Route::post('/register', [LandingPageController::class, 'register'])->middleware('throttle:5,1')->name('register.post');

// Auth Routes (Universal Login)
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Public Status Checker (Pelanggan Laundry)
Route::get('/cek-status', [PublicStatusController::class, 'index'])->name('status-checker.index');
Route::post('/cek-status', [PublicStatusController::class, 'check'])->middleware('throttle:30,1')->name('status-checker.check');

// Webhook Midtrans (Tanpa Session Auth)
Route::post('/subscription/webhook', [SubscriptionController::class, 'webhook'])->name('subscription.webhook');

/*
|--------------------------------------------------------------------------
| SuperAdmin SaaS Routes (Platform Owner)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/tenants', [SuperAdminController::class, 'tenants'])->name('tenants');
    Route::post('/tenants/{tenant}/extend', [SuperAdminController::class, 'extendSubscription'])->name('extend');
    Route::post('/tenants/{tenant}/toggle-suspend', [SuperAdminController::class, 'toggleSuspend'])->name('toggle-suspend');
    Route::post('/tenants/{tenant}/impersonate', [SuperAdminController::class, 'impersonate'])->name('impersonate');
    Route::get('/invoices', [SuperAdminController::class, 'invoices'])->name('invoices');
});

// Stop Impersonating Route
Route::middleware(['auth'])->post('/superadmin/stop-impersonate', [SuperAdminController::class, 'stopImpersonate'])->name('superadmin.stop-impersonate');

/*
|--------------------------------------------------------------------------
| Tenant Subscription & Billing Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/subscription/renew', [SubscriptionController::class, 'renew'])->name('subscription.renew');

    Route::middleware(['can:is-admin'])->group(function () {
        Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
        Route::post('/subscription/checkout', [SubscriptionController::class, 'checkout'])->name('subscription.checkout');
        Route::get('/subscription/pay/{invoice}', [SubscriptionController::class, 'pay'])->name('subscription.pay');
        Route::post('/subscription/simulate/{invoice}', [SubscriptionController::class, 'simulateSuccess'])->name('subscription.simulate');
    });
});

/*
|--------------------------------------------------------------------------
| Protected Operational Routes (Dilindungi Masa Aktif Langganan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.subscription'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shift Management
    Route::get('/shifts', [ShiftController::class, 'index'])->name('shifts.index');
    Route::post('/shifts/open', [ShiftController::class, 'open'])->name('shifts.open');
    Route::get('/shifts/close', [ShiftController::class, 'showCloseForm'])->name('shifts.close.form');
    Route::post('/shifts/close', [ShiftController::class, 'close'])->name('shifts.close');

    // POS / Mesin Kasir (DILINDUNGI SHIFT)
    Route::middleware(['check.shift'])->group(function () {
        Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
        Route::get('/pos/customer-data/{id}', [POSController::class, 'getCustomerData'])->name('pos.customer-data');
        Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
    });

    // Transaksi & Cetak
    Route::resource('transactions', TransactionController::class)->only(['index', 'show', 'update']);
    Route::post('/transactions/{transaction}/pay-full', [TransactionController::class, 'payFull'])->name('transactions.pay-full');
    Route::get('/transactions/{transaction}/print', [PrintController::class, 'receipt'])->name('transactions.print');
    Route::get('/transactions/{transaction}/print-label', [PrintController::class, 'labelTag'])->name('transactions.print-label');
    Route::get('/transactions/{transaction}/print-a4', [PrintController::class, 'invoiceA4'])->name('transactions.print-a4');
    Route::get('/transactions/{transaction}/whatsapp', [PrintController::class, 'whatsapp'])->name('transactions.whatsapp');

    // Profil Saya
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Master Data (Owner / Admin Only)
    Route::middleware(['can:is-admin'])->group(function () {
        Route::resource('services', ServiceController::class);
        Route::resource('customers', CustomerController::class);
        Route::resource('users', UserController::class);

        // Pengeluaran & Inventori
        Route::resource('expenses', ExpenseController::class);
        Route::resource('inventories', InventoryController::class);

        // Laporan
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

        // Pengaturan Sistem & Struk
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
