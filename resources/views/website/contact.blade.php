@extends('website.Layout.master')
@section('content')

<!-- Hero Start -->
<div class="container-fluid pb-5 bg-primary hero-header">
    <div class="container py-5">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-1 mb-0 animated slideInLeft">
                    {{ __('website.breadcrumbs.contact') }}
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
                            {{ __('website.breadcrumbs.contact') }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->


<!-- Contact Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <h1 class="mb-5">
                {{ __('website.contact.title') }}
                <span class="text-uppercase text-primary bg-light px-2">
                    {{ __('website.contact.highlight') }}
                </span>
            </h1>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <p class="text-center mb-4">
                    {{ __('website.contact.description') }}
                    <a href="{{ __('website.contact.download_url') }}">
                        {{ __('website.contact.download_link') }}
                    </a>.
                </p>
                <div class="wow fadeIn" data-wow-delay="0.3s">
                    <form>
                        <div class="row g-3">
                            <!-- Name Field -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name"
                                           placeholder="{{ __('website.contact.name_placeholder') }}">
                                    <label for="name">{{ __('website.contact.name_label') }}</label>
                                </div>
                            </div>

                            <!-- Email Field -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email"
                                           placeholder="{{ __('website.contact.email_placeholder') }}">
                                    <label for="email">{{ __('website.contact.email_label') }}</label>
                                </div>
                            </div>

                            <!-- Subject Field -->
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject"
                                           placeholder="{{ __('website.contact.subject_placeholder') }}">
                                    <label for="subject">{{ __('website.contact.subject_label') }}</label>
                                </div>
                            </div>

                            <!-- Message Field -->
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" id="message" style="height: 150px"
                                              placeholder="{{ __('website.contact.message_placeholder') }}"></textarea>
                                    <label for="message">{{ __('website.contact.message_label') }}</label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">
                                    {{ __('website.contact.submit_button') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->


@endsection
