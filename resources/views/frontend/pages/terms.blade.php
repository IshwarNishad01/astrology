@extends('frontend.layouts.app')

@section('content')
    <!-- Start Main Banner -->
    <section class="main-banner" style="background-image: url('{{ custom_asset('frontend/assets/img/bg/course-bg.jpg') }}');">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 text-center z-1 position-relative wow fadeInUp">
                    <h2>Terms & Conditions</h2>
                    <p>
                        <a href="{{ route('home') }}">Home</a>
                        <i class='bx bx-chevrons-right'></i>
                        Terms & Conditions
                    </p>
                </div>
            </div>
        </div>

        <img src="{{ custom_asset('frontend/assets/img/shapes/hsmile.svg') }}" alt="img" class="blshape">
        <img src="{{ custom_asset('frontend/assets/img/shapes/hstart.svg') }}" alt="img" class="brshape">
        <div class="bbig_shape"></div>
    </section>
    <!-- End Main Banner -->


    <!-- Start Terms -->
    <section class="faq section-padding">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-xl-5 wow fadeIn">
                    <div class="faq-image">
                        <img src="{{ custom_asset('frontend/assets/img/faq.jpg') }}" alt="Terms & Conditions">
                    </div>
                </div>

                <div class="col-xl-7 wow fadeIn">

                    <div class="section-title">
                        <span>Terms & Conditions</span>
                        <h2>Please Read Before Using Our Platform</h2>
                        <p>
                            {{-- By accessing and using our Quiz Platform, you agree to comply with
                            these Terms & Conditions. Please read them carefully. --}}
                            Our aim to provide a fair game to our every user. <br>

                            For these, neither company owner nor his family member can participate in any game. <br>

                            Daily GK based question will be based on current affairs, newspapers, NCERT books which
                            are reliable and being any controversy these sources will be recognised as legitimate
                            source of information. <br>

                        </p>
                    </div>

                    <div class="accordion" id="termsAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="terms1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#termsCollapse1">
                                    Acceptance of Terms
                                </button>
                            </h2>

                            <div id="termsCollapse1" class="accordion-collapse collapse show"
                                data-bs-parent="#termsAccordion">
                                <div class="accordion-body">
                                    By creating an account or using our platform, you agree to
                                    follow all applicable rules, policies and these Terms &
                                    Conditions.
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item">
                            <h2 class="accordion-header" id="terms2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#termsCollapse2">
                                    User Responsibilities
                                </button>
                            </h2>

                            <div id="termsCollapse2" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body">
                                    Users are responsible for maintaining accurate account
                                    information and must not misuse, cheat or attempt to
                                    disrupt the platform.
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item">
                            <h2 class="accordion-header" id="terms3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#termsCollapse3">
                                    Fair Play Policy
                                </button>
                            </h2>

                            <div id="termsCollapse3" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body">
                                    {{-- Any unfair activity including automated tools, multiple
                                    accounts or manipulation of scores may result in account
                                    suspension or permanent termination. --}}
                                    Our aim to provide a fair game to our every user. <br>

                                    For these, neither company owner nor his family member can participate in any game. <br>

                                    Daily GK based question will be based on current affairs, newspapers, NCERT books which
                                    are reliable and being any controversy these sources will be recognised as legitimate
                                    source of information.
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item">
                            <h2 class="accordion-header" id="terms4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#termsCollapse4">
                                    Account Suspension
                                </button>
                            </h2>

                            <div id="termsCollapse4" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body">
                                    We reserve the right to suspend or terminate any account
                                    that violates our policies or engages in fraudulent
                                    activities.
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item">
                            <h2 class="accordion-header" id="terms5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#termsCollapse5">
                                    Changes to These Terms
                                </button>
                            </h2>

                            <div id="termsCollapse5" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body">
                                    We may update these Terms & Conditions at any time. Any
                                    changes will become effective once published on this page.
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- End Terms -->
@endsection
