@php
    $locale = app()->getLocale();
    $topRatedTours = $topRatedTours ?? collect();
    $travelStyles = $travelStyles ?? collect();
    $popularDestinations = $popularDestinations ?? collect();
@endphp

<section class="discover-section" aria-labelledby="discover-country-title">
    <div class="container">
        <div class="section-heading">
            <h2 class="section-heading__title">Discover</h2>
            <p class="section-heading__description">
                {{ __('app.tours.discover_description', [], 'Explore our top tours, travel styles, and popular destinations') }}
            </p>
        </div>

        <div class="discover-section__swiper swiper" id="discoverCountrySwiper">
            <div class="swiper-wrapper">

                <!-- Card 1: Top Rated Tours -->
                @if($topRatedTours->isNotEmpty())
                    <article class="swiper-slide">
                        <div class="discover-country">
                            <h2 class="discover-country__title">Top Rated Tours</h2>
                            <ul class="discover-country__list">
                                @foreach($topRatedTours as $tour)
                                    @php
                                        $translation = $tour->translations->filter(function ($t) use ($locale) {
                                            return trim($t->locale) === $locale;
                                        })->first();
                                    @endphp
                                    @if($translation)
                                        <li class="discover-country__item">
                                            <a href="{{ route('tours.show', ['locale' => $locale, 'slug' => $translation->slug]) }}"
                                                class="discover-country__link">
                                                <span>{{ $translation->title }}</span>
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                            <a href="{{ route('tours.index', ['locale' => $locale, 'sort_by' => 'rating']) }}"
                                class="button button--secondary">See More</a>
                        </div>
                    </article>
                @endif

                <!-- Card 2: Travel Styles -->
                @if($travelStyles->isNotEmpty())
                    <article class="swiper-slide">
                        <div class="discover-country">
                            <h2 class="discover-country__title">Travel Styles</h2>
                            <ul class="discover-country__list">
                                @foreach($travelStyles as $style)
                                    @php
                                        $translation = $style->translations->filter(function ($t) use ($locale) {
                                            return trim($t->locale) === $locale;
                                        })->first();
                                    @endphp
                                    @if($translation)
                                        <li class="discover-country__item">
                                            <a href="{{ route('tours.index', ['locale' => $locale, 'category' => $translation->name]) }}"
                                                class="discover-country__link">
                                                <span>{{ $translation->name }}</span>
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                            <a href="{{ route('tours.index', ['locale' => $locale]) }}" class="button button--secondary">See
                                More</a>
                        </div>
                    </article>
                @endif

                <!-- Card 3: Popular Destinations -->
                @if($popularDestinations->isNotEmpty())
                    <article class="swiper-slide">
                        <div class="discover-country">
                            <h2 class="discover-country__title">Places to Visit</h2>
                            <ul class="discover-country__list">
                                @foreach($popularDestinations as $destination)
                                    @php
                                        $translation = $destination->translations->filter(function ($t) use ($locale) {
                                            return trim($t->locale) === $locale;
                                        })->first();
                                    @endphp
                                    @if($translation)
                                        <li class="discover-country__item">
                                            <a href="{{ route('tours.index', ['locale' => $locale, 'destination' => $translation->name]) }}"
                                                class="discover-country__link">
                                                <span>{{ $translation->name }}</span>
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                            <a href="{{ route('tours.index', ['locale' => $locale]) }}" class="button button--secondary">See
                                More</a>
                        </div>
                    </article>
                @endif

                <!-- Card 4: Blog Posts -->
                @if(isset($relatedBlogs) && $relatedBlogs->isNotEmpty())
                    <article class="swiper-slide">
                        <div class="discover-country">
                            <h2 class="discover-country__title">Inspiring Articles</h2>
                            <ul class="discover-country__list">
                                @foreach($relatedBlogs->take(6) as $blog)
                                    @php
                                        $translation = $blog->translate();
                                    @endphp
                                    @if($translation)
                                        <li class="discover-country__item">
                                            <a href="{{ route('blog.show', ['locale' => $locale, 'slug' => $translation->slug]) }}"
                                                class="discover-country__link">
                                                <span>{{ $translation->title }}</span>
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                            <a href="{{ route('blog.index', ['locale' => $locale]) }}" class="button button--secondary">See
                                More</a>
                        </div>
                    </article>
                @endif
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>