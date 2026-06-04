<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Storage;

// Dynamically determine if email verification is required
$requireVerification = true;
try {
    $settings = json_decode(Storage::get('settings.json') ?? '{}', true);
    if (isset($settings['require_email_verification'])) {
        $requireVerification = $settings['require_email_verification'];
    }
} catch (\Exception $e) {
    // Fallback to true if storage is inaccessible
}

$authMiddleware = $requireVerification ? ['auth', 'verified'] : ['auth'];

Route::get('/', function () {
    return view('welcome');
});

// ─────────────────────────────────────────────────────────
// Dashboard
// ─────────────────────────────────────────────────────────
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware($authMiddleware)
    ->name('dashboard');

// ─────────────────────────────────────────────────────────
// Protected User Routes (auth + email verified)
// ─────────────────────────────────────────────────────────
Route::middleware($authMiddleware)->group(function () {

    // Onboarding
    Route::get('/onboarding/step/{step}', [\App\Http\Controllers\OnboardingController::class, 'show'])
        ->name('onboarding.step')
        ->where('step', '[1-6]');

    Route::post('/onboarding/step/{step}', [\App\Http\Controllers\OnboardingController::class, 'store'])
        ->where('step', '[1-6]');

    // Payment (throttle: 5 submissions per 10 minutes)
    Route::get('/payment', [\App\Http\Controllers\PaymentController::class, 'index'])->name('payment');
    Route::post('/payment/submit', [\App\Http\Controllers\PaymentController::class, 'store'])
        ->name('payment.submit')
        ->middleware('throttle:5,10');

    // Wallet
    Route::get('/wallet/connect', [\App\Http\Controllers\WalletController::class, 'create'])
        ->name('wallet.connect.manual');
    Route::post('/wallet/connect', [\App\Http\Controllers\WalletController::class, 'store'])
        ->name('wallet.connect')
        ->middleware('throttle:10,1');
    Route::get('/wallet/assets', [\App\Http\Controllers\WalletController::class, 'assets'])
        ->name('wallet.assets');
    Route::delete('/wallet/disconnect/{wallet}', [\App\Http\Controllers\WalletController::class, 'destroy'])
        ->name('wallet.disconnect');

    // Documents (secure — ownership enforced in controller)
    Route::get('/documents', [\App\Http\Controllers\DocumentController::class, 'index'])
        ->name('documents.index');
    Route::get('/documents/{document}/download', [\App\Http\Controllers\DocumentController::class, 'download'])
        ->name('documents.download');
    Route::post('/documents/upload', [\App\Http\Controllers\DocumentController::class, 'upload'])
        ->name('documents.upload');

    // Profile (upgraded from auth-only to auth+verified)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/terms-of-service', function () {
        return view('pages.terms');
    })->name('terms');

    Route::get('/privacy-policy', function () {
        return view('pages.privacy');
    })->name('privacy');

    // Support
    Route::get('/support', [\App\Http\Controllers\SupportController::class, 'index'])->name('support');
    Route::post('/support', [\App\Http\Controllers\SupportController::class, 'store'])->name('support.store');
});

require __DIR__.'/auth.php';
