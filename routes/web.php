<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashShiftController;
use App\Http\Controllers\CrmController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\ErpController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ScmController;
use App\Http\Controllers\SumopodWebhookController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes: UMKM Penjual Minuman (ERP - SCM - CRM)
|--------------------------------------------------------------------------
*/

// Beranda utama: langsung arahkan ke Kasir POS (akan dialihkan ke Login jika belum masuk)
Route::get('/', function () {
    return redirect()->route('seller.pos');
});

// ==========================================
// AUTENTIKASI PENGELOLA (LOGIN, LOGOUT)
// Pendaftaran mandiri ditutup: akun pengelola hanya boleh dibuat oleh
// pemilik lewat perintah `php artisan user:create`.
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// PORTAL PENJUAL (KASIR, SCM, ERP, CRM) - DILINDUNGI AUTH + ROLE
// ==========================================
Route::prefix('seller')->middleware('auth')->group(function () {
    // 1. Kasir POS Minuman (owner & kasir)
    Route::middleware('role:owner,cashier')->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('seller.pos');
        Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('seller.pos.checkout');
        Route::get('/pos/receipt/{id}', [PosController::class, 'getReceipt'])->name('seller.pos.receipt');
        Route::get('/pos/payment-status/{id}', [PosController::class, 'getPaymentStatus'])->name('seller.pos.payment.status');

        // Kas & Tutup Kas (shift kasir): owner & kasir
        Route::get('/shift', [CashShiftController::class, 'index'])->name('seller.shift');
        Route::post('/shift/open', [CashShiftController::class, 'store'])->name('seller.shift.open');
        Route::post('/shift/{shift}/close', [CashShiftController::class, 'close'])->name('seller.shift.close');
        Route::post('/shift/{shift}/cash-out', [CashShiftController::class, 'storeCashOut'])->name('seller.shift.cash-out');
        Route::get('/shift/{shift}/print', [CashShiftController::class, 'print'])->name('seller.shift.print');
    });

    // 2-5. Manajemen SCM, ERP, CRM, & Analisis: khusus owner
    Route::middleware('role:owner')->group(function () {
        // SCM (Stok Bahan Baku, Resep, & Supplier)
        Route::get('/scm', [ScmController::class, 'index'])->name('seller.scm');
        Route::post('/scm/material', [ScmController::class, 'storeMaterial'])->name('seller.scm.material');
        Route::delete('/scm/material/{id}', [ScmController::class, 'destroyMaterial'])->name('seller.scm.material.destroy');
        Route::post('/scm/restock', [ScmController::class, 'restock'])->name('seller.scm.restock');
        Route::post('/scm/product', [ScmController::class, 'storeProduct'])->name('seller.scm.product');
        Route::delete('/scm/product/{id}', [ScmController::class, 'destroyProduct'])->name('seller.scm.product.destroy');
        Route::post('/scm/supplier', [ScmController::class, 'storeSupplier'])->name('seller.scm.supplier');
        Route::delete('/scm/supplier/{id}', [ScmController::class, 'destroySupplier'])->name('seller.scm.supplier.destroy');

        // ERP (Keuangan, Laba Rugi, & Arus Kas)
        Route::get('/erp', [ErpController::class, 'index'])->name('seller.erp');
        Route::get('/erp/export', [ErpController::class, 'exportCsv'])->name('seller.erp.export');
        Route::get('/erp/print', [ErpController::class, 'printReport'])->name('seller.erp.print');
        Route::post('/erp/cashflow', [ErpController::class, 'storeCashFlow'])->name('seller.erp.cashflow');
        Route::put('/erp/cashflow/{id}', [ErpController::class, 'updateCashFlow'])->name('seller.erp.cashflow.update');
        Route::delete('/erp/cashflow/{id}', [ErpController::class, 'destroyCashFlow'])->name('seller.erp.cashflow.destroy');
        Route::delete('/erp/transaction/{id}', [ErpController::class, 'destroyTransaction'])->name('seller.erp.transaction.destroy');

        // CRM (Pelanggan, Poin Loyalitas, & WhatsApp Promo)
        Route::get('/crm', [CrmController::class, 'index'])->name('seller.crm');
        Route::post('/crm/customer', [CrmController::class, 'storeCustomer'])->name('seller.crm.customer');
        Route::put('/crm/customer/{id}', [CrmController::class, 'updateCustomer'])->name('seller.crm.customer.update');
        Route::delete('/crm/customer/{id}', [CrmController::class, 'destroyCustomer'])->name('seller.crm.customer.destroy');
        Route::get('/crm/{id}', [CrmController::class, 'show'])->name('seller.crm.detail');
        Route::post('/crm/customer/{id}/points', [CrmController::class, 'adjustPoints'])->name('seller.crm.customer.points');
        Route::delete('/crm/loyalty-log/{id}', [CrmController::class, 'destroyLoyaltyLog'])->name('seller.crm.loyalty.destroy');

        // Analisis Bisnis & Visualisasi Data
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('seller.analytics');
        Route::post('/analytics/waste', [AnalyticsController::class, 'storeWaste'])->name('seller.analytics.waste');
        Route::delete('/analytics/waste/{id}', [AnalyticsController::class, 'destroyWaste'])->name('seller.analytics.waste.destroy');
    });
});

// ==========================================
// PORTAL PELANGGAN (KLAIM POIN & LOYALITAS)
// ==========================================
Route::prefix('customer')->group(function () {
    Route::get('/claim', [CustomerPortalController::class, 'claimView'])->name('customer.claim');
    Route::post('/claim', [CustomerPortalController::class, 'processClaim'])->name('customer.claim.process');
    Route::get('/loyalty/{phone}', [CustomerPortalController::class, 'loyaltyView'])->name('customer.loyalty');
});

// ==========================================
// SUMOPOD PAYMENT WEBHOOK (tidak butuh CSRF)
// ==========================================
Route::post('/webhook/sumopod', [SumopodWebhookController::class, 'handle'])
    ->name('webhook.sumopod')
    ->withoutMiddleware([VerifyCsrfToken::class]);
