<?php

use App\Http\Controllers\Admin\WithdrawalController;
use App\Http\Controllers\Admin\ConsultationBookingController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\ContestRegistrationController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ConsultationController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\QuizController;
use App\Models\Withdrawal;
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
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('verification.notice');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verification.verify');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('verification.resend');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->name('password.send-otp');
    Route::get('/forgot-password/verify-otp', [AuthController::class, 'showForgotPasswordVerifyOtp'])->name('password.verify-otp.show');
    Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyForgotPasswordOtp'])->name('password.verify-otp.submit');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    // Google OAuth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/vastu-shastra', [HomeController::class, 'vastuShastra'])->name('vastu.shastra');
Route::get('/astro-vastu', [HomeController::class, 'astroVastu'])->name('astro.vastu');
Route::post('/book-consultation', [ConsultationController::class, 'store'])->name('book.consultation');
Route::get('/vedic-astrology', [HomeController::class, 'vedicAstrology'])->name('vedic.astrology');
Route::get('/interior-design', [HomeController::class, 'interiorDesign'])->name('interior.design');
Route::get('/our-approach', [HomeController::class, 'ourApproach'])->name('our.approach');
Route::get('/our-philosophy', [HomeController::class, 'ourPhilosophy'])->name('our.philosophy');
Route::get('/portfolio', [HomeController::class, 'portfolio'])->name('portfolio');
Route::get('/insights', [HomeController::class, 'insights'])->name('insights');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/veda-score', [HomeController::class, 'vedaScore'])->name('veda.score');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/refund-policy', [HomeController::class, 'refund'])->name('refund.policy');
Route::get('/support-policy', [HomeController::class, 'supportPolicy'])->name('support.policy');
Route::get('/consultation-chat-file/{filename}', function ($filename) {
    $path = storage_path('app/public/consultation-chats/' . basename($filename));
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
})->name('consultation.chat.file');
Route::get('/contest/{id}', [HomeController::class, 'show'])->name('contest.details');
Route::get('/contest/{contest}/leaderboard', [HomeController::class, 'leaderboard'])->name('contest.leaderboard');
Route::get('/games', [HomeController::class, 'games'])->name('games');
Route::get('/categories', [HomeController::class, 'categories'])->name('categories');
Route::get('/appoinment', [HomeController::class, 'appoinment'])->name('appoinment');


Route::get('/blogs', [HomeController::class, 'blog'])->name('blogs');
Route::get('/blogs/{slug}', [HomeController::class, 'blogDetails'])->name('blogs.show');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/blog/details', [HomeController::class, 'blogDetails'])->name('blog.details');
Route::get('/blog/{slug}', [HomeController::class, 'blogDetails'])->name('blog.show');
Route::get('/service', [HomeController::class, 'service'])->name('service');
Route::get('/service/details/{slug?}', [HomeController::class, 'serviceDetails'])->name('service.details');
Route::get('/service/{slug}', [HomeController::class, 'serviceDetails'])->name('service.show');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/shop/details', [HomeController::class, 'shopDetails'])->name('shop.details');
Route::get('/shop/{slug}', [HomeController::class, 'shopDetails'])->name('shop.show');
Route::get('/error-404', [HomeController::class, 'error404'])->name('error');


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
    Route::get('/leaderboard', [DashboardController::class, 'leaderboard'])->name('dashboard.leaderboard');
    Route::get('/wallet', [DashboardController::class, 'wallet'])->name('dashboard.wallet');
    Route::post('/wallet/add', [DashboardController::class, 'addMoney'])->name('dashboard.wallet.add');
    Route::post('/wallet/withdraw', [DashboardController::class, 'withdrawMoney'])->name('dashboard.wallet.withdraw');
    Route::post('/wallet/deposit/verify', [DashboardController::class, 'verifyDeposit'])->name('dashboard.wallet.deposit.verify');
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

    // Contest
    Route::post('/contest/{contest}/register', [ContestRegistrationController::class, 'store'])->name('contest.register');
    Route::get('/contest/{contest}/payment', [PaymentController::class, 'checkout'])->name('contest.payment');
    Route::post('/payment/verify', [PaymentController::class, 'verify'])->name('payment.verify');
    Route::post('/contest/{contest}/pay-wallet', [PaymentController::class, 'payWallet'])->name('contest.pay-wallet');

    // Quiz
    Route::get('/quiz/{contest}/instructions', [QuizController::class, 'instructions'])->name('quiz.instructions');
    Route::get('/quiz/{contest}/start', [QuizController::class, 'start'])->name('quiz.start');
    Route::get('/quiz/{contest}/question/{index}', [QuizController::class, 'showQuestion'])->name('quiz.question');
    Route::post('/quiz/{contest}/answer', [QuizController::class, 'saveAnswer'])->name('quiz.answer');
    Route::post('/quiz/{contest}/submit', [QuizController::class, 'submitQuiz'])->name('quiz.submit');
    Route::get('/quiz/{contest}/result', [QuizController::class, 'result'])->name('quiz.result');

    Route::get('/wallet-history', function () {
        $withdrawals = \App\Models\Withdrawal::with([
            'actions' => function ($query) {
                $query->latest();
            }
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('frontend/dashboard/withdrawal_history', compact('withdrawals'));
    })->name('dashboard.withdrawals');

    Route::get(
        '/dashboard/withdrawals/ajax',
        [WithdrawalController::class, 'ajax']
    )->name('dashboard.withdrawals.ajax');

    Route::post(
        '/withdrawals/{id}/action',
        [WithdrawalController::class, 'storeWithdrawalAction']
    )->name('admin.withdrawal.action.store');

    // exports
    Route::get('admin/export/excel', [WithdrawalController::class, 'excel'])->name('admin.export.excel');
    Route::get('admin/export/pdf', [WithdrawalController::class, 'pdf'])->name('admin.export.pdf');
    Route::get('admin/consultations', [ConsultationBookingController::class, 'index'])->name('admin.consultations.index');
    Route::get('admin/consultations/{consultation}', [ConsultationBookingController::class, 'show'])->name('admin.consultations.show');
    Route::patch('admin/consultations/{consultation}', [ConsultationBookingController::class, 'update'])->name('admin.consultations.update');
    Route::get('admin/consultations/{consultation}/messages', [ConsultationBookingController::class, 'messages'])->name('admin.consultations.messages');
    Route::post('admin/consultations/{consultation}/messages', [ConsultationBookingController::class, 'storeMessage'])->name('admin.consultations.messages.store');
    Route::patch('admin/consultations/{consultation}/messages/{message}', [ConsultationBookingController::class, 'updateMessage'])->name('admin.consultations.messages.update');
    Route::delete('admin/consultations/{consultation}/messages/{message}', [ConsultationBookingController::class, 'destroyMessage'])->name('admin.consultations.messages.destroy');
    Route::get('admin/reviews', [\App\Http\Controllers\Admin\TestimonialController::class, 'index'])->name('admin.reviews.index');
    Route::patch('admin/reviews/{review}/toggle', [\App\Http\Controllers\Admin\TestimonialController::class, 'toggle'])->name('admin.reviews.toggle');
    // withdrawal status update route 
    Route::put(
        '/withdrawals/{withdrawal}/status',
        [WithdrawalController::class, 'updateStatus']
    )->name('admin.withdrawal.status.update');
});
