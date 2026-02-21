<!DOCTYPE html>
<html lang="en" dir="ltr">
@extends('layouts.base')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Blog - Adventure Travel Experts</title>
    <meta name="description"
        content="Discover amazing travel stories, destination guides, and adventure tips from our expert travel writers. Get inspired for your next journey.">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- css  -->
    @vite(['resources/css/app.css', 'resources/css/blog.css'])
</head>

<body>


    <!-- Section Hero -->
    <section class="section-hero" role="banner">
        <img src="{{ asset('images/dreams.jpg') }}" alt="">
        <div class="container">
            <div class="section-hero__content">
                <h1 class="section-hero__title">Travel Stories & Guides</h1>
                <p class="section-hero__description">
                    Discover amazing destinations, get travel tips, and find inspiration for your next adventure through
                    our
                    expert travel stories.
                </p>
            </div>
        </div>
    </section>

    <!-- Contrise -->
    <section class="countries" aria-labelledby="countries-heading">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-heading__title">Countries</h2>
                <p class="section-heading__description">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Neque ducimus pariatur nobis. Nisi, unde
                    illo!
                </p>
            </div>

            <div class="countries__grid">
                @forelse($countries as $country)
                    @php

                        $countryName =
                            $country->display_name ?? ($country->translated_name ?? ($country->name ?? 'Unknown'));

                        $countryImage = $country->media->first();
                    @endphp
                    <div class="country-card">
                        <a href="{{ \App\Helpers\LocaleHelper::route('blog.index', ['category' => $country->id]) }}">
                            <div class="country-card__image">
                                @if ($countryImage)
                                    <img src="{{ asset('storage/' . $countryImage->path) }}" alt="{{ $countryName }}"
                                        loading="lazy">
                                @else
                                    <img src="{{ asset('images/activities2.jpg') }}" alt="{{ $countryName }}"
                                        loading="lazy">
                                @endif
                            </div>
                            <div class="country-card__content">
                                <h3 class="country-card__title">{{ $countryName }}</h3>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="country-card">
                        <a href="#">
                            <div class="country-card__image">
                                <img src="{{ asset('images/activities2.jpg') }}" alt="New York City skyline"
                                    loading="lazy">
                            </div>
                            <div class="country-card__content">
                                <h3 class="country-card__title">New York</h3>
                            </div>
                        </a>
                    </div>
                @endforelse

            </div>

        </div>
    </section>

    <!-- interests Section -->
    <section class="interests" aria-labelledby="interests-heading">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-heading__title">Interests</h2>
                <p class="section-heading__description">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Neque ducimus pariatur nobis. Nisi, unde
                    illo!
                </p>
            </div>
            <div class="interests__grid">
                @forelse($interests as $interest)
                    @php
                        $interestTranslation = $interest->translate();
                        $interestImage = $interest->media->first();
                    @endphp
                    @if ($interestTranslation)
                        <div class="interest-card">
                            <a
                                href="{{ \App\Helpers\LocaleHelper::route('blog.index', ['category' => $interest->id]) }}">
                                <div class="interest-card__image">
                                    @if ($interestImage)
                                        <img src="{{ asset('storage/' . $interestImage->path) }}"
                                            alt="{{ $interestTranslation->name }}" loading="lazy">
                                    @else
                                        <img src="{{ asset('images/activities1.jpg') }}"
                                            alt="{{ $interestTranslation->name }}" loading="lazy">
                                    @endif
                                </div>
                                <div class="interest-card__content">
                                    <h3 class="interest-card__title">{{ $interestTranslation->name }}</h3>
                                </div>
                            </a>
                        </div>
                    @endif
                @empty
                    <div class="interest-card">
                        <a href="#">
                            <div class="interest-card__image">
                                <img src="{{ asset('images/activities1.jpg') }}" alt="City Tours" loading="lazy">
                            </div>
                            <div class="interest-card__content">
                                <h3 class="interest-card__title">City Tours</h3>
                            </div>
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Blog Categories -->
    <section class="blog-categories" aria-label="Blog categories">
        <div class="container">
            <div class="blog-categories__list">
                <a href="{{ \App\Helpers\LocaleHelper::route('blog.index') }}"
                    class="blog-categories__item {{ !request('category') ? 'blog-categories__item--active' : '' }}"
                    aria-pressed="{{ !request('category') ? 'true' : 'false' }}">
                    All Articles
                </a>
                @foreach ($blogCategories as $category)
                    @php
                        $catTranslation = $category->translate();
                    @endphp
                    @if ($catTranslation)
                        <a href="{{ \App\Helpers\LocaleHelper::route('blog.index', ['category' => $category->id]) }}"
                            class="blog-categories__item {{ request('category') == $category->id ? 'blog-categories__item--active' : '' }}"
                            aria-pressed="{{ request('category') == $category->id ? 'true' : 'false' }}">
                            {{ $catTranslation->name }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <!-- Blog Grid -->
    <main class="blog-main" role="main">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-heading__title">Blogs</h2>
                <p class="section-heading__description">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Neque ducimus pariatur nobis. Nisi, unde
                    illo!
                </p>
            </div>
            <div class="blog-grid">
                @forelse($posts as $post)
                    @php
                        $translation = $post->translate();
                        $categoryTranslation = $post->category?->translate();
                        $featuredImage = $post->media->first();
                        $readTime = ceil(str_word_count(strip_tags($translation->content ?? '')) / 200);
                    @endphp
                    @if ($translation)
                        <article class="blog-card">
                            <a
                                href="{{ \App\Helpers\LocaleHelper::route('blog.show', ['slug' => $translation->slug]) }}">
                                <div class="blog-card__image">
                                    @if ($featuredImage)
                                        <img src="{{ asset('storage/' . $featuredImage->path) }}"
                                            alt="{{ $translation->title }}" loading="lazy">
                                    @else
                                        <img src="{{ asset('images/blog-placeholder.jpg') }}"
                                            alt="{{ $translation->title }}" loading="lazy">
                                    @endif
                                    @if ($categoryTranslation)
                                        <div class="blog-card__category">
                                            <span
                                                class="blog-card__category-tag">{{ $categoryTranslation->name }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="blog-card__content">
                                    <div class="blog-card__meta">
                                        <time class="blog-card__date"
                                            datetime="{{ $post->published_at->format('Y-m-d') }}">
                                            {{ $post->published_at->format('F d, Y') }}
                                        </time>
                                        <span class="blog-card__read-time">{{ $readTime }} min read</span>
                                    </div>
                                    <h2 class="blog-card__title">
                                        {{ $translation->title }}
                                    </h2>
                                    <p class="blog-card__excerpt">
                                        {{ $translation->excerpt ?? Str::limit(strip_tags($translation->content), 150) }}
                                    </p>
                                    @if ($post->author)
                                        <div class="blog-card__author">
                                            <img src="{{ $post->author->avatar ?? asset('images/person.jpg') }}"
                                                alt="{{ $post->author->name }}" class="blog-card__author-avatar"
                                                loading="lazy">
                                            <span class="blog-card__author-name">{{ $post->author->name }}</span>
                                        </div>
                                    @endif
                                </div>
                            </a>
                        </article>
                    @endif
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500">No blog posts available at the moment.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($posts->hasPages())
                <nav class="blog-pagination" role="navigation" aria-label="Blog pagination">
                    <ul class="blog-pagination__list">
                        {{-- Previous Page Link --}}
                        @if ($posts->onFirstPage())
                            <li class="blog-pagination__item">
                                <button class="blog-pagination__link blog-pagination__link--disabled" disabled
                                    aria-label="Previous page">
                                    <i class="ph ph-caret-left" aria-hidden="true"></i>
                                </button>
                            </li>
                        @else
                            <li class="blog-pagination__item">
                                <a href="{{ $posts->previousPageUrl() }}" class="blog-pagination__link"
                                    aria-label="Previous page">
                                    <i class="ph ph-caret-left" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                            @if ($page == $posts->currentPage())
                                <li class="blog-pagination__item">
                                    <button class="blog-pagination__link blog-pagination__link--active"
                                        aria-current="page"
                                        aria-label="Page {{ $page }}">{{ $page }}</button>
                                </li>
                            @else
                                <li class="blog-pagination__item">
                                    <a href="{{ $url }}" class="blog-pagination__link"
                                        aria-label="Page {{ $page }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($posts->hasMorePages())
                            <li class="blog-pagination__item">
                                <a href="{{ $posts->nextPageUrl() }}" class="blog-pagination__link"
                                    aria-label="Next page">
                                    <i class="ph ph-caret-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @else
                            <li class="blog-pagination__item">
                                <button class="blog-pagination__link blog-pagination__link--disabled" disabled
                                    aria-label="Next page">
                                    <i class="ph ph-caret-right" aria-hidden="true"></i>
                                </button>
                            </li>
                        @endif
                    </ul>
                </nav>
            @endif
        </div>
    </main>

</body>

</html>
