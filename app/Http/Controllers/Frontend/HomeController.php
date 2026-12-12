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
        $products = \App\Models\Product::where('status', true)->latest()->take(8)->get();
        return view('frontend.pages.index', compact('products'));
    }

    public function vastuShastra()
    {
        return view('frontend.pages.vastu-shastra');
    }

    public function astroVastu()
    {
        return view('frontend.pages.astro-vastu');
    }

    public function vedicAstrology()
    {
        return view('frontend.pages.vedic-astrology');
    }

    public function interiorDesign()
    {
        return view('frontend.pages.interior-design');
    }

    public function ourApproach()
    {
        return view('frontend.pages.our-approach');
    }

    public function ourPhilosophy()
    {
        return view('frontend.pages.our-philosophy');
    }

    public function portfolio()
    {
        return view('frontend.pages.portfolio');
    }

    public function insights()
    {
        $categories = \App\Models\BlogCategory::where('status', true)
            ->with(['blogs' => function ($query) {
                $query->where('status', true)->latest();
            }])
            ->get();

        return view('frontend.pages.insights', compact('categories'));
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


    public function appoinment(Request $request)
    {
        $allServices = self::getServicesCatalog();
        $selectedSlug = $request->query('service');
        $selectedService = ($selectedSlug && isset($allServices[$selectedSlug])) ? $allServices[$selectedSlug] : null;

        // Fetch Slot Settings from DB
        try {
            $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        } catch (\Throwable $e) {
            $settings = [];
        }

        $startTimeStr = $settings['slot_start_time'] ?? '18:00';
        $endTimeStr = $settings['slot_end_time'] ?? '21:00';
        $durationMinutes = (int)($settings['slot_duration_minutes'] ?? 60);
        if ($durationMinutes <= 0) $durationMinutes = 60;

        $breaks = isset($settings['slot_breaks']) ? json_decode($settings['slot_breaks'], true) : [];
        if (!is_array($breaks)) $breaks = [];

        $workingDays = isset($settings['slot_working_days']) ? json_decode($settings['slot_working_days'], true) : ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        if (!is_array($workingDays)) $workingDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        $holidays = isset($settings['slot_holidays']) ? json_decode($settings['slot_holidays'], true) : [];
        if (!is_array($holidays)) $holidays = [];

        // Normalize time strings to minutes (handles 24h as well as 12h user inputs)
        $toMinutes = function ($tStr) {
            if (!$tStr) return 0;
            $tStr = trim($tStr);
            if (preg_match('/(am|pm)/i', $tStr)) {
                return (int)date('H', strtotime($tStr)) * 60 + (int)date('i', strtotime($tStr));
            }
            $parts = explode(':', $tStr);
            return (int)($parts[0] ?? 0) * 60 + (int)($parts[1] ?? 0);
        };

        $to12Hour = function ($mins) {
            $h = (int)floor($mins / 60) % 24;
            $m = (int)($mins % 60);
            $ampm = $h >= 12 ? 'PM' : 'AM';
            $h12 = $h % 12;
            if ($h12 === 0) $h12 = 12;
            return sprintf('%02d:%02d %s', $h12, $m, $ampm);
        };

        $startMinutes = $toMinutes($startTimeStr);
        $endMinutes = $toMinutes($endTimeStr);

        // Smart PM adjustment: If end time is less than or equal to start time
        // (for example: user inputs start = 09:00 AM [540 mins] and end = 06:00 PM entered as 06:00 [360 mins])
        if ($endMinutes <= $startMinutes && $endMinutes < 720) {
            $endMinutes += 720; // 06:00 becomes 18:00 (06:00 PM)
        }

        // Clean & normalize break windows
        $cleanBreaks = [];
        foreach ($breaks as $brk) {
            if (!empty($brk['start']) && !empty($brk['end'])) {
                $bStart = $toMinutes($brk['start']);
                $bEnd = $toMinutes($brk['end']);

                // If lunch break is 01:00 to 02:00, it's afternoon 13:00 to 14:00
                if ($bStart < 720 && $bStart >= 60 && ($bStart + 720 >= $startMinutes && $bStart + 720 <= $endMinutes)) {
                    $bStart += 720;
                }
                if ($bEnd < 720 && $bEnd >= 60 && ($bEnd + 720 >= $startMinutes && $bEnd + 720 <= $endMinutes)) {
                    $bEnd += 720;
                }
                if ($bEnd < $bStart && $bEnd < 720) {
                    $bEnd += 720;
                }

                if ($bEnd > $bStart) {
                    $cleanBreaks[] = [
                        'start' => $bStart,
                        'end' => $bEnd,
                        'title' => $brk['title'] ?? 'Break',
                    ];
                }
            }
        }

        $slots = [];
        $curr = $startMinutes;
        while ($curr + $durationMinutes <= $endMinutes) {
            $slotStart = $curr;
            $slotEnd = $curr + $durationMinutes;

            $isBreak = false;
            foreach ($cleanBreaks as $b) {
                if ($slotStart < $b['end'] && $slotEnd > $b['start']) {
                    $isBreak = true;
                    break;
                }
            }

            if (!$isBreak) {
                $slots[] = $to12Hour($slotStart) . ' – ' . $to12Hour($slotEnd);
            }

            $curr += $durationMinutes;
        }

        if (empty($slots)) {
            $slots = [
                '06:00 PM – 07:00 PM',
                '07:00 PM – 08:00 PM',
                '08:00 PM – 09:00 PM',
            ];
        }

        return view('frontend.pages.appoinment', compact(
            'allServices',
            'selectedService',
            'selectedSlug',
            'slots',
            'workingDays',
            'holidays'
        ));
    }

    public function blog(Request $request)
    {
        $query = \App\Models\Blog::with('category')->where('status', true);

        $selectedCategory = null;
        if ($request->filled('category')) {
            $selectedCategory = \App\Models\BlogCategory::where('slug', $request->category)->first();
            if ($selectedCategory) {
                $query->where('category_id', $selectedCategory->id);
            }
        }

        $blogs = $query->latest()->paginate(6)->withQueryString();
        $recentBlogs = \App\Models\Blog::where('status', true)->latest()->take(3)->get();
        $categories = \App\Models\BlogCategory::where('status', true)
            ->withCount(['blogs' => fn($q) => $q->where('status', true)])
            ->get();

        return view('frontend.pages.blog', compact('blogs', 'recentBlogs', 'categories', 'selectedCategory'));
    }

    public function blogDetails($slug = null)
    {
        if ($slug) {
            $blog = \App\Models\Blog::with('category')->where('slug', $slug)->where('status', true)->firstOrFail();
        } else {
            $blog = \App\Models\Blog::with('category')->where('status', true)->latest()->first();
        }
        $recentBlogs = \App\Models\Blog::where('status', true)
            ->when($blog, fn($q) => $q->where('id', '!=', $blog->id))
            ->latest()
            ->take(3)
            ->get();
        $categories = \App\Models\BlogCategory::where('status', true)
            ->withCount(['blogs' => fn($q) => $q->where('status', true)])
            ->get();

        return view('frontend.pages.blog-details', compact('blog', 'recentBlogs', 'categories'));
    }

    public static function getServicesCatalog(): array
    {
        $static = [
            'vastu-review' => [
                'id' => 1,
                'slug' => 'vastu-review',
                'title' => 'Vastu Review',
                'badge' => 'Package 01 • India & Global',
                'tagline' => 'Ideal for quick guidance',
                'icon' => '🧭',
                'image' => 'assets/images/package_vastu_review.jpg',
                'price' => '₹ 5,000',
                'price_note' => 'Fixed consultation fee (60–90 mins)',
                'duration' => '60–90 Minutes Online Consultation',
                'mode' => 'Live Video Consultation (Google Meet / Zoom)',
                'revisions' => '1 Follow-up Review Session',
                'short_desc' => 'Detailed review of your floor plan with practical, non-demolition remedies for residential and commercial spaces.',
                'overview' => 'Our Vastu Review is meticulously designed for homeowners, tenants, and business owners who need immediate clarity on their floor plans without unnecessary structural breakage. Combining authentic Vedic Vastu Shastra principles with modern spatial planning, we evaluate energy grids, directional alignments, and element balances to provide practical remedies that restore harmony, peace, and abundance.',
                'deliverables' => [
                    'Detailed review of your floor plan',
                    'Vastu analysis (residential / commercial)',
                    'Identification of Vastu imbalances',
                    'Practical and easy-to-implement remedies',
                    'Annotated plan with key recommendations',
                    '60–90 minutes online consultation'
                ],
                'ideal_for' => 'Home buyers evaluating a new flat, existing homeowners facing minor unrest or stagnation, tenants before signing a lease, or small office setups seeking peace of mind.',
                'process' => [
                    ['step' => '1. Discovery', 'desc' => 'Share your architectural floor plan, compass orientations, and key concerns.'],
                    ['step' => '2. Energy Audit', 'desc' => 'Our experts map the 16 Vastu zones, directional axes, and elemental balances.'],
                    ['step' => '3. Live Consultation', 'desc' => '60–90 mins interactive video call reviewing each room, doorway, and remedy.'],
                    ['step' => '4. Handover', 'desc' => 'Receive annotated drawings and step-by-step remedy guidelines for easy execution.']
                ],
                'faqs' => [
                    ['q' => 'Do I need to break walls or carry out structural changes?', 'a' => 'No, our remedies are 100% non-destructive. We focus on elemental balancing, color therapy, metallic strips, and placement corrections.'],
                    ['q' => 'What documents do I need to share?', 'a' => 'A basic floor plan or layout sketch with accurate North direction marking, along with brief photos/videos of the entrance and main spaces.']
                ]
            ],
            'vastu-interior' => [
                'id' => 2,
                'slug' => 'vastu-interior',
                'title' => 'Vastu + Interior Concept',
                'badge' => 'Package 02 • Spatial Harmony',
                'tagline' => 'Balanced approach for your space',
                'icon' => '🛋️',
                'image' => 'assets/images/package_vastu_interior.jpg',
                'price' => '₹ 20,000',
                'price_note' => 'Fixed concept fee (Up to 3BHK / 2000 sq ft)',
                'duration' => '90–120 Minutes Online + 2D Concept Delivery',
                'mode' => 'Online Consultation + 2D CAD Drawings',
                'revisions' => '1 Round of Design Revisions Included',
                'short_desc' => 'Complete spatial planning merging Vastu compliance with contemporary interior design, furniture layout, and color palettes.',
                'overview' => 'True luxury lies in harmony. Our Vastu + Interior Concept service bridges the gap between sacred Vedic Vastu Shastra and chic modern interior architecture. Whether renovating or furnishing a newly handed-over apartment, we curate furniture placements, materials, lighting, and chromatic palettes to attract prosperity and serenity without compromising modern aesthetics.',
                'deliverables' => [
                    'Everything in Package 1',
                    'Space planning with furniture layout',
                    'Colour palette recommendations',
                    'Material and decor suggestions',
                    'Lighting and energy flow guidance',
                    '2D layout concepts with design notes',
                    'Online consultation (90–120 minutes)',
                    '1 round of revisions'
                ],
                'ideal_for' => 'Homeowners undertaking interior fit-outs, new apartment buyers, architects/interior designers seeking Vastu integration, and modern residential renovations.',
                'process' => [
                    ['step' => '1. Site Brief', 'desc' => 'Submit dimensions, photos, current drawings, and aesthetic preferences.'],
                    ['step' => '2. Vastu Matrix', 'desc' => 'Calculate functional zones, element grids, and activity placements.'],
                    ['step' => '3. Interior Concept', 'desc' => 'Craft 2D furniture plans, mood boards, and chromatic palettes.'],
                    ['step' => '4. Review & Refine', 'desc' => 'Live presentation session followed by 1 revision round to finalize plans.']
                ],
                'faqs' => [
                    ['q' => 'Can this be integrated with my existing interior designer or architect?', 'a' => 'Absolutely. We regularly collaborate with our clients\' interior designers and architects to supply clear CAD drawings and Vastu specifications.'],
                    ['q' => 'How long does the concept delivery take?', 'a' => 'Typically 5 to 7 business days following the initial consultation and receipt of complete floor measurements.']
                ]
            ],
            'complete-astro-vastu' => [
                'id' => 3,
                'slug' => 'complete-astro-vastu',
                'title' => 'Complete Astro-Vastu Design Advisory',
                'badge' => 'Package 03 • Master Signature Advisory',
                'tagline' => 'A holistic and personalised solution',
                'icon' => '🏡',
                'image' => 'assets/images/package_astro_vastu.jpg',
                'price' => '₹ 75,000',
                'price_note' => 'Comprehensive master advisory package',
                'duration' => 'Comprehensive Multi-Stage Advisory + 3D Visuals',
                'mode' => 'Hybrid (Virtual Advisory + Photorealistic 3D Renders)',
                'revisions' => '2–3 Rounds of Design Revisions',
                'short_desc' => 'The pinnacle of bespoke design advisory: syncing resident birth charts with spatial vastu grids and realistic 3D interior renders.',
                'overview' => 'Every individual vibrates to a unique planetary frequency. Our signature Complete Astro-Vastu Design Advisory aligns the resident family members’ Vedic birth horoscopes (Kundli) directly with the spatial energy zones of their home or workplace. Paired with state-of-the-art 3D visualizations, this end-to-end master plan ensures both architectural grandeur and spiritual alignment.',
                'deliverables' => [
                    'Everything in Package 2',
                    'Integrated Vastu guidance',
                    'Optional astrology consultation',
                    'Detailed interior concepts with 3D visuals',
                    'Room-wise guidance (kitchen, bedrooms, etc.)',
                    'Selection guidance for materials, colours, decor',
                    'Detailed written report with images',
                    '2–3 rounds of revisions',
                    'Extended consultation support'
                ],
                'ideal_for' => 'Luxury villas, penthouses, high-end bungalows, ambitious commercial headquarters, and families seeking deep transformative well-being and generational abundance.',
                'process' => [
                    ['step' => '1. Deep Profiling', 'desc' => 'Collection of architectural drawings + birth details (Date, Time, Place).'],
                    ['step' => '2. Astro-Spatial Synthesis', 'desc' => 'Kundli planetary alignments mapped against home layout and zone vectors.'],
                    ['step' => '3. 3D Concept Renders', 'desc' => 'High-end visual development of Vastu-compliant luxurious interiors.'],
                    ['step' => '4. Executive Handover', 'desc' => 'Comprehensive presentation with 2 revision rounds and final project dossier.']
                ],
                'faqs' => [
                    ['q' => 'What is the role of astrology in space design?', 'a' => 'Certain zones in a house correspond directly with specific planets. Aligning the primary breadwinner\'s or decision-maker\'s favorable planetary directions unlocks accelerated growth and emotional peace.'],
                    ['q' => 'Do you provide 3D visual renders for the entire property?', 'a' => 'Yes, 3D visualizations are rendered for key functional zones such as the living foyer, master bedroom, mandir/puja zone, and kitchen.']
                ]
            ],
            'astrology-consultation' => [
                'id' => 4,
                'slug' => 'astrology-consultation',
                'title' => 'Astrology Consultation',
                'badge' => 'Service 04 • Jyotish Guidance',
                'tagline' => 'Personalized guidance for career, health, relationships, finances, and life decisions',
                'icon' => '🔮',
                'image' => 'assets/images/blog3.jpg',
                'price' => '₹ 3,000',
                'price_note' => 'Per 60 minutes one-on-one session',
                'duration' => '60 Minutes Online Consultation',
                'mode' => 'Live Video / Audio Consultation',
                'revisions' => 'Interactive Q&A Session Included',
                'short_desc' => 'One-on-one private Vedic astrology consultation offering profound insights into your planetary cycles (Dasha/Gochar) and tailored remedies.',
                'overview' => 'Gain crystal-clear clarity through authentic Vedic Jyotish. Our senior astrologers compute your accurate Lagna chart, Navamsha (D-9), and planetary Dashas to dissect recurring bottlenecks, timing of opportunities, career trajectory, relationship compatibility, health vulnerabilities, and wealth accumulation.',
                'deliverables' => [
                    'Accurate birth chart (Janam Kundli) calculation using Lahiri Ayanamsha',
                    'Deep analysis of current Mahadasha, Antardasha, and major transit effects (Gochar)',
                    'Specific answers to your top 3–5 pressing life questions',
                    'Practical remedial measures (mantras, gemstones, charity, daily rituals)',
                    'Favorable timing guidance (Muhurat) for upcoming endeavors',
                    '60 minutes live confidential one-on-one interaction with our master astrologer'
                ],
                'ideal_for' => 'Individuals at a crossroads in career, business entrepreneurs planning expansions, marriage/relationship guidance, and anyone seeking inner self-knowledge.',
                'process' => [
                    ['step' => '1. Booking & Details', 'desc' => 'Provide birth date, accurate birth time, birth city, and your key questions.'],
                    ['step' => '2. Chart Preparation', 'desc' => 'Astrologer pre-calculates planetary positions, divisional charts, and Dasha cycles.'],
                    ['step' => '3. Live Session', 'desc' => '60-minute in-depth video/audio consultation addressing all questions.'],
                    ['step' => '4. Action Plan', 'desc' => 'Guidance on lifestyle alignments, gemstones, and customized Vedic remedies.']
                ],
                'faqs' => [
                    ['q' => 'What if I do not have my exact birth time?', 'a' => 'We can perform birth time rectification using major past life events, or utilize Prashna Kundli (horary astrology) to answer your specific questions.'],
                    ['q' => 'Can I record the consultation session?', 'a' => 'Yes, you are encouraged to take notes or request an audio recording for future reference.']
                ]
            ],
            'astrology-report' => [
                'id' => 5,
                'slug' => 'astrology-report',
                'title' => 'Detailed Astrology Report',
                'badge' => 'Service 05 • Comprehensive Dossier',
                'tagline' => 'Comprehensive written life analysis report with multi-year planetary forecasts and remedies',
                'icon' => '📜',
                'image' => 'assets/images/blog_single2.jpg',
                'price' => '₹ 7,000',
                'price_note' => 'Delivered in 3–5 working days',
                'duration' => 'Comprehensive Written Document (30+ Pages)',
                'mode' => 'Digital PDF Dossier Delivery',
                'revisions' => '1 Follow-up Email Clarification Round',
                'short_desc' => 'In-depth written Vedic astrology dossier covering career, marriage, health, finances, upcoming transits, and remedial roadmaps.',
                'overview' => 'A lifetime reference document. Our Detailed Astrology Report is manually curated and reviewed by master astrologers, synthesizing Divisional Charts (D1, D9, D10, D7) to present a thorough roadmap of your destiny, upcoming high and low phases, and step-by-step remedial practices.',
                'deliverables' => [
                    '30+ page meticulously formatted, comprehensive astrological dossier',
                    'Birth chart breakdown with planet positions, Nakshatra lords, and house strengths (Shadbala)',
                    'Career & wealth outlook (D-10 Dasamsa analysis for professional breakthroughs)',
                    'Marriage, relationships & family life forecast (D-9 Navamsha analysis)',
                    'Health precautions, elemental body constitution, and preventive remedies',
                    '5-year rolling planetary transit predictions (Saturn, Jupiter, Rahu-Ketu)',
                    'Prescribed gemstones, Rudraksha, Yantra, and Vedic mantra recommendations'
                ],
                'ideal_for' => 'Anyone wanting a permanent reference report, parents planning their children’s educational & career paths, or long-term strategic life planning.',
                'process' => [
                    ['step' => '1. Data Submission', 'desc' => 'Submit birth details (Date, Time, Place) and specific life focus areas.'],
                    ['step' => '2. Astrological Audit', 'desc' => 'Ephemeris calculations, planetary yogas, and transit matrices mapped.'],
                    ['step' => '3. Dossier Drafting', 'desc' => 'Astrologer compiles detailed narrative explanations and customized remedies.'],
                    ['step' => '4. Delivery', 'desc' => 'Digital PDF delivery within 3–5 working days + follow-up email support.']
                ],
                'faqs' => [
                    ['q' => 'Is this report computer generated or hand-analyzed?', 'a' => 'While astronomical charts are generated using high-precision ephemeris, every analysis, transit interpretation, and remedy is hand-analyzed and authored by our expert astrologers.'],
                    ['q' => 'Can I ask follow-up questions after reading the report?', 'a' => 'Yes, 1 round of written follow-up clarification is included via email within 7 days of receiving the report.']
                ]
            ],
            'followup-consultation' => [
                'id' => 6,
                'slug' => 'followup-consultation',
                'title' => 'Follow-up Consultation',
                'badge' => 'Service 06 • Client Follow-Up',
                'tagline' => 'Targeted clarifications, progress review, and timely remedy adjustments',
                'icon' => '💻',
                'image' => 'assets/images/blog_single3.jpg',
                'price' => '₹ 2,000',
                'price_note' => 'Available for existing clients (30–45 mins)',
                'duration' => '30–45 Minutes Online Consultation',
                'mode' => 'Online Video / Phone Call',
                'revisions' => 'Direct Query Resolution',
                'short_desc' => 'Quick, focused follow-up session to assess remedy progress, review new developments, or verify updated layout drafts.',
                'overview' => 'Life and construction projects are dynamic. Our Follow-up Consultation offers a fast, accessible touchpoint for returning clients who need quick reviews of newly altered drawings, verification of newly purchased decor items, or guidance through a sudden life event.',
                'deliverables' => [
                    'Review of progress following previous Vastu or Astrology recommendations',
                    'Clarification of doubts regarding remedy placement or mantra practices',
                    'Quick verification of updated architectural floor plans or interior selections',
                    'Immediate transit check for short-term decision making',
                    '30 to 45 minutes direct one-on-one video/phone session'
                ],
                'ideal_for' => 'Existing clients midway through home renovation, or those tracking remedy effects over 3–6 months.',
                'process' => [
                    ['step' => '1. Previous Reference', 'desc' => 'Share your past consultation reference and new specific queries.'],
                    ['step' => '2. Quick Booking', 'desc' => 'Fast-tracked booking schedule arranged within 24–48 hours.'],
                    ['step' => '3. Targeted Session', 'desc' => '30–45 minutes focused resolution of your queries and drawing updates.']
                ],
                'faqs' => [
                    ['q' => 'Who is eligible for this follow-up rate?', 'a' => 'Anyone who has completed a primary Vastu Review, Vastu+Interior, or Astrology Consultation with us within the last 6 months.']
                ]
            ],
            'onsite-vastu-visit' => [
                'id' => 7,
                'slug' => 'onsite-vastu-visit',
                'title' => 'On-Site Vastu Visit (India Only)',
                'badge' => 'Service 07 • Physical On-Ground Audit',
                'tagline' => 'Physical on-ground inspection, compass grid verification, and geopathic stress scan',
                'icon' => '🏠',
                'image' => 'assets/images/prod1.jpg',
                'price' => '₹ 25,000',
                'price_note' => 'Comprehensive on-site assessment (Travel extra)',
                'duration' => 'Half-day to Full-day On-Site Assessment',
                'mode' => 'In-Person Physical Site Visit',
                'revisions' => 'Comprehensive Site Report Included',
                'short_desc' => 'Comprehensive in-person physical audit of your plot, bungalow, or apartment with specialized tools, energy scanners, and on-the-spot remedy marking.',
                'overview' => 'Certain spatial energies can only be felt and measured in person. Our On-Site Vastu Visit involves a master consultant visiting your physical property anywhere in India. Using precise magnetic compasses, dowsing instruments, and energy scanning techniques, we identify earth vibrations, water vein crossings, and room-by-room vibrations.',
                'deliverables' => [
                    'Personal physical inspection of the entire plot / structure by a senior consultant',
                    'Accurate magnetic degree compass measurement at site entrance and Brahmasthan',
                    'Geopathic stress, electromagnetic radiation, and underground water flow detection',
                    'On-the-spot marking and live remedy suggestions for immediate implementation',
                    'In-person question-and-answer session with all family members or key stakeholders',
                    'Comprehensive written site inspection report with marked drawings delivered post-visit',
                    '30 days post-visit email & phone guidance'
                ],
                'ideal_for' => 'Plots before construction, independent houses, luxury bungalows, industrial plants, renovation properties with persistent challenges.',
                'process' => [
                    ['step' => '1. Pre-Visit Brief', 'desc' => 'Preliminary floor plan & location briefing before travel arrangements.'],
                    ['step' => '2. Physical Inspection', 'desc' => 'Thorough on-site scanning, directional checking, and member interview.'],
                    ['step' => '3. Live Remedy Marking', 'desc' => 'Physical demonstration of non-demolition cures at exact coordinates.'],
                    ['step' => '4. Formal Dossier', 'desc' => 'Delivery of official on-site audit report and long-term action plan.']
                ],
                'faqs' => [
                    ['q' => 'Which cities across India do you cover?', 'a' => 'We cover all major cities and towns across India. Outstation travel and lodging expenses are quoted transparently based on actual itinerary.']
                ]
            ],
            'commercial-vastu' => [
                'id' => 8,
                'slug' => 'commercial-vastu',
                'title' => 'Commercial & Custom Projects',
                'badge' => 'Service 08 • Corporate Advisory',
                'tagline' => 'High-impact spatial advisory for corporate offices, retail showrooms, factories, and institutions',
                'icon' => '🏢',
                'image' => 'assets/images/prod2.jpg',
                'price' => 'Quote on Request',
                'price_note' => 'Customized bespoke pricing tailored to enterprise scale & timeline',
                'duration' => 'Project Milestone Based / Retainer',
                'mode' => 'Hybrid (On-Site Audits + Virtual Planning)',
                'revisions' => 'Ongoing Collaboration with PMC & Architects',
                'short_desc' => 'Strategic commercial Vastu for maximizing revenue velocity, cash flow, employee productivity, executive decision-making, and brand leadership.',
                'overview' => 'Corporate workspaces and commercial establishments demand an energetic ecosystem geared towards rapid growth, seamless client conversion, harmonious teamwork, and financial stability. We partner directly with business owners, developers, architects, and corporate heads to align entryways, CEO cabins, accounting zones, server rooms, and production lines with natural geomagnetic vectors.',
                'deliverables' => [
                    'Comprehensive commercial audit: offices, factories, retail outlets, hospitals, hotels',
                    'Strategic positioning of executive suites (CMD, CEO, Director cabins) for authoritative decision making',
                    'Cash flow & finance department alignment in positive wealth corridors',
                    'Sales, marketing & customer interaction zone activation for higher conversions',
                    'Machinery, heavy equipment, and fire hazard zone allocation in factories',
                    'Collaborative liaison with your appointed architects, PMC, and interior design teams',
                    'Milestone-driven reports, CAD overlays, and corporate retainer advisory'
                ],
                'ideal_for' => 'Corporate headquarters, retail chains, hospitality properties, manufacturing plants, educational institutions, real estate developers.',
                'process' => [
                    ['step' => '1. Consultation & RFP', 'desc' => 'Detailed requirement capture, site drawings, and corporate goals.'],
                    ['step' => '2. Scope & Proposal', 'desc' => 'Tailored commercial quotation with milestone deliverables.'],
                    ['step' => '3. Execution & Audits', 'desc' => 'Active collaboration during architectural planning or fit-outs.'],
                    ['step' => '4. Periodic Review', 'desc' => 'Post-occupancy energy checks and retainer support.']
                ],
                'faqs' => [
                    ['q' => 'Can this be done during office hours without disrupting operations?', 'a' => 'Yes, our on-site audits and recommendations are coordinated seamlessly around your team’s operating schedule.']
                ]
            ]
        ];

        try {
            $dbServices = \App\Models\Service::active()->orderBy('sort_order', 'asc')->get();
            if ($dbServices->isNotEmpty()) {
                $catalog = [];
                foreach ($dbServices as $s) {
                    $slug = $s->slug;
                    $fallback = $static[$slug] ?? [];
                    $catalog[$slug] = [
                        'id' => $s->id,
                        'slug' => $slug,
                        'title' => $s->title,
                        'badge' => $s->badge ?? ($fallback['badge'] ?? null),
                        'tagline' => $s->tagline ?? ($fallback['tagline'] ?? null),
                        'icon' => $fallback['icon'] ?? '🧭',
                        'image' => $s->image ? (!str_starts_with($s->image, 'assets/') ? 'storage/' . $s->image : $s->image) : ($fallback['image'] ?? 'assets/images/package_vastu_review.jpg'),
                        'price' => $s->price,
                        'price_note' => $s->price_note ?? ($fallback['price_note'] ?? null),
                        'duration' => $s->duration_text ?? ($fallback['duration'] ?? ($s->duration_minutes . ' Minutes Consultation')),
                        'duration_minutes' => $s->duration_minutes,
                        'mode' => $s->mode ?? ($fallback['mode'] ?? 'Live Online Consultation'),
                        'revisions' => $s->revisions ?? ($fallback['revisions'] ?? null),
                        'short_desc' => $s->short_desc ?? ($fallback['short_desc'] ?? null),
                        'overview' => $s->overview ?? ($fallback['overview'] ?? null),
                        'deliverables' => !empty($s->deliverables) ? $s->deliverables : ($fallback['deliverables'] ?? []),
                        'ideal_for' => $s->ideal_for ?? ($fallback['ideal_for'] ?? null),
                        'process' => $fallback['process'] ?? [],
                        'faqs' => $fallback['faqs'] ?? [],
                        'service_type' => $s->service_type,
                    ];
                }
                return $catalog;
            }
        } catch (\Throwable $e) {
            // fallback to static if DB error
        }

        return $static;
    }

    public function service()
    {
        $allServices = self::getServicesCatalog();
        return view('frontend.pages.services', compact('allServices'));
    }

    public function serviceDetails($slug = null)
    {
        $allServices = self::getServicesCatalog();
        $slug = $slug ?? 'vastu-review';
        if (!isset($allServices[$slug])) {
            $slug = 'vastu-review';
        }
        $service = $allServices[$slug];

        return view('frontend.pages.service-details', compact('service', 'allServices', 'slug'));
    }


    public function shop(Request $request)
    {
        $query = \App\Models\Product::where('status', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $products = $query->latest()->paginate(9)->withQueryString();
        $categories = \App\Models\ProductCategory::where('status', true)->withCount(['products' => fn($q) => $q->where('status', true)])->get();

        return view('frontend.pages.shop', compact('products', 'categories'));
    }

    public function shopDetails($slug = null)
    {
        $product = $slug
            ? \App\Models\Product::where('slug', $slug)->where('status', true)->firstOrFail()
            : \App\Models\Product::where('status', true)->latest()->first();

        $relatedProducts = \App\Models\Product::where('status', true)
            ->when($product, fn($q) => $q->where('id', '!=', $product->id))
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.pages.shop-details', compact('product', 'relatedProducts'));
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
    public function refund()
    {
        return view('frontend.pages.refund');
    }
    public function supportPolicy()
    {
        return view('frontend.pages.support');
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

    public function vedaScore()
    {
        return view('frontend.pages.veda-score');
    }
}
