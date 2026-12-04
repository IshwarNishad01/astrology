@extends('frontend.layouts.app')

@section('content')
    <!-- Start Main Banner -->
    <section class="main-banner" style="background-image: url('{{ custom_asset('frontend/assets/img/bg/course-bg.jpg') }}');">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 text-center z-1 position-relative wow fadeInUp">
                    <h2>Privacy Policy</h2>
                    <p>
                        <a href="{{ route('home') }}">Home</a>
                        <i class='bx bx-chevrons-right'></i>
                        Privacy Policy
                    </p>
                </div>
            </div>
        </div>

        <img src="{{ custom_asset('frontend/assets/img/shapes/hsmile.svg') }}" alt="img" class="blshape">
        <img src="{{ custom_asset('frontend/assets/img/shapes/hstart.svg') }}" alt="img" class="brshape">
        <div class="bbig_shape"></div>
    </section>
    <!-- End Main Banner -->


    <!-- Start Privacy -->
    <section class="faq section-padding">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-xl-5 wow fadeIn">
                    <div class="faq-image">
                        <img src="{{ custom_asset('frontend/assets/img/faq.jpg') }}" alt="Privacy Policy">
                    </div>
                </div>

                <div class="col-xl-7 wow fadeIn">

                    <div class="section-title">
                        <span>Privacy Policy</span>
                        <h2>Your Privacy Matters</h2>
                        <p>
                            {{-- We are committed to protecting your personal information and providing
                        a safe experience while using our Quiz Platform. --}}
                            This Privacy Policy explains how Brainthinks Solutions collects,
                            uses, and protects your personal information when you use our
                            website or mobile application.
                        </p>
                    </div>

                    <div class="accordion" id="privacyAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="privacy1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#privacyCollapse1">
                                    Information We Collect
                                </button>
                            </h2>

                            <div id="privacyCollapse1" class="accordion-collapse collapse show"
                                data-bs-parent="#privacyAccordion">

                                <div class="accordion-body">
                                    {{-- We may collect your name, email address, profile information,
                                    game activity, scores and other information required to provide
                                    our services. --}}
                                    <p>
                                        In order to provide our services, we collect and process certain
                                        personal information. The information we collect includes:
                                    </p>

                                    <ul>
                                        <li>Information you provide while creating an account.</li>
                                        <li>Information we collect when you use our platform.</li>
                                        <li>Information received from trusted third-party services.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item">
                            <h2 class="accordion-header" id="privacy2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#privacyCollapse2">
                                    {{-- How We Use Your Information --}}
                                    Personal Information
                                </button>
                            </h2>

                            <div id="privacyCollapse2" class="accordion-collapse collapse"
                                data-bs-parent="#privacyAccordion">

                                <div class="accordion-body">
                                    {{-- Your information is used to manage your account, improve gameplay,
                                    display leaderboards, send notifications and enhance user
                                    experience. --}}
                                    <p>
                                        When you sign up, create an account, update your profile,
                                        communicate with us, or use features such as Contact Us,
                                        we may collect the following information:
                                    </p>

                                    <ul>
                                        <li>Full Name</li>
                                        <li>Username</li>
                                        <li>Date of Birth</li>
                                        <li>Email Address</li>
                                        <li>Phone Number</li>
                                        <li>State or Country</li>
                                        <li>Government ID (if required for verification)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item">
                            <h2 class="accordion-header" id="privacy3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#privacyCollapse3">
                                    {{-- Date Security --}}
                                    Why We Collect Your Information
                                </button>
                            </h2>

                            <div id="privacyCollapse3" class="accordion-collapse collapse"
                                data-bs-parent="#privacyAccordion">

                                <div class="accordion-body">
                                    {{-- We implement industry-standard security measures to protect
                                    your personal information from unauthorized access or misuse. --}}
                                    <p>
                                        We collect this information to create and manage your account,
                                        verify your identity, improve our services, provide customer
                                        support, and ensure the security of our platform.
                                    </p>
                                </div>
                            </div>
                        </div>


                        {{-- <div class="accordion-item">
                            <h2 class="accordion-header" id="privacy4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#privacyCollapse4">
                                    Cookies & Tracking
                                </button>
                            </h2>

                            <div id="privacyCollapse4" class="accordion-collapse collapse"
                                data-bs-parent="#privacyAccordion">

                                <div class="accordion-body">
                                    We use cookies to improve website performance, remember your
                                    preferences and analyze traffic for a better user experience.
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item">
                            <h2 class="accordion-header" id="privacy5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#privacyCollapse5">
                                    Contact Us
                                </button>
                            </h2>

                            <div id="privacyCollapse5" class="accordion-collapse collapse"
                                data-bs-parent="#privacyAccordion">

                                <div class="accordion-body">
                                    If you have any questions regarding this Privacy Policy,
                                    you can contact our support team anytime through our
                                    Contact page.
                                </div>
                            </div>
                        </div> --}}

                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- End Privacy -->
@endsection
