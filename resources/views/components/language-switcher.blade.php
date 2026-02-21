@php
    $locales = \App\Helpers\LocaleHelper::getSupportedLocales();
    $current = app()->getLocale();
@endphp
<div style="display: flex; gap: 8px; align-items: center;">
    @foreach ($locales as $code => $info)
        <a href="{{ \App\Helpers\LocaleHelper::getLocalizedUrl($code) }}"
            style="padding: 4px 12px; border-radius: 4px; text-decoration: none; border: 1px solid #ccc; background: {{ $current === $code ? '#007bff' : '#f0f0f0' }}; color: {{ $current === $code ? '#fff' : '#222' }}; font-weight: {{ $current === $code ? 'bold' : 'normal' }};">
            {{ $info['flag'] }} {{ $info['name'] }}
        </a>
    @endforeach
</div>
