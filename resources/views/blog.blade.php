@extends('layouts.base')

@section('title', $post->translate()?->seo_title ?? $post->translate()?->title ?? 'Blog Post')
@section('description', $post->translate()?->seo_description ?? $post->translate()?->excerpt ?? '')

@push('styles')
    @vite(['resources/css/single-blog.css'])
@endpush

@section('content')
    @php
        $translation = $post->translate();
        $category = $post->category?->translate();
    @endphp

    <!-- Section Hero -->
    <section class="section-hero" role="banner">
        <img src="{{ $post->getFeaturedImage() ?? asset('images/dreams.jpg') }}" alt="{{ $translation->title }}">
        <div class="container">
            <div class="section-hero__content">
                <h1 class="section-hero__title">{{ $translation->title }}</h1>
                @if($translation->excerpt)
                    <p class="section-hero__description">
                        {{ $translation->excerpt }}
                    </p>
                @endif
            </div>
        </div>
    </section>


    <!-- Article -->
    <main class="article-main" role="main">
        <div class="container">
            <div class="article-layout">
                <article class="article" role="article">
                    <header class="article__header">
                        @if($category)
                            <div class="article__category">
                                <span class="article__category-tag">{{ $category->name }}</span>
                            </div>
                        @endif
                        <h1 class="article__title">{{ $translation->title }}</h1>
                    </header>

                    @if($post->getFeaturedImage())
                        <div class="article__featured-image">
                            <img src="{{ $post->getFeaturedImage() }}" alt="{{ $translation->title }}" loading="lazy">
                        </div>
                    @endif

                    <div class="article__content">
                        {!! $translation->content !!}
                    </div>

                    <footer class="article__footer">
                        <div class="article__social-share">
                            <span class="article__share-label">Share this article:</span>
                            <div class="article__social-buttons">
                                <button class="article__social-button" aria-label="Share on Facebook">
                                    <i class="ph ph-facebook-logo" aria-hidden="true"></i>
                                </button>
                                <button class="article__social-button" aria-label="Share on Twitter">
                                    <i class="ph ph-twitter-logo" aria-hidden="true"></i>
                                </button>
                                <button class="article__social-button" aria-label="Share on LinkedIn">
                                    <i class="ph ph-linkedin-logo" aria-hidden="true"></i>
                                </button>
                                <button class="article__social-button" aria-label="Copy link">
                                    <i class="ph ph-link" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </footer>
                </article>
                @include('components.trip-form')
            </div>
        </div>
    </main>

    @if ($relatedPosts->isNotEmpty())
        <section class="blog-main related-blogs" role="main">
            <div class="container">
                <div class="section-heading">
                    <h2 class="section-heading__title">Related Blogs</h2>
                    <p class="section-heading__description">
                        Discover more articles related to {{ $translation->title }}
                    </p>
                </div>
                <div class="blog-grid">
                    @foreach($relatedPosts as $relatedPost)
                        @php
                            $relatedTranslation = $relatedPost->translate();
                            $relatedCategory = $relatedPost->category?->translate();
                        @endphp
                        @if($relatedTranslation)
                            <article class="blog-card">
                                <a
                                    href="{{ route('blog.show', ['locale' => app()->getLocale(), 'slug' => $relatedTranslation->slug]) }}">
                                    <div class="blog-card__image">
                                        <img src="{{ $relatedPost->getFeaturedImage() ?? asset('images/blog-food.jpg') }}"
                                            alt="{{ $relatedTranslation->title }}" loading="lazy">
                                        @if($relatedCategory)
                                            <div class="blog-card__category">
                                                <span class="blog-card__category-tag">{{ $relatedCategory->name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="blog-card__content">
                                        <div class="blog-card__meta">
                                            <time class="blog-card__date" datetime="{{ $relatedPost->published_at->format('Y-m-d') }}">
                                                {{ $relatedPost->published_at->format('F d, Y') }}
                                            </time>
                                            <span class="blog-card__read-time">{{ $relatedPost->getReadingTime() }} min read</span>
                                        </div>
                                        <h2 class="blog-card__title">
                                            {{ $relatedTranslation->title }}
                                        </h2>
                                        @if($relatedTranslation->excerpt)
                                            <p class="blog-card__excerpt">
                                                {{ $relatedTranslation->excerpt }}
                                            </p>
                                        @endif
                                        @if($relatedPost->author)
                                            <div class="blog-card__author">
                                                <img src="{{ asset('images/person.jpg') }}" alt="{{ $relatedPost->author->name }}"
                                                    class="blog-card__author-avatar" loading="lazy">
                                                <span class="blog-card__author-name">{{ $relatedPost->author->name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                            </article>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection



</html>