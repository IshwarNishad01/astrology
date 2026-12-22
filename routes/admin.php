<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ConsultationBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VedaScoreController;

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,15')
        ->name('login.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])
        ->middleware('throttle:5,15')
        ->name('password.send-otp');

    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])
        ->name('password.verify');

    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
        ->middleware('throttle:5,15')
        ->name('password.verify.submit');

    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:5,15')
        ->name('password.update');
});

Route::middleware('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    Route::resource('users', UserController::class);
    Route::resource('contacts', ContactController::class)->only(['index', 'show', 'destroy']);
    Route::resource('support-tickets', SupportTicketController::class)->only(['index', 'show', 'destroy']);
    Route::post('support-tickets/{support_ticket}/reply', [SupportTicketController::class, 'reply'])->name('support-tickets.reply');
    Route::put('support-tickets/{support_ticket}/status', [SupportTicketController::class, 'updateStatus'])->name('support-tickets.status');
    Route::resource('bookings', BookingController::class);
    Route::resource('blog-categories', BlogCategoryController::class);
    Route::resource('blogs', BlogController::class);
    Route::resource('product-categories', ProductCategoryController::class);
    Route::resource('products', ProductController::class);
    Route::get('services/slots/settings', [ServiceController::class, 'slotSettings'])->name('services.slots');
    Route::post('services/slots/settings', [ServiceController::class, 'updateSlotSettings'])->name('services.slots.update');
    Route::resource('services', ServiceController::class);
    Route::post('services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])->name('services.toggle-status');

    Route::get('/transcations', [ConsultationBookingController::class, 'transactions'])
        ->name('transcations');

    Route::get('consultations', [ConsultationBookingController::class, 'index'])->name('consultations.index');
    Route::get('consultations/{consultation}', [ConsultationBookingController::class, 'show'])->name('consultations.show');
    Route::patch('consultations/{consultation}', [ConsultationBookingController::class, 'update'])->name('consultations.update');
    Route::get('consultations/{consultation}/messages', [ConsultationBookingController::class, 'messages'])->name('consultations.messages');
    Route::post('consultations/{consultation}/messages', [ConsultationBookingController::class, 'storeMessage'])->name('consultations.messages.store');
    Route::patch('consultations/{consultation}/messages/{message}', [ConsultationBookingController::class, 'updateMessage'])->name('consultations.messages.update');
    Route::delete('consultations/{consultation}/messages/{message}', [ConsultationBookingController::class, 'destroyMessage'])->name('consultations.messages.destroy');

    Route::get('reviews', [TestimonialController::class, 'index'])->name('reviews.index');
    Route::post('reviews', [TestimonialController::class, 'store'])->name('reviews.store');
    Route::patch('reviews/{review}/toggle', [TestimonialController::class, 'toggle'])->name('reviews.toggle');
    Route::delete('reviews/{review}', [TestimonialController::class, 'destroy'])->name('reviews.destroy');

    Route::resource('veda-scores', VedaScoreController::class)->only(['index', 'destroy']);
    //settings

    Route::get('/settings/general', [SettingController::class, 'general'])
        ->name('settings.general');

    Route::post('/settings/general', [SettingController::class, 'generalStore'])
        ->name('settings.general.store');

    Route::get('/settings/payment', [SettingController::class, 'payment'])
        ->name('settings.payment');

    Route::post('/settings/payment', [SettingController::class, 'paymentStore'])
        ->name('settings.payment.store');

    Route::get('/settings/referral', [SettingController::class, 'referral'])
        ->name('settings.referral');

    Route::post('/settings/referral', [SettingController::class, 'referralStore'])
        ->name('settings.referral.store');

    Route::get('/settings/notification', [SettingController::class, 'notification'])
        ->name('settings.notification');

    Route::post('/settings/notification', [SettingController::class, 'notificationStore'])
        ->name('settings.notification.store');

    Route::get('/settings/social', [SettingController::class, 'social'])
        ->name('settings.social');

    Route::post('/settings/social', [SettingController::class, 'socialStore'])
        ->name('settings.social.store');

    Route::get('/settings/seo', [SettingController::class, 'seo'])
        ->name('settings.seo');

    Route::post('/settings/seo', [SettingController::class, 'seoStore'])
        ->name('settings.seo.store');

    Route::get('/settings/smtp', [SettingController::class, 'smtp'])
        ->name('settings.smtp');

    Route::post('/settings/smtp', [SettingController::class, 'smtpStore'])
        ->name('settings.smtp.store');

    // profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.password');
});
