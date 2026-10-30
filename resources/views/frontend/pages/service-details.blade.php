
@extends('frontend.layouts.app')

@section('title', 'Service Details')

@section('content')
    {{-- <div class="as_main_wrapper as_blogsingle_page"> --}}
    
       <section class="as_breadcrum_wrapper as_reveal">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h1>Consultation Details</h1> 

                        <ul class="breadcrumb"> 
                            <li><a href="#">Home</a></li>
                            <li>Service single</li>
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
                                <input type="text" name="" class="form-control" id="" placeholder="Search">
                                <span><img src="assets/images/svg/search.svg" alt=""></span>
                            </div>
                            <div class="as_widget as_category_widget">
                                <h3 class="as_widget_title">Consultation Overview</h3>

                                <ul>
                                    <li><a href="javascript:;">Corporate & Residential Vastu Audit</a></li>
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
                                                <span><img src="assets/images/svg/calendar.svg" alt=""> 14/01/2022</span>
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
                                                <span><img src="assets/images/svg/calendar.svg" alt=""> 14/01/2022</span>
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
                                                <span><img src="assets/images/svg/calendar.svg" alt=""> 14/01/2022</span>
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
                                          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                                            What is 'the zodiac'
                                          </button>
                                        </h2>
                                      </div>
                                  
                                      <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                                        </div>
                                      </div>
                                    </div>
                                    <div class="accordion-item">
                                      <div class="accordion-header" id="panelsStayOpen-headingTwo">
                                        <h2 class="mb-0">
                                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                                            What is a Rising Sign?
                                          </button>
                                        </h2>
                                      </div>
                                      <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingTwo">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                                        </div>
                                      </div>
                                    </div>
                                    <div class="accordion-item">
                                      <div class="accordion-header" id="panelsStayOpen-headingThree">
                                        <h2 class="mb-0">
                                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                                            What is 'the house' ?
                                          </button>
                                        </h2>
                                      </div>
                                      <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingThree">
                                        <div class="accordion-body">
                                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                                        </div>
                                      </div>
                                    </div>
                                    <div class="accordion-item">
                                      <div class="accordion-header" id="panelsStayOpen-headingFour">
                                        <h2 class="mb-0">
                                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFour" aria-expanded="false" aria-controls="panelsStayOpen-collapseFour">
                                            What is a Ascendant?
                                          </button>
                                        </h2>
                                      </div>
                                      <div id="panelsStayOpen-collapseFour" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingFour">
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
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="10px" height="19px"> <path fill-rule="evenodd" d="M6.491,19.000 L6.491,10.333 L9.439,10.333 L9.881,6.956 L6.491,6.956 L6.491,4.799 C6.491,3.821 6.765,3.155 8.188,3.155 L10.000,3.154 L10.000,0.132 C9.687,0.092 8.611,-0.000 7.359,-0.000 C4.746,-0.000 2.956,1.574 2.956,4.464 L2.956,6.956 L-0.000,6.956 L-0.000,10.333 L2.956,10.333 L2.956,19.000 L6.491,19.000 Z"></path> </svg>
                                    </a></li>
                                    <li><a href="javascript:;">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="20px" height="16px"> <path fill-rule="evenodd" d="M20.000,1.892 C19.257,2.213 18.464,2.426 17.637,2.530 C18.487,2.030 19.137,1.244 19.442,0.298 C18.649,0.764 17.774,1.092 16.842,1.276 C16.089,0.487 15.017,-0.002 13.847,-0.002 C11.576,-0.002 9.748,1.812 9.748,4.037 C9.748,4.357 9.776,4.664 9.843,4.957 C6.435,4.794 3.418,3.184 1.392,0.734 C1.038,1.338 0.831,2.030 0.831,2.775 C0.831,4.173 1.562,5.413 2.652,6.130 C1.993,6.118 1.347,5.930 0.800,5.633 C0.800,5.645 0.800,5.661 0.800,5.677 C0.800,7.639 2.221,9.269 4.085,9.644 C3.751,9.734 3.387,9.777 3.010,9.777 C2.747,9.777 2.482,9.763 2.233,9.708 C2.765,11.307 4.272,12.483 6.065,12.521 C4.670,13.595 2.898,14.243 0.981,14.243 C0.645,14.243 0.322,14.228 -0.000,14.187 C1.816,15.341 3.968,15.999 6.290,15.999 C13.835,15.999 17.960,9.845 17.960,4.510 C17.960,4.332 17.954,4.160 17.945,3.989 C18.759,3.420 19.442,2.709 20.000,1.892 Z"></path> </svg>
                                    </a></li>
                                    <li><a href="javascript:;">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="17px" height="17px"> <path fill-rule="evenodd" d="M16.995,16.998 L16.995,16.999 L13.477,16.999 L13.477,11.474 C13.477,10.157 13.450,8.469 11.645,8.469 C9.813,8.469 9.532,9.899 9.532,11.379 L9.532,16.998 L6.013,16.998 L6.013,5.650 L9.393,5.650 L9.393,7.197 L9.442,7.197 C9.912,6.306 11.062,5.365 12.777,5.365 C16.342,5.365 16.998,7.714 16.998,10.764 L16.998,16.998 L16.995,16.998 ZM2.041,4.102 C0.914,4.102 -0.000,3.169 -0.000,2.042 C-0.000,0.915 0.914,0.001 2.041,0.001 C3.167,0.001 4.082,0.915 4.082,2.042 C4.082,3.169 3.168,4.102 2.041,4.102 ZM3.804,16.999 L0.280,16.999 L0.280,5.650 L3.804,5.650 L3.804,16.999 Z"></path> </svg>
                                    </a></li>
                                    <li><a href="javascript:;">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="21px" height="14px"> <path fill-rule="evenodd" d="M20.107,1.349 C19.538,0.366 18.920,0.186 17.661,0.117 C16.404,0.034 13.242,-0.000 10.503,-0.000 C7.758,-0.000 4.595,0.034 3.339,0.116 C2.083,0.186 1.463,0.365 0.889,1.349 C0.302,2.330 -0.000,4.020 -0.000,6.996 C-0.000,6.999 -0.000,7.000 -0.000,7.000 C-0.000,7.003 -0.000,7.004 -0.000,7.004 L-0.000,7.006 C-0.000,9.969 0.302,11.672 0.889,12.643 C1.463,13.626 2.082,13.804 3.338,13.887 C4.595,13.958 7.758,14.000 10.503,14.000 C13.242,14.000 16.404,13.958 17.662,13.888 C18.921,13.805 19.539,13.627 20.109,12.645 C20.701,11.673 21.000,9.970 21.000,7.007 C21.000,7.007 21.000,7.004 21.000,7.001 C21.000,7.001 21.000,6.999 21.000,6.997 C21.000,4.020 20.701,2.330 20.107,1.349 ZM7.875,10.818 L7.875,3.182 L14.437,7.000 L7.875,10.818 Z"></path> <path fill="url(#PSgrad_0)" d="M20.107,1.349 C19.538,0.366 18.920,0.186 17.661,0.117 C16.404,0.034 13.242,-0.000 10.503,-0.000 C7.758,-0.000 4.595,0.034 3.339,0.116 C2.083,0.186 1.463,0.365 0.889,1.349 C0.302,2.330 -0.000,4.020 -0.000,6.996 C-0.000,6.999 -0.000,7.000 -0.000,7.000 C-0.000,7.003 -0.000,7.004 -0.000,7.004 L-0.000,7.006 C-0.000,9.969 0.302,11.672 0.889,12.643 C1.463,13.626 2.082,13.804 3.338,13.887 C4.595,13.958 7.758,14.000 10.503,14.000 C13.242,14.000 16.404,13.958 17.662,13.888 C18.921,13.805 19.539,13.627 20.109,12.645 C20.701,11.673 21.000,9.970 21.000,7.007 C21.000,7.007 21.000,7.004 21.000,7.001 C21.000,7.001 21.000,6.999 21.000,6.997 C21.000,4.020 20.701,2.330 20.107,1.349 ZM7.875,10.818 L7.875,3.182 L14.437,7.000 L7.875,10.818 Z"></path> </svg>
                                    </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12">
                        <div class="as_service_single">
                            <div class="as_service_img">
                                <img src="assets/images/blog_single1.jpg" alt="" class="img-responsive">
                            </div>
                            <h3>Rahu Enters Cancer and Ketu Enters Capricorn.</h3>
                            <p class="as_margin0 as_padderBottom20">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy that walks through our doors.</p>
                            <p>Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy.Various versions have evolved over the years, sometimes by accident, sometimes on purpose.</p>

                            <ul>
                                <li>Uncover many web sites still in their infancy.Various versions have evolved over the years, sometimes by accident, sometimes on purpose.</li>
                                <li>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</li>
                                <li>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature.</li>
                            </ul>

                            <p class="as_margin0 as_padderBottom50">All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable.</p>

                            <div class="as_bookingform">
                                <h1 class="as_heading">Select Your Booking</h1>

                                <div class="as_booking_section as_padderBottom10">
                                    <h3 class="as_bookingheading"><img src="assets/images/svg/user2.svg" alt=""> Select our astrologers</h3>

                                    <div class="row as_appointment_form">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                            <label class="as_astro text-center as_padderBottom40">
                                                <input type="checkbox" name="" id="" class="hide">
                                                <span>
                                                    <span><img src="assets/images/astro1.jpg" alt="" class="img-responsive"></span>
                                                    <h5>Jhon morker</h5>
                                                </span>
                                            </label>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                            <label class="as_astro text-center as_padderBottom40">
                                                <input type="checkbox" name="" id="" class="hide" checked="">
                                                <span>
                                                    <span><img src="assets/images/astro2.jpg" alt="" class="img-responsive"></span>
                                                    <h5>Jhon morker</h5>
                                                </span>
                                            </label>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                            <label class="as_astro text-center as_padderBottom40">
                                                <input type="checkbox" name="" id="" class="hide">
                                                <span>
                                                <span><img src="assets/images/astro3.jpg" alt="" class="img-responsive"></span>
                                                    <h5>Jhon morker</h5>
                                                </span>
                                            </label>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                            <label class="as_astro text-center as_padderBottom40">
                                                <input type="checkbox" name="" id="" class="hide">
                                                <span>
                                                    <span><img src="assets/images/astro4.jpg" alt="" class="img-responsive"></span>
                                                    <h5>Jhon morker</h5>
                                                </span>
                                            </label>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <div class="form-group">
                                                <input type="text" name="" value="" placeholder="Name" class="form-control">
                                                <span><img src="assets/images/svg/user1.svg" alt=""></span>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" placeholder="Booking Of Date" class="form-control as_datepicker">
                                                <span><img src="assets/images/svg/calendar.svg" alt=""></span>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" placeholder="Phone Number" class="form-control">
                                                <span><img src="assets/images/svg/phone1.svg" alt=""></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <div class="form-group">
                                                <input type="text" name="" value="" placeholder="Email" class="form-control">
                                                <span><img src="assets/images/svg/mail1.svg" alt=""></span>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" placeholder="Booking Of Time" class="form-control as_timepicker">
                                                <span><img src="assets/images/svg/clock.svg" alt=""></span>
                                            </div>
                                            <div class="form-group">
                                                <div class="as_select_box">
                                                    <select class="form-control" data-placeholder="Select service">
                                                        <option value="male">Service1</option>
                                                        <option value="female">Service2</option>
                                                    </select>
                                                </div> 
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="as_booking_section as_padderBottom30">
                                    <h3 class="as_bookingheading"><img src="assets/images/svg/info.svg" alt=""> Booking Information</h3>

                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <ul class="as_total_amount">
                                                <li>
                                                    <span>GST</span>
                                                    <span>100</span>
                                                </li>
                                                <li>
                                                    <span>Service Charge</span>
                                                    <span>350</span>
                                                </li>
                                                <li>
                                                    <span>Tax paid</span>
                                                    <span>50</span>
                                                </li>
                                                <li>
                                                    <span>Total Amount</span>
                                                    <span>500</span>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <ul>
                                                <li>
                                                    <span>Expert</span>
                                                    <span>John Morker</span>
                                                </li>
                                                <li>
                                                    <span>Date</span>
                                                    <span>14-01-2022</span>
                                                </li>
                                                <li>
                                                    <span>Time</span>
                                                    <span>09.00 AM</span>
                                                </li>
                                                <li>
                                                    <span>Service</span>
                                                    <span>Kundli Dosha</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                </div>

                                <div class="as_booking_section as_payment">
                                    <h3 class="as_bookingheading"><img src="assets/images/svg/credit_card.svg" alt=""> Select payment Method</h3>

                                    <ul class="as_payment_list">
                                        <li>
                                            <span><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="13px" height="13px"> <path fill-rule="evenodd" d="M12.892,5.722 C12.650,6.796 12.073,7.706 11.224,8.354 C10.375,9.001 9.311,9.343 8.147,9.343 L5.739,9.343 L5.018,12.537 C4.957,12.807 4.705,13.000 4.413,13.000 L2.311,13.000 C2.124,13.000 1.947,12.920 1.830,12.782 C1.712,12.644 1.667,12.464 1.707,12.291 L1.862,11.620 L2.721,11.620 C3.301,11.620 3.810,11.231 3.931,10.695 L4.548,7.963 L6.455,7.963 C7.763,7.963 8.961,7.576 9.921,6.844 C10.882,6.111 11.533,5.086 11.806,3.879 C11.906,3.438 11.944,3.021 11.922,2.629 C12.089,2.753 12.240,2.891 12.369,3.042 C12.962,3.734 13.138,4.636 12.892,5.722 ZM9.532,6.389 C8.684,7.036 7.620,7.378 6.455,7.378 L4.048,7.378 L3.326,10.573 C3.265,10.843 3.013,11.035 2.721,11.035 L0.620,11.035 C0.432,11.035 0.255,10.955 0.138,10.817 C0.020,10.680 -0.025,10.499 0.015,10.326 L2.290,0.460 C2.352,0.192 2.604,0.000 2.895,0.000 L8.140,0.000 C9.136,0.000 10.109,0.413 10.678,1.078 C11.271,1.770 11.446,2.671 11.201,3.757 C10.958,4.831 10.381,5.741 9.532,6.389 ZM7.855,2.669 C7.638,2.401 7.290,2.247 6.902,2.247 L5.252,2.247 L4.530,5.266 L6.111,5.266 C6.965,5.266 7.828,4.593 8.035,3.765 C8.037,3.760 8.038,3.755 8.040,3.749 C8.153,3.348 8.085,2.954 7.855,2.669 Z"></path> </svg></span>

                                            Paypal
                                        </li>
                                        <li>
                                            <span>
                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="14px" height="13px"> <path fill-rule="evenodd" d="M12.945,3.259 L12.149,4.635 C12.095,4.729 12.006,4.796 11.903,4.825 C11.798,4.852 11.688,4.838 11.595,4.784 L10.218,3.989 C9.906,3.808 9.967,3.338 10.316,3.245 L10.790,3.118 C9.849,1.714 8.245,0.812 6.499,0.812 C5.326,0.812 4.227,1.198 3.321,1.926 C3.146,2.066 2.890,2.039 2.749,1.864 C2.609,1.689 2.636,1.433 2.811,1.292 C3.864,0.447 5.139,-0.000 6.499,-0.000 C8.613,-0.000 10.551,1.141 11.614,2.897 L12.488,2.663 C12.840,2.570 13.124,2.947 12.945,3.259 ZM2.150,4.467 L1.663,4.186 C1.454,4.751 1.342,5.352 1.342,5.970 C1.342,8.155 2.723,10.107 4.779,10.827 C4.991,10.901 5.103,11.133 5.029,11.345 C4.955,11.555 4.726,11.668 4.511,11.594 C2.129,10.759 0.530,8.499 0.530,5.970 C0.530,5.206 0.675,4.465 0.950,3.774 L0.203,3.343 C-0.109,3.163 -0.049,2.693 0.300,2.599 L1.836,2.188 C2.058,2.131 2.276,2.259 2.334,2.475 L2.746,4.010 C2.839,4.361 2.462,4.647 2.150,4.467 ZM3.250,5.958 C3.250,4.166 4.707,2.708 6.499,2.708 C8.292,2.708 9.749,4.166 9.749,5.958 C9.749,7.751 8.292,9.208 6.499,9.208 C4.707,9.208 3.250,7.751 3.250,5.958 ZM6.906,7.719 L6.906,7.521 C7.299,7.381 7.583,7.009 7.583,6.568 C7.583,6.008 7.127,5.552 6.567,5.552 L6.432,5.552 C6.320,5.552 6.229,5.461 6.229,5.349 C6.229,5.237 6.320,5.146 6.432,5.146 L7.176,5.146 C7.401,5.146 7.583,4.964 7.583,4.740 C7.583,4.515 7.401,4.333 7.176,4.333 L6.906,4.333 L6.906,4.198 C6.906,3.974 6.724,3.792 6.499,3.792 C6.275,3.792 6.093,3.974 6.093,4.198 L6.093,4.396 C5.700,4.536 5.416,4.908 5.416,5.349 C5.416,5.909 5.872,6.364 6.432,6.364 L6.567,6.364 C6.679,6.364 6.770,6.455 6.770,6.568 C6.770,6.680 6.679,6.771 6.567,6.771 L5.822,6.771 C5.598,6.771 5.416,6.953 5.416,7.177 C5.416,7.401 5.598,7.583 5.822,7.583 L6.093,7.583 L6.093,7.719 C6.093,7.943 6.275,8.125 6.499,8.125 C6.724,8.125 6.906,7.943 6.906,7.719 ZM7.007,10.187 C7.264,9.931 7.701,10.113 7.701,10.474 L7.701,10.980 C9.966,10.437 11.657,8.399 11.657,5.970 C11.657,5.746 11.839,5.564 12.063,5.564 C12.287,5.564 12.469,5.746 12.469,5.970 C12.469,8.851 10.419,11.261 7.701,11.818 L7.701,12.594 C7.701,12.957 7.261,13.135 7.007,12.881 L5.947,11.821 C5.789,11.662 5.789,11.405 5.947,11.246 L7.007,10.187 Z"></path> <path fill="url(#PSgrad_0)" d="M12.945,3.259 L12.149,4.635 C12.095,4.729 12.006,4.796 11.903,4.825 C11.798,4.852 11.688,4.838 11.595,4.784 L10.218,3.989 C9.906,3.808 9.967,3.338 10.316,3.245 L10.790,3.118 C9.849,1.714 8.245,0.812 6.499,0.812 C5.326,0.812 4.227,1.198 3.321,1.926 C3.146,2.066 2.890,2.039 2.749,1.864 C2.609,1.689 2.636,1.433 2.811,1.292 C3.864,0.447 5.139,-0.000 6.499,-0.000 C8.613,-0.000 10.551,1.141 11.614,2.897 L12.488,2.663 C12.840,2.570 13.124,2.947 12.945,3.259 ZM2.150,4.467 L1.663,4.186 C1.454,4.751 1.342,5.352 1.342,5.970 C1.342,8.155 2.723,10.107 4.779,10.827 C4.991,10.901 5.103,11.133 5.029,11.345 C4.955,11.555 4.726,11.668 4.511,11.594 C2.129,10.759 0.530,8.499 0.530,5.970 C0.530,5.206 0.675,4.465 0.950,3.774 L0.203,3.343 C-0.109,3.163 -0.049,2.693 0.300,2.599 L1.836,2.188 C2.058,2.131 2.276,2.259 2.334,2.475 L2.746,4.010 C2.839,4.361 2.462,4.647 2.150,4.467 ZM3.250,5.958 C3.250,4.166 4.707,2.708 6.499,2.708 C8.292,2.708 9.749,4.166 9.749,5.958 C9.749,7.751 8.292,9.208 6.499,9.208 C4.707,9.208 3.250,7.751 3.250,5.958 ZM6.906,7.719 L6.906,7.521 C7.299,7.381 7.583,7.009 7.583,6.568 C7.583,6.008 7.127,5.552 6.567,5.552 L6.432,5.552 C6.320,5.552 6.229,5.461 6.229,5.349 C6.229,5.237 6.320,5.146 6.432,5.146 L7.176,5.146 C7.401,5.146 7.583,4.964 7.583,4.740 C7.583,4.515 7.401,4.333 7.176,4.333 L6.906,4.333 L6.906,4.198 C6.906,3.974 6.724,3.792 6.499,3.792 C6.275,3.792 6.093,3.974 6.093,4.198 L6.093,4.396 C5.700,4.536 5.416,4.908 5.416,5.349 C5.416,5.909 5.872,6.364 6.432,6.364 L6.567,6.364 C6.679,6.364 6.770,6.455 6.770,6.568 C6.770,6.680 6.679,6.771 6.567,6.771 L5.822,6.771 C5.598,6.771 5.416,6.953 5.416,7.177 C5.416,7.401 5.598,7.583 5.822,7.583 L6.093,7.583 L6.093,7.719 C6.093,7.943 6.275,8.125 6.499,8.125 C6.724,8.125 6.906,7.943 6.906,7.719 ZM7.007,10.187 C7.264,9.931 7.701,10.113 7.701,10.474 L7.701,10.980 C9.966,10.437 11.657,8.399 11.657,5.970 C11.657,5.746 11.839,5.564 12.063,5.564 C12.287,5.564 12.469,5.746 12.469,5.970 C12.469,8.851 10.419,11.261 7.701,11.818 L7.701,12.594 C7.701,12.957 7.261,13.135 7.007,12.881 L5.947,11.821 C5.789,11.662 5.789,11.405 5.947,11.246 L7.007,10.187 Z"></path> </svg>
                                            </span>
                                            Bank Transfer
                                        </li>
                                        <li>
                                            <span>
                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="17px" height="13px"> <path fill-rule="evenodd" d="M15.911,8.434 C15.793,8.402 15.672,8.377 15.548,8.360 L15.548,5.280 L15.548,4.265 L14.512,4.265 L13.061,4.265 C13.061,3.033 12.038,2.030 10.780,2.030 C9.523,2.030 8.500,3.033 8.500,4.265 L1.933,4.265 L2.719,-0.001 L17.000,2.525 L15.911,8.434 ZM10.780,5.484 C10.093,5.484 9.536,4.938 9.536,4.265 C9.536,3.592 10.093,3.046 10.780,3.046 C11.467,3.046 12.024,3.592 12.024,4.265 C12.024,4.938 11.467,5.484 10.780,5.484 ZM10.780,6.499 C11.665,6.499 12.431,6.003 12.809,5.280 L14.512,5.280 L14.512,8.395 C13.210,8.675 12.232,9.812 12.232,11.171 C12.232,11.867 12.489,12.504 12.914,12.999 L0.000,12.999 L0.000,5.280 L8.752,5.280 C9.130,6.003 9.896,6.499 10.780,6.499 ZM7.256,6.702 C5.882,6.702 4.768,7.794 4.768,9.140 C4.768,10.486 5.882,11.577 7.256,11.577 C8.630,11.577 9.744,10.486 9.744,9.140 C9.744,7.793 8.630,6.702 7.256,6.702 ZM15.134,9.342 C16.164,9.342 16.999,10.160 16.999,11.170 C16.999,12.179 16.164,12.998 15.134,12.998 C14.103,12.998 13.268,12.179 13.268,11.170 C13.268,10.160 14.103,9.342 15.134,9.342 Z"></path> </svg>
                                            </span>
                                            Cash Payment
                                        </li>
                                    </ul>
                                </div>
                                
                                <a href="javascript:;" class="as_btn">Book Now</a>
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
                                                <h4 class="as_subheading as_margin0">Peter Lee</h4>
                                                <span class="as_font14 as_time"><img src="assets/images/svg/clock.svg" alt=""> 09:25 AM</span>
                                                <span class="as_font14 as_date"><img src="assets/images/svg/calendar.svg" alt=""> July 29, 2022</span>
                                                <span class="as_font14 as_date"><img src="assets/images/rating.png" alt=""></span>
                                                <a class="as_font14 as_reply"><img src="assets/images/svg/reply.svg" alt=""></a>
                                            </div>
                                            <p class="as_font14">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis.” </p>
                                        </div>
                                    </li>
                                    <li>
                                        <ul>
                                            <li>
                                                <div class="as_comnt_img">
                                                    <img src="assets/images/coment2.jpg" alt="" class="img-responsive">
                                                </div>
                                                <div class="as_comnt_detail">
                                                    <div class="as_comnt_title">
                                                        <h4 class="as_subheading as_margin0">Cristena</h4>
                                                        <span class="as_font14 as_time"><img src="assets/images/svg/clock.svg" alt=""> 09:25 AM</span>
                                                        <span class="as_font14 as_date"><img src="assets/images/svg/calendar.svg" alt=""> July 29, 2022</span>
                                                        <span class="as_font14 as_date"><img src="assets/images/rating.png" alt=""></span>
                                                        <a class="as_font14 as_reply"><img src="assets/images/svg/reply.svg" alt=""></a>
                                                    </div>
                                                    <p class="as_font14">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis.” </p>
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
                                                <span class="as_font14 as_time"><img src="assets/images/svg/clock.svg" alt=""> 09:25 AM</span>
                                                <span class="as_font14 as_date"><img src="assets/images/svg/calendar.svg" alt=""> July 29, 2022</span>
                                                <span class="as_font14 as_date"><img src="assets/images/rating.png" alt=""></span>
                                                <a class="as_font14 as_reply"><img src="assets/images/svg/reply.svg" alt=""></a>
                                            </div>
                                            <p class="as_font14">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis.” </p>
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
                                                <input type="text" name="" class="form-control" id="" placeholder="Name">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="" class="form-control" id="" placeholder="Email">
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

     
    {{-- </div> --}}
    @endsection
