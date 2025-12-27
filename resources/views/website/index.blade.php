@extends('website.Layout.master')
@section('content')

 <!-- Hero Start -->
<div class="container-fluid pb-5 hero-header bg-light mb-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6">
                <h1 class="display-1 mb-4 animated slideInRight">
                    {!! __('website.home.hero_title') !!}
                </h1>
                <h5 class="d-inline-block border border-2 border-white py-3 px-5 mb-0 animated slideInRight">
                    {{ __('website.home.hero_subtitle') }}
                </h5>
            </div>
            <div class="col-lg-6">
                <div class="owl-carousel header-carousel">
                    <img class="img-fluid" src="{{ asset('website/img/hero-slider-1.jpg') }}" alt="">
                    <img class="img-fluid" src="{{ asset('website/img/hero-slider-2.jpg') }}" alt="">
                    <img class="img-fluid" src="{{ asset('website/img/hero-slider-3.jpg') }}" alt="">
                </div>
            </div>
        </div>
        <div class="row g-5 animated fadeIn">
            <div class="col-md-6 col-lg-3">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 btn-square border border-2 border-white me-3">
                        <i class="fa fa-robot text-primary"></i>
                    </div>
                    <h5 class="lh-base mb-0">{{ __('website.home.feature_crafted') }}</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 btn-square border border-2 border-white me-3">
                        <i class="fa fa-robot text-primary"></i>
                    </div>
                    <h5 class="lh-base mb-0">{{ __('website.home.feature_sustainable') }}</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 btn-square border border-2 border-white me-3">
                        <i class="fa fa-robot text-primary"></i>
                    </div>
                    <h5 class="lh-base mb-0">{{ __('website.home.feature_architects') }}</h5>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 btn-square border border-2 border-white me-3">
                        <i class="fa fa-robot text-primary"></i>
                    </div>
                    <h5 class="lh-base mb-0">{{ __('website.home.feature_budget') }}</h5>
                </div>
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
