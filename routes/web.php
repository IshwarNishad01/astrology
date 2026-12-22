<?php

use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ConsultationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

// Fix #2: clear-cache moved outside guest middleware so any user can access it
Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return nl2br(Artisan::output() . "\n\nCache cleared successfully!");
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,15')->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,15')->name('register.store');

    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('verification.notice');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:5,15')->name('verification.verify');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->middleware('throttle:5,15')->name('verification.resend');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->middleware('throttle:5,15')->name('password.send-otp');
    Route::get('/forgot-password/verify-otp', [AuthController::class, 'showForgotPasswordVerifyOtp'])->name('password.verify-otp.show');
    Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyForgotPasswordOtp'])->middleware('throttle:5,15')->name('password.verify-otp.submit');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,15')->name('password.update');

    // Google OAuth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/vastu-shastra', [HomeController::class, 'vastuShastra'])->name('vastu.shastra');
Route::get('/astro-vastu', [HomeController::class, 'astroVastu'])->name('astro.vastu');
Route::post('/book-consultation', [ConsultationController::class, 'store'])->middleware('throttle:5,15')->name('book.consultation');
Route::get('/vedic-astrology', [HomeController::class, 'vedicAstrology'])->name('vedic.astrology');
Route::get('/interior-design', [HomeController::class, 'interiorDesign'])->name('interior.design');
Route::get('/our-approach', [HomeController::class, 'ourApproach'])->name('our.approach');
Route::get('/our-philosophy', [HomeController::class, 'ourPhilosophy'])->name('our.philosophy');
Route::get('/portfolio', [HomeController::class, 'portfolio'])->name('portfolio');
Route::get('/insights', [HomeController::class, 'insights'])->name('insights');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/veda-score', [HomeController::class, 'vedaScore'])->name('veda.score');
Route::get('/card', [HomeController::class, 'card'])->name('card');
Route::post('/veda-score/save', [HomeController::class, 'saveVedaScore'])->middleware('throttle:15,1')->name('veda.score.save');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,15')->name('contact.store');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/refund-policy', [HomeController::class, 'refund'])->name('refund.policy');
Route::get('/support-policy', [HomeController::class, 'supportPolicy'])->name('support.policy');
Route::get('/appointment', [HomeController::class, 'appointment'])->name('appointment');
Route::redirect('/appoinment', '/appointment', 301);


Route::redirect('/blogs', '/insights', 301)->name('blogs');
Route::get('/blogs/{slug}', [HomeController::class, 'blogDetails'])->name('blogs.show');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');


Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');
    // Fix #1: Removed duplicate dashboard.my-games route (was on lines 71 and 74)
    Route::get('/dashboard/my-consultations', [DashboardController::class, 'myGames'])->name('dashboard.my-games');
    Route::get('/dashboard/my-consultations/{contest}', [DashboardController::class, 'gameDetails'])->name('dashboard.my-games.show');
    Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');
    Route::post('/profile/change-password', [DashboardController::class, 'changePassword'])->name('dashboard.profile.password');
    Route::get('/dashboard/support', [DashboardController::class, 'support'])->name('dashboard.support');
    Route::get('/dashboard/support/create', [DashboardController::class, 'createTicket'])->name('dashboard.support.create');
    Route::post('/dashboard/support/ticket', [DashboardController::class, 'storeTicket'])->name('dashboard.support.ticket.store');
    Route::get('/dashboard/support/ticket/{id}', [DashboardController::class, 'showTicket'])->name('dashboard.support.show');
    Route::get('/dashboard/consultations/{consultation}/messages', [DashboardController::class, 'consultationMessages'])->name('dashboard.consultations.messages');
    Route::post('/dashboard/consultations/{consultation}/messages', [DashboardController::class, 'storeConsultationMessage'])->name('dashboard.consultations.messages.store');
    Route::patch('/dashboard/consultations/{consultation}/messages/{message}', [DashboardController::class, 'updateConsultationMessage'])->name('dashboard.consultations.messages.update');
    Route::delete('/dashboard/consultations/{consultation}/messages/{message}', [DashboardController::class, 'destroyConsultationMessage'])->name('dashboard.consultations.messages.destroy');
    Route::post('/dashboard/consultations/{consultation}/create-order', [DashboardController::class, 'createConsultationOrder'])->name('dashboard.consultations.create-order');
    Route::post('/dashboard/consultations/{consultation}/verify-payment', [DashboardController::class, 'verifyConsultationPayment'])->name('dashboard.consultations.verify-payment');
    Route::post('/dashboard/consultations/{consultation}/review', [DashboardController::class, 'storeConsultationReview'])->name('dashboard.consultations.review');
    Route::get('/consultation-chat-file/{filename}', [DashboardController::class, 'consultationChatFile'])->name('consultation.chat.file');
});
