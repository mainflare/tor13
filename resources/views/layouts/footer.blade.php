<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adventure Travel Experts - Discover Amazing Destinations</title>
    <meta name="description"
        content="The premier adventure travel experts with 40 years of experience. Discover amazing destinations worldwide with our trusted, sustainable travel solutions.">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- CSS -->
    @vite(['resources/css/footer.css'])
</head>

<body>



    <!-- Footer -->
    <footer class="footer" role="contentinfo">
        <div class="container">
            <div class="footer__content">
                <!-- Footer Logo -->
                <div class="footer__logo">
                    <div class="footer__logo-icon">
                        <span class="footer__logo-text">Sunraa TOURS</span>
                    </div>
                </div>

                <!-- Footer Navigation -->
                <nav class="footer__nav" role="navigation" aria-label="Footer navigation">
                    <div class="footer__nav-row">
                        <a href="{{ route('why-us.index', ['locale' => app()->getLocale()]) }}"
                            class="footer__nav-link">Why sunraa Tours</a>
                        <a href="" class="footer__nav-link">Privacy Policy</a>
                        <a href="{{ route('contact.index', ['locale' => app()->getLocale()]) }}"
                            class="footer__nav-link">Contact Us</a>
                    </div>

                </nav>

                <!-- ISO Certification -->
                <div class="footer__certification">
                    <div class="footer__iso-badge">
                        <img src="{{ asset('images/ISO.png') }}" alt="ISO Badge">
                    </div>
                </div>

                <!-- Social Media -->
                <div class="footer__social">
                    <a href="#" class="footer__social-link" aria-label="Facebook">
                        <i class="ph ph-facebook-logo" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="footer__social-link" aria-label="Twitter">
                        <i class="ph ph-x-logo" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="footer__social-link" aria-label="YouTube">
                        <i class="ph ph-youtube-logo" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="footer__social-link" aria-label="TikTok">
                        <i class="ph ph-tiktok-logo" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="footer__social-link" aria-label="Pinterest">
                        <i class="ph ph-pinterest-logo" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="footer__social-link" aria-label="Instagram">
                        <i class="ph ph-instagram-logo" aria-hidden="true"></i>
                    </a>
                </div>

                <!-- Copyright -->
                <div class="footer__copyright">
                    <p class="copyright">
                        Developed & Managed with-
                        © <span id="year"></span>
                        <span class="brand">
                            <a href="https://mainflare.com" target="_blank" rel="noopener">Mainflare</a>
                        </span>
                    </p>
                    <script>
                        document.getElementById("year").textContent = new Date().getFullYear();
                    </script>
                </div>
            </div>
        </div>


    </footer>
</body>

</html>
