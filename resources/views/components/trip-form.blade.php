<!-- Button Custmoize sidebar -->
<button class="customize-sidebar-mobile-toggle" id="customizeToggleBtn">
    Book Now
</button>
<!-- Overlays -->
<div class="customize-sidebar-overlay" id="customizeOverlay"></div>
<!-- Sidebar -->
<aside class="article-sidebar" role="complementary" aria-label="Related content">
    <!-- Custom tour -->
    <aside class="customize-sidebar">
        <h3 class="customize-sidebar__title">Customize Your Trip</h3>
        <form class="inquiry-form">
            @csrf
            <div class="form-group">
                <label class="form-group__label">Tour *</label>
                <select class="form-group__select" required name="tour" id="tour-select"
                    data-current-tour="{{ $currentTourId ?? '' }}">
                    <option value="">Select a tour</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-group__label">Name *</label>
                <input type="text" class="form-group__input" placeholder="Your name" required name="name">
            </div>

            <div class="form-group">
                <label class="form-group__label">Email *</label>
                <input type="email" class="form-group__input" placeholder="your@email.com" required name="email">
            </div>

            <div class="form-group">
                <label class="form-group__label">Nationality *</label>
                <select class="form-group__select" required name="nationality">
                    <option value="">Select nationality</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-group__label">Code *</label>
                <input type="text" class="form-group__input" placeholder="+1" required name="phone_code" readonly>
            </div>

            <div class="form-group">
                <label class="form-group__label">Phone *</label>
                <input type="tel" class="form-group__input" placeholder="Your phone number" required
                    name="phone_number">
            </div>

            <div class="form-group">
                <label class="form-group__label">No. of Adults (12+ years)</label>
                <div class="counter">
                    <span class="counter__label">Adults</span>
                    <div class="counter__controls">
                        <button type="button" class="counter__button customize-counter-btn" data-action="decrement"
                            data-target="customize-adults">
                            <i class="ph ph-minus"></i>
                        </button>
                        <span class="counter__value" id="customize-adults">2</span>
                        <button type="button" class="counter__button customize-counter-btn" data-action="increment"
                            data-target="customize-adults">
                            <i class="ph ph-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-group__label">No. of Children (2-11 years)</label>
                <div class="counter">
                    <span class="counter__label">Children</span>
                    <div class="counter__controls">
                        <button type="button" class="counter__button customize-counter-btn" data-action="decrement"
                            data-target="customize-children">
                            <i class="ph ph-minus"></i>
                        </button>
                        <span class="counter__value" id="customize-children">0</span>
                        <button type="button" class="counter__button customize-counter-btn" data-action="increment"
                            data-target="customize-children">
                            <i class="ph ph-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-group__label">No. of Infants (Under 2)</label>
                <div class="counter">
                    <span class="counter__label">Infants</span>
                    <div class="counter__controls">
                        <button type="button" class="counter__button customize-counter-btn" data-action="decrement"
                            data-target="customize-infants">
                            <i class="ph ph-minus"></i>
                        </button>
                        <span class="counter__value" id="customize-infants">0</span>
                        <button type="button" class="counter__button customize-counter-btn" data-action="increment"
                            data-target="customize-infants">
                            <i class="ph ph-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-group__label">Message</label>
                <textarea class="form-group__textarea" placeholder="Please advise your tour requirements..."
                    name="message"></textarea>
            </div>


            <button type="submit" class="button button--primary form-submit">Submit Inquiry</button>
        </form>
    </aside>
</aside>

<!-- Include the trip form JavaScript -->
@vite(['resources/js/trip-form.js'])
</aside>