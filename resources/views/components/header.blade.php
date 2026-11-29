<header class="site-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            {{-- VALRAD Logo --}}
            <a class="navbar-brand valrad-brand" href="{{ route('home') }}">
                <span class="brand-symbol">V</span>
                <span class="brand-name">VALRAD<span class="brand-dot">.</span></span>
            </a>

            {{-- Mobile menu button --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation"
                aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Navigation --}}
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            {{ __('Home') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portfolio.*') ? 'active' : '' }}"
                            href="{{ route('portfolio.index') }}">
                            {{ __('Portfolio') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">
                            {{ __('About') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#contact">
                            {{ __('Contact') }}
                        </a>
                    </li>

                    {{-- Admin --}}
                    @auth
                        <li class="nav-item">
                            <a class="nav-link admin-nav-link" href="{{ url('/admin') }}">
                                <span>⚙</span> {{ __('Admin panel link') }}
                            </a>
                        </li>
                    @endauth

                    {{-- Language switcher --}}
                    <li class="nav-item dropdown ms-lg-3 language-switcher">

                        @php
                            $locale = app()->getLocale();

                            $flags = [
                                'ru' => ['file' => 'ru.svg', 'label' => 'Русский'],
                                'ro' => ['file' => 'ro.svg', 'label' => 'Română'],
                                'en' => ['file' => 'en.svg', 'label' => 'English'],
                            ];

                            $currentFlag = $flags[$locale] ?? $flags['en'];

                            $currentRoute = request()->route();
                            $routeName = $currentRoute?->getName();

                            $routeParameters = $currentRoute?->parameters() ?? [];
                            $routeParameters['locale'] = $locale;
                        @endphp

                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <img src="{{ asset('images/flags/' . $currentFlag['file']) }}"
                                alt="{{ $currentFlag['label'] }}" class="language-flag">

                            {{ strtoupper($locale) }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-dark">

                            @foreach ($flags as $code => $flag)
                                @php
                                    $targetParameters = $routeParameters;
                                    $targetParameters['locale'] = $code;

                                    try {
                                        if ($routeName === 'portfolio.show' && isset($routeParameters['slug'])) {
                                            $currentTranslation = \App\Models\ProjectTranslation::where('locale', $locale)
                                                ->where('slug', $routeParameters['slug'])
                                                ->first();

                                            $targetTranslation = $currentTranslation
                                                ? \App\Models\ProjectTranslation::where('project_id', $currentTranslation->project_id)
                                                    ->where('locale', $code)
                                                    ->first()
                                                : null;

                                            $targetUrl = $targetTranslation
                                                ? route('portfolio.show', [
                                                    'locale' => $code,
                                                    'slug' => $targetTranslation->slug,
                                                ])
                                                : route('portfolio.index', ['locale' => $code]);

                                        } else {
                                            $targetUrl = $routeName
                                                ? route($routeName, $targetParameters)
                                                : url('/' . $code);
                                        }
                                    } catch (\Throwable $e) {
                                        $targetUrl = url('/' . $code);
                                    }
                                @endphp

                                <li>
                                    <a class="dropdown-item" href="{{ $targetUrl }}">
                                        <img src="{{ asset('images/flags/' . $flag['file']) }}" alt="{{ $flag['label'] }}"
                                            class="language-flag">
                                        {{ $flag['label'] }}
                                    </a>
                                </li>
                            @endforeach

                        </ul>
                    </li>

                    {{-- Contact button --}}
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('home') }}#contact" class="btn valrad-contact-btn">
                            {{ __('Contact') }}
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>