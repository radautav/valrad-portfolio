@extends('layouts.app')

@section('title', $translation->seo_title ?: $translation->title)
@section('description', $translation->seo_description ?: $translation->short_description)

@if ($project->featured_image)
@section('og_image', asset('storage/' . $project->featured_image))
@endif

@section('content')

    <section class="portfolio-detail-header">
        <div class="container">

            <a href="{{ route('portfolio.index') }}" class="btn btn-outline-light mb-4">
                ← {{ __('My Portfolio') }}
            </a>

            <h1 class="display-4 fw-bold mb-3">
                {{ $translation->title }}
            </h1>

            <p class="lead text-secondary">
                {{ $translation->short_description }}
            </p>

        </div>
    </section>

    <main class="container pb-5">

        @if ($project->featured_image)
            <div class="project-detail-image mb-5">
                <img src="{{ asset('storage/' . $project->featured_image) }}" alt="{{ $translation->title }}">
            </div>
        @endif

        <div class="row g-5">

            <div class="col-lg-8">

                <article class="project-detail-content">

                    <h2 class="h3 fw-bold mb-4">
                        {{ $translation->title }}
                    </h2>

                    <div class="project-description">
                        {!! $translation->description !!}
                    </div>

                    @if (!empty($project->technologies))
                        <div class="project-technologies mt-5">

                            <h3 class="h4 fw-bold mb-4">
                                {{ __('Technologies used') }}
                            </h3>

                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($project->technologies as $technology)
                                    <span class="technology-badge">
                                        {{ $technology }}
                                    </span>
                                @endforeach
                            </div>

                        </div>
                    @endif

                </article>

            </div>

            <div class="col-lg-4">

                <aside class="project-detail-sidebar">

                    <h3 class="h5 fw-bold mb-4">
                        {{ __('Project links') }}
                    </h3>

                    @if ($project->project_url)
                        <a href="{{ $project->project_url }}" class="btn btn-primary w-100 mb-3" target="_blank"
                            rel="noopener noreferrer">
                            {{ __('View demo') }}
                        </a>
                    @endif

                    @if ($project->github_url)
                        <a href="{{ $project->github_url }}" class="btn btn-outline-light w-100 mb-3" target="_blank"
                            rel="noopener noreferrer">
                            {{ __('Source code') }}
                        </a>
                    @endif

                    @if ($project->figma_url)
                        <a href="{{ $project->figma_url }}" class="btn btn-outline-light w-100 mb-3" target="_blank"
                            rel="noopener noreferrer">
                            {{ __('Figma design') }}
                        </a>
                    @endif

                </aside>

            </div>

        </div>

    </main>

@endsection