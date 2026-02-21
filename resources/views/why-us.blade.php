<!DOCTYPE html>
<html lang="en" dir="ltr">
@extends('layouts.base')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@lang('app.why_us.title')</title>
    <meta name="description" content="@lang('app.why_us.meta_description')">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- CSS -->
    @vite('resources/css/why-sunraa-tours.css')
</head>

<body>
    <section class="section-hero" role="banner">
        <img src="{{ asset('images/dreams.jpg') }}" alt="@lang('app.why_us.hero_image_alt')">
        <div class="container">
            <div class="section-hero__content">
                <h1 class="section-hero__title">@lang('app.why_us.hero_title')</h1>
                <p class="section-hero__description">
                    @lang('app.why_us.hero_description')
                </p>
            </div>
        </div>
    </section>

    <main class="why-sunraa" role="main">
        <div class="container">
            <div class="why-sunraa__container">
                <div class="why-sunraa__stats">
                    <span class="why-sunraa__stat-number">@lang('app.why_us.stats_number')</span>
                    <span class="why-sunraa__stat-label">@lang('app.why_us.stats_label')</span>
                </div>

                <p class="why-sunraa__intro">
                    @lang('app.why_us.intro')
                </p>

                <div class="why-sunraa__content">
                    @foreach (range(1, 10) as $reasonNumber)
                        <div class="why-sunraa__reason">
                            <span class="why-sunraa__reason-number">{{ $reasonNumber }}</span>
                            <h2 class="why-sunraa__reason-title">@lang('app.why_us.reasons.' . $reasonNumber . '.title')</h2>
                            <div class="why-sunraa__reason-content">
                                <p class="why-sunraa__reason-paragraph">
                                    @switch($reasonNumber)
                                        @case(3)
                                            {!! str_replace(
                                                __('app.why_us.reasons.3.highlight'),
                                                '<span class="why-sunraa__highlight">' . __('app.why_us.reasons.3.highlight') . '</span>',
                                                __('app.why_us.reasons.' . $reasonNumber . '.content')
                                            ) !!}
                                            @break
                                        @case(6)
                                            {!! str_replace(
                                                __('app.why_us.reasons.6.highlight'),
                                                '<span class="why-sunraa__highlight">' . __('app.why_us.reasons.6.highlight') . '</span>',
                                                __('app.why_us.reasons.' . $reasonNumber . '.content')
                                            ) !!}
                                            @break
                                        @case(8)
                                            {!! str_replace(
                                                __('app.why_us.reasons.8.highlight'),
                                                '<span class="why-sunraa__highlight">' . __('app.why_us.reasons.8.highlight') . '</span>',
                                                __('app.why_us.reasons.' . $reasonNumber . '.content')
                                            ) !!}
                                            @break
                                        @case(9)
                                            {!! str_replace(
                                                __('app.why_us.reasons.9.emphasis'),
                                                '<span class="why-sunraa__emphasis">' . __('app.why_us.reasons.9.emphasis') . '</span>',
                                                __('app.why_us.reasons.' . $reasonNumber . '.content')
                                            ) !!}
                                            @break
                                        @case(10)
                                            @php
                                                $content = __('app.why_us.reasons.' . $reasonNumber . '.content');
                                                $content = str_replace(
                                                    __('app.why_us.reasons.10.highlight'),
                                                    '<span class="why-sunraa__highlight">' . __('app.why_us.reasons.10.highlight') . '</span>',
                                                    $content
                                                );
                                                $content = str_replace(
                                                    __('app.why_us.reasons.10.emphasis'),
                                                    '<span class="why-sunraa__emphasis">' . __('app.why_us.reasons.10.emphasis') . '</span>',
                                                    $content
                                                );
                                            @endphp
                                            {!! $content !!}
                                            @break
                                        @default
                                            @lang('app.why_us.reasons.' . $reasonNumber . '.content')
                                    @endswitch
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>
</body>

</html>
