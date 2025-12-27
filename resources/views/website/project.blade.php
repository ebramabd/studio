@extends('website.Layout.master')
@section('content')

  <!-- Hero Start -->
<div class="container-fluid pb-5 bg-primary hero-header">
    <div class="container py-5">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-1 mb-0 animated slideInLeft">
                    {{ __('website.breadcrumbs.projects') }}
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
                            {{ __('website.breadcrumbs.projects') }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->


<!-- Project Start -->
<div class="container-fluid mt-5">
    <div class="container mt-5">
        <div class="row g-0">
            <div class="col-lg-5 wow fadeIn" data-wow-delay="0.1s">
                <div class="d-flex flex-column justify-content-center bg-primary h-100 p-5">
                    <h1 class="text-white mb-5">
                        {{ __('website.projects.title') }}
                        <span class="text-uppercase text-primary bg-light px-2">
                        {{ __('website.projects.highlight') }}
                    </span>
                    </h1>
                    <h4 class="text-white mb-0">
                        <span class="display-1">{{ __('website.projects.counter_number') }}</span>
                        {{ __('website.projects.counter_text') }}
                    </h4>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-0">
                    <!-- Project 1: Kitchen -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.2s">
                        <div class="project-item position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="{{ asset('website/img/project-1.jpg') }}"
                                 alt="{{ __('website.projects.kitchen') }}">
                            <a class="project-overlay text-decoration-none" href="#!">
                                <h4 class="text-white">{{ __('website.projects.kitchen') }}</h4>
                                <small class="text-white">{{ __('website.projects.kitchen_count') }}</small>
                            </a>
                        </div>
                    </div>

                    <!-- Project 2: Bathroom -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                        <div class="project-item position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="{{ asset('website/img/project-2.jpg') }}"
                                 alt="{{ __('website.projects.bathroom') }}">
                            <a class="project-overlay text-decoration-none" href="#!">
                                <h4 class="text-white">{{ __('website.projects.bathroom') }}</h4>
                                <small class="text-white">{{ __('website.projects.bathroom_count') }}</small>
                            </a>
                        </div>
                    </div>

                    <!-- Project 3: Bedroom -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.4s">
                        <div class="project-item position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="{{ asset('website/img/project-3.jpg') }}"
                                 alt="{{ __('website.projects.bedroom') }}">
                            <a class="project-overlay text-decoration-none" href="#!">
                                <h4 class="text-white">{{ __('website.projects.bedroom') }}</h4>
                                <small class="text-white">{{ __('website.projects.bedroom_count') }}</small>
                            </a>
                        </div>
                    </div>

                    <!-- Project 4: Living Room -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.5s">
                        <div class="project-item position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="{{ asset('website/img/project-4.jpg') }}"
                                 alt="{{ __('website.projects.living_room') }}">
                            <a class="project-overlay text-decoration-none" href="#!">
                                <h4 class="text-white">{{ __('website.projects.living_room') }}</h4>
                                <small class="text-white">{{ __('website.projects.living_room_count') }}</small>
                            </a>
                        </div>
                    </div>

                    <!-- Project 5: Furniture -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.6s">
                        <div class="project-item position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="{{ asset('website/img/project-5.jpg') }}"
                                 alt="{{ __('website.projects.furniture') }}">
                            <a class="project-overlay text-decoration-none" href="#!">
                                <h4 class="text-white">{{ __('website.projects.furniture') }}</h4>
                                <small class="text-white">{{ __('website.projects.furniture_count') }}</small>
                            </a>
                        </div>
                    </div>

                    <!-- Project 6: Renovation -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.7s">
                        <div class="project-item position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="{{ asset('website/img/project-6.jpg') }}"
                                 alt="{{ __('website.projects.rennovation') }}">
                            <a class="project-overlay text-decoration-none" href="#!">
                                <h4 class="text-white">{{ __('website.projects.rennovation') }}</h4>
                                <small class="text-white">{{ __('website.projects.rennovation_count') }}</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Project End -->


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
                                    <img class="img-fluid" src="{{ asset('website/img/testimonial-1.jpg') }}"
                                         alt="{{ __('website.testimonials.testimonial1_author') }}">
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
                                    <img class="img-fluid" src="{{ asset('website/img/testimonial-2.jpg') }}"
                                         alt="{{ __('website.testimonials.testimonial2_author') }}">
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
                                    <img class="img-fluid" src="{{ asset('website/img/testimonial-3.jpg') }}"
                                         alt="{{ __('website.testimonials.testimonial3_author') }}">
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
