<?php

use App\Http\Controllers\AiPracticeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaystackWebhookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/paystack/webhook', [PaystackWebhookController::class, 'webhook'])->name('paystack.webhook');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/messages', [AiPracticeController::class, 'inbox'])->name('inbox');
    Route::get('/ai-practice/{persona}', [AiPracticeController::class, 'show'])->name('ai-practice.show');
    Route::post('/ai-practice/{persona}/message', [AiPracticeController::class, 'reply'])
        ->name('ai-practice.reply')->middleware('throttle:30,1');
    Route::post('/paystack/ai-practice/activate', [AiPracticeController::class, 'activate'])
        ->name('paystack.ai-practice.activate')->middleware('throttle:10,1');
    Route::get('/paystack/ai-practice/callback', [AiPracticeController::class, 'callback'])
        ->name('paystack.ai-practice.callback');

    Route::get('/tutor', [TutorController::class, 'show'])->name('tutor');
    Route::post('/tutor/message', [TutorController::class, 'reply'])->name('tutor.reply')->middleware('throttle:30,1');

    Route::get('/wallet', [WalletController::class, 'show'])->name('wallet');
    Route::get('/withdrawals', [WithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals', [WithdrawalController::class, 'store'])
        ->name('withdrawals.store')->middleware('throttle:5,1');

    Route::get('/super-admin', [SuperAdminController::class, 'index'])->name('super-admin.dashboard');
    Route::get('/admin/withdrawals', [WithdrawalController::class, 'adminIndex'])->name('admin.withdrawals.index');
    Route::post('/admin/withdrawals/credit', [WithdrawalController::class, 'creditEarnings'])
        ->name('admin.withdrawals.credit')->middleware('throttle:10,1');
    Route::post('/admin/withdrawals/{withdrawal}/paid', [WithdrawalController::class, 'markPaid'])
        ->name('admin.withdrawals.paid');
    Route::post('/admin/withdrawals/{withdrawal}/reject', [WithdrawalController::class, 'reject'])
        ->name('admin.withdrawals.reject');
});
