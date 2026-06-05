<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC MARKETING ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('public.home'))->name('home');
Route::get('/about', fn () => view('public.about'))->name('about');
Route::get('/services', fn () => view('public.services'))->name('services');
Route::get('/savings-plans', fn () => view('public.savings-plans'))->name('savings-plans');
Route::get('/contact', fn () => view('public.contact'))->name('contact');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| USER DASHBOARD ROUTES  (auth middleware)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('dashboard')->name('user.')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('index');
    Route::get('/deposit', [UserDashboardController::class, 'depositPage'])->name('deposit');
    Route::post('/deposit', [UserDashboardController::class, 'submitDeposit'])->name('deposit.submit');
    Route::get('/withdraw', [UserDashboardController::class, 'withdrawPage'])->name('withdraw');
    Route::post('/withdraw', [UserDashboardController::class, 'submitWithdraw'])->name('withdraw.submit');
    Route::get('/transactions', [UserDashboardController::class, 'transactions'])->name('transactions');
    Route::post('/savings-settings', [UserDashboardController::class, 'updateSavingsSettings'])->name('savings.update');
});

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD ROUTES  (auth + admin gate)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('index');

    // User Management
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminDashboardController::class, 'createUser'])->name('users.create');
    Route::post('/users/create', [AdminDashboardController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}', [AdminDashboardController::class, 'userProfile'])->name('users.show');
    Route::post('/users/{user}/adjust', [AdminDashboardController::class, 'adjustBalance'])->name('users.adjust');

    // Transactions Queue
    Route::get('/transactions', [AdminDashboardController::class, 'transactions'])->name('transactions');
    Route::post('/transactions/{transaction}/approve', [AdminDashboardController::class, 'approveTransaction'])->name('transactions.approve');
    Route::post('/transactions/{transaction}/decline', [AdminDashboardController::class, 'declineTransaction'])->name('transactions.decline');
    Route::post('/transactions/{transaction}/mark-paid', [AdminDashboardController::class, 'markWithdrawalPaid'])->name('transactions.mark-paid');

    // Transaction History
    Route::get('/transaction-history', [AdminDashboardController::class, 'transactionHistory'])->name('history');
    Route::get('/transaction-history/export', [AdminDashboardController::class, 'exportTransactionHistory'])->name('history.export');

    // Manual Funding
    Route::get('/funding', [AdminDashboardController::class, 'manualFunding'])->name('funding');
    Route::post('/funding', [AdminDashboardController::class, 'processManualFunding'])->name('funding.process');
});
