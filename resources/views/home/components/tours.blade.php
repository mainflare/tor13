<!-- Tours Section -->
<section class="tours" aria-labelledby="tours-heading" id="tours">
    <div class="container">
        <div class="tours-swiper-container">
            <div class="tours-swiper-container__content">
                <div class="section-heading">
                    <h2 class="section-heading__title">Trending Adventure Tours</h2>
                    <p class="section-heading__description">
                        Experience the thrill of a lifetime with our most popular adventure tours,
                        from rugged mountains to exotic escapes.
                    </p>
                </div>
                <button class="button button--primary">
                    Explore Tours
                </button>
            </div>
            <div class="swiper tours-swiper">
                <div class="swiper-wrapper">
                    @forelse($tours as $tour)
                        @php
                            $translation = $tour->translations->first();
                            $destinationTranslation = $tour->destination->translations->first();
                            $firstMedia = $tour->media->first();
                            $durationNights = $tour->duration_days > 0 ? $tour->duration_days - 1 : 0;
                        @endphp
                        <div class="swiper-slide">
                            <article class="tour-card">
                                <a href="{{ route('tours.show', ['locale' => app()->getLocale(), 'slug' => $translation->slug ?? $tour->id]) }}"
                                    class="tour-card__image">
                                    @if ($firstMedia)
                                        <img src="{{ asset('storage/' . $firstMedia->path) }}"
                                            alt="{{ $translation->title ?? 'Tour image' }}" loading="lazy">
                                    @else
                                        <img src="{{ asset('images/activities2.webp') }}"
                                            alt="{{ $translation->title ?? 'Tour image' }}" loading="lazy">
                                    @endif
                                </a>
                                <div class="tour-card__content">
                                    <div class="tour-card__header">
                                        <div class="tour-card__location">
                                            <i class="ph ph-map-pin" aria-hidden="true"></i>
                                            {{ Str::limit($destinationTranslation->name ?? ($tour->destination->country->name ?? 'Unknown'), 40) }}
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
                                    <h3 class="tour-card__title">
                                        <a
                                            href="{{ route('tours.show', ['locale' => app()->getLocale(), 'slug' => $translation->slug ?? $tour->id]) }}">
                                            {{ $translation->title ?? 'Untitled Tour' }}
                                        </a>
                                    </h3>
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
                                        <a href="{{ route('tours.show', ['locale' => app()->getLocale(), 'slug' => $translation->slug ?? $tour->id]) }}"
                                            class="button button--primary button--small">Book Now</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="swiper-slide">
                            <div class="no-tours">
                                <p>No featured tours available at the moment.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                <!-- Pagination -->
                <div class="swiper-pagination tours-pagination"></div>
            </div>
        </div>
    </div>
</section>
