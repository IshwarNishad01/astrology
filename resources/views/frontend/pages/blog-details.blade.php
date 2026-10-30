@extends('frontend.layouts.app')

@section('title', 'Blog Details')

@section('content')
    <div class="as_main_wrapper as_blogsingle_page">

        <section class="as_breadcrum_wrapper as_reveal">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h1>Insights Single</h1>

                        <ul class="breadcrumb">
                            <li><a href="#">Home</a></li>
                            <li>Insights single</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="as_blog_wrapper as_padderBottom90 as_padderTop80 as_reveal">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
                        <div class="as_shop_sidebar">
                            <div class="as_widget as_search_widget">
                                <input type="text" name="" class="form-control" id=""
                                    placeholder="Search">
                                <span><img src="assets/images/svg/search.svg" alt=""></span>
                            </div>
                            <div class="as_widget as_category_widget">
                                <h3 class="as_widget_title">Categories</h3>

                                <ul>
                                    <li><a href="javascript:;">Kundali Dosha</a></li>
                                    <li><a href="javascript:;">Face Reading</a></li>
                                    <li><a href="javascript:;">Daily Horoscope</a></li>
                                    <li><a href="javascript:;">Personal Consultation</a></li>
                                    <li><a href="javascript:;">gem & Stone</a></li>
                                    <li><a href="javascript:;">Manglik Dosha</a></li>
                                    <li><a href="javascript:;">Vastu Shastra</a></li>
                                    <li><a href="javascript:;">planets</a></li>
                                    <li><a href="javascript:;">Numerology</a></li>
                                    <li><a href="javascript:;">tarot cards</a></li>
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

                            <div class="as_widget as_product_widget as_post_widget">
                                <h3 class="as_widget_title">Recent Posts</h3>

                                <ul>
                                    <li class="as_product">
                                        <a href="shop_single.html">
                                            <span class="as_productimg">
                                                <img src="assets/images/post1.jpg" alt="">
                                            </span>
                                            <span class="as_product_detail">
                                                <span><img src="assets/images/svg/calendar.svg" alt="">
                                                    14/01/2022</span>
                                                <span>Lorem ipsum dolor sit amet, consectetur.</span>
                                            </span>
                                        </a>
                                    </li>
                                    <li class="as_product">
                                        <a href="shop_single.html">
                                            <span class="as_productimg">
                                                <img src="assets/images/post1.jpg" alt="">
                                            </span>
                                            <span class="as_product_detail">
                                                <span><img src="assets/images/svg/calendar.svg" alt="">
                                                    14/01/2022</span>
                                                <span>Lorem ipsum dolor sit amet, consectetur.</span>
                                            </span>
                                        </a>
                                    </li>
                                    <li class="as_product">
                                        <a href="shop_single.html">
                                            <span class="as_productimg">
                                                <img src="assets/images/post1.jpg" alt="">
                                            </span>
                                            <span class="as_product_detail">
                                                <span><img src="assets/images/svg/calendar.svg" alt="">
                                                    14/01/2022</span>
                                                <span>Lorem ipsum dolor sit amet, consectetur.</span>
                                            </span>
                                        </a>
                                    </li>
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
                                                <path fill="url(#PSgrad_0)"
                                                    d="M20.107,1.349 C19.538,0.366 18.920,0.186 17.661,0.117 C16.404,0.034 13.242,-0.000 10.503,-0.000 C7.758,-0.000 4.595,0.034 3.339,0.116 C2.083,0.186 1.463,0.365 0.889,1.349 C0.302,2.330 -0.000,4.020 -0.000,6.996 C-0.000,6.999 -0.000,7.000 -0.000,7.000 C-0.000,7.003 -0.000,7.004 -0.000,7.004 L-0.000,7.006 C-0.000,9.969 0.302,11.672 0.889,12.643 C1.463,13.626 2.082,13.804 3.338,13.887 C4.595,13.958 7.758,14.000 10.503,14.000 C13.242,14.000 16.404,13.958 17.662,13.888 C18.921,13.805 19.539,13.627 20.109,12.645 C20.701,11.673 21.000,9.970 21.000,7.007 C21.000,7.007 21.000,7.004 21.000,7.001 C21.000,7.001 21.000,6.999 21.000,6.997 C21.000,4.020 20.701,2.330 20.107,1.349 ZM7.875,10.818 L7.875,3.182 L14.437,7.000 L7.875,10.818 Z">
                                                </path>
                                            </svg>
                                        </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12">
                        <div class="as_blog_box">
                            <div class="as_blog_img">
                                <a href="blog_detail.html"><img src="assets/images/blog_single1.jpg" alt=""
                                        class="img-responsive"></a>
                                <span class="as_btn">July 29, 2022</span>
                            </div>
                            <div class="as_blog_detail">
                                <ul>
                                    <li><a href="javascript:;"><img src="assets/images/svg/user2.svg" alt="">By -
                                            Admin</a></li>
                                    <li><a href="javascript:;"><img src="assets/images/svg/comment1.svg" alt="">0
                                            comments</a></li>
                                    <li><a href="javascript:;"><img src="assets/images/svg/view1.svg" alt="">0
                                            views</a></li>
                                </ul>
                                <h4 class="as_subheading"> Rahu Enters Cancer and Ketu Enters Capricorn.</h4>
                                <p class="as_font14 as_margin0 as_padderBottom10">It is a long established fact that a
                                    reader will be distracted by the readable content of a page when looking at its layout.
                                    The point of using Lorem Ipsum is that it has a more-or-less normal distribution of
                                    letters, as opposed to using 'Content here, content here', making it look like readable
                                    English. Many desktop publishing packages and web page editors now use Lorem Ipsum as
                                    their default model text, and a search for 'lorem ipsum' will uncover many web sites
                                    still in their infancy that walks through our doors.</p>
                                <p class="as_font14 as_padderBottom20">Lorem Ipsum is that it has a more-or-less normal
                                    distribution of letters, as opposed to using 'Content here, content here', making it
                                    look like readable English. Many desktop publishing packages and web page editors now
                                    use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover
                                    many web sites still in their infancy.</p>

                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <img src="assets/images/b1.jpg" alt="" class="img-responsive">
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <img src="assets/images/b2.jpg" alt="" class="img-responsive">
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <img src="assets/images/b3.jpg" alt="" class="img-responsive">
                                    </div>
                                </div>

                                <p class="as_padderTop30 as_padderBottom20">The point of using Lorem Ipsum is that it has a
                                    more-or-less normal distribution of letters, as opposed to using 'Content here, content
                                    here', making it look like readable English. Many desktop publishing packages and web
                                    page editors now use Lorem Ipsum as their default model text, and a search for 'lorem
                                    ipsum' will uncover many web sites still in their infancy that walks through our doors.
                                </p>

                                <div class="as_bloquote text-center">
                                    <p>“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                        incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices
                                        gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis.” </p>
                                    <h3 class="as_margin0 as_padderTop10">David Lee <span>- Businessman</span></h3>
                                </div>

                                <p>The point of using Lorem Ipsum is that it has a more-or-less normal distribution of
                                    letters, as opposed to using 'Content here, content here', making it look like readable
                                    English. Many desktop publishing packages and web page editors now use Lorem Ipsum as
                                    their default model text, and a search for 'lorem ipsum' will uncover many web sites
                                    still in their infancy that walks through our doors.</p>

                                <div class="as_tag_wrapper as_padderBottom50">
                                    <ul>
                                        <li><img src="assets/images/svg/tag.svg" alt="">Tag : </li>
                                        <li><a href="javascript:;" class="as_btn">Gemstone</a></li>
                                        <li><a href="javascript:;" class="as_btn">Face Reading</a></li>
                                        <li><a href="javascript:;" class="as_btn">Planet</a></li>
                                        <li><a href="javascript:;" class="as_btn">Tarot Cards</a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="as_about_admin">
                                <div class="as_aboutImage">
                                    <img src="assets/images/admin.jpg" alt="" class="img-responsive">
                                </div>
                                <div class="as_aboutDetail">
                                    <h3 class="as_subheading">John Simth <span>/ About Admin</span> </h3>
                                    <p>“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                        incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse.” </p>
                                </div>
                            </div>

                            <div class="as_comment_section as_padderTop50">
                                <h1 class="as_heading">All Comments</h1>
                                <ul>
                                    <li>
                                        <div class="as_comnt_img">
                                            <img src="assets/images/coment1.jpg" alt="" class="img-responsive">
                                        </div>
                                        <div class="as_comnt_detail">
                                            <div class="as_comnt_title">
                                                <h4 class="as_subheading as_margin0">Joanne Theresa</h4>
                                                <span class="as_font14 as_time"><img src="assets/images/svg/clock.svg"
                                                        alt=""> 09:25 AM</span>
                                                <span class="as_font14 as_date"><img src="assets/images/svg/calendar.svg"
                                                        alt=""> July 29, 2022</span>
                                                <a class="as_font14 as_reply"><img src="assets/images/svg/reply.svg"
                                                        alt=""></a>
                                            </div>
                                            <p class="as_font14">“Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                                sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis
                                                ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan
                                                lacus vel facilisis.” </p>
                                        </div>
                                    </li>
                                    <li>
                                        <ul>
                                            <li>
                                                <div class="as_comnt_img">
                                                    <img src="assets/images/coment2.jpg" alt=""
                                                        class="img-responsive">
                                                </div>
                                                <div class="as_comnt_detail">
                                                    <div class="as_comnt_title">
                                                        <h4 class="as_subheading as_margin0">Joanne Theresa</h4>
                                                        <span class="as_font14 as_time"><img
                                                                src="assets/images/svg/clock.svg" alt=""> 09:25
                                                            AM</span>
                                                        <span class="as_font14 as_date"><img
                                                                src="assets/images/svg/calendar.svg" alt=""> July
                                                            29, 2022</span>
                                                        <a class="as_font14 as_reply"><img
                                                                src="assets/images/svg/reply.svg" alt=""></a>
                                                    </div>
                                                    <p class="as_font14">“Lorem ipsum dolor sit amet, consectetur
                                                        adipiscing elit, sed do eiusmod tempor incididunt ut labore et
                                                        dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus
                                                        commodo viverra maecenas accumsan lacus vel facilisis.” </p>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                    <li>
                                        <div class="as_comnt_img">
                                            <img src="assets/images/coment3.jpg" alt="" class="img-responsive">
                                        </div>
                                        <div class="as_comnt_detail">
                                            <div class="as_comnt_title">
                                                <h4 class="as_subheading as_margin0">Joanne Theresa</h4>
                                                <span class="as_font14 as_time"><img src="assets/images/svg/clock.svg"
                                                        alt=""> 09:25 AM</span>
                                                <span class="as_font14 as_date"><img src="assets/images/svg/calendar.svg"
                                                        alt=""> July 29, 2022</span>
                                                <a class="as_font14 as_reply"><img src="assets/images/svg/reply.svg"
                                                        alt=""></a>
                                            </div>
                                            <p class="as_font14">“Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                                sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis
                                                ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan
                                                lacus vel facilisis.” </p>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            <div class="as_comment_form">
                                <div class="as_padderBottom40">
                                    <h1 class="as_heading">Leave a Reply</h1>
                                </div>

                                <div class="row">
                                    <form>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="" class="form-control" id=""
                                                    placeholder="Name">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="" class="form-control" id=""
                                                    placeholder="Email">
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <textarea name="" id="" class="form-control" placeholder="Your Message"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 as_padderTop10">
                                            <a href="javascript:;" class="as_btn">send</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection
