<section class="destinations" aria-labelledby="destinations-heading">
    <div class="container">
        <div class="section-heading">
            <h2 class="section-heading__title">{{ __('app.destinations_section.heading') }}</h2>
            <p class="section-heading__description">
                {{ __('app.destinations_section.description') }}
            </p>
        </div>

        <div class="swiper destinations-swiper">
            <div class="swiper-wrapper">
                @foreach(collect($countries)->take(6) as $country)
                    <div class="swiper-slide">
                        <div class="destination-card">
                            <a href="{{ route('tours.index', ['locale' => app()->getLocale(), 'country' => $country->translated_name]) }}">
                                <div class="destination-card__package">
                                    {{ __('app.destinations_section.see_all_packages') }}
                                </div>
                                <div class="destination-card__image">
                                    @if($country->image_url)
                                        <img src="{{ $country->image_url }}" alt="{{ $country->translated_name }}" loading="lazy">
                                    @else
                                        <img src="https://images.pexels.com/photos/374870/pexels-photo-374870.jpeg"
                                            alt="{{ $country->translated_name }}" loading="lazy">
                                    @endif
                                </div>
                                <div class="destination-card__content">
                                    <h3 class="destination-card__title">{{ $country->translated_name }}</h3>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

    <div class="destinations__view-all">
        <a href="{{ route('tours.index', ['locale' => app()->getLocale()]) }}"
            class="button button--secondary">{{ __('app.destinations_section.view_all_destinations') }}</a>
    </div>
</section>
