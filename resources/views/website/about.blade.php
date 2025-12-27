@extends('website.Layout.master')
@section('content')
<!-- Hero Start -->
<div class="container-fluid pb-5 bg-primary hero-header">
    <div class="container py-5">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-1 mb-0 animated slideInLeft">
                    {{ __('website.breadcrumbs.about') }}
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
                            {{ __('website.breadcrumbs.about') }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->


 <!-- About Start -->
 <div class="container-fluid py-5">
     <div class="container">
         <div class="row g-5">
             <div class="col-lg-6">
                 <div class="row">
                     <div class="col-6 wow fadeIn" data-wow-delay="0.1s">
                         <img class="img-fluid" src="{{ asset('website/img/about-1.jpg') }}" alt="">
                     </div>
                     <div class="col-6 wow fadeIn" data-wow-delay="0.3s">
                         <img class="img-fluid h-75" src="{{ asset('website/img/about-2.jpg') }}" alt="">
                         <div class="h-25 d-flex align-items-center text-center bg-primary px-4">
                             <h4 class="text-white lh-base mb-0">{{ __('website.about.award_title') }}</h4>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                 <h1 class="mb-5">
                    <span class="text-uppercase text-primary bg-light px-2">
                        {{ __('website.about.history_highlight') }}
                    </span>
                     {{ __('website.about.history_title', ['highlight' => __('website.about.history_highlight')]) }}
                 </h1>

                 <p class="mb-4">{{ __('website.about.paragraph1') }}</p>
                 <p class="mb-5">{{ __('website.about.paragraph2') }}</p>

                 <div class="row g-3">
                     <div class="col-sm-6">
                         <h6 class="mb-3">
                             <i class="fa fa-check text-primary me-2"></i>
                             {{ __('website.about.feature1') }}
                         </h6>
                         <h6 class="mb-0">
                             <i class="fa fa-check text-primary me-2"></i>
                             {{ __('website.about.feature2') }}
                         </h6>
                     </div>
                     <div class="col-sm-6">
                         <h6 class="mb-3">
                             <i class="fa fa-check text-primary me-2"></i>
                             {{ __('website.about.feature3') }}
                         </h6>
                         <h6 class="mb-0">
                             <i class="fa fa-check text-primary me-2"></i>
                             {{ __('website.about.feature4') }}
                         </h6>
                     </div>
                 </div>

                 <div class="d-flex align-items-center mt-5">
                     <a class="btn btn-primary px-4 me-2" href="#!">
                         {{ __('website.about.read_more') }}
                     </a>
                     <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!">
                         <i class="fab fa-facebook-f"></i>
                     </a>
                     <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!">
                         <i class="fab fa-twitter"></i>
                     </a>
                     <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!">
                         <i class="fab fa-instagram"></i>
                     </a>
                     <a class="btn btn-outline-primary btn-square border-2" href="#!">
                         <i class="fab fa-linkedin-in"></i>
                     </a>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <!-- About End -->


<!-- Team Start -->
<div class="container-fluid bg-light py-5">
    <div class="container py-5">
        <h1 class="mb-5">
            {{ __('website.team.title') }}
            <span class="text-uppercase text-primary bg-light px-2">
                {{ __('website.team.highlight') }}
            </span>
        </h1>
        <div class="row g-4">
            <!-- Team Member 1 -->
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="{{ asset('website/img/team-1.jpg') }}" alt="{{ __('website.team.member1_name') }}">
                    <div class="team-overlay">
                        <small class="mb-2">{{ __('website.team.position') }}</small>
                        <h4 class="lh-base text-light">{{ __('website.team.member1_name') }}</h4>
                        <div class="d-flex justify-content-center">
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.3s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="{{ asset('website/img/team-2.jpg') }}" alt="{{ __('website.team.member2_name') }}">
                    <div class="team-overlay">
                        <small class="mb-2">{{ __('website.team.position') }}</small>
                        <h4 class="lh-base text-light">{{ __('website.team.member2_name') }}</h4>
                        <div class="d-flex justify-content-center">
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.5s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="{{ asset('website/img/team-3.jpg') }}" alt="{{ __('website.team.member3_name') }}">
                    <div class="team-overlay">
                        <small class="mb-2">{{ __('website.team.position') }}</small>
                        <h4 class="lh-base text-light">{{ __('website.team.member3_name') }}</h4>
                        <div class="d-flex justify-content-center">
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.7s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="{{ asset('website/img/team-4.jpg') }}" alt="{{ __('website.team.member4_name') }}">
                    <div class="team-overlay">
                        <small class="mb-2">{{ __('website.team.position') }}</small>
                        <h4 class="lh-base text-light">{{ __('website.team.member4_name') }}</h4>
                        <div class="d-flex justify-content-center">
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="#!">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Team End -->


<!-- Feature Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <h1 class="mb-5">
                {{ __('website.features.title') }}
                <span class="text-uppercase text-primary bg-light px-2">
                    {{ __('website.features.highlight') }}
                </span>
            </h1>
        </div>
        <div class="row g-5 align-items-center text-center">
            <!-- Feature 1 -->
            <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                <i class="fa fa-calendar-alt fa-5x text-primary mb-4"></i>
                <h4>{{ __('website.features.feature1_title') }}</h4>
                <p class="mb-0">{{ __('website.features.feature1_desc') }}</p>
            </div>

            <!-- Feature 2 -->
            <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                <i class="fa fa-tasks fa-5x text-primary mb-4"></i>
                <h4>{{ __('website.features.feature2_title') }}</h4>
                <p class="mb-0">{{ __('website.features.feature2_desc') }}</p>
            </div>

            <!-- Feature 3 -->
            <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.5s">
                <i class="fa fa-pencil-ruler fa-5x text-primary mb-4"></i>
                <h4>{{ __('website.features.feature3_title') }}</h4>
                <p class="mb-0">{{ __('website.features.feature3_desc') }}</p>
            </div>

            <!-- Feature 4 -->
            <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                <i class="fa fa-user fa-5x text-primary mb-4"></i>
                <h4>{{ __('website.features.feature4_title') }}</h4>
                <p class="mb-0">{{ __('website.features.feature4_desc') }}</p>
            </div>

            <!-- Feature 5 -->
            <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                <i class="fa fa-hand-holding-usd fa-5x text-primary mb-4"></i>
                <h4>{{ __('website.features.feature5_title') }}</h4>
                <p class="mb-0">{{ __('website.features.feature5_desc') }}</p>
            </div>

            <!-- Feature 6 -->
            <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.5s">
                <i class="fa fa-check fa-5x text-primary mb-4"></i>
                <h4>{{ __('website.features.feature6_title') }}</h4>
                <p class="mb-0">{{ __('website.features.feature6_desc') }}</p>
            </div>
        </div>
    </div>
</div>
<!-- Feature End -->

@endsection
