@extends('frontend.layouts.app')

@section('title', 'Blog')

@section('content')
    <style>
        .as_blog_page {
            --bl-accent: var(--primary-color, #ff735c);
            --bl-ink: #1d1a2f;
            --bl-muted: #6b6880;
            --bl-line: #e9e6f1;
        }

        /* ---------- Category + filter helpers (replace old inline styles) ---------- */
        .as_blog_page .as_category_widget a.is-current {
            color: var(--bl-accent);
            font-weight: 600;
        }

        .as_blog_page .as_blog_filter {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            padding: 14px 18px;
            border-radius: 10px;
            border-left: 4px solid var(--bl-accent);
            background: color-mix(in srgb, var(--bl-accent) 8%, #fff);
        }
        .as_blog_page .as_blog_filter span { color: var(--bl-muted); }
        .as_blog_page .as_blog_filter strong { margin-left: 6px; color: var(--bl-ink); }
        .as_blog_page .as_blog_filter a {
            padding: 6px 14px;
            border: 1px solid var(--bl-line);
            border-radius: 6px;
            background: #fff;
            color: var(--bl-ink);
            font-size: 13px;
            text-decoration: none;
        }
        .as_blog_page .as_blog_filter a:hover { border-color: var(--bl-accent); color: var(--bl-accent); }

        /* ---------- Recent posts thumbnails: one fixed size ---------- */
        .as_blog_page .as_post_widget .as_productimg {
            flex: 0 0 70px;
            width: 70px;
            height: 70px;
            border-radius: 8px;
            overflow: hidden;
        }
        .as_blog_page .as_post_widget .as_productimg img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ---------- Blog card grid ---------- */
        .as_blog_page .as_blog_grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 28px;
        }

        .as_blog_page .as_blog_card {
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #fff;
            border: 1px solid var(--bl-line);
            border-radius: 14px;
            overflow: hidden;
            transition: box-shadow .25s ease, transform .25s ease, border-color .25s ease;
        }
        .as_blog_page .as_blog_card:hover {
            transform: translateY(-4px);
            border-color: transparent;
            box-shadow: 0 14px 34px rgba(27, 23, 64, .12);
        }

        /* Every image gets the same 16:10 frame, whatever its original size */
        .as_blog_page .as_blog_card_img {
            position: relative;
            display: block;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #f1eff7;
        }
        .as_blog_page .as_blog_card_img img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }
        .as_blog_page .as_blog_card:hover .as_blog_card_img img { transform: scale(1.05); }

        .as_blog_page .as_blog_card_date {
            position: absolute;
            left: 14px;
            bottom: 14px;
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--bl-accent);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.4;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .18);
        }

        .as_blog_page .as_blog_card_body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 20px 22px 22px;
        }

        .as_blog_page .as_blog_meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 14px;
            margin: 0 0 12px;
            padding: 0;
            list-style: none;
            font-size: 13px;
        }
        .as_blog_page .as_blog_meta li { margin: 0; padding: 0; }
        .as_blog_page .as_blog_meta a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--bl-muted);
            text-decoration: none;
        }
        .as_blog_page .as_blog_meta a img { width: 14px; height: 14px; }
        .as_blog_page .as_blog_cat {
            padding: 3px 11px;
            border-radius: 999px;
            background: color-mix(in srgb, var(--bl-accent) 12%, #fff);
            color: var(--bl-accent);
            font-size: 12px;
            font-weight: 600;
        }

        /* Title: always 2 lines tall; excerpt: always 3 lines max */
        .as_blog_page .as_blog_card_title {
            margin: 0 0 10px;
            font-size: 20px;
            line-height: 1.35;
            min-height: calc(1.35em * 2);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .as_blog_page .as_blog_card_title a { color: var(--bl-ink); text-decoration: none; }
        .as_blog_page .as_blog_card_title a:hover { color: var(--bl-accent); }

        .as_blog_page .as_blog_card_text {
            margin: 0 0 20px;
            color: var(--bl-muted);
            font-size: 14px;
            line-height: 1.7;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Button always sits at the bottom of the card */
        .as_blog_page .as_blog_card_foot { margin-top: auto; }

        /* ---------- Empty state ---------- */
        .as_blog_page .as_blog_empty {
            padding: 70px 20px;
            border: 1px dashed var(--bl-line);
            border-radius: 14px;
            text-align: center;
        }
        .as_blog_page .as_blog_empty h3 { margin: 0 0 10px; color: var(--bl-ink); }
        .as_blog_page .as_blog_empty p { margin: 0; color: var(--bl-muted); }

        @media (max-width: 575px) {
            .as_blog_page .as_blog_grid { grid-template-columns: 1fr; gap: 22px; }
            .as_blog_page .as_blog_card_title { font-size: 18px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .as_blog_page .as_blog_card,
            .as_blog_page .as_blog_card_img img { transition: none; }
        }
    </style>

    <div class="as_main_wrapper as_blog_page">

        <section class="as_breadcrum_wrapper as_reveal">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h1>Blogs & Insights</h1>

                        <ul class="breadcrumb">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Blogs</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="as_blog_wrapper as_padderBottom90 as_padderTop80 as_reveal">
            <div class="container">
                <div class="row">

                    {{-- ===================== Sidebar ===================== --}}
                    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
                        <div class="as_shop_sidebar">
                            <div class="as_widget as_search_widget">
                                <input type="text" name="" class="form-control" id=""
                                    placeholder="Search">
                                <span><img src="{{ custom_asset('assets/images/svg/search.svg') }}" alt=""></span>
                            </div>

                            <div class="as_widget as_category_widget">
                                <h3 class="as_widget_title">Categories</h3>

                                <ul>
                                    <li>
                                        <a href="{{ route('blogs') }}" class="{{ !request('category') ? 'is-current' : '' }}">
                                            All Categories
                                        </a>
                                    </li>
                                    @forelse ($categories as $cat)
                                        <li>
                                            <a href="{{ route('blogs', ['category' => $cat->slug]) }}"
                                                class="{{ request('category') == $cat->slug ? 'is-current' : '' }}">
                                                {{ $cat->name }} <span>({{ $cat->blogs_count }})</span>
                                            </a>
                                        </li>
                                    @empty
                                        <li><span class="text-muted">No categories</span></li>
                                    @endforelse
                                </ul>
                            </div>

                            <div class="as_widget as_product_widget as_post_widget">
                                <h3 class="as_widget_title">Recent Posts</h3>

                                <ul>
                                    @forelse($recentBlogs as $recent)
                                        <li class="as_product">
                                            <a href="{{ route('blogs.show', $recent->slug) }}">
                                                <span class="as_productimg">
                                                    <img src="{{ $recent->image ? custom_asset('storage/' . $recent->image) : custom_asset('assets/images/post1.jpg') }}"
                                                        alt="{{ $recent->title }}" loading="lazy"
                                                        onerror="this.onerror=null;this.src='{{ custom_asset('assets/images/post1.jpg') }}';">
                                                </span>
                                                <span class="as_product_detail">
                                                    <span><img src="{{ custom_asset('assets/images/svg/calendar.svg') }}" alt="">
                                                        {{ $recent->created_at->format('M d, Y') }}</span>
                                                    <span>{{ \Illuminate\Support\Str::limit($recent->title, 45) }}</span>
                                                </span>
                                            </a>
                                        </li>
                                    @empty
                                        <li class="as_product">
                                            <span class="as_product_detail"><span>No recent posts yet</span></span>
                                        </li>
                                    @endforelse
                                </ul>
                            </div>

                            <div class="as_widget as_category_widget">
                                <h3 class="as_widget_title">Archives</h3>

                                <ul>
                                    <li><a href="javascript:;">January 2022 (20)</a></li>
                                    <li><a href="javascript:;">February 2022 (15)</a></li>
                                    <li><a href="javascript:;">March 2022 (5)</a></li>
                                    <li><a href="javascript:;">April 2022 (3)</a></li>
                                    <li><a href="javascript:;">May 2022 (18)</a></li>
                                    <li><a href="javascript:;">June 2022 (7)</a></li>
                                </ul>
                            </div>

                            <div class="as_widget as_workinghours_widget">
                                <h3 class="as_widget_title">Working Hours</h3>

                                <ul>
                                    <li><a href="javascript:;"><span>Monday</span> <span>09:00 - 12:00</span></a></li>
                                    <li><a href="javascript:;"><span>Tuesday</span> <span>09:00 - 12:00</span></a></li>
                                    <li><a href="javascript:;"><span>Wednesday</span> <span>09:00 - 12:00</span></a></li>
                                    <li><a href="javascript:;"><span>Thursday</span> <span>09:00 - 12:00</span></a></li>
                                    <li><a href="javascript:;"><span>Friday</span> <span>09:00 - 12:00</span></a></li>
                                    <li><a href="javascript:;"><span>Saturday</span> <span>09:00 - 12:00</span></a></li>
                                    <li><a href="javascript:;"><span>Sunday</span> <span>09:00 - 12:00</span></a></li>
                                </ul>
                            </div>

                            <div class="as_widget as_faq_widget">
                                <h3 class="as_widget_title">FAQ</h3>

                                <div class="accordion as_accordion" id="accordionPanelsStayOpenExample">
                                    <div class="accordion-item">
                                        <div class="accordion-header" id="panelsStayOpen-headingOne">
                                            <h2 class="mb-0">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true"
                                                    aria-controls="panelsStayOpen-collapseOne">
                                                    What is 'the zodiac'
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show"
                                            aria-labelledby="panelsStayOpen-headingOne">
                                            <div class="accordion-body">
                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <div class="accordion-header" id="panelsStayOpen-headingTwo">
                                            <h2 class="mb-0">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo"
                                                    aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                                                    What is a Rising Sign?
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse"
                                            aria-labelledby="panelsStayOpen-headingTwo">
                                            <div class="accordion-body">
                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <div class="accordion-header" id="panelsStayOpen-headingThree">
                                            <h2 class="mb-0">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false"
                                                    aria-controls="panelsStayOpen-collapseThree">
                                                    What is 'the house' ?
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse"
                                            aria-labelledby="panelsStayOpen-headingThree">
                                            <div class="accordion-body">
                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <div class="accordion-header" id="panelsStayOpen-headingFour">
                                            <h2 class="mb-0">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#panelsStayOpen-collapseFour" aria-expanded="false"
                                                    aria-controls="panelsStayOpen-collapseFour">
                                                    What is a Ascendant?
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="panelsStayOpen-collapseFour" class="accordion-collapse collapse"
                                            aria-labelledby="panelsStayOpen-headingFour">
                                            <div class="accordion-body">
                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="as_widget as_share_widget as_share_box">
                                <h3 class="as_widget_title">Social Share</h3>

                                <ul>
                                    <li><a href="javascript:;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="10px" height="19px">
                                                <path fill-rule="evenodd"
                                                    d="M6.491,19.000 L6.491,10.333 L9.439,10.333 L9.881,6.956 L6.491,6.956 L6.491,4.799 C6.491,3.821 6.765,3.155 8.188,3.155 L10.000,3.154 L10.000,0.132 C9.687,0.092 8.611,-0.000 7.359,-0.000 C4.746,-0.000 2.956,1.574 2.956,4.464 L2.956,6.956 L-0.000,6.956 L-0.000,10.333 L2.956,10.333 L2.956,19.000 L6.491,19.000 Z">
                                                </path>
                                            </svg>
                                        </a></li>
                                    <li><a href="javascript:;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="20px" height="16px">
                                                <path fill-rule="evenodd"
                                                    d="M20.000,1.892 C19.257,2.213 18.464,2.426 17.637,2.530 C18.487,2.030 19.137,1.244 19.442,0.298 C18.649,0.764 17.774,1.092 16.842,1.276 C16.089,0.487 15.017,-0.002 13.847,-0.002 C11.576,-0.002 9.748,1.812 9.748,4.037 C9.748,4.357 9.776,4.664 9.843,4.957 C6.435,4.794 3.418,3.184 1.392,0.734 C1.038,1.338 0.831,2.030 0.831,2.775 C0.831,4.173 1.562,5.413 2.652,6.130 C1.993,6.118 1.347,5.930 0.800,5.633 C0.800,5.645 0.800,5.661 0.800,5.677 C0.800,7.639 2.221,9.269 4.085,9.644 C3.751,9.734 3.387,9.777 3.010,9.777 C2.747,9.777 2.482,9.763 2.233,9.708 C2.765,11.307 4.272,12.483 6.065,12.521 C4.670,13.595 2.898,14.243 0.981,14.243 C0.645,14.243 0.322,14.228 -0.000,14.187 C1.816,15.341 3.968,15.999 6.290,15.999 C13.835,15.999 17.960,9.845 17.960,4.510 C17.960,4.332 17.954,4.160 17.945,3.989 C18.759,3.420 19.442,2.709 20.000,1.892 Z">
                                                </path>
                                            </svg>
                                        </a></li>
                                    <li><a href="javascript:;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="17px" height="17px">
                                                <path fill-rule="evenodd"
                                                    d="M16.995,16.998 L16.995,16.999 L13.477,16.999 L13.477,11.474 C13.477,10.157 13.450,8.469 11.645,8.469 C9.813,8.469 9.532,9.899 9.532,11.379 L9.532,16.998 L6.013,16.998 L6.013,5.650 L9.393,5.650 L9.393,7.197 L9.442,7.197 C9.912,6.306 11.062,5.365 12.777,5.365 C16.342,5.365 16.998,7.714 16.998,10.764 L16.998,16.998 L16.995,16.998 ZM2.041,4.102 C0.914,4.102 -0.000,3.169 -0.000,2.042 C-0.000,0.915 0.914,0.001 2.041,0.001 C3.167,0.001 4.082,0.915 4.082,2.042 C4.082,3.169 3.168,4.102 2.041,4.102 ZM3.804,16.999 L0.280,16.999 L0.280,5.650 L3.804,5.650 L3.804,16.999 Z">
                                                </path>
                                            </svg>
                                        </a></li>
                                    <li><a href="javascript:;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="21px" height="14px">
                                                <path fill-rule="evenodd"
                                                    d="M20.107,1.349 C19.538,0.366 18.920,0.186 17.661,0.117 C16.404,0.034 13.242,-0.000 10.503,-0.000 C7.758,-0.000 4.595,0.034 3.339,0.116 C2.083,0.186 1.463,0.365 0.889,1.349 C0.302,2.330 -0.000,4.020 -0.000,6.996 C-0.000,6.999 -0.000,7.000 -0.000,7.000 C-0.000,7.003 -0.000,7.004 -0.000,7.004 L-0.000,7.006 C-0.000,9.969 0.302,11.672 0.889,12.643 C1.463,13.626 2.082,13.804 3.338,13.887 C4.595,13.958 7.758,14.000 10.503,14.000 C13.242,14.000 16.404,13.958 17.662,13.888 C18.921,13.805 19.539,13.627 20.109,12.645 C20.701,11.673 21.000,9.970 21.000,7.007 C21.000,7.007 21.000,7.004 21.000,7.001 C21.000,7.001 21.000,6.999 21.000,6.997 C21.000,4.020 20.701,2.330 20.107,1.349 ZM7.875,10.818 L7.875,3.182 L14.437,7.000 L7.875,10.818 Z">
                                                </path>
                                            </svg>
                                        </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- ===================== Blog list ===================== --}}
                    <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12">
                        @if ($selectedCategory)
                            <div class="as_blog_filter">
                                <div>
                                    <span>Filtered by category:</span>
                                    <strong>{{ $selectedCategory->name }}</strong>
                                </div>
                                <a href="{{ route('blogs') }}">&#10005; Clear Filter</a>
                            </div>
                        @endif

                        @if ($blogs->count())
                            <div class="as_blog_grid">
                                @foreach ($blogs as $blog)
                                    <article class="as_blog_card">
                                        <a href="{{ route('blogs.show', $blog->slug) }}" class="as_blog_card_img"
                                            aria-label="{{ $blog->title }}">
                                            <img src="{{ $blog->image ? custom_asset('storage/' . $blog->image) : custom_asset('assets/images/blog_single1.jpg') }}"
                                                alt="{{ $blog->title }}" loading="lazy"
                                                onerror="this.onerror=null;this.src='{{ custom_asset('assets/images/blog_single1.jpg') }}';">
                                            <span class="as_blog_card_date">{{ $blog->created_at->format('M d, Y') }}</span>
                                        </a>

                                        <div class="as_blog_card_body">
                                            <ul class="as_blog_meta">
                                                <li>
                                                    <a href="javascript:;">
                                                        <img src="{{ custom_asset('assets/images/svg/user2.svg') }}" alt="">
                                                        By - {{ $blog->author ?? 'Admin' }}
                                                    </a>
                                                </li>
                                                @if ($blog->category)
                                                    <li>
                                                        <a href="{{ route('blogs', ['category' => $blog->category->slug]) }}">
                                                            <span class="as_blog_cat">{{ $blog->category->name }}</span>
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>

                                            <h4 class="as_blog_card_title">
                                                <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                                            </h4>

                                            <p class="as_blog_card_text">
                                                {{ $blog->short_description ?? \Illuminate\Support\Str::limit(strip_tags($blog->content), 240) }}
                                            </p>

                                            <div class="as_blog_card_foot">
                                                <a href="{{ route('blogs.show', $blog->slug) }}" class="as_btn">Read More</a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="as_blog_empty">
                                <h3>No Blogs Published Yet</h3>
                                <p>Stay tuned! Our experts are preparing valuable astrology insights for you.</p>
                            </div>
                        @endif

                        @if ($blogs->hasPages())
                            <div class="as_pagination as_padderTop50">
                                {{ $blogs->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection