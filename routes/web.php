<?php

use App\Http\Controllers\ArtistController;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Admin (didaftarkan lebih dulu agar /create tidak bentrok dengan /{id})
    Route::middleware(AdminOnly::class)->group(function () {
        Route::resource('artists', ArtistController::class)->except(['show']);
        Route::resource('artworks', ArtworkController::class)->except(['index', 'show']);
        Route::resource('exhibitions', ExhibitionController::class)->except(['index', 'show']);
        Route::resource('auctions', AuctionController::class)->only(['create', 'store', 'destroy']);
        Route::post('/auctions/{auction}/close', [AuctionController::class, 'close'])->name('auctions.close');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // Admin & User
    Route::get('/artworks', [ArtworkController::class, 'index'])->name('artworks.index');
    Route::get('/exhibitions', [ExhibitionController::class, 'index'])->name('exhibitions.index');
    Route::get('/auctions', [AuctionController::class, 'index'])->name('auctions.index');
    Route::get('/auctions/{auction}', [AuctionController::class, 'show'])->name('auctions.show');
    Route::post('/auctions/{auction}/bid', [AuctionController::class, 'bid'])->name('auctions.bid');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
});
