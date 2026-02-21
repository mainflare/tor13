@php
    $posts = $relatedBlogs ?? collect();
    $featuredPost = $posts->first();
    $sidebarPosts = $posts->skip(1)->take(3);
@endphp
@vite(['resources/css/blog.css'])
@if ($posts->isNotEmpty())
    <section class="blog-section">
        <div class="blog-section__container container">
            <div class="section-heading">
                <h2 class="section-heading__title">Featured Blogs</h2>
                <p class="section-heading__description">
                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aperiam, officiis! </p>
            </div>
            <div class="blog-section__layout home-blog-section">
                <!-- Featured Large Card (Left) -->
                @if ($featuredPost)
                    @php
                        $translation = $featuredPost->translate();
                        $category = $featuredPost->category?->translate();
                    @endphp
                    <div class="blog-section__featured">
                        <article class="blog-card blog-card--featured">
                            <a
                                href="{{ route('blog.show', ['locale' => app()->getLocale(), 'slug' => $translation->slug]) }}">
                                <div class="blog-card__image">
                                    <img src="{{ $featuredPost->getFeaturedImage() ?? asset('images/activities1.jpg') }}"
                                        alt="{{ $translation->title }}" loading="lazy">
                                    @if ($category)
                                        <div class="blog-card__category">
                                            <span class="blog-card__category-tag">{{ $category->name }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="blog-card__content">
                                    <div class="blog-card__meta">
                                        <time class="blog-card__date"
                                            datetime="{{ $featuredPost->published_at->format('Y-m-d') }}">
                                            {{ $featuredPost->published_at->format('F j, Y') }}
                                        </time>
                                        <span class="blog-card__read-time">{{ $featuredPost->getReadingTime() }} min
                                            read</span>
                                    </div>
                                    <h2 class="blog-card__title">
                                        {{ $translation->title }}
                                    </h2>
                                    @if ($translation->excerpt)
                                        <p class="blog-card__excerpt">
                                            {{ Str::limit($translation->excerpt, 200) }}
                                        </p>
                                    @endif
                                    @if ($featuredPost->author)
                                        <div class="blog-card__author">
                                            <img src="{{ asset('images/person.jpg') }}"
                                                alt="{{ $featuredPost->author->name }}"
                                                class="blog-card__author-avatar" loading="lazy">
                                            <span
                                                class="blog-card__author-name">{{ $featuredPost->author->name }}</span>
                                        </div>
                                    @endif
                                </div>
                            </a>
                        </article>
                    </div>
                @endif

                <!-- Sidebar Compact Cards (Right) -->
                @if ($sidebarPosts->isNotEmpty())
                    <div class="blog-section__sidebar">
                        @foreach ($sidebarPosts as $post)
                            @php
                                $translation = $post->translate();
                                $category = $post->category?->translate();
                            @endphp
                            <article class="blog-card blog-card--compact">
                                <a
                                    href="{{ route('blog.show', ['locale' => app()->getLocale(), 'slug' => $translation->slug]) }}">
                                    <div class="blog-card__image">
                                        <img src="{{ $post->getFeaturedImage() ?? asset('images/activities' . (($loop->index % 4) + 2) . '.jpg') }}"
                                            alt="{{ $translation->title }}" loading="lazy">
                                        @if ($category)
                                            <div class="blog-card__category">
                                                <span class="blog-card__category-tag">{{ $category->name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="blog-card__content">
                                        <div class="blog-card__meta">
                                            <time class="blog-card__date"
                                                datetime="{{ $post->published_at->format('Y-m-d') }}">
                                                {{ $post->published_at->format('M j, Y') }}
                                            </time>
                                            <span class="blog-card__read-time">{{ $post->getReadingTime() }} min</span>
                                        </div>
                                        <h2 class="blog-card__title">
                                            {{ $translation->title }}
                                        </h2>
                                        @if ($translation->excerpt)
                                            <p class="blog-card__excerpt">
                                                {{ Str::limit($translation->excerpt, 150) }}
                                            </p>
                                        @endif
                                        @if ($post->author)
                                            <div class="blog-card__author">
                                                <img src="{{ asset('images/person.jpg') }}"
                                                    alt="{{ $post->author->name }}" class="blog-card__author-avatar"
                                                    loading="lazy">
                                                <span class="blog-card__author-name">{{ $post->author->name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
