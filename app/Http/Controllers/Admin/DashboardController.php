<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\ContestRegistration;
use App\Models\QuizResult;
use App\Models\QuizCategory;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $totalUsers = User::where('role', 'user')->count();
    $totalContests = Contest::count();
    $totalRegistrations = ContestRegistration::count();
    $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();
    $totalWithdrawnAmount = Withdrawal::where('status', 'approved')
    ->sum('amount');
    $walletPendingAmount = Withdrawal::where('status', 'pending')
        ->sum('amount');
    $walletApprovedAmount = Withdrawal::where('status', 'approved')
        ->sum('amount');
    $latestWithdrawals = Withdrawal::with('user')
        ->latest()
        ->take(5)
        ->get();
    $activeContests = Contest::where('status', 'active')->count();

    $upcomingContests = Contest::where('status', 'upcoming')->count();

    $completedContests = Contest::where('status', 'completed')->count();

    $categoryStats = ContestRegistration::query()
        ->join('contests', 'contest_registrations.contest_id', '=', 'contests.id')
        ->join('quiz_categories', 'contests.category_id', '=', 'quiz_categories.id')
        ->selectRaw('quiz_categories.name as category_name, COUNT(*) as registrations')
        ->groupBy('quiz_categories.id', 'quiz_categories.name')
        ->orderByDesc('registrations')
        ->limit(4)
        ->get();

    $categoryChartLabels = $categoryStats->pluck('category_name')->toArray();
    $categoryChartSeries = $categoryStats->pluck('registrations')->map(fn ($count) => (int) $count)->toArray();
    $categoryChartTotal = array_sum($categoryChartSeries);

    $monthlyRegistrations = ContestRegistration::query()
        ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month_key, COUNT(*) as total')
        ->where('created_at', '>=', now()->copy()->subMonths(11)->startOfMonth())
        ->groupBy('month_key')
        ->orderBy('month_key')
        ->pluck('total', 'month_key');

    $salesOvertimeLabels = [];
    $salesOvertimeSeries = [];

    for ($i = 11; $i >= 0; $i--) {
        $month = now()->copy()->subMonths($i);
        $monthKey = $month->format('Y-m');

        $salesOvertimeLabels[] = $month->format('M');
        $salesOvertimeSeries[] = (int) ($monthlyRegistrations[$monthKey] ?? 0);
    }

    $latestUsers = User::where('role', 'user')
        ->latest()
        ->take(5)
        ->get();

    $recentWinners = QuizResult::with(['user', 'contest', 'prizeAssignment'])
        ->whereNotNull('rank')
        ->where('rank', '>', 0)
        ->latest('submitted_at')
        ->take(5)
        ->get();

    return view('admin.dashboard.index',
     compact(
    'totalUsers',
    'totalContests',
    'totalRegistrations',
    'pendingWithdrawals',
    'totalWithdrawnAmount',
    'walletPendingAmount',
    'walletApprovedAmount',
    'latestWithdrawals',
    'activeContests',
    'upcomingContests',
    'completedContests',
    'categoryChartLabels',
    'categoryChartSeries',
    'categoryChartTotal',
    'salesOvertimeLabels',
    'salesOvertimeSeries',
    'latestUsers',
    'recentWinners'

    ));
}
}
