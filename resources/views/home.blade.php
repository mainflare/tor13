@extends('layouts.base')

@php
    $seo = \App\Models\PageSeo::getCached('home');
@endphp

@section('title', $seo?->title ?? __('app.home.title'))
@section('description', $seo?->description ?? __('app.home.description'))
@section('keywords', $seo?->keywords)
@section('robots', $seo?->pageSeo->robots ?? 'index, follow')

@if ($seo?->og_title)
    @section('og_title', $seo->og_title)
@endif

@if ($seo?->og_description)
    @section('og_description', $seo->og_description)
@endif

@if ($seo?->og_image)
    @section('og_image', asset('storage/' . $seo->og_image))
@endif

@push('schema')
    @if ($seo && ($schema = $seo->generateSchema()))
        <script type="application/ld+json">
            {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endif
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero" role="banner">

        <div class="container">
            <div class="hero__content">
                            <div class="hero__background" aria-hidden="true">
                    <video class="hero-video" autoplay muted loop playsinline>
                        <source src="{{ asset('videos/pyramids-vid.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <h1 class="hero__title">{{ __('app.home.hero_title') }}</h1>
                <p class="hero__subtitle">{{ __('app.home.hero_subtitle') }}</p>

                <!-- Search Form -->
                <div class="search-container">
                    <!-- Tab Navigation -->
                    <nav class="tab-nav" role="tablist">
                        <button class="tab-button active" role="tab" aria-selected="true"
                            aria-controls="tour-packages-panel" id="tour-packages-tab" onclick="switchTab('tour-packages')">
                            <i class="ph ph-package"></i>
                            {{ __('app.home.tour_packages') }}
                        </button>
                        <button class="tab-button" role="tab" aria-selected="false" aria-controls="custom-tours-panel"
                            id="custom-tours-tab" onclick="switchTab('custom-tours')">
                            <i class="ph ph-check-circle"></i>
                            {{ __('app.home.custom_tours') }}
                        </button>
                    </nav>

                    <!-- Tour Packages Tab Content -->
                    <div class="tab-content active" id="tour-packages-panel" role="tabpanel"
                        aria-labelledby="tour-packages-tab">
                        <form class="search-form" role="search" aria-label="Tour packages search form" method="GET"
                            action="{{ route('tailor-tour.index', ['locale' => app()->getLocale()]) }}">
                            <div class="form-row">
                                <div class="search-form__group">
                                    <label for="destination" class="search-form__label">
                                        <i class="ph ph-map-pin"></i>
                                        {{ __('app.home.to_destinations') }}
                                    </label>
                                    <select id="destination" name="destination" class="search-form__select" required
                                        aria-describedby="destination-help">
                                        <option value="">{{ __('app.home.where_going') }}</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->translated_name }}"
                                                data-image="{{ $country->image_url }}">
                                                {{ $country->translated_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span id="destination-help"
                                        class="sr-only">{{ __('app.home.destination_help') }}</span>
                                </div>

                                <div class="search-form__group">
                                    <label for="tour-date" class="search-form__label">
                                        <i class="ph ph-calendar"></i>
                                        {{ __('app.home.tour_date_when') }}
                                    </label>
                                    <input type="date" id="tour-date" name="date" class="search-form__input" required
                                        placeholder="{{ __('app.home.date_of_arrival') }}">
                                </div>
                            </div>

                            <div class="search-form__group">
                                <button type="submit" class="search-form__button">{{ __('app.home.search') }}</button>
                            </div>
                        </form>
                    </div>

                    <!-- Custom Tours Tab Content -->
                    <div class="tab-content" id="custom-tours-panel" role="tabpanel" aria-labelledby="custom-tours-tab">
                        <form class="search-form" role="search" aria-label="Custom tours inquiry form" method="GET"
                            action="{{ route('tours.index', ['locale' => app()->getLocale()]) }}">
                            <div class="form-row">
                                <div class="search-form__group">
                                    <label for="custom-destination" class="search-form__label">
                                        <i class="ph ph-map-pin"></i>
                                        {{ __('app.home.to_destinations') }}
                                    </label>
                                    <select id="custom-destination" name="country" class="search-form__select" required>
                                        <option value="">{{ __('app.home.where_going') }}</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->translated_name }}">
                                                {{ $country->translated_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="search-form__group">
                                    <label for="custom-tour-type" class="search-form__label">
                                        <i class="ph ph-star"></i>
                                        {{ __('app.home.your_tour_type') }}
                                    </label>
                                    <select id="custom-tour-type" name="category" class="search-form__select" required>
                                        <option value="">{{ __('app.home.type_or_style') }}</option>
                                        @foreach ($tourCategories as $category)
                                            <option value="{{ $category }}">{{ $category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="search-form__group">
                                <button type="submit"
                                    class="search-form__button inquire-button">{{ __('app.home.search') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('home.components.stats')
    @include('home.components.features')
    @include('home.components.destinations')
    @include('home.components.tours')
    @include('home.components.testimonial')
    @include('components.blog')
    @include('home.components.activities')
    @include('home.components.dreams')
@endsection
