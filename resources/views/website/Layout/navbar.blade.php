<!-- Spinner Start -->
<div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="sr-only">{{ __('website.spinner.loading') }}</span>
    </div>
</div>
<!-- Spinner End -->


<!-- Navbar Start -->
<div class="container-fluid sticky-top">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light border-bottom border-2 border-white">
            <a href="{{ route('website.index') }}" class="navbar-brand">
                <h1>{{ __('website.navbar.company_name') }}</h1>
            </a>
            <button type="button" class="navbar-toggler direction-auto me-0" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav direction-auto">
                    <a href="{{ route('website.index') }}" class="nav-item nav-link {{ request()->routeIs('website.index') ? 'active' : '' }}">
                        {{ __('website.navbar.home') }}
                    </a>
                    <a href="{{ route('website.about') }}" class="nav-item nav-link {{ request()->routeIs('website.about') ? 'active' : '' }}">
                        {{ __('website.navbar.about') }}
                    </a>
                    <a href="{{ route('website.service') }}" class="nav-item nav-link {{ request()->routeIs('website.service') ? 'active' : '' }}">
                        {{ __('website.navbar.services') }}
                    </a>
                    <a href="{{ route('website.project') }}" class="nav-item nav-link {{ request()->routeIs('website.project') ? 'active' : '' }}">
                        {{ __('website.navbar.projects') }}
                    </a>
                    <a href="{{ route('website.contact') }}" class="nav-item nav-link {{ request()->routeIs('website.contact') ? 'active' : '' }}">
                        {{ __('website.navbar.contact') }}
                    </a>
                    <div class="nav-item dropdown">
                        <a href="#!" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            {{ __('website.navbar.language') }}
                        </a>
                        <div class="dropdown-menu bg-light mt-2">
                            <a href="{{ route('lang.switch', 'en') }}" class="dropdown-item">
                                {{ __('website.navbar.english') }}
                            </a>
                            <a href="{{ route('lang.switch', 'ar') }}" class="dropdown-item">
                                {{ __('website.navbar.arabic') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->
