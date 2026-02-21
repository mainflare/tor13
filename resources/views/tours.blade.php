@extends('layouts.base')

@section('title', __('app.tours.title'))
@section('description', __('app.tours.description'))

@push('styles')
    @vite(['resources/css/tours.css'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
@endpush

@section('content')
    <!-- Section Hero -->
    <section class="section-hero" role="banner">
        <img src="{{ asset('images/dreams.jpg') }}" alt="{{ __('app.tours.hero_alt') }}">
        <div class="container">
            <div class="section-hero__content">
                <h1 class="section-hero__title">{{ __('app.tours.hero_title') }}</h1>
                <p class="section-hero__description">
                    {{ __('app.tours.hero_description') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Tours Section -->
    <section class="tours-section">
        <div class="container">
            <div class="tours-layout">
                <!-- Filter Sidebar (LEFT) -->
                <aside class="filter-sidebar">
                    <form id="tours-filter-form" method="GET"
                        action="{{ route('tours.index', ['locale' => app()->getLocale()]) }}">
                        <!-- Countries -->
                        <div class="filter-sidebar__section">
                            <div class="filter-sidebar__header">
                                <h3 class="filter-sidebar__title">{{ __('app.tours.countries') }}</h3>
                                <i class="ph ph-caret-down filter-sidebar__toggle"></i>
                            </div>
                            <div class="filter-sidebar__content">
                                <label class="filter-option">
                                    <input type="radio" name="country" value=""
                                        {{ empty($countryFilter) ? 'checked' : '' }}>
                                    <span class="filter-option__label">{{ __('app.tours.all_countries') }}</span>
                                </label>
                                @foreach ($countries as $country)
                                    <label class="filter-option">
                                        <input type="radio" name="country" value="{{ $country->translated_name }}"
                                            {{ $countryFilter == $country->translated_name ? 'checked' : '' }}>
                                        <span class="filter-option__label">{{ $country->translated_name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Destinations -->
                        <div class="filter-sidebar__section">
                            <div class="filter-sidebar__header">
                                <h3 class="filter-sidebar__title">{{ __('app.tours.destinations') }}</h3>
                                <i class="ph ph-caret-down filter-sidebar__toggle"></i>
                            </div>
                            <div class="filter-sidebar__content">
                                <label class="filter-option">
                                    <input type="radio" name="destination" value=""
                                        {{ empty($destinationFilter) ? 'checked' : '' }}>
                                    <span class="filter-option__label">{{ __('app.tours.all_destinations') }}</span>
                                </label>
                                @foreach ($destinations as $destination)
                                    @if ($destination->translations->isNotEmpty())
                                        <label class="filter-option">
                                            <input type="radio" name="destination"
                                                value="{{ $destination->translations->first()->name }}"
                                                {{ $destinationFilter == $destination->translations->first()->name ? 'checked' : '' }}>
                                            <span
                                                class="filter-option__label">{{ $destination->translations->first()->name }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <!-- Categories (Styles) -->
                        <div class="filter-sidebar__section">
                            <div class="filter-sidebar__header">
                                <h3 class="filter-sidebar__title">{{ __('app.tours.categories') }}</h3>
                                <i class="ph ph-caret-down filter-sidebar__toggle"></i>
                            </div>
                            <div class="filter-sidebar__content">
                                <label class="filter-option">
                                    <input type="radio" name="category" value=""
                                        {{ empty($categoryFilter) ? 'checked' : '' }}>
                                    <span class="filter-option__label">{{ __('app.tours.all_categories') }}</span>
                                </label>
                                @foreach ($categories as $category)
                                    @if ($category->translations->isNotEmpty())
                                        <label class="filter-option">
                                            <input type="radio" name="category"
                                                value="{{ $category->translations->first()->name }}"
                                                {{ $categoryFilter == $category->translations->first()->name ? 'checked' : '' }}>
                                            <span
                                                class="filter-option__label">{{ $category->translations->first()->name }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="filter-sidebar__section">
                            <div class="filter-sidebar__header">
                                <h3 class="filter-sidebar__title">{{ __('app.tours.price_range') }} $</h3>
                            </div>
                            <div class="">
                                <div class="price-range">
                                    <div class="price-range__slider">
                                        <span class="price-range__slider-track"></span>
                                    </div>

                                    <div class="price-range__inputs">
                                        <input type="range" class="price-range__input price-range__input--min"
                                            min="{{ $priceRange->min_price ?? 0 }}"
                                            max="{{ $priceRange->max_price ?? 10000 }}"
                                            value="{{ $minPrice ?? ($priceRange->min_price ?? 0) }}" step="10"
                                            name="min_price_range">
                                        <input type="range" class="price-range__input price-range__input--max"
                                            min="{{ $priceRange->min_price ?? 0 }}"
                                            max="{{ $priceRange->max_price ?? 10000 }}"
                                            value="{{ $maxPrice ?? ($priceRange->max_price ?? 10000) }}" step="10"
                                            name="max_price_range">
                                    </div>

                                    <div class="price-range__values">
                                        <input type="number" class="price-range__value price-range__value--min"
                                            name="min_price" value="{{ $minPrice ?? ($priceRange->min_price ?? 0) }}">
                                        <input type="number" class="price-range__value price-range__value--max"
                                            name="max_price" value="{{ $maxPrice ?? ($priceRange->max_price ?? 10000) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Duration -->
                        <div class="filter-sidebar__section">
                            <div class="filter-sidebar__header">
                                <h3 class="filter-sidebar__title">{{ __('app.tours.duration') }}</h3>
                                <i class="ph ph-caret-down filter-sidebar__toggle"></i>
                            </div>
                            <div class="filter-sidebar__content">
                                <label class="filter-option">
                                    <input type="radio" name="duration_filter" value=""
                                        {{ empty($minDuration) && empty($maxDuration) ? 'checked' : '' }}>
                                    <span class="filter-option__label">{{ __('app.tours.any_duration') }}</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="duration_filter" value="1"
                                        {{ $minDuration == 1 && $maxDuration == 1 ? 'checked' : '' }}>
                                    <span class="filter-option__label">1 {{ __('app.tours.day') }}</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="duration_filter" value="2-4"
                                        {{ $minDuration == 2 && $maxDuration == 4 ? 'checked' : '' }}>
                                    <span class="filter-option__label">2-4 {{ __('app.tours.days') }}</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="duration_filter" value="5-9"
                                        {{ $minDuration == 5 && $maxDuration == 9 ? 'checked' : '' }}>
                                    <span class="filter-option__label">5-9 {{ __('app.tours.days') }}</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="duration_filter" value="10-15"
                                        {{ $minDuration == 10 && $maxDuration == 15 ? 'checked' : '' }}>
                                    <span class="filter-option__label">10-15 {{ __('app.tours.days') }}</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="duration_filter" value="15+"
                                        {{ $minDuration == 15 && empty($maxDuration) ? 'checked' : '' }}>
                                    <span class="filter-option__label">15+ {{ __('app.tours.days') }}</span>
                                </label>
                            </div>
                        </div>

                        <!-- Hidden inputs for duration filtering -->
                        <input type="hidden" name="min_duration" value="{{ $minDuration }}">
                        <input type="hidden" name="max_duration" value="{{ $maxDuration }}">
                        <input type="hidden" name="sort_by" value="{{ $sortBy }}">
                    </form>
                </aside>

                <!-- Tours Grid -->
                <main class="tours-main">
                    <div class="tours-grid">
                        <div class="tours-grid__header">
                            <h2 class="tours-grid__found">
                                {{ __('app.tours.found_tours', ['count' => $tours->total()]) }}
                            </h2>
                            <div class="tours-grid__sort">
                                <label class="tours-grid__sort-label">{{ __('app.tours.sort_by') }}:</label>
                                <select class="tours-grid__sort-select" id="sort-select">
                                    <option value="recommended" {{ $sortBy == 'recommended' ? 'selected' : '' }}>
                                        {{ __('app.tours.recommended') }}</option>
                                    <option value="price-low" {{ $sortBy == 'price-low' ? 'selected' : '' }}>
                                        {{ __('app.tours.price_low_high') }}</option>
                                    <option value="price-high" {{ $sortBy == 'price-high' ? 'selected' : '' }}>
                                        {{ __('app.tours.price_high_low') }}</option>
                                    <option value="duration" {{ $sortBy == 'duration' ? 'selected' : '' }}>
                                        {{ __('app.tours.duration') }}</option>
                                    <option value="rating" {{ $sortBy == 'rating' ? 'selected' : '' }}>
                                        {{ __('app.tours.rating') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="tours-filter">
                            @forelse($tours as $tour)
                                @php
                                    $translation = $tour->translations->first();
                                    $destination = $tour->destination->translations->first();
                                    $country = $tour->destination->country->translations->first();
                                    $category = $tour->category->translations->first();
                                    $mainImage = $tour->media->first();
                                @endphp

                                <article class="tour-card">
                                    <div class="tour-card__image">
                                        @if ($mainImage)
                                            <img src="{{ asset('storage/' . $mainImage->path) }}"
                                                alt="{{ $translation->title ?? 'Tour Image' }}" loading="lazy">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1539768942893-daf53e448371?w=400"
                                                alt="{{ $translation->title ?? 'Tour Image' }}" loading="lazy">
                                        @endif

                                        @if ($tour->featured)
                                            <div class="tour-card__badge" aria-label="{{ __('app.tours.featured') }}">
                                                {{ __('app.tours.featured') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="tour-card__content">
                                        <div class="tour-card__header">
                                            <div class="tour-card__location">
                                                <i class="ph ph-map-pin" aria-hidden="true"></i>
                                                {{ $destination->name ?? ($country->name ?? __('app.tours.unknown_destination')) }}
                                            </div>
                                            @if ($tour->avg_rating)
                                                <div class="tour-card__rating"
                                                    aria-label="Rating {{ $tour->avg_rating }} out of 5">
                                                    <i class="ph ph-star" aria-hidden="true"></i>
                                                    {{ number_format($tour->avg_rating, 1) }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="tour-card__program">
                                            <i class="ph ph-clock" aria-hidden="true"></i>
                                            {{ $tour->duration_days }}
                                            {{ $tour->duration_days == 1 ? __('app.tours.day') : __('app.tours.days') }}
                                            @if ($tour->duration_days > 1)
                                                / {{ $tour->duration_days - 1 }}
                                                {{ $tour->duration_days - 1 == 1 ? __('app.tours.night') : __('app.tours.nights') }}
                                            @endif
                                            @if ($category)
                                                ({{ $category->name }})
                                            @endif
                                        </div>

                                        <h3 class="tour-card__title">
                                            <a
                                                href="{{ route('tours.show', ['locale' => app()->getLocale(), 'slug' => $translation->slug ?? 'tour']) }}">
                                                {{ $translation->title ?? __('app.tours.untitled_tour') }}
                                            </a>
                                        </h3>

                                        <p class="tour-card__description">
                                            {{ Str::limit($translation->short_description ?? __('app.tours.no_description'), 120) }}
                                        </p>

                                        <div class="tour-card__footer">
                                            <div class="tour-card__price">
                                                <span class="tour-card__price-from">{{ __('app.tours.from') }}</span>
                                                <span class="tour-card__price-unit">
                                                    <span class="tour-card__price-currency">$</span>
                                                    <span
                                                        class="tour-card__price-number">{{ number_format($tour->base_price_usd) }}</span>
                                                </span>
                                            </div>
                                            <a href="{{ route('tours.show', ['locale' => app()->getLocale(), 'slug' => $translation->slug ?? 'tour']) }}"
                                                class="button button--primary button--small">
                                                {{ __('app.tours.book_now') }}
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div class="no-tours-message">
                                    <h3>{{ __('app.tours.no_tours_found') }}</h3>
                                    <p>{{ __('app.tours.try_different_filters') }}</p>
                                </div>
                            @endforelse
                        </div>

                        @if ($tours->hasPages())
                            <div class="pagination-wrapper">
                                {{ $tours->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </div>
                </main>
                @include('components.trip-form')
            </div>
        </div>
    </section>

    <!-- Mobile Toggle Buttons -->
    <button class="filter-sidebar-mobile-toggle" id="filterToggleBtn">
        <i class="ph ph-faders"></i>
    </button>
    <button class="customize-sidebar-mobile-toggle" id="customizeToggleBtn"
        style="all : unset !important; display: none !important;">
        Book Now
    </button>

    <!-- Overlays -->
    <div class="filter-sidebar-overlay" id="filterOverlay"></div>
    <div class="customize-sidebar-overlay" id="customizeOverlay"></div>
    <!-- acoordion -->
    <div class="accordion">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-heading__title">Questions</h2>
                <p class="section-heading__description">
                    Got questions? We’ve got answers. Find everything you need to know to plan your perfect trip.
                </p>
            </div>
            <div class="accordion__item accordion__item--active">
                <div class="accordion__header">
                    <h3 class="accordion__title">1. What is the best time to visit Egypt?</h3>
                    <div class="accordion__icon">
                        <i class="ph ph-caret-down"></i>
                    </div>
                </div>
                <div class="accordion__content">
                    <div class="accordion__body">
                        You can travel to Egypt any time of the year. The best time to visit Egypt is during the mild season
                        from
                        November to April when temperatures are comfortable for sightseeing. The summer months are hot but
                        suitable
                        for beach activities in coastal areas.
                    </div>
                </div>
            </div>

            <div class="accordion__item">
                <div class="accordion__header">
                    <h3 class="accordion__title">2. Are Nile River cruises safe?</h3>
                    <div class="accordion__icon">
                        <i class="ph ph-caret-down"></i>
                    </div>
                </div>
                <div class="accordion__content">
                    <div class="accordion__body">
                        Yes, Nile River cruises are generally considered safe. Cruise operators follow strict safety
                        standards and
                        regulations. The vessels are well-maintained and staffed with experienced crews who prioritize
                        passenger
                        safety and comfort throughout the journey.
                    </div>
                </div>
            </div>

            <div class="accordion__item">
                <div class="accordion__header">
                    <h3 class="accordion__title">3. What documents do I need to visit Egypt?</h3>
                    <div class="accordion__icon">
                        <i class="ph ph-caret-down"></i>
                    </div>
                </div>
                <div class="accordion__content">
                    <div class="accordion__body">
                        You'll need a valid passport with at least 6 months validity from your date of entry. Most visitors
                        also
                        require a visa, which can be obtained on arrival at Egyptian airports or through the e-Visa system
                        before
                        travel.
                    </div>
                </div>
            </div>

            <div class="loadmore"> <button class="button button--primary">Load more</button></div>
        </div>
    </div>

    <!-- certification-->
    <div class="certification container">
        <img src="{{ asset('images/ISO.png') }}" alt="" class="certification-bg-badge">
        <div class="certification__content">
            <div class="certification__icon">
                <i class="ph ph-star-four"></i>
            </div>
            <p class="certification__text">
                We are proud to announce that we have been awarded the ISO 9001:2015 certification for Quality Management
                Systems, reaffirming our commitment to delivering high-efficiency services in line with international
                standards.
            </p>
        </div>
        <div class="certification__badge">
            <img src="{{ asset('images/ISO.png') }}" alt="">
        </div>

    </div>

    <!-- Testimonial Section -->
    @include('home.components.testimonial', ['testimonials' => $testimonials])

    <!-- Discover Country Section -->
    @include('components.discover')

    <!-- blog-section -->
    @include('components.blog')
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @vite(['resources/js/tours.js'])
    <script>
        @include('tours.partials.filter-scripts')
    </script>
@endpush
