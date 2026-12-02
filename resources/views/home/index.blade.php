@extends('layouts.app')

@section('title', __('Home page title'))
@section('description', __('VALRAD digital description'))
@section('og_image', asset('images/branding/valrad-og-image.png'))

@section('content')

    {{-- HERO SECTION --}}
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4 hero-row">

                <div class="col-lg-7">

                    <span class="hero-label">
                        <span class="status-dot"></span>
                        {{ __('Digital brand and development') }}
                    </span>

                    <h1 class="hero-title">
                        VALRAD
                        <br>
                        <span>{{ __('Ideas into Digital Reality') }}</span>
                    </h1>

                    <p class="hero-description">
                        {{ __('Hero commercial description') }}
                    </p>

                    <div class="hero-buttons">
                        <a href="#contact" class="btn-main">
                            {{ __('Contact me') }}
                            <span aria-hidden="true">→</span>
                        </a>

                        <a href="{{ route('portfolio.index') }}" class="btn-outline">
                            {{ __('View projects') }}
                            <span aria-hidden="true">↗</span>
                        </a>
                    </div>

                    <div class="hero-technologies">
                        <span>PHP</span>
                        <span>Laravel</span>
                        <span>MySQL</span>
                        <span>Bootstrap</span>
                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="hero-visual">
                        <div class="visual-glow"></div>

                        <div class="code-card">
                            <div class="code-header">
                                <span></span>
                                <span></span>
                                <span></span>
                                <small>valrad.php</small>
                            </div>

                            <div class="code-content">
                                <p><span class="code-purple">class</span> Valrad</p>
                                <p>{</p>

                                <p class="indent">
                                    <span class="code-blue">public</span> $brand =
                                    <span class="code-green">'VALRAD'</span>;
                                </p>

                                <p class="indent">
                                    <span class="code-blue">public</span> $focus = [
                                </p>

                                <p class="indent-2">
                                    <span class="code-green">'Development'</span>,
                                </p>

                                <p class="indent-2">
                                    <span class="code-green">'Design'</span>,
                                </p>

                                <p class="indent-2">
                                    <span class="code-green">'Digital Products'</span>
                                </p>

                                <p class="indent">];</p>
                                <p>}</p>
                            </div>

                            <div class="code-footer">
                                <span class="status-dot"></span>
                                {{ __('Building something great') }}
                            </div>
                        </div>

                        <div class="floating-badge badge-one">
                            <strong>PHP</strong>
                            <small>{{ __('Backend') }}</small>
                        </div>

                        <div class="floating-badge badge-two">
                            <strong>Laravel</strong>
                            <small>{{ __('Framework') }}</small>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- ABOUT PREVIEW --}}
    <section class="about-preview-section">
        <div class="container">
            <div class="row align-items-center gx-4 gy-5">

                <div class="col-lg-5">
                    <div class="about-visual">
                        <div class="about-visual-content">
                            <span class="about-code-symbol">&lt;/&gt;</span>
                            <h3>{{ __('Building ideas into reality') }}</h3>
                            <p>{{ __('Code Create Improve') }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <span class="section-label">{{ __('About me label') }}</span>

                    <h2 class="section-title">
                        {{ __('Hello I am Web Developer') }}
                    </h2>

                    <p class="about-description">
                        {{ __('About preview first') }}
                    </p>

                    <p class="about-description">
                        {{ __('About preview second') }}
                    </p>

                    <p class="about-description">
                        {{ __('About preview third') }}
                    </p>

                    <a href="{{ route('about') }}" class="btn btn-main mt-3">
                        {{ __('More about me') }} →
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- TECHNOLOGIES --}}
    <section class="technologies-section">
        <div class="container">

            <p class="section-eyebrow">{{ __('My technologies') }}</p>

            <div class="technology-list">
                <span>PHP</span>
                <span>Laravel</span>
                <span>MySQL</span>
                <span>Filament</span>
                <span>Bootstrap</span>
                <span>JavaScript</span>
            </div>

        </div>
    </section>

    {{-- FEATURED PROJECTS --}}
    <section class="featured-section">
        <div class="container">

            <div class="section-heading">
                <div>
                    <p class="section-eyebrow">
                        {{ __('Selected works') }}
                    </p>

                    <h2>{{ __('Featured projects') }}</h2>
                </div>

                <a href="{{ route('portfolio.index') }}" class="all-projects-link">
                    {{ __('All projects') }} ↗
                </a>
            </div>

            <div class="row g-4">

                @forelse ($projects as $project)

                    @php
                        $translation = $project->translations
                            ->firstWhere('locale', $locale)
                            ?? $project->translations->firstWhere('locale', 'ru')
                            ?? $project->translations->first();
                    @endphp

                    @if ($translation)

                            <div class="col-md-6 col-lg-4">

                                <article class="card project-card h-100 {{ $project->is_featured ? 'project-card-featured' : '' }}">

                                    <div class="project-image-wrapper">

                                        @if ($project->featured_image)
                                            <img src="{{ asset('storage/' . $project->featured_image) }}" class="project-image"
                                                alt="{{ $translation->title }}" loading="lazy" decoding="async">
                                        @else
                                            <div class="project-placeholder">
                                                {{ __('Project placeholder') }}
                                            </div>
                                        @endif

                                        @if ($project->is_featured)
                                            <span class="featured-badge">
                                                <span class="featured-star" aria-hidden="true">★</span>
                                                {{ __('Featured project') }}
                                            </span>
                                        @endif

                                    </div>

                                    <div class="card-body p-4 d-flex flex-column">

                                        <h3 class="h4 fw-bold">
                                            <a href="{{ route('portfolio.show', [
                            'locale' => $translation->locale,
                            'slug' => $translation->slug
                        ]) }}" class="project-title-link">
                                                {{ $translation->title }}
                                            </a>
                                        </h3>

                                        <p class="text-secondary">
                                            {{ $translation->short_description }}
                                        </p>

                                        @if (!empty($project->technologies))
                                            <div class="project-technologies">
                                                @foreach ($project->technologies as $technology)
                                                    <span>{{ $technology }}</span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="project-links d-flex flex-wrap gap-2 mt-auto pt-3">

                                            <a href="{{ route('portfolio.show', [
                            'locale' => $translation->locale,
                            'slug' => $translation->slug
                        ]) }}" class="btn btn-primary">
                                                {{ __('Project details') }}
                                            </a>

                                        </div>

                                    </div>

                                </article>

                            </div>

                    @endif

                @empty

                    <div class="col-12">
                        <p class="empty-projects">
                            {{ __('Featured projects coming soon') }}
                        </p>
                    </div>

                @endforelse

            </div>

        </div>
    </section>

@endsection