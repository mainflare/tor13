@php
    $currentLocale = app()->getLocale();
    $locales = \App\Helpers\LocaleHelper::getSupportedLocales();
@endphp

<div class="locale-switcher">
    <div class="current-locale">
        <span>{{ $locales[$currentLocale]['flag'] ?? '🌐' }}
            {{ $locales[$currentLocale]['name'] ?? strtoupper($currentLocale) }}</span>
    </div>
    <div class="locale-options">
        @foreach ($locales as $code => $locale)
            @if ($code !== $currentLocale)
                <a href="{{ \App\Helpers\LocaleHelper::getLocalizedUrl($code) }}" class="locale-option">
                    {{ $locale['flag'] }} {{ $locale['name'] }}
                </a>
            @endif
        @endforeach
    </div>
</div>
