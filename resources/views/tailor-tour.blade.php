@extends('layouts.base')

@section('title', __('Tailor Make Your Trip - Custom Travel Experience'))
@section('description',
    __('Create your perfect customized trip by selecting destinations and providing your travel
    preferences.'))

    @push('styles')
        @vite(['resources/css/tailor-tour.css'])
    @endpush

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <section class="section-hero" role="banner">
        <img src="{{ asset('images/dreams.jpg') }}" alt="{{ __('Tours Hero Image') }}">
        <div class="container">
            <div class="section-hero__content">
                <h1 class="section-hero__title" id="hero-title">{{ __('Where do you want to go?') }}</h1>
                <p class="section-hero__description" id="hero-description">
                    {{ __('You can choose more than one country to make your tour') }}
                </p>
            </div>
        </div>
    </section>

    <main class="step-process" role="main">
        <div class="container">
            <div class="step-process__container">
                <!-- Step Header -->
                <header class="step-header">
                    <div class="step-header__progress" role="progressbar" aria-valuenow="1" aria-valuemin="1"
                        aria-valuemax="2">
                        <div class="step-header__step" data-step="1">
                            <div class="step-header__step-number step-header__step-number--active">1</div>
                            <span
                                class="step-header__step-label step-header__step-label--active">{{ __('Destination') }}</span>
                        </div>
                        <div class="step-header__divider" aria-hidden="true"></div>
                        <div class="step-header__step" data-step="2">
                            <div class="step-header__step-number step-header__step-number--inactive">2</div>
                            <span
                                class="step-header__step-label step-header__step-label--inactive">{{ __('Information') }}</span>
                        </div>
                    </div>
                </header>

                <!-- Step 1: Destination Selection -->
                <section class="step-content step-content--active" id="step1"
                    aria-label="{{ __('Choose your destination') }}">
                    <div class="destination-grid">
                        @foreach ($destinations as $destination)
                            <div class="destination-card" tabindex="0" role="button" aria-pressed="false"
                                data-destination="{{ $destination->slug }}">
                                <div class="destination-card__image">
                                    <img src="{{ $destination->featured_image ?? 'https://via.placeholder.com/400x300' }}"
                                        alt="{{ $destination->name }}" loading="lazy">
                                </div>
                                <div class="destination-card__content">
                                    <h2 class="destination-card__title">{{ $destination->name }}</h2>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Step 1 Actions -->
                    <div class="step-actions">
                        <button type="button" class="button button--primary" id="nextToStep2" disabled>
                            {{ __('Continue to Next Step') }}
                            <i class="ph ph-arrow-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </section>

                <!-- Step 2: Travel Information Form -->
                <section class="step-content" id="step2" aria-label="{{ __('Travel information form') }}"
                    style="display: none;">
                    <!-- Selected Destinations Display -->
                    <div class="selected-destinations-section hidden">
                        <h3 class="selected-destinations-title">{{ __('Selected Destinations') }}</h3>
                        <div class="selected-destinations-list" id="selectedDestinationsList"></div>
                    </div>

                    <form class="travel-form" id="travelForm" role="form"
                        action="{{ route('tailor-tour.submit', ['locale' => app()->getLocale()]) }}" method="POST">
                        @csrf

                        <!-- Personal Information -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name" class="form-label form-label--required">{{ __('Name') }}</label>
                                <input type="text" id="name" name="name" class="form-input"
                                    placeholder="{{ __('Name') }}" value="{{ old('name') }}" required>
                                @error('name')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label form-label--required">{{ __('E-mail') }}</label>
                                <input type="email" id="email" name="email" class="form-input"
                                    placeholder="{{ __('E-mail') }}" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="nationality"
                                    class="form-label form-label--required">{{ __('Nationality') }}</label>
                                <select id="nationality" name="nationality" class="form-select" required>
                                    <option value="">{{ __('Select your Nationality') }}</option>
                                    <!-- Options will be populated by JavaScript -->
                                </select>
                                @error('nationality')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="code" class="form-label">{{ __('Code') }}</label>
                                <select id="code" name="code" class="form-select">
                                    <option value="">{{ __('Code') }}</option>
                                    <!-- Options will be populated by JavaScript -->
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="mobile" class="form-label form-label--required">{{ __('Mobile') }}</label>
                                <input type="tel" id="mobile" name="mobile" class="form-input"
                                    placeholder="{{ __('Mobile') }}" value="{{ old('mobile') }}" required>
                                @error('mobile')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Travel Dates -->
                            <div class="form-row" style="max-width: 20%;">
                                <div class="form-group">
                                    <label for="from-date"
                                        class="form-label form-label--required">{{ __('From') }}</label>
                                    <div class="date-input">
                                        <input type="date" id="from-date" name="from_date" class="form-input"
                                            value="{{ old('from_date') }}" required>
                                    </div>
                                    @error('from_date')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="to-date"
                                        class="form-label form-label--required">{{ __('To') }}</label>
                                    <div class="date-input">
                                        <input type="date" id="to-date" name="to_date" class="form-input"
                                            value="{{ old('to_date') }}" required>
                                    </div>
                                    @error('to_date')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <!-- Travelers Count and Budget -->
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">{{ __('Adults ( + 12 )') }}</label>
                                <div class="counter-group">
                                    <span class="counter-label">{{ __('Adults') }}</span>
                                    <div class="counter-controls">
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('Decrease adults') }}" data-counter="adults"
                                            data-action="decrease">
                                            <i class="ph ph-minus" aria-hidden="true"></i>
                                        </button>
                                        <span class="counter-value"
                                            data-counter-value="adults">{{ old('adults', 2) }}</span>
                                        <input type="hidden" name="adults" id="adults-value"
                                            value="{{ old('adults', 2) }}">
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('Increase adults') }}" data-counter="adults"
                                            data-action="increase">
                                            <i class="ph ph-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('Children * ( 2 to 11 )') }}</label>
                                <div class="counter-group">
                                    <span class="counter-label">{{ __('Children') }}</span>
                                    <div class="counter-controls">
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('Decrease children') }}" data-counter="children"
                                            data-action="decrease">
                                            <i class="ph ph-minus" aria-hidden="true"></i>
                                        </button>
                                        <span class="counter-value"
                                            data-counter-value="children">{{ old('children', 0) }}</span>
                                        <input type="hidden" name="children" id="children-value"
                                            value="{{ old('children', 0) }}">
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('Increase children') }}" data-counter="children"
                                            data-action="increase">
                                            <i class="ph ph-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('Infants ( 0 to 2 )') }}</label>
                                <div class="counter-group">
                                    <span class="counter-label">{{ __('Infants') }}</span>
                                    <div class="counter-controls">
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('Decrease infants') }}" data-counter="infants"
                                            data-action="decrease">
                                            <i class="ph ph-minus" aria-hidden="true"></i>
                                        </button>
                                        <span class="counter-value"
                                            data-counter-value="infants">{{ old('infants', 0) }}</span>
                                        <input type="hidden" name="infants" id="infants-value"
                                            value="{{ old('infants', 0) }}">
                                        <button type="button" class="counter-btn"
                                            aria-label="{{ __('Increase infants') }}" data-counter="infants"
                                            data-action="increase">
                                            <i class="ph ph-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="budget"
                                    class="form-label">{{ __('Your average budget per person') }}</label>
                                <select id="budget" name="budget" class="form-select">
                                    <option value="">{{ __('Budget*') }}</option>
                                    <option value="500-1000" {{ old('budget') == '500-1000' ? 'selected' : '' }}>$500 -
                                        $1,000</option>
                                    <option value="1000-2000" {{ old('budget') == '1000-2000' ? 'selected' : '' }}>$1,000
                                        - $2,000</option>
                                    <option value="2000-3000" {{ old('budget') == '2000-3000' ? 'selected' : '' }}>$2,000
                                        - $3,000</option>
                                    <option value="3000-5000" {{ old('budget') == '3000-5000' ? 'selected' : '' }}>$3,000
                                        - $5,000</option>
                                    <option value="5000-10000" {{ old('budget') == '5000-10000' ? 'selected' : '' }}>
                                        $5,000 - $10,000</option>
                                    <option value="10000+" {{ old('budget') == '10000+' ? 'selected' : '' }}>$10,000+
                                    </option>
                                </select>
                                <p class="budget-note">{{ __('Per person (international flights NOT included)') }}</p>
                            </div>
                        </div>

                        <!-- Flight Offer -->
                        <div class="checkbox-group">
                            <input type="checkbox" id="flight-offer" name="flight_offer" class="checkbox-input"
                                value="1" {{ old('flight_offer') ? 'checked' : '' }}>
                            <label for="flight-offer"
                                class="checkbox-label">{{ __('Add flight offer to your vacation package') }}</label>
                        </div>

                        <!-- Additional Information -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="additional-info" class="form-label">{{ __('Additional Info') }}</label>
                                <textarea id="additional-info" name="additional_info" class="form-textarea"
                                    placeholder="{{ __('Additional information might help us create a better package that meets your needs') }}">{{ old('additional_info') }}</textarea>
                                @error('additional_info')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Hidden field for selected destinations -->
                        <input type="hidden" name="destinations" id="destinations-value"
                            value="{{ old('destinations') }}">
                    </form>

                    <!-- Step 2 Actions -->
                    <div class="step-actions">
                        <button type="button" class="button button--secondary" id="backToStep1">
                            <i class="ph ph-arrow-left" aria-hidden="true"></i>
                            {{ __('Back to Destinations') }}
                        </button>
                        <button type="submit" class="button button--primary" id="submitForm">
                            {{ __('Submit Request') }}
                            <i class="ph ph-paper-plane" aria-hidden="true"></i>
                        </button>
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <!-- Pass query params to JS -->
    <script id="queryParams" type="application/json">@json($queryParams)</script>
    @vite(['resources/js/tailor-tour.js'])
@endpush
