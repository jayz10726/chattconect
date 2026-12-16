<?php

use App\Http\Controllers\AiPracticeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaystackWebhookController;
use App\Http\Controllers\PortalSectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\WithdrawalPaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| Paystack Webhook
|--------------------------------------------------------------------------
*/

Route::post('/paystack/webhook', [
    PaystackWebhookController::class,
    'webhook',
])->name('paystack.webhook');

/*
|--------------------------------------------------------------------------
| Withdrawal Payment Callback
|--------------------------------------------------------------------------
*/

Route::get('/withdrawals/payment/callback', [
    WithdrawalPaymentController::class,
    'callback',
])->name('withdrawals.payment.callback');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1');

});

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile');

    Route::post('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    // AI Practice
    Route::get('/messages', [AiPracticeController::class, 'inbox'])
        ->name('inbox');

    Route::get('/ai-practice/{persona}', [AiPracticeController::class, 'show'])
        ->name('ai-practice.show');

    Route::post('/ai-practice/{persona}/message', [AiPracticeController::class, 'reply'])
        ->name('ai-practice.reply')
        ->middleware('throttle:30,1');

    Route::post('/paystack/ai-practice/activate', [AiPracticeController::class, 'activate'])
        ->name('paystack.ai-practice.activate')
        ->middleware('throttle:10,1');

    Route::get('/paystack/ai-practice/callback', [AiPracticeController::class, 'callback'])
        ->name('paystack.ai-practice.callback');

    // Tutor
    Route::get('/tutor', [TutorController::class, 'show'])
        ->name('tutor');

    Route::post('/tutor/message', [TutorController::class, 'reply'])
        ->name('tutor.reply')
        ->middleware('throttle:30,1');

    // Portal Sections
    Route::get('/site-products', [PortalSectionController::class, 'siteProducts'])
        ->name('site-products');

    Route::get('/surveys', [PortalSectionController::class, 'surveys'])
        ->name('surveys');

    Route::get('/ai-training', [PortalSectionController::class, 'aiTraining'])
        ->name('ai-training');

    // Wallet
    Route::get('/wallet', [WalletController::class, 'show'])
        ->name('wallet');

    // Withdrawals
    Route::get('/withdrawals', [WithdrawalController::class, 'index'])
        ->name('withdrawals.index');

    Route::post('/withdrawals', [WithdrawalController::class, 'store'])
        ->name('withdrawals.store')
        ->middleware('throttle:5,1');

    // Super Admin
    Route::get('/super-admin', [SuperAdminController::class, 'index'])
        ->name('super-admin.dashboard');

    // Admin Withdrawal Management
    Route::get('/admin/withdrawals', [WithdrawalController::class, 'adminIndex'])
        ->name('admin.withdrawals.index');

    Route::post('/admin/withdrawals/credit', [WithdrawalController::class, 'creditEarnings'])
        ->name('admin.withdrawals.credit')
        ->middleware('throttle:10,1');

    Route::post('/admin/withdrawals/{withdrawal}/paid', [WithdrawalController::class, 'markPaid'])
        ->name('admin.withdrawals.paid');

    Route::post('/admin/withdrawals/{withdrawal}/reject', [WithdrawalController::class, 'reject'])
        ->name('admin.withdrawals.reject');

});