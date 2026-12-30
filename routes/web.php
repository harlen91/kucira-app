<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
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
use App\Http\Controllers\SaaS\SuperAdminAnnouncementController;
use App\Http\Controllers\SaaS\SuperAdminAuditLogController;
use App\Http\Controllers\SaaS\SuperAdminController;
use App\Http\Controllers\SaaS\SuperAdminInvoiceController;
use App\Http\Controllers\SaaS\SuperAdminLeadController;
use App\Http\Controllers\SaaS\SuperAdminPlanController;

/*
|--------------------------------------------------------------------------
| Public SaaS Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::get('/register', [LandingPageController::class, 'showRegister'])->name('register.show');
Route::post('/register', [LandingPageController::class, 'register'])->middleware('throttle:5,1')->name('register.post');

// SEO Sitemap XML
Route::get('/sitemap.xml', [LandingPageController::class, 'sitemap'])->name('sitemap');

// Auth Routes (Universal Login)
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Forgot & Reset Password Routes
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});

// Email Verification Routes
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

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

    // Manajemen Tenant & Tenant 360
    Route::get('/tenants', [SuperAdminController::class, 'tenants'])->name('tenants');
    Route::get('/tenants/export', [SuperAdminController::class, 'exportTenants'])->name('tenants.export');
    Route::post('/tenants', [SuperAdminController::class, 'storeTenant'])->name('tenants.store');
    Route::get('/tenants/{tenant}', [SuperAdminController::class, 'showTenant'])->name('tenants.show');
    Route::put('/tenants/{tenant}', [SuperAdminController::class, 'updateTenant'])->name('tenants.update');
    Route::post('/tenants/{tenant}/extend', [SuperAdminController::class, 'extendSubscription'])->name('extend');
    Route::post('/tenants/{tenant}/toggle-suspend', [SuperAdminController::class, 'toggleSuspend'])->name('toggle-suspend');
    Route::post('/tenants/{tenant}/impersonate', [SuperAdminController::class, 'impersonate'])->name('impersonate');
    Route::post('/tenants/{tenant}/users/{user}/verify', [SuperAdminController::class, 'verifyUserEmail'])->name('tenants.users.verify');
    Route::post('/tenants/{tenant}/users/{user}/resend-verification', [SuperAdminController::class, 'resendUserVerification'])->name('tenants.users.resend-verification');

    // Manajemen Calon Customer (Leads CRM) & Outreach
    Route::get('/leads', [SuperAdminLeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/export', [SuperAdminLeadController::class, 'export'])->name('leads.export');
    Route::post('/leads', [SuperAdminLeadController::class, 'store'])->name('leads.store');
    Route::get('/leads/{lead}', [SuperAdminLeadController::class, 'show'])->name('leads.show');
    Route::put('/leads/{lead}', [SuperAdminLeadController::class, 'update'])->name('leads.update');
    Route::delete('/leads/{lead}', [SuperAdminLeadController::class, 'destroy'])->name('leads.destroy');
    Route::post('/leads/{lead}/send-email', [SuperAdminLeadController::class, 'sendEmail'])->name('leads.send-email');
    Route::post('/leads/{lead}/send-whatsapp', [SuperAdminLeadController::class, 'sendWhatsapp'])->name('leads.send-whatsapp');
    Route::post('/leads/{lead}/convert', [SuperAdminLeadController::class, 'convertToTenant'])->name('leads.convert');

    // Manajemen Paket Langganan (Plans CRUD)
    Route::get('/plans', [SuperAdminPlanController::class, 'index'])->name('plans.index');
    Route::get('/plans/create', [SuperAdminPlanController::class, 'create'])->name('plans.create');
    Route::post('/plans', [SuperAdminPlanController::class, 'store'])->name('plans.store');
    Route::get('/plans/{plan}/edit', [SuperAdminPlanController::class, 'edit'])->name('plans.edit');
    Route::put('/plans/{plan}', [SuperAdminPlanController::class, 'update'])->name('plans.update');
    Route::post('/plans/{plan}/toggle-active', [SuperAdminPlanController::class, 'toggleActive'])->name('plans.toggle-active');

    // Manajemen Invoice Pro
    Route::get('/invoices', [SuperAdminInvoiceController::class, 'index'])->name('invoices');
    Route::get('/invoices/export', [SuperAdminInvoiceController::class, 'export'])->name('invoices.export');
    Route::post('/invoices/{invoice}/mark-paid', [SuperAdminInvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
    Route::post('/invoices/{invoice}/mark-failed', [SuperAdminInvoiceController::class, 'markFailed'])->name('invoices.mark-failed');

    // Pengumuman / Broadcast ke Tenant
    Route::get('/announcements', [SuperAdminAnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [SuperAdminAnnouncementController::class, 'store'])->name('announcements.store');
    Route::put('/announcements/{announcement}', [SuperAdminAnnouncementController::class, 'update'])->name('announcements.update');
    Route::post('/announcements/{announcement}/toggle-active', [SuperAdminAnnouncementController::class, 'toggleActive'])->name('announcements.toggle-active');
    Route::delete('/announcements/{announcement}', [SuperAdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // Audit Log Aktivitas SuperAdmin
    Route::get('/audit-logs', [SuperAdminAuditLogController::class, 'index'])->name('audit-logs.index');
});

// Stop Impersonating Route
Route::middleware(['auth'])->post('/superadmin/stop-impersonate', [SuperAdminController::class, 'stopImpersonate'])->name('superadmin.stop-impersonate');

// Dismiss pengumuman banner untuk user tenant
Route::middleware(['auth', 'verified'])->post('/announcements/{announcement}/dismiss', [SuperAdminAnnouncementController::class, 'dismiss'])->name('announcements.dismiss');

/*
|--------------------------------------------------------------------------
| Tenant Subscription & Billing Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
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
| Protected Operational Routes (Dilindungi Verifikasi Email & Langganan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'check.subscription'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shift Management
    Route::get('/shifts', [ShiftController::class, 'index'])->name('shifts.index');
    Route::post('/shifts/open', [ShiftController::class, 'open'])->name('shifts.open');
    Route::get('/shifts/close', [ShiftController::class, 'showCloseForm'])->name('shifts.close.form');
    Route::post('/shifts/close', [ShiftController::class, 'close'])->name('shifts.close');

    // POS / Mesin Kasir (DILINDUNGI SHIFT)
    Route::middleware(['check.shift'])->group(function () {
        Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
        Route::get('/pos/customers/search', [POSController::class, 'searchCustomers'])->name('pos.customers.search');
        Route::post('/pos/customers/quick-store', [POSController::class, 'quickStoreCustomer'])->name('pos.customers.quick-store');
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
