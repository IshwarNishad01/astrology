@extends('frontend.layouts.app')

@section('title', $product->name ?? 'Product Details')

@section('content')
    <div class="as_main_wrapper as_shopsingle_page">

        <section class="as_breadcrum_wrapper as_reveal">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h1>Product Details</h1>

                        <ul class="breadcrumb">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('shop') }}">Shop</a></li>
                            <li>{{ $product->name }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="as_shopsingle_wrapper as_padderBottom80 as_padderTop80 as_reveal">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        @php
                            $img = $product->image ? custom_asset('storage/' . $product->image) : custom_asset('assets/images/prod1.jpg');
                        @endphp
                        <div class="as_shopsingle_slider">
                            <div class="as_shopsingle_nav">
                                <div class="as_prod_img">
                                    <img src="{{ $img }}" alt="" class="img-responsive">
                                </div>
                                <div class="as_prod_img">
                                    <img src="{{ $img }}" alt="" class="img-responsive">
                                </div>
                                <div class="as_prod_img">
                                    <img src="{{ $img }}" alt="" class="img-responsive">
                                </div>
                            </div>
                            <div class="as_shopsingle_for">
                                <div class="as_prod_img">
                                    <img src="{{ $img }}" alt="" class="img-responsive">
                                </div>
                                <div class="as_prod_img">
                                    <img src="{{ $img }}" alt="" class="img-responsive">
                                </div>
                                <div class="as_prod_img">
                                    <img src="{{ $img }}" alt="" class="img-responsive">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="as_product_description">
                            <h3 class="as_subheading as_margin0 as_padderBottom10">{{ $product->name }}</h3>
                            <h2 class="as_price">
                                ₹{{ number_format($product->price, 2) }} 
                                @if($product->mrp && $product->mrp > $product->price)
                                    <del>₹{{ number_format($product->mrp, 2) }}</del> 
                                    <span class="as_off as_btn">{{ round((($product->mrp - $product->price) / $product->mrp) * 100) }}% Off</span>
                                @endif
                            </h2>
                            <div class="product_rating as_padderBottom10">
                                <span class="rating_star">
                                    <img src="{{ custom_asset('assets/images/rating.png') }}" alt="">
                                </span>
                                <span class="ref_number as_font14">Category: {{ $product->category->name ?? 'Astrology' }}</span>
                                <span class="ref_number as_font14 ms-3">
                                    Status: 
                                    @if($product->stock > 0)
                                        <strong class="text-success">In Stock</strong>
                                    @else
                                        <strong class="text-danger">Out of Stock</strong>
                                    @endif
                                </span>
                            </div>
                            <p class="as_padderBottom10">
                                {{ $product->short_description ?? $product->description }}
                            </p>
                            
                            {{-- Minimal action: Inquiry button only, no cart --}}
                            <div class="prod_detail as_padderTop20">
                                <a href="{{ route('contact') }}" class="as_btn">Inquire Now</a>
                                <a href="{{ route('shop') }}" class="as_btn" style="background: transparent; border: 1px solid #ff7a00; color: #ff7a00; margin-left: 10px;">Back to Shop</a>
                            </div>

                            <div class="as_share_box as_padderTop30">
                                <ul>
                                    <li><a href="javascript:;"><svg xmlns="http://www.w3.org/2000/svg" width="13px" height="24px"><path fill-rule="evenodd" d="M8.439,24.000 L8.439,13.053 L12.271,13.053 L12.845,8.786 L8.439,8.786 L8.439,6.062 C8.439,4.827 8.795,3.985 10.645,3.985 L13.000,3.984 L13.000,0.167 C12.593,0.116 11.195,0.000 9.567,0.000 C6.169,0.000 3.843,1.988 3.843,5.639 L3.843,8.786 L-0.000,8.786 L-0.000,13.053 L3.843,13.053 L3.843,24.000 L8.439,24.000 Z"></path></svg></a></li>
                                    <li><a href="javascript:;"><svg xmlns="http://www.w3.org/2000/svg" width="24px" height="20px"><path fill-rule="evenodd" d="M24.000,2.368 C23.108,2.769 22.157,3.035 21.165,3.165 C22.185,2.540 22.964,1.558 23.330,0.375 C22.379,0.957 21.329,1.368 20.210,1.597 C19.307,0.611 18.020,-0.000 16.616,-0.000 C13.891,-0.000 11.698,2.268 11.698,5.048 C11.698,5.448 11.731,5.832 11.812,6.198 C7.722,5.994 4.102,3.983 1.671,0.920 C1.246,1.675 0.997,2.540 0.997,3.471 C0.997,5.218 1.875,6.768 3.183,7.665 C2.392,7.649 1.617,7.414 0.960,7.043 C0.960,7.058 0.960,7.078 0.960,7.098 C0.960,9.551 2.665,11.588 4.902,12.057 C4.501,12.169 4.065,12.223 3.612,12.223 C3.297,12.223 2.979,12.205 2.680,12.137 C3.318,14.135 5.127,15.605 7.278,15.652 C5.604,16.995 3.478,17.805 1.177,17.805 C0.774,17.805 0.387,17.786 -0.000,17.735 C2.179,19.177 4.762,20.000 7.548,20.000 C16.602,20.000 21.552,12.308 21.552,5.640 C21.552,5.417 21.545,5.202 21.534,4.988 C22.511,4.277 23.331,3.389 24.000,2.368 Z"></path></svg></a></li>
                                    <li><a href="javascript:;"><svg xmlns="http://www.w3.org/2000/svg" width="22px" height="22px"><path fill-rule="evenodd" d="M21.995,21.999 L21.995,22.000 L17.443,22.000 L17.443,14.849 C17.443,13.145 17.408,10.960 15.072,10.960 C12.700,10.960 12.337,12.811 12.337,14.726 L12.337,21.999 L7.782,21.999 L7.782,7.311 L12.157,7.311 L12.157,9.314 L12.221,9.314 C12.829,8.160 14.317,6.943 16.536,6.943 C21.150,6.943 22.000,9.983 22.000,13.931 L22.000,21.999 L21.995,21.999 ZM2.642,5.308 C1.183,5.308 -0.000,4.100 -0.000,2.642 C-0.000,1.183 1.183,-0.000 2.642,-0.000 C4.099,-0.000 5.283,1.183 5.284,2.642 C5.284,4.100 4.100,5.308 2.642,5.308 ZM4.924,22.000 L0.363,22.000 L0.363,7.312 L4.924,7.312 L4.924,22.000 Z"></path></svg></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12">
                        <div class="as_tab_wrapper as_padderTop80">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="Today" data-bs-toggle="tab"
                                        data-bs-target="#today" type="button" role="tab" aria-controls="today"
                                        aria-selected="true">Descriptions</button>
                                </li>
                            </ul>

                            <div class="tab-content as_padderTop40" id="myTabContent">
                                <div class="tab-pane fade show active" id="today" role="tabpanel"
                                    aria-labelledby="Today">
                                    <p class="as_font14 as_padderBottom20">
                                        {!! nl2br(e($product->description)) !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if(isset($relatedProducts) && $relatedProducts->count())
            <section class="as_product_wrapper as_padderBottom80 as_padderTop80 as_reveal">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 text-center">
                            <h1 class="as_heading">Popular Products</h1>
                            <p class="as_font14 as_padderTop20 as_padderBottom10">Related products you might like.</p>

                            <div class="row">
                                @foreach($relatedProducts as $rel)
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                        <div class="as_product_box">
                                            <div class="as_product_img">
                                                <a href="{{ route('shop.show', $rel->slug) }}">
                                                    <img src="{{ $rel->image ? custom_asset('storage/' . $rel->image) : custom_asset('assets/images/prod' . (($loop->index % 4) + 1) . '.jpg') }}" alt="" class="img-responsive" style="height: 200px; width: 100%; object-fit: cover;">
                                                </a>
                                                <ul>
                                                    <li><a href="{{ route('shop.show', $rel->slug) }}"><img src="{{ custom_asset('assets/images/svg/view.svg') }}" alt=""><span>View</span></a></li>
                                                </ul>
                                            </div>
                                            <div class="as_product_detail">
                                                <span><img src="{{ custom_asset('assets/images/rating.png') }}" alt=""></span>
                                                <h4 class="as_subheading">
                                                    <a href="{{ route('shop.show', $rel->slug) }}">{{ $rel->name }}</a>
                                                </h4>
                                                <span class="as_price">₹{{ number_format($rel->price, 2) }} @if($rel->mrp && $rel->mrp > $rel->price) <del>₹{{ number_format($rel->mrp, 2) }}</del> @endif</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

    </div>
@endsection
