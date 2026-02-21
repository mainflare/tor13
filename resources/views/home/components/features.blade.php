<!-- Features Section -->
<section class="features" aria-labelledby="features-heading">
    <div class="container">
        <div>
        <div class="section-heading">
            <h2 class="section-heading__title">{{ __('app.features.heading') }}</h2>
            <p class="section-heading__description" id="features-experience">
                {{ __('app.features.description') }}
            </p>
        </div>
        {{-- <button class="button button--primary"></button> --}}
        </div>

        <div class="swiper featured-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="feature-card">
                        <div class="feature-card__image">
                            <img src="{{ asset('images/feature-one.jpg') }}" alt="feature image">
                        </div>
                        <div class="feature-card__content">
                            <div class="feature-card__icon" aria-hidden="true">
                                <i class="ph ph-trophy"></i>
                            </div>
                            <h3 class="feature-card__title">{{ __('app.features.years_experience_title') }}</h3>
                            <p class="feature-card__description">{{ __('app.features.years_experience_desc') }}</p>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="feature-card">
                        <div class="feature-card__image">
                            <img src="{{ asset('images/feature-two.jpg') }}" alt="feature image">
                        </div>
                        <div class="feature-card__content">
                            <div class="feature-card__icon" aria-hidden="true">
                                <i class="ph ph-shield-check"></i>
                            </div>
                            <h3 class="feature-card__title">{{ __('app.features.trusted_title') }}</h3>
                            <p class="feature-card__description">{{ __('app.features.trusted_desc') }}</p>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="feature-card">
                        <div class="feature-card__image">
                            <img src="{{ asset('images/feature-three.jpg') }}" alt="feature image">
                        </div>
                        <div class="feature-card__content">
                            <div class="feature-card__icon" aria-hidden="true">
                                <i class="ph ph-globe"></i>
                            </div>
                            <h3 class="feature-card__title">{{ __('app.features.worldwide_title') }}</h3>
                            <p class="feature-card__description">{{ __('app.features.worldwide_desc') }}</p>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="feature-card">
                        <div class="feature-card__image">
                            <img src="{{ asset('images/feature-four.jpg') }}" alt="feature image">
                        </div>
                        <div class="feature-card__content">
                            <div class="feature-card__icon" aria-hidden="true">
                                <i class="ph ph-leaf"></i>
                            </div>
                            <h3 class="feature-card__title">{{ __('app.features.sustainable_title') }}</h3>
                            <p class="feature-card__description">{{ __('app.features.sustainable_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination featured-pagination"></div>
        </div>
    </div>
    </div>
</section>
