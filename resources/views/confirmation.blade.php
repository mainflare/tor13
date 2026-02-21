@extends('layouts.base')

@section('title', __('app.contact_us_title'))
@section('description', __('app.contact_us_description'))

@vite(['resources/css/confirmation.css'])

@section('content')
    <!-- Section Hero -->
    <section class="section-hero" role="banner">
        <img src="{{ asset('images/dreams.jpg') }}" alt="{{ __('app.tours_hero_image_alt') }}">
        <div class="container">
            <div class="section-hero__content">
                <h1 class="section-hero__title">
                    <i class="ph ph-paper-plane-tilt"></i>
                    {{ __('app.form_submitted_successfully') }}
                </h1>
            </div>
        </div>
    </section>

    <main class="confirmation-container">
        <div class="confirmation">
            <div class="confirmation__icon">
                <i class="ph-fill ph-check-circle"></i>
            </div>

            <h1 class="confirmation__title">{{ __('app.thank_you_for_contacting_us') }}</h1>
            <p class="confirmation__subtitle">{{ __('app.form_submission_message') }}</p>

            @if(session('submission_data'))
                <div class="confirmation__info">
                    @if(session('submission_data.name'))
                        <div class="confirmation__info-row">
                            <span class="confirmation__info-label">{{ __('app.name') }}</span>
                            <span class="confirmation__info-value">{{ session('submission_data.name') }}</span>
                        </div>
                    @endif
                    @if(session('submission_data.email'))
                        <div class="confirmation__info-row">
                            <span class="confirmation__info-label">{{ __('app.email') }}</span>
                            <span class="confirmation__info-value">{{ session('submission_data.email') }}</span>
                        </div>
                    @endif
                    @if(session('submission_data.submission_date'))
                        <div class="confirmation__info-row">
                            <span class="confirmation__info-label">{{ __('app.submission_date') }}</span>
                            <span class="confirmation__info-value">{{ session('submission_data.submission_date') }}</span>
                        </div>
                    @endif
                </div>
            @endif

            <div class="confirmation__next-steps">
                <h2 class="confirmation__next-steps-title">
                    <i class="ph ph-info"></i>
                    {{ __('app.what_happens_next') }}
                </h2>
                <ul class="confirmation__next-steps-list">
                    <li class="confirmation__next-steps-item">
                        <i class="ph-fill ph-check"></i>
                        <span>{{ __('app.team_review_message') }}</span>
                    </li>
                    <li class="confirmation__next-steps-item">
                        <i class="ph-fill ph-check"></i>
                        <span>{{ __('app.check_inbox_message') }}</span>
                    </li>
                    <li class="confirmation__next-steps-item">
                        <i class="ph-fill ph-check"></i>
                        <span>{{ __('app.urgent_questions_message') }}</span>
                    </li>
                </ul>
            </div>

            <div class="confirmation__actions">
                <a href="{{ url('/') }}" class="confirmation__btn confirmation__btn--primary">
                    <i class="ph ph-house"></i>
                    {{ __('app.back_to_home') }}
                </a>
                <a href="{{ url('/contact-us') }}" class="confirmation__btn confirmation__btn--secondary">
                    <i class="ph ph-arrow-left"></i>
                    {{ __('app.back_to_contact') }}
                </a>
            </div>
        </div>
    </main>
@endsection