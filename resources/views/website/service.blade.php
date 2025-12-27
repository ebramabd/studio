@extends('website.Layout.master')
@section('content')
<!-- Hero Start -->
<div class="container-fluid pb-5 bg-primary hero-header">
    <div class="container py-5">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-1 mb-0 animated slideInLeft">
                    {{ __('website.breadcrumbs.services') }}
                </h1>
            </div>
            <div class="col-lg-6 animated slideInRight">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center justify-content-lg-end mb-0">
                        <li class="breadcrumb-item">
                            <a class="text-primary" href="{{ route('website.index') }}">
                                {{ __('website.breadcrumbs.home') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a class="text-primary" href="#!">
                                {{ __('website.breadcrumbs.pages') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item text-secondary active" aria-current="page">
                            {{ __('website.breadcrumbs.services') }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->


<!-- Service Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 wow fadeIn" data-wow-delay="0.1s">
                <h1 class="mb-5">
                    {{ __('website.services.title') }}
                    <span class="text-uppercase text-primary bg-light px-2">
                        {{ __('website.services.highlight') }}
                    </span>
                </h1>
                <p>{{ __('website.services.paragraph1') }}</p>
                <p class="mb-5">{{ __('website.services.paragraph2') }}</p>

                <div class="d-flex align-items-center bg-light">
                    <div class="btn-square flex-shrink-0 bg-primary" style="width: 100px; height: 100px;">
                        <i class="fa fa-phone fa-2x text-white"></i>
                    </div>
                    <div class="px-3">
                        <h3>{{ __('website.services.phone_number') }}</h3>
                        <span>{{ __('website.services.phone_text') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-0">
                    <!-- Service 1: Interior Design -->
                    <div class="col-md-6 wow fadeIn" data-wow-delay="0.2s">
                        <div class="service-item h-100 d-flex flex-column justify-content-center bg-primary">
                            <a href="#!" class="service-img position-relative mb-4">
                                <img class="img-fluid w-100" src="{{ asset('website/img/service-1.jpg') }}" alt="{{ __('website.services.service1_title') }}">
                                <h3>{{ __('website.services.service1_title') }}</h3>
                            </a>
                            <p class="mb-0">{{ __('website.services.service1_desc') }}</p>
                        </div>
                    </div>

                    <!-- Service 2: Implementation -->
                    <div class="col-md-6 wow fadeIn" data-wow-delay="0.4s">
                        <div class="service-item h-100 d-flex flex-column justify-content-center bg-light">
                            <a href="#!" class="service-img position-relative mb-4">
                                <img class="img-fluid w-100" src="{{ asset('website/img/service-2.jpg') }}" alt="{{ __('website.services.service2_title') }}">
                                <h3>{{ __('website.services.service2_title') }}</h3>
                            </a>
                            <p class="mb-0">{{ __('website.services.service2_desc') }}</p>
                        </div>
                    </div>

                    <!-- Service 3: Renovation -->
                    <div class="col-md-6 wow fadeIn" data-wow-delay="0.6s">
                        <div class="service-item h-100 d-flex flex-column justify-content-center bg-light">
                            <a href="#!" class="service-img position-relative mb-4">
                                <img class="img-fluid w-100" src="{{ asset('website/img/service-3.jpg') }}" alt="{{ __('website.services.service3_title') }}">
                                <h3>{{ __('website.services.service3_title') }}</h3>
                            </a>
                            <p class="mb-0">{{ __('website.services.service3_desc') }}</p>
                        </div>
                    </div>

                    <!-- Service 4: Commercial -->
                    <div class="col-md-6 wow fadeIn" data-wow-delay="0.8s">
                        <div class="service-item h-100 d-flex flex-column justify-content-center bg-primary">
                            <a href="#!" class="service-img position-relative mb-4">
                                <img class="img-fluid w-100" src="{{ asset('website/img/service-4.jpg') }}" alt="{{ __('website.services.service4_title') }}">
                                <h3>{{ __('website.services.service4_title') }}</h3>
                            </a>
                            <p class="mb-0">{{ __('website.services.service4_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Service End -->


<!-- Testimonial Start -->
<div class="container-xxl py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-12 col-lg-9">
                <div class="owl-carousel testimonial-carousel wow fadeIn" data-wow-delay="0.2s">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-item">
                        <div class="row g-5 align-items-center">
                            <div class="col-md-6">
                                <div class="testimonial-img">
                                    <img class="img-fluid" src="{{ asset('website/img/testimonial-1.jpg') }}" alt="{{ __('website.testimonials.testimonial1_author') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="testimonial-text pb-5 pb-md-0">
                                    <h3>{{ __('website.testimonials.testimonial1_title') }}</h3>
                                    <p>{{ __('website.testimonials.testimonial1_text') }}</p>
                                    <h5 class="mb-0">{{ __('website.testimonials.testimonial1_author') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="testimonial-item">
                        <div class="row g-5 align-items-center">
                            <div class="col-md-6">
                                <div class="testimonial-img">
                                    <img class="img-fluid" src="{{ asset('website/img/testimonial-2.jpg') }}" alt="{{ __('website.testimonials.testimonial2_author') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="testimonial-text pb-5 pb-md-0">
                                    <h3>{{ __('website.testimonials.testimonial2_title') }}</h3>
                                    <p>{{ __('website.testimonials.testimonial2_text') }}</p>
                                    <h5 class="mb-0">{{ __('website.testimonials.testimonial2_author') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="testimonial-item">
                        <div class="row g-5 align-items-center">
                            <div class="col-md-6">
                                <div class="testimonial-img">
                                    <img class="img-fluid" src="{{ asset('website/img/testimonial-3.jpg') }}" alt="{{ __('website.testimonials.testimonial3_author') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="testimonial-text pb-5 pb-md-0">
                                    <h3>{{ __('website.testimonials.testimonial3_title') }}</h3>
                                    <p>{{ __('website.testimonials.testimonial3_text') }}</p>
                                    <h5 class="mb-0">{{ __('website.testimonials.testimonial3_author') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Testimonial End -->

@endsection
