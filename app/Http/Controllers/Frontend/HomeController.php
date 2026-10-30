<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\QuizCategory;
use App\Models\QuizResult;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function home()
    {
        return view('frontend.pages.index');
    }
    // public function home()
    // {
    //     $contests = Contest::with('category', 'prizes')
    //         ->where('status', 1)
    //         ->whereIn('quiz_status', [0, 1])
    //         ->orderByRaw("CASE WHEN quiz_status = 1 THEN 0 ELSE 1 END")
    //         ->orderBy('quiz_start_time')
    //         ->take(8)
    //         ->get();

    //     $featuredContest = Contest::where('status', 1)
    //         ->whereIn('quiz_status', [0, 1])
    //         ->orderByRaw("CASE WHEN quiz_status = 1 THEN 0 ELSE 1 END")
    //         ->orderBy('quiz_start_time')
    //         ->first();

    //     $liveContests = Contest::where('status', 1)
    //         ->where('quiz_status', 1)
    //         ->latest()
    //         ->take(4)
    //         ->get();

    //     $totalPrizePool = $featuredContest?->prize_pool ?? 0;

    //     $upcomingContests = Contest::where('status', 1)
    //         ->where('quiz_status', 0)
    //         ->orderBy('quiz_start_time')
    //         ->take(6)
    //         ->get();

    //     $submittedContestIds = [];
    //     $showResultAfterQuiz = (int) (Setting::where('key', 'show_result_after_quiz')->value('value') ?? 1) === 1;

    //     if (auth()->check()) {
    //         $submittedContestIds = QuizResult::where('user_id', auth()->id())
    //             ->pluck('contest_id')
    //             ->toArray();
    //     }

    //     return view('frontend.pages.home', compact(
    //         'contests',
    //         'submittedContestIds',
    //         'showResultAfterQuiz',
    //         'featuredContest',
    //         'liveContests',
    //         'upcomingContests',
    //         'totalPrizePool'

    //     ));
    // }

    public function show($id)
    {
        $contest = Contest::with([
            'category',
            'prizes',
            'questions'
        ])->withCount('questions')->findOrFail($id);

        $alreadyRegistered = false;

        if (auth()->check()) {
            $alreadyRegistered = \App\Models\ContestRegistration::where('contest_id', $contest->id)
                ->where('user_id', auth()->id())
                ->exists();
        }

        $durationMinutes = null;

        if ($contest->quiz_start_time && $contest->quiz_end_time) {
            $durationMinutes = $contest->quiz_start_time->diffInMinutes($contest->quiz_end_time);
        }

        $quizSubmitted = false;
        $showResultAfterQuiz = (int) (Setting::where('key', 'show_result_after_quiz')->value('value') ?? 1) === 1;

        if (auth()->check()) {
            $quizSubmitted = QuizResult::where('contest_id', $contest->id)
                ->where('user_id', auth()->id())
                ->exists();
        }

        return view('frontend.pages.contest-details', compact(
            'contest',
            'durationMinutes',
            'alreadyRegistered',
            'quizSubmitted',
            'showResultAfterQuiz'
        ));
    }

    public function leaderboard(Contest $contest)
    {
        $contest->loadMissing('category')->loadCount('questions');

        $leaderboard = QuizResult::with([
            'user',
            'prizeAssignment' => function ($query) use ($contest) {
                $query->where('contest_id', $contest->id);
            },
        ])
            ->where('contest_id', $contest->id)
            ->orderBy('rank')
            ->orderByDesc('score')
            ->orderBy('time_taken')
            ->paginate(20)
            ->withQueryString();

        return view('frontend.pages.leaderboard', compact('contest', 'leaderboard'));
    }
    public function about()
    {
        return view('frontend.pages.about');
    }

    public function error404()
    {
        return view('frontend.pages.error');
    }


    public function appoinment(){
        
        return view('frontend.pages.appoinment');
    }

    public function blog()
    {
        return view('frontend.pages.blog');
    }

    public function blogDetails()
    {
        return view('frontend.pages.blog-details');
    }

    public function service()
    {
        return view('frontend.pages.services');
    }

    public function serviceDetails()
    {
        return view('frontend.pages.service-details');
    }


    public function shop()
    {
        return view('frontend.pages.shop');
    }

    public function shopDetails()
    {
        return view('frontend.pages.shop-details');
    }





    public function faq()
    {
        return view('frontend.pages.faq');
    }
    public function contact()
    {
        return view('frontend.pages.contact');
    }
    public function login()
    {
        return view('frontend.auth.login');
    }
    public function privacy()
    {
        return view('frontend.pages.privacy');
    }
    public function terms()
    {
        return view('frontend.pages.terms');
    }
    public function games(Request $request)
    {
        $query = Contest::with('category', 'prizes')
            ->where('status', 1);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->status != '') {
            $query->where('quiz_status', $request->status);
        }

        if ($request->entry == 'free') {
            $query->where('entry_fee', 0);
        }

        if ($request->entry == 'paid') {
            $query->where('entry_fee', '>', 0);
        }

        $games = $query
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = QuizCategory::where('status', 1)->get();

        return view('frontend.pages.games', compact(
            'games',
            'categories'
        ));
    }
}
