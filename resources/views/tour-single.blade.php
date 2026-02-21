<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
@extends('layouts.base')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $translation = $tour->translations->first();
        $destinationTranslation = $tour->destination->translations->first();
        $countryTranslation = $tour->destination->country->translations->first();
        $categoryTranslation = $tour->category->translations->first() ?? null;
        $durationDays = ceil($tour->duration_days);
        $durationNights = $durationDays > 0 ? $durationDays - 1 : 0;
    @endphp
    <title>{{ $translation->seo_title ?? $translation->title }} - Sunraa Tours</title>
    <meta name="description" content="{{ $translation->seo_description ?? $translation->short_description }}">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.7/swiper-bundle.min.css">

    <!-- CSS -->
    @vite(['resources/css/single-tour.css', 'resources/js/single-tour.js'])
</head>

<body>

    <!-- Section Hero -->
    <section class="section-hero" role="banner">
        @php
            $heroImage = $tour->media->first();
        @endphp
        <img src="{{ $heroImage ? asset('storage/' . $heroImage->path) : asset('images/dreams.jpg') }}"
            alt="{{ $translation->title }}">
        <div class="container">
            <div class="section-hero__content">
                <h1 class="section-hero__title">{{ $translation->title }}</h1>
                <p class="section-hero__description">
                    {{ $translation->short_description }}
                </p>
            </div>
        </div>
    </section>

    <main class="tour-detail" role="main">
        <div class="container">
            <div class="tour-detail__layout">
                <!-- Main Content -->
                <div class="tour-detail__content">
                    <!-- Tour Header -->
                    <header class="tour-header">
                        <h1 class="tour-header__title">{{ $translation->title }}</h1>
                        <div class="tour-header__rating">
                            <div class="tour-rating">
                                <div class="tour-rating__stars" aria-label="{{ $tour->avg_rating }} out of 5 stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="ph {{ $i <= round($tour->avg_rating) ? 'ph-star-fill' : 'ph-star' }}"
                                            aria-hidden="true"></i>
                                    @endfor
                                </div>
                                <span class="tour-rating__text">{{ $tour->review_count }} {{ __('Reviews') }}</span>
                            </div>
                            @if ($tour->featured)
                                <span class="tour-badge">{{ __('Top Rated') }}</span>
                            @endif
                        </div>
                    </header>

                    <!-- Tour Gallery -->
                    <section class="tour-gallery" aria-label="Tour photos">
                        <div class="tour-gallery__main" id="tourMainImage">
                            @if ($tour->media->count() > 0)
                                <img src="{{ asset('storage/' . $tour->media->first()->path) }}"
                                    alt="{{ $translation->title }}" loading="lazy">
                            @endif
                        </div>
                        <div class="tour-gallery__grid" id="tourGalleryGrid">
                            @foreach ($tour->media->skip(1)->take(4) as $media)
                                <div class="tour-gallery__item">
                                    <img src="{{ asset('storage/' . $media->path) }}" alt="{{ $translation->title }}"
                                        loading="lazy">
                                </div>
                            @endforeach
                        </div>
                        @if ($tour->media->count())
                            <button class="tour-gallery__show-all" aria-label="Show all photos">
                                <i class="ph ph-images" aria-hidden="true"></i>
                                {{ __('Show All Photos') }}
                            </button>
                        @endif
                    </section>

                    <!-- Modal with Swiper -->
                    <div class="tour-gallery-modal" id="tourGalleryModal">
                        <div class="tour-gallery-modal__content">
                            <button class="tour-gallery-modal__close" id="tourGalleryCloseModal">
                                <i class="ph ph-x"></i>
                            </button>

                            <!-- Main Swiper -->
                            <div class="swiper tour-gallery-swiper-main">
                                <div class="swiper-wrapper" id="tourGallerySwiperMainWrapper">
                                    @foreach ($tour->media as $media)
                                        <div class="swiper-slide">
                                            <img src="{{ asset('storage/' . $media->path) }}"
                                                alt="{{ $translation->title }}">
                                        </div>
                                    @endforeach
                                </div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                            </div>

                            <!-- Thumbnail Swiper -->
                            <div class="swiper tour-gallery-swiper-thumbs">
                                <div class="swiper-wrapper" id="tourGallerySwiperThumbsWrapper">
                                    @foreach ($tour->media as $media)
                                        <div class="swiper-slide">
                                            <img src="{{ asset('storage/' . $media->path) }}"
                                                alt="{{ $translation->title }}">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tour Info -->
                    <section class="tour-info" aria-label="Tour details">
                        <div class="tour-info__item">
                            <div class="tour-info__icon" aria-hidden="true">
                                <i class="ph ph-clock"></i>
                            </div>
                            <div class="tour-info__label">{{ __('Duration') }}</div>
                            <div class="tour-info__value">
                                {{ $durationDays }} {{ __('Days') }}
                                @if ($durationNights > 0)
                                    <br>{{ $durationNights }} {{ __('Nights') }}
                                @endif
                            </div>
                        </div>
                        <div class="tour-info__item">
                            <div class="tour-info__icon" aria-hidden="true">
                                <i class="ph ph-map-pin"></i>
                            </div>
                            <div class="tour-info__label">{{ __('Destination') }}</div>
                            <div class="tour-info__value">
                                {{ $destinationTranslation->name ?? 'N/A' }}<br>{{ $countryTranslation->name ?? '' }}
                            </div>
                        </div>
                        <div class="tour-info__item">
                            <div class="tour-info__icon" aria-hidden="true">
                                <i class="ph ph-users"></i>
                            </div>
                            <div class="tour-info__label">{{ __('Group Size') }}</div>
                            <div class="tour-info__value">{{ $tour->min_group_size }}-{{ $tour->max_group_size }}
                                {{ __('People') }}
                            </div>
                        </div>
                        <div class="tour-info__item">
                            <div class="tour-info__icon" aria-hidden="true">
                                <i class="ph ph-tag"></i>
                            </div>
                            <div class="tour-info__label">{{ __('Category') }}</div>
                            <div class="tour-info__value">{{ $categoryTranslation->name ?? 'N/A' }}</div>
                        </div>
                    </section>

                    <!-- Tour Navigation -->
                    <nav class="tour-nav" role="navigation" aria-label="Tour sections">
                        <ul class="tour-nav__list">
                            <li class="tour-nav__item">
                                <a href="#description" class="tour-nav__link tour-nav__link--active">Description</a>
                            </li>
                            <li class="tour-nav__item">
                                <a href="#included" class="tour-nav__link">Included & Excluded</a>
                            </li>
                            <li class="tour-nav__item">
                                <a href="#itinerary" class="tour-nav__link">Itinerary</a>
                            </li>
                            <li class="tour-nav__item">
                                <a href="#pricing" class="tour-nav__link">Pricing</a>
                            </li>
                            <li class="tour-nav__item">
                                <a href="#reviews" class="tour-nav__link">Reviews</a>
                            </li>
                            <li class="tour-nav__item">
                                <a href="#also-liked" class="tour-nav__link">You Also Liked</a>
                            </li>
                        </ul>
                    </nav>

                    <!-- Tour Description -->
                    <section class="tour-content" id="description">
                        <p class="tour-description collapsed" id="tourDesc">
                            {!! $translation->long_description !!}
                        </p>
                        <button class="tour-read-more" id="readMoreBtn">{{ __('Read more') }}</button>
                    </section>

                    <!-- Included & Excluded -->
                    <section class="included-excluded" id="included">
                        @php
                            $highlights = $translation->highlights ?? [];
                            $included = array_filter($highlights, function ($item) {
                                return !isset($item['excluded']) || !$item['excluded'];
                            });
                            $excluded = array_filter($highlights, function ($item) {
                                return isset($item['excluded']) && $item['excluded'];
                            });
                        @endphp

                        @if (count($included) > 0)
                            <div class="included-excluded__section">
                                <h2 class="included-excluded__title">{{ __('Included') }}</h2>
                                <ul class="included-excluded__list">
                                    @foreach ($included as $item)
                                        <li class="included-excluded__item">
                                            <div class="included-excluded__icon included-excluded__icon--included"
                                                aria-hidden="true">
                                                <i class="ph ph-check"></i>
                                            </div>
                                            <span>{{ is_array($item) ? $item['item'] : $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (count($excluded) > 0)
                            <div class="included-excluded__section">
                                <h2 class="included-excluded__title">{{ __('Excluded') }}</h2>
                                <ul class="included-excluded__list">
                                    @foreach ($excluded as $item)
                                        <li class="included-excluded__item">
                                            <div class="included-excluded__icon included-excluded__icon--excluded"
                                                aria-hidden="true">
                                                <i class="ph ph-x"></i>
                                            </div>
                                            <span>{{ is_array($item) ? $item['item'] : $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </section>

                    <!-- Itinerary -->
                    <section class="itinerary" id="itinerary">
                        <h2 class="itinerary__title">{{ __('Itinerary') }}</h2>

                        @forelse($tour->itineraries as $itinerary)
                            <div class="itinerary__item">
                                <div class="itinerary__header">
                                    <div class="itinerary__day">
                                        @if ($tour->itineraries->count() > 1)
                                            <div class="itinerary__day-number">{{ $itinerary->day_number }}</div>
                                        @endif
                                        <h3 class="itinerary__day-title">
                                            @if ($tour->itineraries->count() > 1)
                                                {{ __('Day') }} {{ $itinerary->day_number }}:
                                            @endif
                                            {{ $itinerary->title }}
                                        </h3>
                                    </div>
                                    <i class="itinerary__toggle ph ph-caret-down" aria-hidden="true"></i>
                                </div>
                                <div class="itinerary__content-wrapper">
                                    <div class="itinerary__content">
                                        {!! $itinerary->content !!}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>{{ __('No itinerary available for this tour.') }}</p>
                        @endforelse
                    </section>

                    <!-- Pricing -->
                    <section class="pricing" id="pricing">
                        <h2 class="pricing__title">{{ __('Prices & Accommodation') }}</h2>

                        <div class="pricing__grid">
                            <div class="pricing__package">
                                <h3 class="pricing__package-title">{{ __('Starting Price') }}</h3>
                                <div class="pricing__option">
                                    <span class="pricing__room-type">{{ __('Per Person') }}</span>
                                    <span class="pricing__price">US$
                                        {{ number_format($tour->base_price_usd, 0) }}</span>
                                </div>
                            </div>

                            @if ($tour->extras->count() > 0)
                                <div class="pricing__package">
                                    <h3 class="pricing__package-title">{{ __('Optional Extras') }}</h3>
                                    @foreach ($tour->extras as $extra)
                                        <div class="pricing__option">
                                            <span class="pricing__room-type">{{ $extra->title }}</span>
                                            <span class="pricing__price">US$
                                                {{ number_format($extra->price_usd, 0) }}{{ $extra->per_person ? ' / ' . __('person') : '' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>

                    <!-- Accommodation -->
                    <section class="accommodation">
                        <h2 class="accommodation__title">{{ __('Accommodation') }}</h2>
                        <p>{{ __('Contact us for detailed accommodation information for this tour.') }}</p>
                    </section>

                    <!-- Important Links -->
                    {{-- <section class="important-links">
                        <h2 class="important-links__title">Important links</h2>
                        <div class="important-links__list">
                            <a href="#" class="important-links__item">Privacy</a>
                            <a href="#" class="important-links__item">Children Policy</a>
                            <a href="#" class="important-links__item">Flexible cancellation policy</a>
                            <a href="#" class="important-links__item">Deposit and Balance of Payment</a>
                            <a href="#" class="important-links__item">Tour Voucher</a>
                        </div>
                    </section> --}}


                </div>
                <!-- Sidebar -->
                @include('components.trip-form', ['currentTourId' => $tour->id])
            </div>
        </div>
    </main>

    <!-- Testimonial Section -->
    @include('home.components.testimonial', ['testimonials' => $testimonials])

    <!-- You Also Like -->
    <section class="also-liked" aria-labelledby="also-liked-heading" id="also-liked">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-heading__title">{{ __('You Also Like') }}</h2>
                <p class="section-heading__description">
                    {{ __('Discover more amazing tours similar to this one.') }}
                </p>
            </div>
            <div class="also-liked-grid">
                @forelse($relatedTours as $relatedTour)
                    @php
                        $relatedTranslation = $relatedTour->translations->first();
                        $relatedDestinationTranslation = $relatedTour->destination->translations->first();
                        $relatedFirstMedia = $relatedTour->media->first();
                        $relatedDurationNights = $relatedTour->duration_days > 0 ? $relatedTour->duration_days - 1 : 0;
                    @endphp
                    @if ($relatedTranslation)
                        <article class="tour-card">
                            @if ($relatedFirstMedia)
                                <div class="tour-card__image">
                                    <img src="{{ asset('storage/' . $relatedFirstMedia->path) }}"
                                        alt="{{ $relatedTranslation->title }}" loading="lazy">
                                    @if ($relatedTour->featured)
                                        <div class="tour-card__badge" aria-label="Featured">{{ __('Featured') }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                            <div class="tour-card__content">
                                <div class="tour-card__header">
                                    <div class="tour-card__location">
                                        <i class="ph ph-map-pin" aria-hidden="true"></i>
                                        {{ $relatedDestinationTranslation->name ?? 'N/A' }}
                                    </div>
                                    <div class="tour-card__rating"
                                        aria-label="Rating {{ $relatedTour->avg_rating }} out of 5">
                                        <i class="ph ph-star" aria-hidden="true"></i>
                                        {{ number_format($relatedTour->avg_rating, 1) }}
                                    </div>
                                </div>
                                <div class="tour-card__program">
                                    <i class="ph ph-clock" aria-hidden="true"></i>
                                    {{ $relatedTour->duration_days }} {{ __('Days') }} /
                                    {{ $relatedDurationNights }}
                                    {{ __('Nights') }}
                                </div>
                                <h3 class="tour-card__title">{{ $relatedTranslation->title }}</h3>
                                <p class="tour-card__description">
                                    {{ Str::limit($relatedTranslation->short_description, 100) }}
                                </p>
                                <div class="tour-card__footer">
                                    <div class="tour-card__price">
                                        <span class="tour-card__price-from">{{ __('from') }}</span>
                                        <span class="tour-card__price-unit">
                                            <span class="tour-card__price-currency">$</span>
                                            <span
                                                class="tour-card__price-number">{{ number_format($relatedTour->base_price_usd, 0) }}</span>
                                        </span>
                                    </div>
                                    <a href="{{ route('tours.show', ['locale' => app()->getLocale(), 'slug' => $relatedTranslation->slug]) }}"
                                        class="button button--primary button--small">{{ __('Book Now') }}</a>
                                </div>
                            </div>
                        </article>
                    @endif
                @empty
                    <p>{{ __('No related tours available.') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.7/swiper-bundle.min.js"></script>

    <script>
        // Pass tour gallery images to JavaScript
        window.tourGalleryImages = @json(
            $tour->media->map(function ($media) use ($translation) {
                return [
                    'src' => asset('storage/' . $media->path),
                    'alt' => $translation->title,
                ];
            }));
    </script>
</body>

</html>
