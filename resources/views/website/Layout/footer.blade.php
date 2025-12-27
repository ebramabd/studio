<!-- Newsletter Start -->
<div class="container-fluid bg-primary newsletter p-0">
    <div class="container p-0">
        <div class="row g-0 align-items-center">
            <div class="col-md-5 ps-lg-0 text-start wow fadeIn" data-wow-delay="0.2s">
                <img class="img-fluid w-100" src="{{ asset('website/img/newsletter.jpg') }}"
                     alt="{{ __('website.newsletter.title') }}">
            </div>
            <div class="col-md-7 py-5 newsletter-text wow fadeIn" data-wow-delay="0.5s">
                <div class="p-5">
                    <h1 class="mb-5">
                        {{ __('website.newsletter.title') }}
                        <span class="text-uppercase text-primary bg-white px-2">
                            {{ __('website.newsletter.highlight') }}
                        </span>
                    </h1>
                    <div class="position-relative w-100 mb-2">
                        <input class="form-control border-0 w-100 ps-4 pe-5" type="text"
                               placeholder="{{ __('website.newsletter.placeholder') }}" style="height: 60px;">
                        <button type="button" class="btn shadow-none position-absolute top-0 end-0 mt-2 me-2">
                            <i class="fa fa-paper-plane text-primary fs-4"></i>
                        </button>
                    </div>
                    <p class="mb-0">{{ __('website.newsletter.description') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Newsletter End -->


<!-- Footer Start -->
<div class="container-fluid bg-dark text-white-50 footer pt-5">
    <div class="container py-5">
        <div class="row g-5">
            <!-- About Column -->
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                <a href="index.html" class="d-inline-block mb-3">
                    <h1 class="text-white">{{ __('website.footer.company_name') }}</h1>
                </a>
                <p class="mb-0">{{ __('website.footer.about_text') }}</p>
            </div>

            <!-- Contact Column -->
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.3s">
                <h5 class="text-white mb-4">{{ __('website.footer.get_in_touch') }}</h5>
                <p><i class="fa fa-map-marker-alt me-3"></i>{{ __('website.footer.address') }}</p>
                <p><i class="fa fa-phone-alt me-3"></i>{{ __('website.footer.phone') }}</p>
                <p><i class="fa fa-envelope me-3"></i>{{ __('website.footer.email') }}</p>
                <div class="d-flex pt-2">
                    <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <!-- Links Column -->
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.5s">
                <h5 class="text-white mb-4">{{ __('website.footer.popular_links') }}</h5>
                <a class="btn btn-link" href="#!">{{ __('website.footer.about_us') }}</a>
                <a class="btn btn-link" href="#!">{{ __('website.footer.contact_us') }}</a>
                <a class="btn btn-link" href="#!">{{ __('website.footer.privacy_policy') }}</a>
                <a class="btn btn-link" href="#!">{{ __('website.footer.terms_conditions') }}</a>
                <a class="btn btn-link" href="#!">{{ __('website.footer.career') }}</a>
            </div>

            <!-- Services Column -->
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.7s">
                <h5 class="text-white mb-4">{{ __('website.footer.our_services') }}</h5>
                <a class="btn btn-link" href="#!">{{ __('website.footer.interior_design') }}</a>
                <a class="btn btn-link" href="#!">{{ __('website.footer.project_planning') }}</a>
                <a class="btn btn-link" href="#!">{{ __('website.footer.renovation') }}</a>
                <a class="btn btn-link" href="#!">{{ __('website.footer.implementation') }}</a>
                <a class="btn btn-link" href="#!">{{ __('website.footer.landscape_design') }}</a>
            </div>
        </div>
    </div>

    <!-- Copyright Section -->
    <div class="container wow fadeIn" data-wow-delay="0.1s">
        <div class="copyright">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    {!! __('website.footer.copyright') !!}
                    <!--/*** This template is free as long as you keep the below author's credit link/attribution link/backlink. ***/-->
                    <!--/*** If you'd like to use the template without the below author's credit link/attribution link/backlink, ***/-->
                    <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                    {!! __('website.footer.designer_credit') !!}
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-menu">
                        <a href="#!">{{ __('website.footer.home') }}</a>
                        <a href="#!">{{ __('website.footer.cookies') }}</a>
                        <a href="#!">{{ __('website.footer.help') }}</a>
                        <a href="#!">{{ __('website.footer.faqs') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->


    <!-- Back to Top -->
    <a href="#!" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('website/')}}/lib/wow/wow.min.js"></script>
    <script src="{{asset('website/')}}/lib/easing/easing.min.js"></script>
    <script src="{{asset('website/')}}/lib/waypoints/waypoints.min.js"></script>
    <script src="{{asset('website/')}}/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="{{asset('website/')}}/js/main.js"></script>
