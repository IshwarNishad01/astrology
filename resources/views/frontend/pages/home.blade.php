 @extends('frontend.layouts.app')

 <style>
     .banner-btns {
         display: flex;
         align-items: center;
         gap: 15px;
         flex-wrap: wrap;
     }

     .theme-btn {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 8px;
         padding: 14px 32px;
         border-radius: 50px;
         font-weight: 600;
         transition: all .3s ease;
     }

     .theme-btn-outline {
         background: transparent;
         border: 2px solid var(--yellow);
         color: var(--title);
     }

     .theme-btn-outline:hover {
         background: var(--yellow);
         color: #fff;
     }

     <>.home-banner {
         position: relative;
         overflow: hidden;
         color: #fff;
     }

     .hero-glow {
         position: absolute;
         border-radius: 50%;
         filter: blur(140px);
         z-index: 0;
     }

     .hero-glow1 {
         width: 320px;
         height: 320px;
         background: #6b3cff;
         top: -80px;
         left: -100px;
         opacity: .35;
     }

     .hero-glow2 {
         width: 280px;
         height: 280px;
         background: #ffb100;
         bottom: -100px;
         right: -80px;
         opacity: .25;
     }

     .home-banner .container {
         position: relative;
         z-index: 2;
     }

     .hero-badge {
         display: inline-block;
         background: rgba(255, 255, 255, .08);
         border: 1px solid rgba(255, 255, 255, .15);
         color: #ffd54f;
         padding: 10px 22px;
         border-radius: 50px;
         font-weight: 600;
         backdrop-filter: blur(12px);
     }

     .hero-title {
         font-size: 64px;
         font-weight: 800;
         line-height: 1.1;
         color: #fff;
     }

     .hero-title span {
         color: #ffb400;
     }

     .hero-text {
         color: #c8d0df;
         font-size: 18px;
         max-width: 540px;
         line-height: 1.8;
     }

     .banner-btns {
         display: flex;
         gap: 18px;
         flex-wrap: wrap;
     }

     .theme-btn {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         padding: 15px 35px;
         border-radius: 50px;
         background: #ffb400;
         color: #111;
         font-weight: 700;
         transition: .3s;
         text-decoration: none;
     }

     .theme-btn:hover {
         transform: translateY(-3px);
         box-shadow: 0 15px 35px rgba(255, 180, 0, .35);
         color: #111;
     }

     .theme-btn-outline {
         background: transparent;
         color: #fff;
         border: 2px solid rgba(255, 255, 255, .25);
     }

     .theme-btn-outline:hover {
         background: #fff;
         color: #111;
     }

     .hero-stats {
         display: flex;
         gap: 25px;
         margin-top: 50px;
         flex-wrap: wrap;
     }

     .stat-box {
         background: rgba(255, 255, 255, .06);
         border: 1px solid rgba(255, 255, 255, .1);
         backdrop-filter: blur(15px);
         border-radius: 18px;
         padding: 20px 30px;
         min-width: 140px;
         transition: .3s;
     }

     .stat-box:hover {
         transform: translateY(-5px);
         border-color: #ffb400;
     }

     .stat-box h3 {
         color: #ffb400;
         margin: 0;
         font-size: 28px;
         font-weight: 700;
     }

     .stat-box span {
         color: #d0d6e3;
     }

     .quiz-card {
         background: rgba(255, 255, 255, .08);
         border: 1px solid rgba(255, 255, 255, .12);
         backdrop-filter: blur(25px);
         border-radius: 25px;
         padding: 35px;
         color: #fff;
         box-shadow: 0 25px 60px rgba(0, 0, 0, .35);
     }

     .card-top {
         display: flex;
         align-items: center;
         gap: 10px;
         font-weight: 700;
         color: #ffb400;
         letter-spacing: 1px;
     }

     .live-dot {
         width: 12px;
         height: 12px;
         border-radius: 50%;
         background: #00ff6a;
         box-shadow: 0 0 12px #00ff6a;
         animation: pulse 1s infinite;
     }

     .quiz-info {
         margin-top: 25px;
     }

     .info-item {
         display: flex;
         justify-content: space-between;
         padding: 14px 0;
         border-bottom: 1px solid rgba(255, 255, 255, .08);
     }

     .info-item span {
         color: #cfd6e3;
     }

     .info-item strong {
         color: #fff;
     }

     .divider {
         height: 1px;
         background: rgba(255, 255, 255, .12);
         margin: 25px 0;
     }

     .features {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 18px;
     }

     .feature {
         display: flex;
         align-items: center;
         gap: 10px;
         color: #dfe7f4;
     }

     .feature i {
         color: #00ff80;
     }

     @keyframes pulse {

         0% {
             transform: scale(1);
             opacity: 1;
         }

         50% {
             transform: scale(1.3);
             opacity: .6;
         }

         100% {
             transform: scale(1);
             opacity: 1;
         }

     }

     @media(max-width:991px) {

         .hero-title {
             font-size: 42px;
         }

         .quiz-card {
             margin-top: 50px;
         }

         .features {
             grid-template-columns: 1fr;
         }

         .hero-stats {
             justify-content: center;
         }

         .banner-btns {
             justify-content: center;
         }

         .hero-text {
             max-width: 100%;
         }

     }

     @media(max-width:576px) {

         .hero-title {
             font-size: 34px;
         }

         .stat-box {
             width: 100%;
         }

         .quiz-card {
             padding: 25px;
         }

         .theme-btn {
             width: 100%;
         }

     }

     /* ===========================
   Contest Cards
=========================== */

     .contest-card {
         background: #fff;
         border-radius: 22px;
         overflow: hidden;
         transition: .35s;
         box-shadow: 0 12px 35px rgba(0, 0, 0, .08);
         border: 1px solid #ececec;
         height: 100%;
     }

     .contest-card:hover {
         transform: translateY(-10px);
         box-shadow: 0 20px 50px rgba(0, 0, 0, .18);
     }

     .contest-image {
         position: relative;
         overflow: hidden;
     }

     .contest-image img {
         width: 100%;
         height: 230px;
         object-fit: cover;
         transition: .5s;
     }

     .contest-card:hover .contest-image img {
         transform: scale(1.08);
     }

     .status-badge {
         position: absolute;
         top: 15px;
         right: 15px;
         padding: 8px 16px;
         border-radius: 30px;
         font-size: 13px;
         font-weight: 700;
         color: #fff;
     }

     .status-badge.live {
         background: #16c784;
     }

     .status-badge.upcoming {
         background: #ff9800;
     }

     .status-badge.completed {
         background: #666;
     }

     .contest-body {
         padding: 25px;
     }

     .contest-category {
         display: inline-block;
         background: #eef4ff;
         color: #4b57ff;
         padding: 6px 14px;
         border-radius: 20px;
         font-size: 13px;
         font-weight: 600;
         margin-bottom: 15px;
     }

     .contest-body h4 {
         font-size: 22px;
         font-weight: 700;
         margin-bottom: 20px;
         color: #222;
     }

     .contest-info {
         display: flex;
         justify-content: space-between;
         margin-bottom: 20px;
     }

     .contest-info small {
         display: block;
         color: #888;
         margin-bottom: 5px;
     }

     .contest-info h6 {
         margin: 0;
         font-size: 18px;
         font-weight: 700;
     }

     .contest-features {
         display: flex;
         flex-wrap: wrap;
         gap: 10px;
         margin-bottom: 25px;
     }

     .contest-features span {
         background: #f6f6f6;
         padding: 8px 14px;
         border-radius: 25px;
         font-size: 13px;
     }

     .contest-btn {
         display: block;
         width: 100%;
         padding: 14px;
         text-align: center;
         border-radius: 50px;
         text-decoration: none;
         font-weight: 700;
         transition: .3s;
         border: none;
     }

     .play-btn {
         background: linear-gradient(90deg, #6a11cb, #2575fc);
         color: #fff;
     }

     .play-btn:hover {
         color: #fff;
         transform: translateY(-2px);
         box-shadow: 0 10px 25px rgba(37, 117, 252, .35);
     }

     .upcoming-btn {
         background: #fff3cd;
         color: #856404;
     }

     .upcoming-btn:hover {
         background: #ffe69c;
         color: #856404;
     }

     .completed-btn {
         background: #ececec;
         color: #444;
     }

     .completed-btn:hover {
         background: #ddd;
         color: #444;
     }

     .result-btn {
         background: #16c784;
         color: #fff;
     }

     .result-btn:hover {
         color: #fff;
         background: #12a96c;
     }

     .disabled-btn {
         background: #d9d9d9;
         color: #666;
         cursor: not-allowed;
     }

     @media(max-width:768px) {

         .contest-body {
             padding: 20px;
         }

         .contest-body h4 {
             font-size: 20px;
         }

         .contest-info {
             gap: 15px;
         }

     }
 </style>
 @section('content')
     <!-- Start Home Banner -->
     <section class="home-banner position-relative overflow-hidden"
         style="background: linear-gradient(135deg, #111827, #1e293b, #312e81); min-height:100vh;">

         <!-- Glow -->
         <div class="hero-glow hero-glow1"></div>
         <div class="hero-glow hero-glow2"></div>

         <div class="container">
             <div class="row align-items-center min-vh-100">

                 <!-- LEFT -->
                 <div class="col-lg-6">

                     <span class="hero-badge mb-4">
                         🔥 India's #1 Quiz Gaming Platform
                     </span>

                     <h1 class="hero-title mt-4">
                         Play Quiz.
                         <br>
                         Win Rewards.
                         <br>
                         Become Champion.
                     </h1>

                     <p class="hero-text mt-4">
                         Join exciting live quiz contests, challenge thousands of players,
                         climb the leaderboard and win real cash rewards every day.
                     </p>

                     <div class="banner-btns mt-5">

                         <a href="{{ route('games') }}" class="theme-btn">
                             <i class="fa-solid fa-play"></i>
                             Play Contest
                         </a>

                         @guest
                             <a href="{{ route('register.show') }}" class="theme-btn theme-btn-outline">
                                 <i class="fa-solid fa-user-plus"></i>
                                 Create Account
                             </a>
                         @endguest

                     </div>

                     <div class="hero-stats mt-5">

                         <div class="stat-box">
                             <h3>50K+</h3>
                             <span>Players</span>
                         </div>

                         <div class="stat-box">
                             <h3>₹10L+</h3>
                             <span>Prize Pool</span>
                         </div>

                         <div class="stat-box">
                             <h3>1000+</h3>
                             <span>Contests</span>
                         </div>

                     </div>

                 </div>

                 <!-- RIGHT -->
                 <div class="col-lg-6 mt-5 mt-lg-0">

                     <div class="quiz-card">

                         <div class="card-top">

                             @if ($featuredContest)
                                 @if ($featuredContest->quiz_status == 1)
                                     <span class="live-dot"></span>
                                     LIVE CONTEST
                                 @else
                                     ⏳ UPCOMING CONTEST
                                 @endif
                             @else
                                 🚫 NO CONTEST AVAILABLE
                             @endif

                         </div>

                         <h3 class="mt-4 mb-4 text-white">
                             {{ $featuredContest?->title ?? 'No Contest Available' }}
                         </h3>

                         <div class="quiz-info">

                             <div class="info-item">
                                 <span>🏆 Prize Pool</span>
                                 <strong>
                                     {{ $featuredContest ? '₹' . number_format($totalPrizePool) : '--' }}
                                 </strong>
                             </div>

                             <div class="info-item">
                                 <span>🎖 Winners</span>
                                 <strong>
                                     Top {{ $featuredContest?->prize_slots ?? 0 }}
                                 </strong>
                             </div>

                             <div class="info-item">
                                 <span>👥 Players</span>

                                 <strong>
                                     @if ($featuredContest)
                                         {{ $featuredContest->max_participants ?? 'Unlimited' }}
                                     @else
                                         --
                                     @endif
                                 </strong>
                             </div>

                             <div class="info-item">
                                 <span>🎯 Entry Fee</span>

                                 <strong>
                                     @if ($featuredContest)
                                         {{ $featuredContest->entry_fee > 0 ? '₹' . number_format($featuredContest->entry_fee, 2) : 'FREE' }}
                                     @else
                                         --
                                     @endif
                                 </strong>
                             </div>

                             <div class="info-item">
                                 <span>⏰ Starts</span>

                                 <strong>
                                     {{ $featuredContest?->quiz_start_time?->format('d M, h:i A') ?? '--' }}
                                 </strong>
                             </div>

                         </div>

                         <div class="divider"></div>

                         <div class="features">

                             <div class="feature">
                                 <i class="fa-solid fa-check"></i>
                                 100% Fair Gameplay
                             </div>

                             <div class="feature">
                                 <i class="fa-solid fa-check"></i>
                                 Instant Results
                             </div>

                             <div class="feature">
                                 <i class="fa-solid fa-check"></i>
                                 Fast Withdrawals
                             </div>

                             <div class="feature">
                                 <i class="fa-solid fa-check"></i>
                                 Live Leaderboard
                             </div>

                         </div>

                         @if ($featuredContest)
                             <a href="{{ route('contest.details', $featuredContest->id) }}" class="theme-btn w-100 mt-4">

                                 {{ $featuredContest->quiz_status == 1 ? '▶ Play Now' : 'View Details' }}

                             </a>
                         @else
                             <button class="theme-btn w-100 mt-4" disabled>
                                 No Contest Available
                             </button>
                         @endif

                     </div>

                 </div>

             </div>
         </div>

     </section>
     <!-- End Home Banner -->

     <!-- Start Download App Section -->
     <section class="py-5">
         <div class="container">
             <div class="rounded-4 p-4 p-md-5" style="background: linear-gradient(135deg, #111827, #312e81);">

                 <div class="row align-items-center">

                     <!-- Left Content -->
                     <div class="col-lg-8 text-center text-lg-start">

                         <span class="badge bg-warning text-dark mb-3 px-3 py-2">
                             📱 Mobile App Available
                         </span>

                         <h2 class="text-white fw-bold mb-3">
                             Play Quiz Anytime, Anywhere!
                         </h2>

                         {{-- <p class="text-white-50 mb-0">
                        Download our mobile app and participate in live quizzes,
                        check your results, track your leaderboard position and
                        win exciting rewards directly from your phone.
                    </p> --}}

                     </div>

                     <!-- Right Button -->
                     <div class="col-lg-4 text-center text-lg-end mt-4 mt-lg-0">

                         <a href="https://play.google.com/store/apps/details?id=raysapps.brainthink.com" target="_blank"
                             class="btn btn-Warning btn-lg px-4 py-3">
                             <i class="fa-brands fa-google-play me-2"></i>
                             Download on Play Store
                         </a>

                         <div class="text-white-50 small mt-2">
                             Available for Android
                         </div>

                     </div>

                 </div>

             </div>
         </div>
     </section>
     <!-- End Download App Section -->

     <!-- Start Course Category -->
     <section class="course-category section-padding position-relative">
         <div class="container">

             <div class="section-title text-center mb-5">
                 <span class="text-warning fw-bold">
                     🔥 Live & Upcoming Contests
                 </span>

                 <h2 class="mt-2">
                     Challenge Yourself & Win Big Rewards
                 </h2>

                 <p class="text-muted">
                     Join exciting quiz contests, compete with thousands of players and
                     climb the leaderboard.
                 </p>
             </div>

             <div class="row g-4">

                 @forelse($contests as $contest)
                     <div class="col-xl-4 col-lg-6">

                         <div class="contest-card">

                             <div class="contest-image">

                                 <img src="{{ custom_asset('storage/' . $contest->banner) }}" alt="{{ $contest->title }}">

                                 @if ($contest->quiz_status == 1)
                                     <span class="status-badge live">
                                         🔴 LIVE
                                     </span>
                                 @elseif($contest->quiz_status == 0)
                                     <span class="status-badge upcoming">
                                         ⏳ UPCOMING
                                     </span>
                                 @else
                                     <span class="status-badge completed">
                                         ✔ COMPLETED
                                     </span>
                                 @endif

                             </div>

                             <div class="contest-body">

                                 <div class="contest-category">

                                     {{ $contest->category->name }}

                                 </div>

                                 <h4>

                                     {{ $contest->title }}

                                 </h4>

                                 <div class="contest-info">

                                     <div>

                                         <small>Entry Fee</small>

                                         <h6>

                                             @if ($contest->entry_fee > 0)
                                                 ₹{{ number_format($contest->entry_fee, 2) }}
                                             @else
                                                 FREE
                                             @endif

                                         </h6>

                                     </div>

                                     <div>

                                         <small>Players</small>

                                         <h6>

                                             {{ $contest->max_participants ?? 'Unlimited' }}

                                         </h6>

                                     </div>

                                 </div>


                                 <div class="contest-footer">

                                     @if ($contest->quiz_status == 0)
                                         <a href="{{ route('contest.details', $contest->id) }}"
                                             class="contest-btn upcoming-btn">

                                             View Details

                                         </a>
                                     @elseif($contest->quiz_status == 1)
                                         @if (auth()->check() && in_array($contest->id, $submittedContestIds ?? []))
                                             @if (!empty($showResultAfterQuiz))
                                                 <a href="#" class="contest-btn result-btn">

                                                     View Result

                                                 </a>
                                             @else
                                                 <button class="contest-btn disabled-btn">

                                                     Quiz Submitted

                                                 </button>
                                             @endif
                                         @else
                                             <a href="{{ route('contest.details', $contest->id) }}"
                                                 class="contest-btn play-btn">

                                                 ▶ Play Now

                                             </a>
                                         @endif
                                     @else
                                         <a href="#" class="contest-btn completed-btn">

                                             View Result

                                         </a>
                                     @endif

                                 </div>

                             </div>

                         </div>

                     </div>

                 @empty

                     <div class="col-12">

                         <div class="alert alert-warning text-center">

                             No Contest Available

                         </div>

                     </div>
                 @endforelse

             </div>

         </div>
     </section>
     <!-- End Course Category -->

     <!-- Start How It Works -->
     <section class="about pb-120 position-relative">
         <div class="container">
             <div class="row align-items-center">

                 <!-- Left Image -->
                 <div class="col-xl-6 col-12 wow fadeIn">
                     <div class="about-image">
                         <img src="{{ custom_asset('frontend/assets/img/about/about.png') }}" class="about-img"
                             alt="How It Works">

                         <div class="ab_badge">
                             <div class="abb_inner p-3">
                                 <img src="{{ custom_asset('frontend/assets/img/icons/about/medel.svg') }}" class="me-2 mb-0"
                                     alt="icon">

                                 <div class="atext">
                                     <h4>4 Easy</h4>
                                     <p>Simple Steps</p>
                                 </div>
                             </div>
                         </div>

                         <div class="abs_dots">
                             <svg fill="none" viewBox="0 0 256 256">
                                 <mask style="mask-type:alpha" width="256" height="256" x="0" y="0">
                                     <circle cx="128" cy="128" r="128" fill="#444"></circle>
                                 </mask>
                                 <g fill="#222" fill-opacity=".18">
                                     <circle cx="30" cy="30" r="3"></circle>
                                     <circle cx="60" cy="60" r="3"></circle>
                                     <circle cx="90" cy="90" r="3"></circle>
                                     <circle cx="120" cy="120" r="3"></circle>
                                     <circle cx="150" cy="150" r="3"></circle>
                                 </g>
                             </svg>
                         </div>
                     </div>
                 </div>

                 <!-- Right Content -->
                 <div class="col-xl-6 col-12 pl-30 wow fadeIn">

                     <div class="section-title about-title">
                         <span>How It Works</span>

                         <h2>
                             Play Smart <br>
                             Win Real Rewards
                         </h2>

                         <p>
                             Join exciting live MCQ quiz contests, answer every question before
                             the timer ends and compete with players to win exciting cash rewards.
                         </p>
                     </div>

                     <div class="about_items grid">

                         <div class="about-item g-col-6">
                             <div class="abicon">
                                 <span class="fw-bold fs-4">01</span>
                             </div>

                             <h4>Create Account</h4>

                             <p>
                                 Register your account using your mobile number or email.
                             </p>
                         </div>

                         <div class="about-item g-col-6">
                             <div class="abicon">
                                 <span class="fw-bold fs-4">02</span>
                             </div>

                             <h4>Add Money</h4>

                             <p>
                                 Recharge your wallet securely and join paid quiz contests.
                             </p>
                         </div>

                         <div class="about-item g-col-6">
                             <div class="abicon">
                                 <span class="fw-bold fs-4">03</span>
                             </div>

                             <h4>Play Quiz</h4>

                             <p>
                                 Answer all MCQ questions before the countdown timer finishes.
                             </p>
                         </div>

                         <div class="about-item g-col-6">
                             <div class="abicon">
                                 <span class="fw-bold fs-4">04</span>
                             </div>

                             <h4>Win & Withdraw</h4>

                             <p>
                                 Score higher than other players and withdraw your winnings instantly.
                             </p>
                         </div>

                     </div>

                     <a href="#" class="bg-btn">
                         Start Playing
                         <i class="fa-solid fa-arrow-right-long"></i>
                     </a>

                 </div>

             </div>
         </div>

         <div class="about_shape"></div>
     </section>
     <!-- End How It Works -->

     <!-- =========================
                                                                                                             Live Contests Section
                                                                                                        ========================= -->
     {{-- <section class="courses-area section-padding position-relative"
         style="background-image: url('{{ custom_asset('frontend/assets/img/bg/course-bg.jpg') }}');">

         <div class="container">

             <div class="section-title text-center wow fadeInUp">
                 <span>Live Contests</span>
                 <h2>Join Ongoing Contests & Win Real Cash</h2>
             </div>

             <div class="course-list row wow fadeIn">

                 <!-- Contest 1 -->
                 <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                     <div class="course-item d-flex">

                         <div class="course-inner">

                             <div class="course-img">
                                 <img src="{{ custom_asset('frontend/assets/img/course/1.jpg') }}" alt="contest">

                                 <div class="course-price bg-success">
                                     LIVE
                                 </div>
                             </div>

                             <div class="course-content">

                                 <div class="ccategory">
                                     <a href="#">Quiz Contest</a>
                                 </div>

                                 <h3>
                                     <a href="#">
                                         Daily Quiz Challenge
                                     </a>
                                 </h3>

                                 <div class="crating">
                                     <i class="fa-solid fa-circle text-success"></i>

                                     <span>
                                         Prize Pool ₹5,000
                                     </span>
                                 </div>

                                 <div class="cmeta">

                                     <span>
                                         <i class="fa-solid fa-users text-warning"></i>
                                         1,245 Players
                                     </span>

                                     <span class="cmtime">
                                         <i class="fa-solid fa-ticket text-warning"></i>
                                         Entry ₹10
                                     </span>

                                 </div>

                             </div>

                         </div>

                         <div class="course-hover align-self-center">

                             <div class="chover_content">

                                 <div class="ccategory">
                                     <a href="#">Quiz Contest</a>
                                 </div>

                                 <h3>
                                     <a href="#">
                                         Daily Quiz Challenge
                                     </a>
                                 </h3>

                                 <div class="hcourse-price">
                                     Prize ₹5,000
                                 </div>

                                 <p>
                                     Join the live quiz, answer questions quickly and compete for exciting cash rewards.
                                 </p>

                                 <div class="hcmeta">

                                     <span>
                                         <i class="fa-solid fa-users"></i>
                                         1,245 Joined
                                     </span>

                                     <span>
                                         <i class="fa-solid fa-clock"></i>
                                         Ends Today
                                     </span>

                                 </div>

                                 <div class="text-center">
                                     <a href="#" class="bg-btn">
                                         Join Contest
                                         <i class="fa-solid fa-arrow-right-long"></i>
                                     </a>
                                 </div>

                             </div>

                         </div>

                     </div>
                 </div>

                 <!-- Contest 2 -->

                 <div class="col-xl-3 col-lg-4 col-md-6 col-12">

                     <div class="course-item d-flex">

                         <div class="course-inner">

                             <div class="course-img">

                                 <img src="{{ custom_asset('frontend/assets/img/course/2.jpg') }}" alt="contest">

                                 <div class="course-price bg-success">
                                     LIVE
                                 </div>

                             </div>

                             <div class="course-content">

                                 <div class="ccategory">
                                     <a href="#">Cricket</a>
                                 </div>

                                 <h3>
                                     <a href="#">
                                         Cricket Mega Contest
                                     </a>
                                 </h3>

                                 <div class="crating">

                                     <i class="fa-solid fa-circle text-success"></i>

                                     <span>
                                         Prize Pool ₹25,000
                                     </span>

                                 </div>

                                 <div class="cmeta">

                                     <span>
                                         <i class="fa-solid fa-users text-warning"></i>
                                         3,580 Players
                                     </span>

                                     <span class="cmtime">
                                         <i class="fa-solid fa-ticket text-warning"></i>
                                         Entry ₹49
                                     </span>

                                 </div>

                             </div>

                         </div>

                         <div class="course-hover align-self-center">

                             <div class="chover_content">

                                 <div class="ccategory">
                                     <a href="#">Cricket</a>
                                 </div>

                                 <h3>
                                     <a href="#">
                                         Cricket Mega Contest
                                     </a>
                                 </h3>

                                 <div class="hcourse-price">
                                     Prize ₹25,000
                                 </div>

                                 <p>
                                     Predict, compete and win massive rewards in today's cricket contest.
                                 </p>

                                 <div class="hcmeta">

                                     <span>
                                         <i class="fa-solid fa-users"></i>
                                         3,580 Joined
                                     </span>

                                     <span>
                                         <i class="fa-solid fa-clock"></i>
                                         Live Now
                                     </span>

                                 </div>

                                 <div class="text-center">
                                     <a href="#" class="bg-btn">
                                         Join Contest
                                         <i class="fa-solid fa-arrow-right-long"></i>
                                     </a>
                                 </div>

                             </div>

                         </div>

                     </div>

                 </div>

                 <!-- Contest 3 -->

                 <div class="col-xl-3 col-lg-4 col-md-6 col-12">

                     <div class="course-item d-flex">

                         <div class="course-inner">

                             <div class="course-img">

                                 <img src="{{ custom_asset('frontend/assets/img/course/3.jpg') }}" alt="contest">

                                 <div class="course-price bg-success">
                                     LIVE
                                 </div>

                             </div>

                             <div class="course-content">

                                 <div class="ccategory">
                                     <a href="#">Sports Trivia</a>
                                 </div>

                                 <h3>
                                     <a href="#">
                                         Sports Trivia Challenge
                                     </a>
                                 </h3>

                                 <div class="crating">

                                     <i class="fa-solid fa-circle text-success"></i>

                                     <span>
                                         Prize Pool ₹10,000
                                     </span>

                                 </div>

                                 <div class="cmeta">

                                     <span>
                                         <i class="fa-solid fa-users text-warning"></i>
                                         2,170 Players
                                     </span>

                                     <span class="cmtime">
                                         <i class="fa-solid fa-ticket text-warning"></i>
                                         Entry ₹20
                                     </span>

                                 </div>

                             </div>

                         </div>

                         <div class="course-hover align-self-center">

                             <div class="chover_content">

                                 <div class="ccategory">
                                     <a href="#">Sports Trivia</a>
                                 </div>

                                 <h3>
                                     <a href="#">
                                         Sports Trivia Challenge
                                     </a>
                                 </h3>

                                 <div class="hcourse-price">
                                     Prize ₹10,000
                                 </div>

                                 <p>
                                     Test your sports knowledge and climb the leaderboard instantly.
                                 </p>

                                 <div class="hcmeta">

                                     <span>
                                         <i class="fa-solid fa-users"></i>
                                         2,170 Joined
                                     </span>

                                     <span>
                                         <i class="fa-solid fa-clock"></i>
                                         Live
                                     </span>

                                 </div>

                                 <div class="text-center">
                                     <a href="#" class="bg-btn">
                                         Join Contest
                                         <i class="fa-solid fa-arrow-right-long"></i>
                                     </a>
                                 </div>

                             </div>

                         </div>

                     </div>

                 </div>

                 <!-- Contest 4 -->

                 <div class="col-xl-3 col-lg-4 col-md-6 col-12">

                     <div class="course-item d-flex">

                         <div class="course-inner">

                             <div class="course-img">

                                 <img src="{{ custom_asset('frontend/assets/img/course/4.jpg') }}" alt="contest">

                                 <div class="course-price bg-success">
                                     LIVE
                                 </div>

                             </div>

                             <div class="course-content">

                                 <div class="ccategory">
                                     <a href="#">General Quiz</a>
                                 </div>

                                 <h3>
                                     <a href="#">
                                         General Knowledge Battle
                                     </a>
                                 </h3>

                                 <div class="crating">

                                     <i class="fa-solid fa-circle text-success"></i>

                                     <span>
                                         Prize Pool ₹7,500
                                     </span>

                                 </div>

                                 <div class="cmeta">

                                     <span>
                                         <i class="fa-solid fa-users text-warning"></i>
                                         1,890 Players
                                     </span>

                                     <span class="cmtime">
                                         <i class="fa-solid fa-ticket text-warning"></i>
                                         Entry ₹15
                                     </span>

                                 </div>

                             </div>

                         </div>

                         <div class="course-hover align-self-center">

                             <div class="chover_content">

                                 <div class="ccategory">
                                     <a href="#">General Quiz</a>
                                 </div>

                                 <h3>
                                     <a href="#">
                                         General Knowledge Battle
                                     </a>
                                 </h3>

                                 <div class="hcourse-price">
                                     Prize ₹7,500
                                 </div>

                                 <p>
                                     Compete with players across India and win instant cash rewards.
                                 </p>

                                 <div class="hcmeta">

                                     <span>
                                         <i class="fa-solid fa-users"></i>
                                         1,890 Joined
                                     </span>

                                     <span>
                                         <i class="fa-solid fa-clock"></i>
                                         Live
                                     </span>

                                 </div>

                                 <div class="text-center">
                                     <a href="#" class="bg-btn">
                                         Join Contest
                                         <i class="fa-solid fa-arrow-right-long"></i>
                                     </a>
                                 </div>

                             </div>

                         </div>

                     </div>

                 </div>

             </div>

             <div class="text-center mt-5">

                 <p class="cbtn-wrap">

                     <img src="{{ custom_asset('frontend/assets/img/icons/course/bigarrow.svg') }}" alt="img">

                     More exciting contests are waiting for you.

                     <a href="#">
                         View All Contests
                         <i class="fa-solid fa-arrow-right"></i>
                     </a>

                 </p>

             </div>

         </div>

         <img src="{{ custom_asset('frontend/assets/img/shapes/course/book.svg') }}" class="cbook-shape" alt="img">

         <img src="{{ custom_asset('frontend/assets/img/shapes/course/star.svg') }}" class="cstar-shape" alt="img">

     </section> --}}
     {{--
     <div class="video-area section-padding wow fadeInUp">
         <div class="container">

             <div class="video-inner position-relative overflow-hidden rounded-4">

                 <!-- Background Image -->
                 <img src="{{ custom_asset('frontend/assets/img/video/bg.jpg') }}" alt="Tournament Banner" class="w-100">

                 <!-- Dark Overlay -->
                 <div class="position-absolute top-0 start-0 w-100 h-100"
                     style="background: rgba(0,0,0,0.65); z-index:1;"></div>

                 <!-- Content -->
                 <div class="position-absolute top-50 start-50 translate-middle text-center px-3"
                     style="width:100%; z-index:2; max-width:800px;">

                     <span class="badge bg-warning text-dark fs-6 px-4 py-2 mb-3 shadow">
                         🔥 Upcoming Tournament
                     </span>

                     <h1 class="fw-bold text-white mb-3">
                         Weekend Mega Tournament
                     </h1>

                     <p class="text-white fs-5 mb-4">
                         🏆 Prize Pool <strong class="text-warning">₹50,000</strong>
                         <span class="mx-2">|</span>
                         🎮 Entry Fee <strong class="text-warning">₹99</strong>
                         <span class="mx-2">|</span>
                         ⏰ Starts <strong class="text-warning">28 June • 8:00 PM</strong>
                     </p>

                     <div class="d-flex justify-content-center gap-3 flex-wrap">


                         <a href="#" class="btn btn-outline-light px-4 py-3 fw-semibold rounded-pill">
                             Register Now
                         </a>


                         <a href="#" class="btn btn-outline-light px-4 py-3 fw-semibold rounded-pill">
                             View Details
                         </a>

                     </div>

                 </div>

                 <!-- Shape -->
                 <div class="vid-shape">
                     <svg fill="none" viewBox="0 0 256 256">
                         <mask style="mask-type:alpha" width="256" height="256" x="0" y="0"
                             maskUnits="userSpaceOnUse">
                             <circle cx="128" cy="128" r="128" fill="#444"></circle>
                         </mask>

                         <g fill="#FFA722" mask="url(#a)">
                             <circle cx="1.817" cy="3.11" r="3.11"></circle>
                             <circle cx="33.037" cy="34.33" r="3.11"></circle>
                             <circle cx="64.257" cy="65.55" r="3.11"></circle>
                             <circle cx="95.477" cy="96.771" r="3.11"></circle>
                             <circle cx="126.697" cy="127.991" r="3.11"></circle>
                             <circle cx="157.917" cy="159.211" r="3.11"></circle>
                             <circle cx="189.137" cy="190.431" r="3.11"></circle>
                             <circle cx="220.357" cy="221.652" r="3.11"></circle>
                         </g>

                         <defs>
                             <mask id="a">
                                 <circle cx="128" cy="128" r="128" fill="white" />
                             </mask>
                         </defs>
                     </svg>
                 </div>

             </div>

         </div>
     </div> --}}
     <!-- End Upcoming Tournament Banner -->


     <!-- Why Choose Us - Gaming Version -->

     <section class="why-choose-us pb-120">
         <div class="container">
             <div class="row align-items-center">

                 <div class="col-lg-6 align-self-center">

                     <div class="section-title mb-50">
                         <span>Why Choose Us</span>
                         <h2>Why Thousands of Players Trust Our Platform</h2>
                     </div>

                     <div class="row">

                         <div class="col-md-6 mb-4">
                             <div class="why-item text-center p-4 border rounded">
                                 <div class="why-con mb-3">
                                     <i class="fa-solid fa-wallet fa-3x text-warning"></i>
                                 </div>
                                 <h4>Instant Withdrawals</h4>
                                 <p>Withdraw your winnings quickly and securely.</p>
                             </div>
                         </div>

                         <div class="col-md-6 mb-4">
                             <div class="why-item text-center p-4 border rounded">
                                 <div class="why-con mb-3">
                                     <i class="fa-solid fa-shield-halved fa-3x text-warning"></i>
                                 </div>
                                 <h4>100% Fair Gameplay</h4>
                                 <p>Every contest is transparent and skill based.</p>
                             </div>
                         </div>

                         <div class="col-md-6 mb-4">
                             <div class="why-item text-center p-4 border rounded">
                                 <div class="why-con mb-3">
                                     <i class="fa-solid fa-gamepad fa-3x text-warning"></i>
                                 </div>
                                 <h4>Daily Live Contests</h4>
                                 <p>Play exciting contests every day and win rewards.</p>
                             </div>
                         </div>

                         <div class="col-md-6 mb-4">
                             <div class="why-item text-center p-4 border rounded">
                                 <div class="why-con mb-3">
                                     <i class="fa-solid fa-headset fa-3x text-warning"></i>
                                 </div>
                                 <h4>24/7 Support</h4>
                                 <p>Our support team is always ready to help you.</p>
                             </div>
                         </div>

                     </div>

                 </div>

                 <div class="col-lg-6">

                     <div class="why-img position-relative text-center">

                         <img src="{{ custom_asset('frontend/assets/img/why/why.jpg') }}" class="img-fluid" alt="Gaming">

                         <div class="phone-number d-flex position-absolute p-3 align-items-center"
                             style="bottom:20px;left:20px;background:#fff;border-radius:10px;">

                             <i class="fa-solid fa-trophy text-warning me-2"></i>

                             <span>₹10L+ Rewards Distributed</span>

                         </div>

                     </div>

                 </div>

             </div>
         </div>
     </section>






     {{--
     <section class="partners wow fadeIn"
         style="background-image: url('{{ custom_asset('frontend/assets/img/bg/course-bg.jpg') }}');">
         <div class="container">
             <div class="part-title text-center">
                 <h2>
                     Trusted by 12k+ Esports Teams & Gaming Orgs
                     <img src="{{ custom_asset('frontend/assets/img/shapes/partners/circle.svg') }}" class="pleft-shape"
                         alt="image">

                     <img src="{{ custom_asset('frontend/assets/img/shapes/partners/highlight.svg') }}" class="pright-shape"
                         alt="image">
                 </h2>
             </div>

             <div class="partner-slider owl-carousel">
                 <div class="part-item">
                     <a href="#">
                         <img src="{{ custom_asset('frontend/assets/img/partners/1.svg') }}" alt="img">
                     </a>
                 </div>

                 <div class="part-item">
                     <a href="#">
                         <img src="{{ custom_asset('frontend/assets/img/partners/2.svg') }}" alt="img">
                     </a>
                 </div>

                 <div class="part-item">
                     <a href="#">
                         <img src="{{ custom_asset('frontend/assets/img/partners/3.svg') }}" alt="img">
                     </a>
                 </div>
                 <div class="part-item">
                     <a href="#">
                         <img src="{{ custom_asset('frontend/assets/img/partners/4.svg') }}" alt="img">
                     </a>
                 </div>

                 <div class="part-item">
                     <a href="#">
                         <img src="{{ custom_asset('frontend/assets/img/partners/5.svg') }}" alt="img">
                     </a>
                 </div>

                 <div class="part-item">
                     <a href="#">
                         <img src="{{ custom_asset('frontend/assets/img/partners/6.svg') }}" alt="img">
                     </a>
                 </div>

                 <div class="part-item">
                     <a href="#">
                         <img src="{{ custom_asset('frontend/assets/img/partners/1.svg') }}" alt="img">
                     </a>
                 </div>
             </div>
         </div>
     </section> --}}
     <section class="review section-padding position-relative">
         <div class="container">
             <div class="row">
                 <div class="col-lg-4 wow fadeInLeft">
                     <div class="rev_title section-title">
                         <span>Player Reviews</span>
                         <h2>
                             What Our Players Have<br>
                             To Say
                         </h2>
                         <p>
                             Join millions of players worldwide pushing their limits. From casual gamers to esports
                             professionals, read about their legendary journeys on our platform.
                         </p>
                     </div>

                     <div class="rev_arrow">
                         <span class="rev-left">
                             <i class="fa-solid fa-arrow-left-long"></i>
                         </span>

                         <span class="rev-right">
                             <i class="fa-solid fa-arrow-right-long"></i>
                         </span>
                     </div>
                 </div>
                 <div class="col-lg-8 align-self-center wow fadeInRight">
                     <div class="review-slider ">
                         <div class="swiper-wrapper">

                             <div class="swiper-slide">
                                 <div class="review-item">
                                     <div class="rev-image">
                                         <div class="rim-inner">
                                             <img src="{{ custom_asset('frontend/assets/img/review/1.jpg') }}" alt="image">
                                             <span>
                                                 <svg fill="none" viewbox="0 0 22 23">
                                                     <path fill="#FFA722"
                                                         d="M4.061 6.472c1.236-1.34 3.106-2.02 5.558-2.02h.881v2.484l-.708.142c-1.207.241-2.047.716-2.496 1.413a2.556 2.556 0 00-.386 1.247h2.71a.88.88 0 01.88.881v6.167c0 .971-.79 1.762-1.762 1.762H3.452a.881.881 0 01-.88-.881v-4.405l.002-2.572c-.008-.097-.175-2.414 1.487-4.218zM18.43 18.548h-5.286a.88.88 0 01-.881-.881v-4.405l.003-2.572c-.008-.097-.176-2.414 1.487-4.218 1.236-1.34 3.106-2.02 5.558-2.02h.88v2.484l-.708.142c-1.207.241-2.046.716-2.495 1.413a2.557 2.557 0 00-.386 1.247h2.709a.88.88 0 01.88.881v6.167c0 .971-.79 1.762-1.761 1.762z">
                                                     </path>
                                                 </svg>
                                             </span>
                                         </div>
                                     </div>

                                     <div class="rev-content">
                                         <h4>Masum Billah</h4>
                                         <span>Pro Esports Player</span>
                                         <p>
                                             The matchmaking on this platform is completely flawless, and the community
                                             tournaments keep the competitive fire alive. Absolutely loving my climb up the
                                             ladder!
                                         </p>
                                         <div class="rrating">
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                         </div>
                                     </div>
                                 </div>
                             </div>

                             <div class="swiper-slide">
                                 <div class="review-item">
                                     <div class="rev-image">
                                         <div class="rim-inner">
                                             <img src="{{ custom_asset('frontend/assets/img/review/2.png') }}" alt="image">
                                             <span>
                                                 <svg fill="none" viewbox="0 0 22 23">
                                                     <path fill="#FFA722"
                                                         d="M4.061 6.472c1.236-1.34 3.106-2.02 5.558-2.02h.881v2.484l-.708.142c-1.207.241-2.047.716-2.496 1.413a2.556 2.556 0 00-.386 1.247h2.71a.88.88 0 01.88.881v6.167c0 .971-.79 1.762-1.762 1.762H3.452a.881.881 0 01-.88-.881v-4.405l.002-2.572c-.008-.097-.175-2.414 1.487-4.218zM18.43 18.548h-5.286a.88.88 0 01-.881-.881v-4.405l.003-2.572c-.008-.097-.176-2.414 1.487-4.218 1.236-1.34 3.106-2.02 5.558-2.02h.88v2.484l-.708.142c-1.207.241-2.046.716-2.495 1.413a2.557 2.557 0 00-.386 1.247h2.709a.88.88 0 01.88.881v6.167c0 .971-.79 1.762-1.761 1.762z">
                                                     </path>
                                                 </svg>
                                             </span>
                                         </div>
                                     </div>

                                     <div class="rev-content">
                                         <h4>Monaym Billah</h4>
                                         <span>Twitch Streamer</span>
                                         <p>
                                             The performance and zero-latency infrastructure makes it incredibly easy to
                                             host server lobbies for my community streams. Best experience by far!
                                         </p>
                                         <div class="rrating">
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                         </div>
                                     </div>
                                 </div>
                             </div>

                             <div class="swiper-slide">
                                 <div class="review-item">
                                     <div class="rev-image">
                                         <div class="rim-inner">
                                             <img src="{{ custom_asset('frontend/assets/img/review/3.png') }}" alt="image">
                                             <span>
                                                 <svg fill="none" viewbox="0 0 22 23">
                                                     <path fill="#FFA722"
                                                         d="M4.061 6.472c1.236-1.34 3.106-2.02 5.558-2.02h.881v2.484l-.708.142c-1.207.241-2.047.716-2.496 1.413a2.556 2.556 0 00-.386 1.247h2.71a.88.88 0 01.88.881v6.167c0 .971-.79 1.762-1.762 1.762H3.452a.881.881 0 01-.88-.881v-4.405l.002-2.572c-.008-.097-.175-2.414 1.487-4.218zM18.43 18.548h-5.286a.88.88 0 01-.881-.881v-4.405l.003-2.572c-.008-.097-.176-2.414 1.487-4.218 1.236-1.34 3.106-2.02 5.558-2.02h.88v2.484l-.708.142c-1.207.241-2.046.716-2.495 1.413a2.557 2.557 0 00-.386 1.247h2.709a.88.88 0 01.88.881v6.167c0 .971-.79 1.762-1.761 1.762z">
                                                     </path>
                                                 </svg>
                                             </span>
                                         </div>
                                     </div>

                                     <div class="rev-content">
                                         <h4>Motasim Billah</h4>
                                         <span>Clan Leader</span>
                                         <p>
                                             Our guild has seen unprecedented growth since moving our coordination here. The
                                             built-in leaderboard and metric systems work beautifully.
                                         </p>
                                         <div class="rrating">
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                             <i class="fa-solid fa-star"></i>
                                         </div>
                                     </div>
                                 </div>
                             </div>

                         </div>
                     </div>
                 </div>
             </div>
         </div>
         <div class="rev_shape"></div>
     </section>

     <!-- End Review -->

     <!-- Start Leaderboard -->
     <section class="instructors">
         <div class="container">

             <div class="section-title text-center wow fadeInUp">
                 <span>Leaderboard</span>
                 <h2>
                     Top Players This Week
                 </h2>
             </div>

             <div class="row">

                 <!-- Player 1 -->
                 <div class="col-xl-3 col-lg-4 col-md-6 col-12 wow fadeIn">
                     <div class="instructor">

                         <div class="ins-img">
                             <img src="{{ custom_asset('frontend/assets/img/instructors/1.png') }}" alt="Player">

                             <div class="social_wraper">
                                 <span class="social-share-icon">
                                     🥇
                                 </span>
                             </div>
                         </div>

                         <div class="ins-content">
                             <h4><a href="#">Rohit Sharma</a></h4>

                             <span class="designation">
                                 Rank #1
                             </span>

                             <div class="ins-meta">
                                 <span>
                                     <i class="fa-solid fa-trophy"></i>
                                     245 Wins
                                 </span>

                                 <span>
                                     <i class="fa-solid fa-wallet"></i>
                                     ₹2,45,000
                                 </span>
                             </div>

                         </div>

                     </div>
                 </div>

                 <!-- Player 2 -->
                 <div class="col-xl-3 col-lg-4 col-md-6 col-12 wow fadeIn">

                     <div class="instructor">

                         <div class="ins-img">
                             <img src="{{ custom_asset('frontend/assets/img/instructors/2.png') }}" alt="Player">

                             <div class="social_wraper">
                                 <span class="social-share-icon">
                                     🥈
                                 </span>
                             </div>
                         </div>

                         <div class="ins-content">
                             <h4><a href="#">Aman Verma</a></h4>

                             <span class="designation">
                                 Rank #2
                             </span>

                             <div class="ins-meta">

                                 <span>
                                     <i class="fa-solid fa-trophy"></i>
                                     218 Wins
                                 </span>

                                 <span>
                                     <i class="fa-solid fa-wallet"></i>
                                     ₹1,98,000
                                 </span>

                             </div>

                         </div>

                     </div>

                 </div>

                 <!-- Player 3 -->
                 <div class="col-xl-3 col-lg-4 col-md-6 col-12 wow fadeIn">

                     <div class="instructor">

                         <div class="ins-img">
                             <img src="{{ custom_asset('frontend/assets/img/instructors/3.png') }}" alt="Player">

                             <div class="social_wraper">
                                 <span class="social-share-icon">
                                     🥉
                                 </span>
                             </div>
                         </div>

                         <div class="ins-content">

                             <h4><a href="#">Neha Patel</a></h4>

                             <span class="designation">
                                 Rank #3
                             </span>

                             <div class="ins-meta">

                                 <span>
                                     <i class="fa-solid fa-trophy"></i>
                                     201 Wins
                                 </span>

                                 <span>
                                     <i class="fa-solid fa-wallet"></i>
                                     ₹1,75,000
                                 </span>

                             </div>

                         </div>

                     </div>

                 </div>

                 <!-- Player 4 -->
                 <div class="col-xl-3 col-lg-4 col-md-6 col-12 wow fadeIn">

                     <div class="instructor">

                         <div class="ins-img">
                             <img src="{{ custom_asset('frontend/assets/img/instructors/4.png') }}" alt="Player">

                             <div class="social_wraper">
                                 <span class="social-share-icon">
                                     ⭐
                                 </span>
                             </div>
                         </div>

                         <div class="ins-content">

                             <h4><a href="#">Priya Singh</a></h4>

                             <span class="designation">
                                 Rank #4
                             </span>

                             <div class="ins-meta">

                                 <span>
                                     <i class="fa-solid fa-trophy"></i>
                                     188 Wins
                                 </span>

                                 <span>
                                     <i class="fa-solid fa-wallet"></i>
                                     ₹1,42,000
                                 </span>

                             </div>

                         </div>

                     </div>

                 </div>

             </div>

         </div>
     </section>
     <!-- End Leaderboard -->

     <section class="events section-padding">
         <div class="container">

             <div class="row">
                 <div class="col-md-8 wow fadeIn">
                     <div class="section-title">
                         <span>Why Play With Us</span>
                         <h2>
                             Experience India's Most Trusted <br>
                             Quiz Gaming Platform
                         </h2>
                     </div>
                 </div>

                 <div class="col-md-4 text-end evbtn wow fadeIn">
                     <a href="" class="bg-btn">
                         Explore Contests
                     </a>
                 </div>
             </div>

             <div class="row align-items-center">

                 <div class="col-lg-8 wow fadeInUp">

                     <div class="event-list">

                         <!-- Feature 1 -->
                         <div class="event-item">
                             <div class="row">

                                 <div class="col-lg-3 align-self-center">
                                     <div class="date evlb">
                                         <div class="day">
                                             <i class="fa-solid fa-circle-play"></i>
                                         </div>
                                         <span class="myear">
                                             Live Quizzes
                                         </span>
                                     </div>
                                 </div>

                                 <div class="col-lg-6 align-self-center">

                                     <div class="ev-content">

                                         <h4>
                                             <a href="#">
                                                 Join Live Quiz Contests
                                             </a>
                                         </h4>

                                         <div class="evtime-loc">

                                             <span>
                                                 <i class="bx bx-time"></i>
                                                 Daily Live Challenges
                                             </span>

                                             <span>
                                                 <i class="fa-solid fa-users"></i>
                                                 Thousands of Players
                                             </span>

                                         </div>

                                         <img src="{{ custom_asset('frontend/assets/img/events/1.png') }}" alt="feature">

                                     </div>

                                 </div>

                                 <div class="col-lg-3 align-self-center">

                                     <a href="" class="ev-btn evrb">
                                         Play Now

                                         <svg fill="none" viewBox="0 0 33 8">
                                             <path fill="#444"
                                                 d="M32.083 4.34a.5.5 0 000-.708L28.901.45a.5.5 0 10-.707.707l2.829 2.829-2.829 2.828a.5.5 0 00.707.707l3.182-3.182zM.91 4.485h30.82v-1H.91v1z" />
                                         </svg>

                                     </a>

                                 </div>

                             </div>
                         </div>

                         <!-- Feature 2 -->
                         <div class="event-item">

                             <div class="row">

                                 <div class="col-lg-3 align-self-center">

                                     <div class="date evlb">

                                         <div class="day">
                                             <i class="fa-solid fa-ranking-star"></i>
                                         </div>

                                         <span class="myear">
                                             Leaderboard
                                         </span>

                                     </div>

                                 </div>

                                 <div class="col-lg-6 align-self-center">

                                     <div class="ev-content">

                                         <h4>
                                             <a href="#">
                                                 Compete & Reach Top Rank
                                             </a>
                                         </h4>

                                         <div class="evtime-loc">

                                             <span>
                                                 <i class="bx bx-time"></i>
                                                 Real-Time Ranking
                                             </span>

                                             <span>
                                                 <i class="fa-solid fa-trophy"></i>
                                                 Win Exciting Rewards
                                             </span>

                                         </div>

                                         <img src="{{ custom_asset('frontend/assets/img/events/2.png') }}" alt="feature">

                                     </div>

                                 </div>

                                 <div class="col-lg-3 align-self-center">

                                     <a href="#" class="ev-btn evrb">

                                         View Ranking

                                         <svg fill="none" viewBox="0 0 33 8">
                                             <path fill="#444"
                                                 d="M32.083 4.34a.5.5 0 000-.708L28.901.45a.5.5 0 10-.707.707l2.829 2.829-2.829 2.828a.5.5 0 00.707.707l3.182-3.182zM.91 4.485h30.82v-1H.91v1z" />
                                         </svg>

                                     </a>

                                 </div>

                             </div>

                         </div>

                         <!-- Feature 3 -->
                         <div class="event-item">

                             <div class="row">

                                 <div class="col-lg-3 align-self-center">

                                     <div class="date evlb">

                                         <div class="day">
                                             <i class="fa-solid fa-wallet"></i>
                                         </div>

                                         <span class="myear">
                                             Fast Withdraw
                                         </span>

                                     </div>

                                 </div>

                                 <div class="col-lg-6 align-self-center">

                                     <div class="ev-content">

                                         <h4>
                                             <a href="#">
                                                 Secure Wallet & Instant Withdrawals
                                             </a>
                                         </h4>

                                         <div class="evtime-loc">

                                             <span>
                                                 <i class="bx bx-time"></i>
                                                 Quick Processing
                                             </span>

                                             <span>
                                                 <i class="fa-solid fa-shield-halved"></i>
                                                 100% Secure Payments
                                             </span>

                                         </div>

                                         <img src="{{ custom_asset('frontend/assets/img/events/3.png') }}" alt="feature">

                                     </div>

                                 </div>

                                 <div class="col-lg-3 align-self-center">

                                     <a href="#" class="ev-btn evrb">

                                         Wallet

                                         <svg fill="none" viewBox="0 0 33 8">
                                             <path fill="#444"
                                                 d="M32.083 4.34a.5.5 0 000-.708L28.901.45a.5.5 0 10-.707.707l2.829 2.829-2.829 2.828a.5.5 0 00.707.707l3.182-3.182zM.91 4.485h30.82v-1H.91v1z" />
                                         </svg>

                                     </a>

                                 </div>

                             </div>

                         </div>

                     </div>

                 </div>

                 <div class="col-lg-4 wow fadeInRight">

                     <div class="ev-video">

                         <img src="{{ custom_asset('frontend/assets/img/events/video-bg.jpg') }}" alt="Quiz">

                         <div class="position-absolute top-50 start-50 translate-middle text-center text-white">

                             <i class="fa-solid fa-trophy fa-4x mb-3 text-warning"></i>

                             <h3 class="fw-bold text-white">
                                 Win Real Cash
                             </h3>

                             <p class="mb-0">
                                 Play quizzes, score higher and withdraw your winnings instantly.
                             </p>

                         </div>

                     </div>

                 </div>

             </div>

         </div>
     </section>
 @endsection
