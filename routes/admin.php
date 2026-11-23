<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContestController as AdminContestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeaderboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WithdrawalController;
use App\Http\Controllers\Api\ContestController;

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])
        ->name('password.send-otp');

    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])
        ->name('password.verify');

    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
        ->name('password.verify.submit');

    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

Route::middleware('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    Route::resource('questions', QuestionController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('contest', AdminContestController::class);
    Route::resource('users', UserController::class);
    Route::resource('contacts', ContactController::class)->only(['index', 'show', 'destroy']);
    Route::resource('support-tickets', SupportTicketController::class)->only(['index', 'show', 'destroy']);
    Route::post('support-tickets/{support_ticket}/reply', [SupportTicketController::class, 'reply'])->name('support-tickets.reply');
    Route::put('support-tickets/{support_ticket}/status', [SupportTicketController::class, 'updateStatus'])->name('support-tickets.status');
    Route::resource('leaderboard', LeaderboardController::class);
    Route::resource('withdrawal', WithdrawalController::class);
    Route::resource('bookings', BookingController::class);
    Route::resource('contest-registrations', RegistrationController::class);
    Route::resource('blog-categories', BlogCategoryController::class);
    Route::resource('blogs', BlogController::class);
    Route::resource('product-categories', ProductCategoryController::class);
    Route::resource('products', ProductController::class);
    Route::get('services/slots/settings', [ServiceController::class, 'slotSettings'])->name('services.slots');
    Route::post('services/slots/settings', [ServiceController::class, 'updateSlotSettings'])->name('services.slots.update');
    Route::resource('services', ServiceController::class);
    Route::post('services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])->name('services.toggle-status');

    Route::get('/transcations', [AdminContestController::class, 'transcationHistory'])
        ->name('transcations');
    //settings

    Route::get('/settings/general', [SettingController::class, 'general'])
        ->name('settings.general');

    Route::post('/settings/general', [SettingController::class, 'generalStore'])
        ->name('settings.general.store');

    Route::get('/settings/quiz', [SettingController::class, 'quiz'])
        ->name('settings.quiz');

    Route::post('/settings/quiz', [SettingController::class, 'quizStore'])
        ->name('settings.quiz.store');
    Route::get('/settings/payment', [SettingController::class, 'payment'])
        ->name('settings.payment');

    Route::post('/settings/payment', [SettingController::class, 'paymentStore'])
        ->name('settings.payment.store');

    Route::get('/settings/referral', [SettingController::class, 'referral'])
        ->name('settings.referral');

    Route::post('/settings/referral', [SettingController::class, 'referralStore'])
        ->name('settings.referral.store');

    Route::get('/settings/wallet', [SettingController::class, 'wallet'])
        ->name('settings.wallet');

    Route::post('/settings/wallet', [SettingController::class, 'walletStore'])
        ->name('settings.wallet.store');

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


    //import 

    Route::get('/questions/import', [QuestionController::class, 'importForm'])
    ->name('admin.questions.import.form');

Route::post('/questions/import', [QuestionController::class, 'import'])
    ->name('questions.import');

    

    Route::get('results', [ResultController::class, 'index'])->name('results.index');
    Route::get('results/{contest}', [ResultController::class, 'show'])->name('results.show');
    Route::post('results/{contest}/generate-ranks', [ResultController::class, 'generateRanks'])->name('results.generate-ranks');
    Route::get('/quiz/{contest}/leaderboard', [ResultController::class, 'leaderboard'])
    ->name('quiz.leaderboard');
});
