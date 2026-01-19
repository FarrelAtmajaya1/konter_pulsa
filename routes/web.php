<?php

use Illuminate\Support\Facades\Route;

// Public
use App\Http\Controllers\LandingController;

// Admin
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Kasir\ReceiptController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\ProviderController as AdminProviderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PulsaTransactionController as AdminPulsaController;

// Kasir
use App\Http\Controllers\Kasir\PulsaTransactionController as KasirPulsaController;
use App\Http\Controllers\Admin\ElectricityTransactionController as AdminPlnController;
use App\Http\Controllers\Admin\EWalletTransactionController as AdminEWalletController;
use App\Http\Controllers\Kasir\ElectricityTransactionController as KasirPlnController;
use App\Http\Controllers\Kasir\EWalletTransactionController as KasirEWalletController;

Route::get('/', fn() => redirect()->route('login'))->name('home');

// ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('/users', AdminUserController::class)->except(['show']);
        Route::resource('/providers', AdminProviderController::class)->except(['show']);
        Route::resource('/products', AdminProductController::class)->except(['show']);

        Route::get('/transaksi/pulsa', [AdminPulsaController::class, 'index'])->name('trx.pulsa.index');
        Route::put('/transaksi/pulsa/{id}/status', [AdminPulsaController::class, 'updateStatus'])->name('trx.pulsa.status');

        Route::get('/transaksi/listrik', [AdminPlnController::class, 'index'])->name('trx.pln.index');
        Route::put('/transaksi/listrik/{id}/status', [AdminPlnController::class, 'updateStatus'])->name('trx.pln.status');

        Route::get('/transaksi/e-wallet', [AdminEWalletController::class, 'index'])->name('trx.ewallet.index');
        Route::put('/transaksi/e-wallet/{id}/status', [AdminEWalletController::class, 'updateStatus'])->name('trx.ewallet.status');

        // Laporan (nama utama + alias)
        Route::get('/laporan', [AdminReportController::class, 'index'])->name('laporan.index');
        Route::get('/laporan', [AdminReportController::class, 'index'])->name('laporan'); // ✅ alias untuk route('admin.laporan')

        // Audit Logs
        Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('audit.index');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');

        Route::get('/transaksi/ewallet', [AdminEWalletController::class, 'index'])->name('trx.ewallet.index');
        Route::put('/transaksi/ewallet/{id}/status', [AdminEWalletController::class, 'updateStatus'])->name('trx.ewallet.status');
    });

// KASIR
Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        Route::get('/transaksi/pulsa', [KasirPulsaController::class, 'index'])->name('trx.pulsa.index');
        Route::get('/transaksi/pulsa/create', [KasirPulsaController::class, 'create'])->name('trx.pulsa.create');
        Route::post('/transaksi/pulsa', [KasirPulsaController::class, 'store'])->name('trx.pulsa.store');
        Route::put('/transaksi/pulsa/{id}/status', [KasirPulsaController::class, 'updateStatus'])->name('trx.pulsa.status');

        Route::get('/transaksi/listrik', [KasirPlnController::class, 'index'])->name('trx.pln.index');
        Route::get('/transaksi/listrik/create', [KasirPlnController::class, 'create'])->name('trx.pln.create');
        Route::post('/transaksi/listrik', [KasirPlnController::class, 'store'])->name('trx.pln.store');
        Route::put('/transaksi/listrik/{id}/status', [KasirPlnController::class, 'updateStatus'])->name('trx.pln.status');

        Route::get('/transaksi/e-wallet', [KasirEWalletController::class, 'index'])->name('trx.ewallet.index');
        Route::get('/transaksi/e-wallet/create', [KasirEWalletController::class, 'create'])->name('trx.ewallet.create');
        Route::post('/transaksi/e-wallet', [KasirEWalletController::class, 'store'])->name('trx.ewallet.store');
        Route::put('/transaksi/e-wallet/{id}/status', [KasirEWalletController::class, 'updateStatus'])->name('trx.ewallet.status');

        Route::get('/struk/pulsa/{id}', [ReceiptController::class, 'pulsa'])->name('struk.pulsa');     // pulsa+data
        Route::get('/struk/ewallet/{id}', [ReceiptController::class, 'ewallet'])->name('struk.ewallet');
        Route::get('/struk/listrik/{id}', [ReceiptController::class, 'listrik'])->name('struk.listrik');
    });

require __DIR__ . '/auth.php';
