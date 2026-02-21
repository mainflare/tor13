// Tailor Tour - Step Process and Form Handling
document.addEventListener('DOMContentLoaded', function () {
    // Elements
    const destinationCards = document.querySelectorAll('.destination-card');
    const nextToStep2Btn = document.getElementById('nextToStep2');
    const backToStep1Btn = document.getElementById('backToStep1');
    const submitFormBtn = document.getElementById('submitForm');
    const travelForm = document.getElementById('travelForm');
    const step1Section = document.getElementById('step1');
    const step2Section = document.getElementById('step2');
    const destinationsInput = document.getElementById('destinations-value');
    const selectedDestinationsList = document.getElementById('selectedDestinationsList');
    const heroTitle = document.getElementById('hero-title');
    const heroDescription = document.getElementById('hero-description');

    // Step indicators
    const stepNumbers = document.querySelectorAll('.step-header__step-number');
    const stepLabels = document.querySelectorAll('.step-header__step-label');
    const progressBar = document.querySelector('.step-header__progress');

    // Track selected destinations
    let selectedDestinations = [];

    // Get query params from blade
    const queryParamsEl = document.getElementById('queryParams');
    const queryParams = queryParamsEl ? JSON.parse(queryParamsEl.textContent) : {};

    // Load countries into nationality and code dropdowns
    loadCountries();

    // Handle nationality change to auto-fill country code
    const nationalitySelect = document.getElementById('nationality');
    const codeSelect = document.getElementById('code');

    if (nationalitySelect && codeSelect) {
        nationalitySelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const phoneCode = selectedOption.dataset.phoneCode;
            if (phoneCode) {
                // Find and select the matching country code
                const codeOption = Array.from(codeSelect.options).find(
                    option => option.value === phoneCode
                );
                if (codeOption) {
                    codeSelect.value = phoneCode;
                }
            }
        });
    }

    async function loadCountries() {
        try {
            const response = await fetch(`/api/countries`);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const countries = await response.json();

            // Populate nationality dropdown
            const nationalitySelect = document.getElementById('nationality');
            if (nationalitySelect) {
                nationalitySelect.innerHTML = '<option value="">Select your Nationality *</option>';
                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.name;
                    option.textContent = `${country.flag} ${country.name}`;
                    option.dataset.phoneCode = country.phone_code;
                    nationalitySelect.appendChild(option);
                });
            }

            // Populate country code dropdown
            const codeSelect = document.getElementById('code');
            if (codeSelect) {
                codeSelect.innerHTML = '<option value="">Country Code *</option>';
                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.phone_code;
                    option.textContent = `${country.phone_code} (${country.name})`;
                    codeSelect.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading countries:', error);
        }
    }

    function handleUrlPreselection() {
        // Pre-select destination
        if (queryParams.destination) {
            const destinationSlug = queryParams.destination.toLowerCase().replace(/ /g, '-');
            const cardToSelect = document.querySelector(`.destination-card[data-destination="${destinationSlug}"]`);
            if (cardToSelect) {
                // Click to select the card (this will update selectedDestinations)
                cardToSelect.click();

                // Ensure next button is enabled and automatically proceed to step 2
                updateNextButtonState();
                // use a short timeout to allow any selection handlers to run first
                setTimeout(() => {
                    if (nextToStep2Btn && !nextToStep2Btn.disabled) {
                        nextToStep2Btn.click();
                    }
                }, 50);
            }
        }

        // Pre-fill date
        if (queryParams.date) {
            const fromDateInput = document.getElementById('from-date');
            if (fromDateInput) {
                fromDateInput.value = queryParams.date;
            }
        }
    }

    // Destination card selection handler - attach listeners once per card using an initialization guard
    destinationCards.forEach(card => {
        if (card.dataset.init === '1') return;

        card.addEventListener('click', function () {
            this.classList.toggle('destination-card--selected');
            const isSelected = this.classList.contains('destination-card--selected');
            this.setAttribute('aria-pressed', isSelected);

            const destinationSlug = this.dataset.destination;
            const destinationName = this.querySelector('.destination-card__title').textContent;

            if (isSelected) {
                // Add to selected destinations
                if (!selectedDestinations.find(d => d.slug === destinationSlug)) {
                    selectedDestinations.push({
                        slug: destinationSlug,
                        name: destinationName
                    });
                }
            } else {
                // Remove from selected destinations
                selectedDestinations = selectedDestinations.filter(d => d.slug !== destinationSlug);
            }

            // Update button state
            updateNextButtonState();
        });

        // Keyboard support
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });

        // Mark initialized so multiple script executions don't double-bind
        card.dataset.init = '1';
    });

    // Now that destination card listeners are attached, handle URL preselection so
    // any programmatic clicks trigger the handlers above (select + enable Next button)
    handleUrlPreselection();

    // Update next button state based on selection
    function updateNextButtonState() {
        if (selectedDestinations.length > 0) {
            nextToStep2Btn.disabled = false;
        } else {
            nextToStep2Btn.disabled = true;
        }
    }

    // Go to Step 2 (attach once)
    if (nextToStep2Btn && nextToStep2Btn.dataset.init !== '1') {
        nextToStep2Btn.addEventListener('click', function () {
            if (selectedDestinations.length === 0) return;

            // Update hidden input with selected destinations
            destinationsInput.value = selectedDestinations.map(d => d.name).join(', ');

            // Display selected destinations
            displaySelectedDestinations();

            // Transition to step 2
            goToStep(2);

            // Update hero text
            if (heroTitle) {
                heroTitle.textContent = 'Tell us about the travelers';
            }
            if (heroDescription) {
                heroDescription.textContent = 'Please provide your travel information and preferences';
            }

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        nextToStep2Btn.dataset.init = '1';
    }

    // Back to Step 1 (attach once)
    if (backToStep1Btn && backToStep1Btn.dataset.init !== '1') {
        backToStep1Btn.addEventListener('click', function () {
            goToStep(1);

            // Reset hero text
            if (heroTitle) {
                heroTitle.textContent = 'Where do you want to go?';
            }
            if (heroDescription) {
                heroDescription.textContent = 'You can choose more than one country to make your tour';
            }

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        backToStep1Btn.dataset.init = '1';
    }

    // Display selected destinations in step 2
    function displaySelectedDestinations() {
        selectedDestinationsList.innerHTML = '';

        selectedDestinations.forEach(destination => {
            const destItem = document.createElement('div');
            destItem.className = 'selected-destination-item';
            destItem.innerHTML = `
                <i class="ph ph-map-pin-fill"></i>
                <span>${destination.name}</span>
            `;
            selectedDestinationsList.appendChild(destItem);
        });

        // The destination dropdown already has all destinations from the blade template
        // Just select the first selected destination by default
        const destinationSelect = document.getElementById('destination');
        if (destinationSelect && selectedDestinations.length > 0) {
            const firstSelectedDestination = selectedDestinations[0];
            // Find the option that matches the first selected destination
            const optionToSelect = Array.from(destinationSelect.options).find(
                option => option.textContent.trim() === firstSelectedDestination.name.trim()
            );
            if (optionToSelect) {
                optionToSelect.selected = true;
            }
        }
    }

    // Step transition function
    function goToStep(stepNumber) {
        if (stepNumber === 1) {
            // Show step 1, hide step 2
            step1Section.classList.add('step-content--active');
            step1Section.style.display = 'block';
            step2Section.classList.remove('step-content--active');
            step2Section.style.display = 'none';

            // Update progress bar
            progressBar.setAttribute('aria-valuenow', '1');

            // Update step indicators
            updateStepIndicators(1, 2);
        } else if (stepNumber === 2) {
            // Show step 2, hide step 1
            step1Section.classList.remove('step-content--active');
            step1Section.style.display = 'none';
            step2Section.classList.add('step-content--active');
            step2Section.style.display = 'block';

            // Update progress bar
            progressBar.setAttribute('aria-valuenow', '2');

            // Update step indicators
            updateStepIndicators(2, 1);
        }
    }

    // Update step indicators
    function updateStepIndicators(activeStep, completedStep) {
        stepNumbers.forEach((num, index) => {
            const stepNum = index + 1;
            num.classList.remove('step-header__step-number--active', 'step-header__step-number--completed', 'step-header__step-number--inactive');
            stepLabels[index].classList.remove('step-header__step-label--active', 'step-header__step-label--completed', 'step-header__step-label--inactive');

            if (stepNum === activeStep) {
                num.classList.add('step-header__step-number--active');
                stepLabels[index].classList.add('step-header__step-label--active');
            } else if (stepNum < activeStep) {
                num.classList.add('step-header__step-number--completed');
                stepLabels[index].classList.add('step-header__step-label--completed');
            } else {
                num.classList.add('step-header__step-number--inactive');
                stepLabels[index].classList.add('step-header__step-label--inactive');
            }
        });
    }

    // Form submission handler (attach once)
    if (submitFormBtn && submitFormBtn.dataset.init !== '1') {
        submitFormBtn.addEventListener('click', async function (e) {
            e.preventDefault();

            const originalText = this.textContent;

            // Get form data
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                nationality: document.getElementById('nationality').value,
                phone: document.getElementById('code').value + document.getElementById('mobile').value,
                from_date: document.getElementById('from-date').value,
                to_date: document.getElementById('to-date').value,
                noOfAdults: parseInt(document.getElementById('adults-value').value),
                noOfChildren: parseInt(document.getElementById('children-value').value),
                noOfInfants: parseInt(document.getElementById('infants-value').value),
                budget: document.getElementById('budget').value || null,
                flight_offer: document.getElementById('flight-offer').checked,
                additional_info: document.getElementById('additional-info').value,
                destinations: selectedDestinations.map(d => d.name).join(', ')
            };

            // Disable submit button
            this.disabled = true;
            this.innerHTML = 'Submitting... <i class="ph ph-spinner ph-spin" aria-hidden="true"></i>';

            try {
                const response = await fetch(travelForm.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();

                if (result.success) {
                    const redirectTarget = normalizeRedirect(result.redirect_url);
                    if (redirectTarget) {
                        window.location.href = redirectTarget;
                        return;
                    }

                    // Show success message
                    showMessage(result.message, 'success');

                    // Reset to step 1 after a delay
                    setTimeout(() => {
                        // Reset form
                        travelForm.reset();

                        // Reset selected destinations
                        selectedDestinations = [];
                        destinationCards.forEach(card => {
                            card.classList.remove('destination-card--selected');
                            card.setAttribute('aria-pressed', 'false');
                        });

                        // Reset counters
                        document.getElementById('adults-value').value = '2';
                        document.getElementById('children-value').value = '0';
                        document.getElementById('infants-value').value = '0';
                        document.querySelector('[data-counter-value="adults"]').textContent = '2';
                        document.querySelector('[data-counter-value="children"]').textContent = '0';
                        document.querySelector('[data-counter-value="infants"]').textContent = '0';

                        // Re-initialize counter buttons
                        initializeCounterButtons();

                        // Go back to step 1
                        goToStep(1);

                        // Reset hero text
                        if (heroTitle) {
                            heroTitle.textContent = 'Where do you want to go?';
                        }
                        if (heroDescription) {
                            heroDescription.textContent = 'You can choose more than one country to make your tour';
                        }

                        // Scroll to top
                        window.scrollTo({ top: 0, behavior: 'smooth' });

                        // Re-enable submit button
                        submitFormBtn.disabled = false;
                        submitFormBtn.innerHTML = originalText;
                    }, 3000);
                } else {
                    // Show error messages
                    if (result.errors) {
                        const errorMessages = Object.values(result.errors).flat().join('\n');
                        showMessage(errorMessages, 'error');
                    } else {
                        showMessage(result.message || 'An error occurred. Please try again.', 'error');
                    }
                    // Re-enable submit button
                    this.disabled = false;
                    this.innerHTML = originalText;
                }
            } catch (error) {
                console.error('Error submitting form:', error);
                showMessage('An error occurred while submitting the form. Please try again.', 'error');
                // Re-enable submit button
                this.disabled = false;
                this.innerHTML = originalText;
            }
        });
        submitFormBtn.dataset.init = '1';
    }

    function normalizeRedirect(url) {
        if (!url) return '';
        try {
            const parsed = new URL(url, window.location.origin);
            if (parsed.pathname.startsWith('/en/')) {
                parsed.pathname = parsed.pathname.replace(/^\/en\//, '/');
            }
            return parsed.pathname + parsed.search + parsed.hash;
        } catch (e) {
            return url.replace(/^\/en\//, '/');
        }
    }

    function showMessage(message, type) {
        // Remove any existing messages
        const existingMessage = document.querySelector('.form-message');
        if (existingMessage) {
            existingMessage.remove();
        }

        // Create message element
        const messageDiv = document.createElement('div');
        messageDiv.className = `form-message form-message--${type}`;
        messageDiv.textContent = message;
        messageDiv.style.cssText = `
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 0.5rem;
            font-weight: 500;
            ${type === 'success'
                ? 'background-color: #d1fae5; color: #065f46; border: 1px solid #10b981;'
                : 'background-color: #fee2e2; color: #991b1b; border: 1px solid #ef4444;'}
        `;

        // Insert before step actions
        const stepActions = document.querySelector('#step2 .step-actions');
        stepActions.parentNode.insertBefore(messageDiv, stepActions);

        // Remove message after 5 seconds
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }

    // Counter functionality
    // Counter functionality - attach handlers once per button using dataset guard
    const counterButtons = document.querySelectorAll('[data-counter]');

    counterButtons.forEach(button => {
        if (button.dataset.init === '1') return;

        button.addEventListener('click', function () {
            const counter = this.dataset.counter;
            const action = this.dataset.action;
            const valueElement = document.querySelector(`[data-counter-value="${counter}"]`);
            const hiddenInput = document.getElementById(`${counter}-value`);
            const decreaseBtn = document.querySelector(`[data-counter="${counter}"][data-action="decrease"]`);

            let currentValue = parseInt(valueElement.textContent);

            if (action === 'increase') {
                currentValue++;
            } else if (action === 'decrease' && currentValue > 0) {
                currentValue--;
            }

            valueElement.textContent = currentValue;
            if (hiddenInput) {
                hiddenInput.value = currentValue;
            }

            // Disable decrease button if value is 0
            if (currentValue === 0) {
                decreaseBtn.disabled = true;
            } else {
                decreaseBtn.disabled = false;
            }
        });

        button.dataset.init = '1';
    });

    // Initialize counter buttons
    initializeCounterButtons();

    function initializeCounterButtons() {
        // Initialize decrease buttons for counters starting at 0
        document.querySelectorAll('[data-counter-value]').forEach(element => {
            const counter = element.dataset.counterValue || element.getAttribute('data-counter-value');
            const value = parseInt(element.textContent);
            const decreaseBtn = document.querySelector(`[data-counter="${counter}"][data-action="decrease"]`);

            if (value === 0 && decreaseBtn) {
                decreaseBtn.disabled = true;
            }
        });
    }
});
