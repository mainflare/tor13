<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
@extends('layouts.base')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
@section('title', __('app.search.title') . ' - ' . $query)

@vite(['resources/css/search.css'])
@section('content')
    <!-- Section Hero -->
    <section class="section-hero" role="banner">
        <img src="{{ asset('images/dreams.jpg') }}" alt="">
        <div class="container">
            <div class="section-hero__content">
                <h1 class="section-hero__title">{{ __('app.search.title') }}</h1>
                <p class="section-hero__description">
                    {{ __('app.search.results_for') }} "{{ $query }}"
                </p>
            </div>
        </div>
    </section>

    <section class="search-container search-results-container" aria-labelledby="search-heading">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-heading__title">{{ __('app.search.title') }}</h2>
                <p class="section-heading__description">
                    @if ($totalResults > 0)
                        {{ $totalResults }}
                        {{ $totalResults === 1 ? __('app.search.result_found') : __('app.search.results_found') }}
                    @else
                        {{ __('app.search.no_results') }}
                    @endif
                </p>
            </div>

            <div class="search__grid">
                @if ($totalResults > 0)
                    @foreach ($tours as $tour)
                        @php
                            $translation = $tour->translations->first();
                            $destinationTranslation = $tour->destination->translations->first();
                            $firstMedia = $tour->media->first();
                            $durationNights = $tour->duration_days > 0 ? $tour->duration_days - 1 : 0;
                        @endphp
                        <article class="tour-card" style="max-width: 400px; margin-left: 0;">
                            <div class="tour-card__image">
                                @if ($firstMedia)
                                    <img src="{{ asset('storage/' . $firstMedia->path) }}"
                                        alt="{{ $translation->title ?? 'Tour image' }}" loading="lazy">
                                @else
                                    <img src="{{ asset('images/activities2.jpg') }}"
                                        alt="{{ $translation->title ?? 'Tour image' }}" loading="lazy">
                                @endif
                            </div>
                            <div class="tour-card__content">
                                <div class="tour-card__header">
                                    <div class="tour-card__location">
                                        <i class="ph ph-map-pin" aria-hidden="true"></i>
                                        {{ $destinationTranslation->name ?? ($tour->destination->country->name ?? 'Unknown') }}
                                    </div>
                                    @if ($tour->avg_rating > 0)
                                        <div class="tour-card__rating"
                                            aria-label="Rating {{ number_format($tour->avg_rating, 1) }} out of 5">
                                            <i class="ph ph-star" aria-hidden="true"></i>
                                            {{ number_format($tour->avg_rating, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="tour-card__program">
                                    <i class="ph ph-clock" aria-hidden="true"></i>
                                    @if ($tour->duration_days >= 1)
                                        {{ intval($tour->duration_days) }}
                                        {{ intval($tour->duration_days) == 1 ? 'Day' : 'Days' }}
                                    @else
                                        {{ intval(round($tour->duration_days * 24)) }}
                                        {{ intval(round($tour->duration_days * 24)) == 1 ? 'Hour' : 'Hours' }}
                                    @endif
                                    @if ($durationNights > 0)
                                        / {{ intval($durationNights) }}
                                        {{ intval($durationNights) == 1 ? 'Night' : 'Nights' }}
                                    @endif
                                </div>
                                <h3 class="tour-card__title">{{ $translation->title ?? 'Untitled Tour' }}</h3>
                                <p class="tour-card__description">
                                    {{ Str::limit($translation->short_description ?? '', 100) }}
                                </p>
                                <div class="tour-card__footer">
                                    <div class="tour-card__price">
                                        <span class="tour-card__price-from">from</span>
                                        <span class="tour-card__price-unit">
                                            <span class="tour-card__price-currency">$</span>
                                            <span
                                                class="tour-card__price-number">{{ number_format($tour->base_price_usd, 0) }}</span>
                                        </span>
                                    </div>
                                    <a href="{{ route('tours.show', ['locale' => app()->getLocale(), 'slug' => $translation->slug ?? '#']) }}"
                                        class="button button--primary button--small">{{ __('app.search.view_details') }}</a>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    @foreach ($blogs as $post)
                        @php
                            $translation = $post->translate();
                            $category = $post->category?->translate();
                        @endphp
                        <article class="blog-card" style="max-width: 400px; margin-left: 0;">
                            <a
                                href="{{ route('blog.show', ['locale' => app()->getLocale(), 'slug' => $translation->slug]) }}">
                                <div class="blog-card__image">
                                    <img src="{{ $post->getFeaturedImage() ?? asset('images/activities' . (($loop->index % 4) + 1) . '.jpg') }}"
                                        alt="{{ $translation->title }}" loading="lazy">
                                    @if ($category)
                                        <div class="blog-card__category">
                                            <span class="blog-card__category-tag">{{ $category->name }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="blog-card__content">
                                    <div class="blog-card__meta">
                                        <time class="blog-card__date"
                                            datetime="{{ $post->published_at->format('Y-m-d') }}">
                                            {{ $post->published_at->format('F j, Y') }}
                                        </time>
                                        <span class="blog-card__read-time">{{ $post->getReadingTime() }} min read</span>
                                    </div>
                                    <h2 class="blog-card__title">
                                        {{ $translation->title }}
                                    </h2>
                                    @if ($translation->excerpt)
                                        <p class="blog-card__excerpt">
                                            {{ Str::limit($translation->excerpt, 150) }}
                                        </p>
                                    @endif
                                    @if ($post->author)
                                        <div class="blog-card__author">
                                            <img src="{{ asset('images/person.jpg') }}" alt="{{ $post->author->name }}"
                                                class="blog-card__author-avatar" loading="lazy">
                                            <span class="blog-card__author-name">{{ $post->author->name }}</span>
                                        </div>
                                    @endif
                                </div>
                            </a>
                        </article>
                    @endforeach
                @else
                    <p>{{ __('app.search.no_results') }}</p>
                @endif
            </div>
        </div>
    </section>


@endsection

</html>
