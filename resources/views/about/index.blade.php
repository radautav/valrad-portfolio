@extends('layouts.app')

@section('title', __('About page title'))
@section('description', __('About page description'))
@section('og_image', asset('images/branding/valrad-og-image.png'))

@section('content')

    <section class="about-section">
        <div class="container">

            <div class="about-heading reveal">
                <span class="section-label">{{ __('Introduction') }}</span>

                <h1>{{ __('About heading') }}</h1>

                <p>
                    {{ __('About introduction') }}
                </p>
            </div>

            <div class="row align-items-center gx-4 gy-4">

                <div class="col-lg-5">
                    <div class="about-image reveal">
                        <div class="about-image-placeholder">
                            <span>&lt;/&gt;</span>
                            <p>{{ __('Developer') }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="about-content reveal">
                        <h2>{{ __('About greeting') }}</h2>

                        <p>{{ __('About text first') }}</p>

                        <p>{{ __('About text second') }}</p>

                        <p>{{ __('About text third') }}</p>

                        <div class="about-highlights">
                            <div>
                                <strong>01</strong>
                                <span>{{ __('Practical projects') }}</span>
                            </div>

                            <div>
                                <strong>02</strong>
                                <span>{{ __('Full Stack development') }}</span>
                            </div>

                            <div>
                                <strong>03</strong>
                                <span>{{ __('Continuous development') }}</span>
                            </div>
                        </div>

                        <div class="about-actions">
                            <a href="{{ route('home') }}#contact" class="btn btn-primary">
                                {{ __('Contact me') }}
                                <span aria-hidden="true">→</span>
                            </a>

                            <a href="{{ route('portfolio.index') }}" class="btn btn-outline-light">
                                {{ __('View projects') }}
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="skills-section">
        <div class="container">

            <div class="skills-heading reveal">
                <span class="section-label">{{ __('Technology stack') }}</span>
                <h2>{{ __('Technologies and tools') }}</h2>
                <p>{{ __('Technology description') }}</p>
            </div>

            <div class="row g-4">

                <div class="col-6 col-lg-3">
                    <div class="skill-card reveal reveal-delay-1">
                        <div class="skill-icon">PHP</div>
                        <h3>PHP</h3>
                        {{ __('Backend') }}
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="skill-card reveal reveal-delay-2">
                        <div class="skill-icon">L</div>
                        <h3>Laravel</h3>
                        {{ __('Backend framework') }}
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="skill-card reveal reveal-delay-3">
                        <div class="skill-icon">SQL</div>
                        <h3>MySQL</h3>
                        {{ __('Database') }}
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="skill-card reveal reveal-delay-4">
                        <div class="skill-icon">F</div>
                        <h3>Filament</h3>
                        {{ __('Admin panel') }}
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="skill-card reveal reveal-delay-1">
                        <div class="skill-icon">JS</div>
                        <h3>JavaScript</h3>
                        {{ __('Frontend') }}
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="skill-card reveal reveal-delay-2">
                        <div class="skill-icon">B</div>
                        <h3>Bootstrap</h3>
                        {{ __('UI framework') }}
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="skill-card reveal reveal-delay-3">
                        <div class="skill-icon">G</div>
                        <h3>Git</h3>
                        {{ __('Version control') }}
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="skill-card reveal reveal-delay-4">
                        <div class="skill-icon">HTML</div>
                        <h3>HTML & CSS</h3>
                        {{ __('Web structure design') }}
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="approach-section">
        <div class="container">

            <div class="skills-heading reveal">
                <span class="section-label">{{ __('My approach') }}</span>
                <h2>{{ __('How I work') }}</h2>
                <p>{{ __('Approach description') }}</p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="approach-card reveal reveal-delay-1">
                        <div class="approach-number">01</div>
                        <h3>{{ __('Analyze task') }}</h3>
                        <p>{{ __('Analyze task description') }}</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="approach-card reveal reveal-delay-2">
                        <div class="approach-number">02</div>
                        <h3>{{ __('Development') }}</h3>
                        <p>{{ __('Development description') }}</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="approach-card reveal reveal-delay-3">
                        <div class="approach-number">03</div>
                        <h3>{{ __('Testing') }}</h3>
                        <p>{{ __('Testing description') }}</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="approach-card reveal reveal-delay-4">
                        <div class="approach-number">04</div>
                        <h3>{{ __('Growth') }}</h3>
                        <p>{{ __('Growth description') }}</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection