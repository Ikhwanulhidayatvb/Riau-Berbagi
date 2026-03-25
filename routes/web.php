<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleLoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CkeditorController;
use App\Http\Middleware\VerifyCsrfToken;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// 1. area publik & user biasa (semua orang)

Route::get('/', [HomeController::class, 'home'])->name('homepage');

Route::get('/auth/google', [GoogleLoginController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleLoginController::class, 'handleGoogleCallback']);
Route::get('/donasi/campaign/{id}/detail', [HomeController::class, 'detail'])->name('detail');
Route::post('/store/donasi', [HomeController::class, 'store'])->name('storeDonasi');
Route::post('/like/{id}', [HomeController::class, 'like'])->name('donasi.like');
Route::post('midtrans/notification', [HomeController::class, 'midtransNotify'])
    ->name('midtrans.notify');

Route::get('/donasi', [HomeController::class, 'donations'])->name('donations');

Route::get('/category/{id}/edit',   [CategoryController::class, 'edit'])->name('category.edit');
Route::put('/category/{id}/update', [CategoryController::class, 'update'])->name('category.update');

Route::get('/create/{id}/donasi', [HomeController::class, 'create'])->name('createDonasi');
Route::get('/sukses/payment', [HomeController::class, 'paymentFromFinish'])->name('midtrans.finish');
Route::get('/csrf-token', fn() => response()->json(['token' => csrf_token()]));
Route::post('/ckeditor/upload', [CkeditorController::class, 'upload'])
    ->name('ckeditor.upload');






Route::get('/welcome', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});
Route::get('/_intended', fn() => ['intended' => session('url.intended')]);
Route::get('/_clear-intended', function () {
    session()->forget('url.intended');
    return 'cleared';
});


// 2. area ADMIN
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard/user', [DashboardController::class, 'admin'])->name('admin');
    Route::get('/dashboard/user/{id}/edit', [DashboardController::class, 'editAdmin'])->name('admin.edit');
    Route::put('/dashboard/user/{id}/update', [DashboardController::class, 'updateAdmin'])->name('admin.update');
    Route::delete('/dashboard/user/{id}/delete', [DashboardController::class, 'destroyAdmin'])->name('admin.destroy');
    Route::get('/rincian/{id}', [HomeController::class, 'rincian']);
    Route::get('/d/withdraw', [DashboardController::class, 'withdraw'])->name('d.withdraw');
    Route::get('/d/withdraw/{id}/edit', [DashboardController::class, 'withdrawedit'])->name('d.withdraw.edit');
    Route::put('/d/withdraw/{id}/update', [DashboardController::class, 'withdrawupdate'])->name('d.withdraw.update');
    Route::delete('/campaign/image/{id}', [CampaignController::class, 'deleteImage'])
        ->name('campaign.image.delete');

    Route::get('/category', [CategoryController::class, 'index'])->name('category');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('/category/{id}/update', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
    
    Route::get('/admin/donasi/unpaid', [DashboardController::class, 'unpaid'])
        ->name('admin.donations.unpaid');
    Route::delete('/admin/donasi/unpaid/bulk', [DashboardController::class, 'unpaidBulkDelete'])
        ->name('admin.donations.unpaid.bulk');
    Route::delete('/admin/donasi/unpaid/delete-all', [DashboardController::class, 'unpaidDeleteAll'])
        ->name('admin.donations.unpaid.deleteAll');

    Route::get('/campaign', [CampaignController::class, 'index'])->name('campaign');

    Route::get('/campaign/create', [CampaignController::class, 'create'])->name('campaign.create');
    Route::post('/campaign/store', [CampaignController::class, 'store'])->name('campaign.store');
    Route::get('/campaign/{id}/edit', [CampaignController::class, 'edit'])->name('campaign.edit');
    Route::put('/campaign/{id}/update', [CampaignController::class, 'update'])->name('campaign.update');
    Route::delete('/campaign/{id}/delete', [CampaignController::class, 'destroy'])->name('campaign.destroy');

    Route::get('/d/withdraw', [DashboardController::class, 'withdraw'])->name('d.withdraw');
    Route::get('/d/withdraw/{id}/edit', [DashboardController::class, 'withdrawedit'])->name('d.withdraw.edit');
    Route::put('/d/withdraw/{id}/update', [DashboardController::class, 'withdrawupdate'])->name('d.withdraw.update');
    Route::get('/d/payout', [DashboardController::class, 'payoutIndex'])->name('d.payout');
    Route::post('/d/payout', [DashboardController::class, 'payoutStore'])->name('d.payout.store');

    Route::get('/admin/contacts', [ContactController::class, 'adminIndex'])->name('admin.contacts.index');
    Route::delete('/admin/contacts/{id}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');
});

// 3. area user
Route::get('/dashboard', [HomeController::class, 'home'])->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/rincian/{id}', [HomeController::class, 'rincian']);
    Route::get('/kontak', [ContactController::class, 'form'])->name('contact.form');
    Route::post('/kontak', [ContactController::class, 'store'])
        ->middleware('throttle:6,1')   // anti spam ringan
        ->name('contact.send');
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
// TARUH PALING BAWAH FILE web.php
Route::get('/campaign/{id}', [CampaignController::class, 'show'])
    ->whereNumber('id');


require __DIR__ . '/auth.php';
