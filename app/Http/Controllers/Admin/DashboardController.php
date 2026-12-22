<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationMessage;
use App\Models\ConsultationRequest;
use App\Models\ConsultationReview;
use App\Models\ContactInquiry;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\VedaScore;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalClients = User::where('role', 'user')->count();
        $newClientsThisMonth = User::where('role', 'user')
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();

        $totalConsultations = ConsultationRequest::count();
        $pendingConsultationsCount = ConsultationRequest::where('booking_status', 'pending')->count();
        $completedConsultationsCount = ConsultationRequest::where('booking_status', 'completed')->count();

        $totalVedaScores = VedaScore::count();
        $unreadVedaScoresCount = VedaScore::where('is_read', false)->count();
        $todayVedaScoresCount = VedaScore::whereDate('created_at', today())->count();

        $totalContacts = ContactInquiry::count();
        $unreadContactsCount = ContactInquiry::where('is_read', false)->count();
        $openTicketsCount = SupportTicket::where('status', 'open')->count();
        $pendingReviewsCount = ConsultationReview::where('is_approved', false)->count();
        $unreadChatMessagesCount = ConsultationMessage::where('sender_type', 'client')
            ->where('is_read', false)
            ->count();

        $completedInrRevenue = (float) ConsultationRequest::where('payment_status', 'completed')
            ->where(function ($q) {
                $q->whereNull('payment_currency')
                    ->orWhereRaw('UPPER(payment_currency) != ?', ['USD']);
            })
            ->selectRaw('COALESCE(SUM(COALESCE(paid_amount, fee_amount, 0)), 0) as total')
            ->value('total');

        $completedUsdRevenue = (float) ConsultationRequest::where('payment_status', 'completed')
            ->whereRaw('UPPER(payment_currency) = ?', ['USD'])
            ->selectRaw('COALESCE(SUM(COALESCE(paid_amount, fee_amount, 0)), 0) as total')
            ->value('total');

        $pendingFeesInr = (float) ConsultationRequest::where('payment_status', 'pending')
            ->where('fee_amount', '>', 0)
            ->sum('fee_amount');

        $serviceBreakdown = ConsultationRequest::query()
            ->selectRaw("COALESCE(NULLIF(TRIM(service), ''), 'General Consultation') as service_name, COUNT(*) as total")
            ->groupBy('service_name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $monthLabels = [];
        $monthlyConsultations = [];
        $monthlyVedaScores = [];
        $monthlyContacts = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthStart = Carbon::now()->startOfMonth()->subMonths($i);
            $monthEnd = (clone $monthStart)->endOfMonth();

            $monthLabels[] = $monthStart->format('M Y');
            $monthlyConsultations[] = ConsultationRequest::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $monthlyVedaScores[] = VedaScore::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $monthlyContacts[] = ContactInquiry::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        }

        $latestBookings = ConsultationRequest::latest()->take(5)->get();
        $latestVedaScores = VedaScore::latest()->take(5)->get();
        $latestContacts = ContactInquiry::latest()->take(5)->get();
        $latestChatThreads = ConsultationRequest::query()
            ->whereHas('messages', fn ($q) => $q->where('sender_type', 'client'))
            ->with('latestClientMessage')
            ->withCount([
                'messages as unread_client_messages_count' => fn ($q) => $q
                    ->where('sender_type', 'client')
                    ->where('is_read', false),
            ])
            ->withMax([
                'messages as last_client_message_at' => fn ($q) => $q->where('sender_type', 'client'),
            ], 'created_at')
            ->orderByDesc('last_client_message_at')
            ->take(5)
            ->get();
        $recentConsultations = ConsultationRequest::query()
            ->withCount([
                'messages as unread_client_messages_count' => fn ($q) => $q
                    ->where('sender_type', 'client')
                    ->where('is_read', false),
            ])
            ->latest()
            ->take(8)
            ->get();
        $latestClients = User::where('role', 'user')->latest()->take(5)->get();
        $recentTransactions = ConsultationRequest::query()
            ->where(function ($q) {
                $q->where('payment_status', 'completed')
                    ->orWhereNotNull('razorpay_payment_id')
                    ->orWhereNotNull('razorpay_order_id');
            })
            ->orderByRaw('COALESCE(paid_at, updated_at, created_at) DESC')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalClients',
            'newClientsThisMonth',
            'totalConsultations',
            'pendingConsultationsCount',
            'completedConsultationsCount',
            'totalVedaScores',
            'unreadVedaScoresCount',
            'todayVedaScoresCount',
            'totalContacts',
            'unreadContactsCount',
            'openTicketsCount',
            'pendingReviewsCount',
            'unreadChatMessagesCount',
            'completedInrRevenue',
            'completedUsdRevenue',
            'pendingFeesInr',
            'serviceBreakdown',
            'monthLabels',
            'monthlyConsultations',
            'monthlyVedaScores',
            'monthlyContacts',
            'latestBookings',
            'latestVedaScores',
            'latestContacts',
            'latestChatThreads',
            'recentConsultations',
            'latestClients',
            'recentTransactions'
        ));
    }
}
