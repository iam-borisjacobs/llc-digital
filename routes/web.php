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
})->name('home');

// ─────────────────────────────────────────────────────────
// Public Website Pages
// ─────────────────────────────────────────────────────────
Route::get('/about', function () { return view('pages.about'); })->name('about');
Route::get('/services', function () { return view('pages.services'); })->name('services');
Route::get('/digital-asset-custody', function () { return view('pages.digital-asset-custody'); })->name('digital-asset-custody');
Route::get('/family-office-concierge', function () { return view('pages.family-office-concierge'); })->name('family-office-concierge');
Route::get('/wealth-management', function () { return view('pages.wealth-management'); })->name('wealth-management');
Route::get('/contact', function () { return view('pages.contact'); })->name('contact');
Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');
Route::get('/get-consultation', function () { return view('pages.get-consultation'); })->name('get-consultation');
Route::get('/consultation-jake-claver', function () { return view('pages.consultation-jake-claver'); })->name('consultation-jake-claver');
Route::get('/digital-asset-llc-formation', function () { return view('pages.digital-asset-llc-formation'); })->name('digital-asset-llc-formation');
Route::get('/basic-living-trust', function () { return view('pages.basic-living-trust'); })->name('basic-living-trust');
Route::get('/enhanced-estate-plan-trust', function () { return view('pages.enhanced-estate-plan-trust'); })->name('enhanced-estate-plan-trust');
Route::get('/crypto-tax-preparation', function () { return view('pages.crypto-tax'); })->name('crypto-tax');
Route::get('/faq', function () { return view('pages.faq'); })->name('faq');
Route::get('/blog', function () { return view('pages.blog'); })->name('blog');
Route::get('/blog-family-office-investment-policy', function () { return view('pages.blog-family-office-investment-policy'); })->name('blog-family-office-investment-policy');
Route::get('/blog-probate-letters-testamentary', function () { return view('pages.blog-probate-letters-testamentary'); })->name('blog-probate-letters-testamentary');
Route::get('/blog-wills-trusts-digital-assets', function () { return view('pages.blog-wills-trusts-digital-assets'); })->name('blog-wills-trusts-digital-assets');
Route::get('/who-we-serve', function () { return view('pages.who-we-serve'); })->name('who-we-serve');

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
