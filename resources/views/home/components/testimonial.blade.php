<!-- Testimonial Section -->
<section class="testimonial" aria-labelledby="testimonial-heading">
    <div class="container">
        <div class="section-heading">
            <h2 class="section-heading__title">Our Happy Traveller</h2>
            <p class="section-heading__description">
                Hear from travelers who trusted us to create unforgettable journeys and memories.
            </p>
        </div>
        <div class="swiper testimonial-swiper">
            <div class="swiper-wrapper">
                @forelse($testimonials as $testimonial)
                    <div class="swiper-slide">
                        <div class="testimonial__card">
                            <div class="testimonial__card--rating" aria-label="{{ $testimonial->rating }} star rating">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $testimonial->rating)
                                        <i class="ph ph-star" aria-hidden="true"></i>
                                    @else
                                        <i class="ph ph-star-light" aria-hidden="true"></i>
                                    @endif
                                @endfor
                            </div>

                            <h3 class="testimonial__card--subtitle">Amazing Experience</h3>

                            <blockquote class="testimonial__card--quote">
                                "{{ $testimonial->message }}"
                            </blockquote>

                            <div class="testimonial__card--author">
                                <div class="testimonial__card--avatar" aria-hidden="true">
                                    @if($testimonial->user_image_url)
                                        <img src="{{ $testimonial->user_image_url }}"
                                            alt="{{ $testimonial->user_name }} profile picture" loading="lazy">
                                    @else
                                        <img src="images/person.jpg" alt="{{ $testimonial->user_name }} profile picture"
                                            loading="lazy">
                                    @endif
                                </div>
                                <div class="testimonial__card--info">
                                    <cite class="testimonial__card--name">{{ $testimonial->user_name }}</cite>
                                    <p class="testimonial__card--location">{{ $testimonial->origin }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Fallback testimonial if no testimonials exist -->
                    <div class="swiper-slide">
                        <div class="testimonial__card">
                            <div class="testimonial__card--rating" aria-label="5 star rating">
                                <i class="ph ph-star" aria-hidden="true"></i>
                                <i class="ph ph-star" aria-hidden="true"></i>
                                <i class="ph ph-star" aria-hidden="true"></i>
                                <i class="ph ph-star" aria-hidden="true"></i>
                                <i class="ph ph-star" aria-hidden="true"></i>
                            </div>

                            <h3 class="testimonial__card--subtitle">Amazing Experience</h3>

                            <blockquote class="testimonial__card--quote">
                                "We are constantly working to provide the best travel experiences for our customers. Your
                                testimonial could be here!"
                            </blockquote>

                            <div class="testimonial__card--author">
                                <div class="testimonial__card--avatar" aria-hidden="true">
                                    <img src="images/person.jpg" alt="Customer profile picture" loading="lazy">
                                </div>
                                <div class="testimonial__card--info">
                                    <cite class="testimonial__card--name">Our Happy Customer</cite>
                                    <p class="testimonial__card--location">Worldwide</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination testimonial-pagination"></div>
        </div>

    </div>
</section>
