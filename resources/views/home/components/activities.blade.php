

<!-- Activities Section -->
{{-- <section class="activities" aria-labelledby="activities-heading">
    <div class="container">
        <div class="section-heading">
            <h2 class="section-heading__title">Activities</h2>
            <p class="section-heading__description">
                Discover things to do for every traveler — from relaxing getaways to thrilling adventures.
            </p>
        </div>
        <div class="activities__grid">
            @foreach ($activityCategories as $category)
                @php
                    $translation = $category->translate(app()->getLocale());
                    $image = $category->getFeaturedImage();
                    $name = $translation ? $translation->name : 'Activity';
                @endphp
                <div class="activity-card">
                    <a href="{{ route('blog.index', ['locale' => app()->getLocale(), 'category' => $category->id]) }}">
                        <div class="activity-card__image">
                            <img src="{{ $image ?? asset('images/activities1.jpg') }}" alt="{{ $name }}"
                                loading="lazy">
                        </div>
                        <div class="activity-card__content">
                            <h3 class="activity-card__title">{{ $name }}</h3>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section> --}}


{{-- <section class="activities" aria-labelledby="activities-heading">
    <div class="container">
        <div class="section-heading">
            <h2 id="activities-heading" class="section-heading__title">Activities</h2>
            <p class="section-heading__description">
                Discover things to do for every traveler — from relaxing getaways to thrilling adventures.
            </p>
        </div>
        <div class="activities__grid">
            <!-- Activity Card 1 -->
            <div class="activity-card">
                <a href="{{ route('blog.index', ['locale' => app()->getLocale()]) }}" aria-label="View Sightseeing activities">
                    <div class="activity-card__image">
                        <img src="{{ asset('images/activities1.webp') }}"
                             alt="Sightseeing"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='{{ asset('images/activities-bg.jpg') }}';">
                    </div>
                    <div class="activity-card__content">
                        <h3 class="activity-card__title">Sightseeing</h3>
                    </div>
                </a>
            </div>

            <!-- Activity Card 2 -->
            <div class="activity-card">
                <a href="{{ route('blog.index', ['locale' => app()->getLocale()]) }}" aria-label="View Adventure activities">
                    <div class="activity-card__image">
                        <img src="{{ asset('images/activities2.webp') }}"
                             alt="Adventure"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='{{ asset('images/activities-bg.jpg') }}';">
                    </div>
                    <div class="activity-card__content">
                        <h3 class="activity-card__title">Adventure</h3>
                    </div>
                </a>
            </div>

            <!-- Activity Card 3 -->
            <div class="activity-card">
                <a href="{{ route('blog.index', ['locale' => app()->getLocale()]) }}" aria-label="View Cultural activities">
                    <div class="activity-card__image">
                        <img src="{{ asset('images/activities3.webp') }}"
                             alt="Cultural"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='{{ asset('images/activities-bg.jpg') }}';">
                    </div>
                    <div class="activity-card__content">
                        <h3 class="activity-card__title">Cultural</h3>
                    </div>
                </a>
            </div>

            <!-- Activity Card 4 -->
            <div class="activity-card">
                <a href="{{ route('blog.index', ['locale' => app()->getLocale()]) }}" aria-label="View Relaxation activities">
                    <div class="activity-card__image">
                        <img src="{{ asset('images/activities4.webp') }}"
                             alt="Relaxation"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='{{ asset('images/activities-bg.jpg') }}';">
                    </div>
                    <div class="activity-card__content">
                        <h3 class="activity-card__title">Relaxation</h3>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section> --}}

<section class="customize-trip" aria-labelledby="customize-heading">
    <div class="container">
        <div class="customize-trip__content">

            <div class="customize-trip__cards">
                @if ($featuredCountries->count() >= 1)
                    <div class="customize-trip__one-image">
                        @php
                            $firstCountry = $featuredCountries->first();
                            $firstCountryName = $firstCountry->translated_name ?? $firstCountry->name;
                            $firstCountryImage = $firstCountry->media->first();
                        @endphp
                        <div class="customize-trip__card">
                            <img src="{{ $firstCountryImage ? asset('storage/' . $firstCountryImage->path) : asset('images/activities4.jpg') }}"
                                alt="{{ $firstCountryName }} destinations" loading="lazy">
                            <div class="customize-trip__card-overlay">
                                <span class="customize-trip__card-title">{{ $firstCountryName }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($featuredCountries->count() >= 2)
                    <div class="customize-trip__two-images">
                        @php
                            $secondCountry = $featuredCountries->get(1);
                            $secondCountryName = $secondCountry->translated_name ?? $secondCountry->name;
                            $secondCountryImage = $secondCountry->media->first();
                        @endphp
                        <div class="customize-trip__card">
                            <img src="{{ $secondCountryImage ? asset('storage/' . $secondCountryImage->path) : 'https://images.pexels.com/photos/1659438/pexels-photo-1659438.jpeg' }}"
                                alt="{{ $secondCountryName }} destinations" loading="lazy">
                            <div class="customize-trip__card-overlay">
                                <span class="customize-trip__card-title">{{ $secondCountryName }}</span>
                            </div>
                        </div>

                        @if ($featuredCountries->count() >= 3)
                            @php
                                $thirdCountry = $featuredCountries->get(2);
                                $thirdCountryName = $thirdCountry->translated_name ?? $thirdCountry->name;
                                $thirdCountryImage = $thirdCountry->media->first();
                            @endphp
                            <div class="customize-trip__card">
                                <img src="{{ $thirdCountryImage ? asset('storage/' . $thirdCountryImage->path) : 'https://images.pexels.com/photos/2070033/pexels-photo-2070033.jpeg' }}"
                                    alt="{{ $thirdCountryName }} destinations" loading="lazy">
                                <div class="customize-trip__card-overlay">
                                    <span class="customize-trip__card-title">{{ $thirdCountryName }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <div class="customize-trip__text">
                <h2 class="customize-trip__title" id="customize-heading">{{ __('app.customize_trip.title') }}</h2>
                <p class="customize-trip__description">
                    {{ __('app.customize_trip.description') }}
                </p>
                <a href="{{ route('tailor-tour.index', ['locale' => app()->getLocale()]) }}"
                    class="customize-trip__button button button--secondary">
                    {{ __('app.customize_trip.plan_trip_button') }}
                </a>
            </div>
        </div>
    </div>
</section>
