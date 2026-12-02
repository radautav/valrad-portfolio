@extends('layouts.app')

@section('title', __('Portfolio page title'))
@section('description', __('Portfolio page description'))
@section('og_image', asset('images/branding/valrad-og-image.png'))

@section('content')

    <section class="portfolio-header">
        <div class="container">
            <h1 class="display-4 fw-bold">{{ __('My Portfolio') }}</h1>
            <p class="lead text-secondary">
                {{ __('My projects, development and work') }}
            </p>
        </div>
    </section>

    <main class="container pb-5">
        <div class="row g-4">

            @forelse ($projects as $project)

                @php
                    $translation = $project->translations->firstWhere('locale', $locale)
                        ?? $project->translations->firstWhere('locale', 'ru')
                        ?? $project->translations->first();
                @endphp

                @if ($translation)
                    <div class="col-md-6 col-lg-4 reveal">
                        <article class="card project-card h-100 {{ $project->is_featured ? 'project-card-featured' : '' }}">

                            <div class="project-image-wrapper">

                                @if ($project->featured_image)
                                    <img src="{{ asset('storage/' . $project->featured_image) }}" class="project-image"
                                        alt="{{ $translation->title }}">
                                @else
                                    <div class="project-placeholder">
                                        {{ __('Project image') }}
                                    </div>
                                @endif

                                @if ($project->is_featured)
                                    <span class="featured-badge">
                                        <span class="featured-star" aria-hidden="true">★</span>
                                        {{ __('Featured project') }}
                                    </span>
                                @endif

                                <div class="project-image-overlay">
                                    <span>{{ $translation->title }}</span>
                                </div>

                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <h2 class="h4 fw-bold">
                                    <a href="{{ route('portfolio.show', [
                        'locale' => $translation->locale,
                        'slug' => $translation->slug
                    ])
                                                        }}" class="project-title-link">
                                        {{ $translation->title }}
                                    </a>
                                </h2>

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

                                    @if ($project->github_url)
                                        <a href="{{ $project->github_url }}" class="btn btn-outline-light" target="_blank"
                                            rel="noopener noreferrer">
                                            {{ __('Source code') }}
                                        </a>
                                    @endif

                                    @if ($project->figma_url)
                                        <a href="{{ $project->figma_url }}" class="btn btn-outline-light" target="_blank"
                                            rel="noopener noreferrer">
                                            {{ __('Figma design') }}
                                        </a>
                                    @endif

                                </div>
                            </div>

                        </article>
                    </div>
                @endif

            @empty
                <div class="col-12 text-center py-5">
                    <h2>{{ __('No published projects yet') }}</h2>
                    <p class="text-secondary">
                        {{ __('My work will appear here soon') }}
                    </p>

                </div>
            @endforelse

        </div>
    </main>

@endsection