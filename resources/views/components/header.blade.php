<!-- Navigation Overlay -->
<div class="nav-overlay" id="navOverlay"></div>

<!-- Search overlay -->
<div class="search-overlay" id="searchOverlay">
    <div class="navsearch-container">
        <form id="searchForm" method="GET" action="{{ \App\Helpers\LocaleHelper::route('search') }}">
            <input type="text" id="searchInput" name="q" placeholder="{{ __('app.nav.search_placeholder') }}"
                required />
            <button type="submit">
                <i class="ph ph-magnifying-glass"></i>
            </button>
        </form>
    </div>
</div>

<!-- Top Header (Contact + Quick Links) -->
<header class="main-header">
    <div class="nav-action-container">
        <div class="nav-action container">
            <!-- Search button (in header) -->
            <button class="search-header-i" id="openSearch">
                <i class="ph ph-magnifying-glass"></i>
            </button>
            <div class="social-call">
                <a href="tel:+97126661363" class="nav-call">
                    <i class="ph ph-phone"></i> <span>+111 1 111 1111</span>
                </a>
                <!-- <div class="info-social">
                    <div class="social-links">
                        <a href="#"><i class="ph ph-facebook-logo"></i></a>
                        <a href="#"><i class="ph ph-twitter-logo"></i></a>
                        <a href="#"><i class="ph ph-linkedin-logo"></i></a>
                        <a href="#"><i class="ph ph-instagram-logo"></i></a>
                    </div>
                </div> -->
                <a href="{{ \App\Helpers\LocaleHelper::route('tailor-tour.index') }}"
                    class="button button--primary button--small">
                    {{ __('app.nav.tailor_tour') }}
                </a>
            </div>
        </div>
    </div>

    <nav class="main-nav container" aria-label="Main Navigation">
        <a href="{{ \App\Helpers\LocaleHelper::route('home') }}" class="logo" aria-label="الرئيسية">
            <img src="{{ asset('logo.png') }}" alt="Tour logo">
        </a>

        <div class="nav-menu" id="nav-menu">
            <ul class="nav-list">
                <!-- Header Links -->
                <ul class="inner-nav-list">
                    <li><a href="{{ \App\Helpers\LocaleHelper::route('home') }}"
                            class="nav-link">{{ __('app.nav.home') }}</a></li>
                    <li><a href="{{ \App\Helpers\LocaleHelper::route('why-us.index') }}"
                            class="nav-link">{{ __('app.nav.about_us') }}</a></li>
                    <!-- Dropdown for Destinations -->
                    <li class="dropdown-item dropdown-links">
                        <button class="nav-link link-arrow" aria-haspopup="true" aria-expanded="false">
                            {{ __('app.nav.destinations') }} <i class="ph ph-caret-down arrow"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-grid">
                            @foreach ($countryNames as $countryName)
                                <li>
                                    <a href="#" onclick="filterByCountry('{{ $countryName }}')"
                                        class="dropdown-sublink sub-nav-link">
                                        {{ $countryName }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    <form id="destinationFilterForm" method="GET" style="display: none;"
                        action="{{ \App\Helpers\LocaleHelper::route('tours.index') }}">
                        <input type="hidden" name="country" id="countryInput">
                    </form>
                    <li><a href="{{ \App\Helpers\LocaleHelper::route('contact.index') }}"
                            class="nav-link">{{ __('app.nav.contact_us') }}</a></li>
                    <li><a href="{{ \App\Helpers\LocaleHelper::route('blog.index') }}"
                            class="nav-link">{{ __('app.blogs') }}</a>
                    </li>
                </ul>
                <!-- Header Language & Currency -->
                <ul class="inner-nav-list">
                    <!-- Header Language -->
                    <li class="dropdown-item dropdown-language">
                        <!-- Current Language -->
                        <button class="nav-link link-arrow" aria-haspopup="true" aria-expanded="false">
                            {{ strtoupper(app()->getLocale()) }} <i class="ph ph-globe"></i> <i
                                class="ph ph-caret-down arrow"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-grid">
                            @foreach (\App\Helpers\LocaleHelper::getSupportedLocales() as $localeCode => $locale)
                                @if ($localeCode !== app()->getLocale())
                                    <li>
                                        <a href="{{ \App\Helpers\LocaleHelper::getLocalizedUrl($localeCode) }}"
                                            class="dropdown-sublink sub-nav-link">
                                            {{ $locale['name'] }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li>
                    <!-- Header Currency -->
                    <li class="dropdown-item dropdown-currency">
                        <!-- Current Currency -->
                        <button class="nav-link link-arrow" aria-haspopup="true" aria-expanded="false">
                            {{ session('currency', 'USD') }}
                            @if (session('currency', 'USD') === 'USD')
                                (US$)
                            @elseif(session('currency', 'USD') === 'EUR')
                                (€)
                            @elseif(session('currency', 'USD') === 'AUD')
                                (AU$)
                            @elseif(session('currency', 'USD') === 'CAD')
                                (C$)
                            @endif
                            <i class="ph ph-caret-down arrow"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-grid">
                            <li><a href="#" onclick="setCurrency('EUR')" class="dropdown-sublink sub-nav-link">EUR
                                    (€)</a></li>
                            <li><a href="#" onclick="setCurrency('AUD')" class="dropdown-sublink sub-nav-link">AUD
                                    (AU$)</a></li>
                            <li><a href="#" onclick="setCurrency('CAD')" class="dropdown-sublink sub-nav-link">CAD
                                    (C$)</a></li>
                            <li><a href="#" onclick="setCurrency('USD')" class="dropdown-sublink sub-nav-link">USD
                                    (US$)</a></li>
                        </ul>
                    </li>
                </ul>
            </ul>
        </div>

        <div class="header-action">
            <button class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation" aria-expanded="false"
                aria-controls="nav-menu">
                <i class="ph ph-list nav-burger"></i>
                <i class="ph ph-x nav-close"></i>
            </button>
        </div>
    </nav>
</header>

<script>
    function filterByCountry(country) {
        const form = document.getElementById('destinationFilterForm');
        const input = document.getElementById('countryInput');
        input.value = country;
        form.submit();
    }
</script>
