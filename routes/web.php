<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\{SignupController,LoginController,OtpController,LogoutController};

use App\Http\Controllers\{

    KycController, DashboardController, WalletController, TransactionController,

    SendController, ReceiveController, FundController, WithdrawController,

    FxController, PaymentController, BeneficiaryController, ProfileController,

    NotificationController, DisputeController, SupportController, ShopController, OrderController

};

use App\Http\Controllers\DemoController;
use App\Http\Controllers\Admin\{

    AdminDashboardController, CustomerController as AdminCustomerController,

    AdminTransactionController, ComplianceController, RiskController, LedgerController,

    SettlementController, ReconciliationController, FundingAdminController, FxAdminController,

    ReportController, UsersRolesController, AuditController, AdminSettingsController

};



Route::get('/', fn() => view('landing'));



// Auth

Route::get('/signup',  [SignupController::class, 'show']);

Route::post('/signup', [SignupController::class, 'store']);

Route::get('/login',   [LoginController::class,  'show'])->name('login');

Route::post('/login',  [LoginController::class,  'store']);

Route::get('/otp',     [OtpController::class,    'show']);

Route::post('/otp',    [OtpController::class,    'verify']);

Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');



// KYC – post-signup, pre-dashboard

Route::get('/kyc',           [KycController::class, 'show'])->middleware('kyc.access');

Route::post('/kyc/process',  [KycController::class, 'process'])->middleware('kyc.access');



// Customer area

Route::middleware('auth.customer')->group(function () {

    Route::get('/dashboard',     [DashboardController::class,    'index'])->name('dashboard');

    Route::get('/wallet',        [WalletController::class,       'index']);

    Route::get('/transactions',  [TransactionController::class,  'index']);

    Route::get('/send',          [SendController::class,         'index']);

    Route::post('/send',         [SendController::class,         'transfer']);

    Route::get('/receive',       [ReceiveController::class,      'index']);

    Route::get('/fund',          [FundController::class,         'index']);

    Route::get('/withdraw',      [WithdrawController::class,     'index']);

    Route::get('/fx',            [FxController::class,           'index']);

    Route::get('/payments',      [PaymentController::class,      'index']);

    Route::get('/beneficiaries', [BeneficiaryController::class,  'index']);

    Route::get('/profile',       [ProfileController::class,      'index']);

    Route::get('/notifications', [NotificationController::class, 'index']);

    Route::get('/disputes',      [DisputeController::class,      'index']);

    Route::get('/support',       [SupportController::class,      'index']);

    Route::get('/shop',          [ShopController::class,         'index']);

    Route::get('/orders',        [OrderController::class,        'index']);

});



// Admin area

Route::middleware(['auth.customer','auth.admin'])->prefix('admin')->group(function () {

    Route::get('/',              [AdminDashboardController::class,  'index'])->name('admin');

    Route::get('/customers',     [AdminCustomerController::class,   'index']);

    Route::get('/transactions',  [AdminTransactionController::class,'index']);

    Route::get('/compliance',    [ComplianceController::class,      'index']);

    Route::get('/risk',          [RiskController::class,            'index']);

    Route::get('/ledger',        [LedgerController::class,          'index']);

    Route::get('/settlement',    [SettlementController::class,      'index']);

    Route::get('/reconciliation',[ReconciliationController::class,  'index']);

    Route::get('/funding',       [FundingAdminController::class,    'index']);

    Route::get('/fx',            [FxAdminController::class,         'index']);

    Route::get('/reports',       [ReportController::class,          'index']);

    Route::get('/users-roles',   [UsersRolesController::class,      'index']);

    Route::get('/audit',         [AuditController::class,           'index']);

    Route::get('/settings',      [AdminSettingsController::class,   'index']);

});


// Demo testing (sandbox only)
Route::get('/demo/nfs-status', [DemoController::class, 'nfsStatus']);
Route::post('/demo/clear',     [DemoController::class, 'clearRecord']);

