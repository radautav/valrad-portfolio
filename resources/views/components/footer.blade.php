<footer class="site-footer" id="contact">
    <div class="container">

        {{-- CALL TO ACTION --}}
        <div class="footer-content">

            <div class="footer-cta-text">
                <h2>
                    {{ __('Let’s create something amazing!') }}
                </h2>

                <p>
                    {{ __('I am open to interesting projects and collaboration.') }}
                </p>
            </div>

            <a href="mailto:info@valrad.net"
               class="btn-main footer-cta-button">
                {{ __('Contact me') }}
                <span aria-hidden="true">→</span>
            </a>

        </div>

        {{-- FOOTER MAIN --}}
        <div class="footer-main">

            <div class="row g-4">

                {{-- BRAND --}}
                <div class="col-lg-5 col-md-12">

                    <div class="footer-brand">

                        <a href="{{ route('home') }}"
                           class="footer-logo-link">

                            <img
                                src="{{ asset('images/branding/valrad/logo-dark.svg') }}"
                                alt="VALRAD"
                                class="footer-logo">

                        </a>

                        <p class="footer-slogan">
                            {{ __('Ideas into Digital Reality') }}
                        </p>

                        <p class="footer-description">
                            {{ __('Footer brand description') }}
                        </p>

                    </div>

                </div>

                {{-- NAVIGATION --}}
                <div class="col-lg-3 col-md-6">

                    <h3 class="footer-title">
                        {{ __('Navigation') }}
                    </h3>

                    <nav aria-label="{{ __('Footer navigation') }}">

                        <ul class="footer-nav">

                            <li>
                                <a href="{{ route('home') }}">
                                    {{ __('Home') }}
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('portfolio.index') }}">
                                    {{ __('Portfolio') }}
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('about') }}">
                                    {{ __('About me') }}
                                </a>
                            </li>

                            <li>
                                <a href="#contact">
                                    {{ __('Contacts') }}
                                </a>
                            </li>

                        </ul>

                    </nav>

                </div>

                {{-- CONTACT INFORMATION --}}
                <div class="col-lg-4 col-md-6">

                    <h3 class="footer-title">
                        {{ __('Contacts') }}
                    </h3>

                    <div class="footer-contacts">

                        <div class="footer-contact-item">

                            <span class="footer-contact-icon"
                                  aria-hidden="true">
                                ✉
                            </span>

                            <div>
                                <span class="footer-contact-label">
                                    {{ __('Email address') }}
                                </span>

                                <a href="mailto:info@valrad.net">
                                    info@valrad.net
                                </a>
                            </div>

                        </div>

                        <div class="footer-contact-item">

                            <span class="footer-contact-icon"
                                  aria-hidden="true">
                                ◎
                            </span>

                            <div>
                                <span class="footer-contact-label">
                                    {{ __('Location') }}
                                </span>

                                <span>
                                    {{ __('Republic of Moldova') }}
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- FOOTER BOTTOM --}}
        <div class="footer-bottom">

            <p>
                © {{ date('Y') }} VALRAD.
                {{ __('All rights reserved.') }}
            </p>

            <a href="#" class="footer-back-to-top">
                <span aria-hidden="true">↑</span>
                {{ __('Back to top') }}
            </a>

        </div>

    </div>
</footer>