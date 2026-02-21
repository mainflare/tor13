<!DOCTYPE html>
<html lang="{{ $locale }}">
@extends('layouts.base')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('app.contact_us_title') }}</title>
    <meta name="description" content="{{ __('app.contact_us_description') }}">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- CSS -->
    @vite(['resources/css/contact-us.css', 'resources/js/contact-form.js'])
</head>

<body>
    <section class="section-hero" role="banner">
        <img src="{{ asset('images/dreams.jpg') }}" alt="{{ __('app.tours_hero_image_alt') }}">
        <div class="container">
            <div class="section-hero__content">
                <h1 class="section-hero__title">{{ __('app.contact_us') }}</h1>
                <p class="section-hero__description">
                    {{ __('app.contact_us_hero_description') }}
                </p>
            </div>
        </div>
    </section>

    <main class="contact-us" role="main">
        <div class="container">
            <div class="contact-us__container">
                <p class="contact-us__intro">
                    {{ __('app.contact_us_intro') }}
                </p>

                <div class="contact-us__form-section">
                    <h2 class="contact-us__form-title">{{ __('app.join_us') }}</h2>
                    <p class="contact-us__form-subtitle">{{ __('app.join_us_subtitle') }}</p>

                    <form class="contact-form" role="form" aria-label="{{ __('app.contact_form_aria_label') }}"
                        action="/contact-form" method="POST">
                        @csrf
                        <!-- Name -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name"
                                    class="form-label form-label--required">{{ __('app.name') }}</label>
                                <input type="text" id="name" name="name" class="form-input"
                                    placeholder="{{ __('app.name_placeholder') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="email"
                                    class="form-label form-label--required">{{ __('app.email') }}</label>
                                <input type="email" id="email" name="email" class="form-input"
                                    placeholder="{{ __('app.email_placeholder') }}" required>
                            </div>
                        </div>


                        <!-- Email and Nationality -->
                        <div class="form-row form-row--two-cols">

                            <div class="form-group">
                                <label for="nationality"
                                    class="form-label form-label--required">{{ __('app.nationality') }}</label>
                                <select id="nationality" name="nationality" class="form-select" required>
                                    <option value="">{{ __('app.nationality_placeholder') }}</option>
                                </select>
                            </div>
                            <!-- Destination -->
                            <div class="form-group">
                                <label for="destination" class="form-label">{{ __('app.destination') }}</label>
                                <select id="destination" name="destination" class="form-select">
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->code }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Country Code and Phone -->
                        <div class="form-row form-row--two-cols">
                            <div class="form-group">
                                <label for="country-code"
                                    class="form-label form-label--required">{{ __('app.country_code') }}</label>
                                <select id="country-code" name="country_code" class="form-select" required>
                                    <option value="">{{ __('app.country_code_placeholder') }}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="phone" class="form-label">{{ __('app.phone') }}</label>
                                <input type="tel" id="phone" name="phone" class="form-input"
                                    placeholder="{{ __('app.phone_placeholder') }}" required>
                            </div>
                        </div>

                        <!-- Arrival and Departure -->
                        <div class="form-row form-row--two-cols">
                            <div class="form-group">
                                <label for="arrival" class="form-label">{{ __('app.departure') }}</label>
                                <div class="date-input">
                                    <input type="date" id="departure" name="departure_date" class="form-input"
                                        placeholder="{{ __('app.departure_placeholder') }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="departure" class="form-label">{{ __('app.arrival') }}</label>
                                <div class="date-input">
                                    <input type="date" id="arrival" name="arrival_date" class="form-input"
                                        placeholder="{{ __('app.arrival_placeholder') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Travelers Count -->
                        <div class="form-row form-row--three-cols">
                            <div class="form-group">
                                <label class="form-label">{{ __('app.no_of_adults') }}</label>
                                <div class="counter-group">
                                    <span class="counter-label">{{ __('app.adults') }}</span>
                                    <div class="counter-controls">
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('app.decrease_adults') }}" data-counter="adults"
                                            data-action="decrease">
                                            <i class="ph ph-minus" aria-hidden="true"></i>
                                        </button>
                                        <span class="counter-value" data-counter-value="adults">2</span>
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('app.increase_adults') }}" data-counter="adults"
                                            data-action="increase">
                                            <i class="ph ph-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('app.no_of_children') }}</label>
                                <div class="counter-group">
                                    <span class="counter-label">{{ __('app.children') }}</span>
                                    <div class="counter-controls">
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('app.decrease_children') }}" data-counter="children"
                                            data-action="decrease">
                                            <i class="ph ph-minus" aria-hidden="true"></i>
                                        </button>
                                        <span class="counter-value" data-counter-value="children">0</span>
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('app.increase_children') }}" data-counter="children"
                                            data-action="increase">
                                            <i class="ph ph-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('app.no_of_infants') }}</label>
                                <div class="counter-group">
                                    <span class="counter-label">{{ __('app.infants') }}</span>
                                    <div class="counter-controls">
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('app.decrease_infants') }}" data-counter="infants"
                                            data-action="decrease">
                                            <i class="ph ph-minus" aria-hidden="true"></i>
                                        </button>
                                        <span class="counter-value" data-counter-value="infants">0</span>
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('app.increase_infants') }}" data-counter="infants"
                                            data-action="increase">
                                            <i class="ph ph-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Flight Offer -->
                        <div class="checkbox-group">
                            <input type="checkbox" id="flight-offer" name="flight_offer" class="checkbox-input"
                                value="1">
                            <label for="flight-offer" class="checkbox-label">{{ __('app.flight_offer') }}</label>
                        </div>

                        <!-- Tour Requirements -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="requirements"
                                    class="form-label">{{ __('app.tour_requirements') }}</label>
                                <textarea id="requirements" name="message" class="form-textarea"
                                    placeholder="{{ __('app.tour_requirements_placeholder') }}"></textarea>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="button button--secondary">
                            {{ __('app.submit') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        </div>
    </main>
</body>

</html>

</form>
</div>
</div>
</div>
</main>

</body>

</html>
