<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- VALRAD Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/branding/valrad/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/branding/valrad/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/branding/valrad/apple-touch-icon.png') }}">
    <meta name="theme-color" content="#0B1F3B">

    <title>@yield('title', 'VALRAD | Ideas into Digital Reality')</title>

    <meta name="description"
        content="@yield('description', 'VALRAD — Web Development, Creative Design and Digital Products.')">
    <link rel="canonical" href="{{ url()->current() }}">
    @php
        $hreflangRoutes = [];

        $currentRoute = request()->route();
        $routeName = $currentRoute?->getName();
        $routeParameters = $currentRoute?->parameters() ?? [];

        foreach (['ru', 'ro', 'en'] as $language) {
            $parameters = $routeParameters;
            $parameters['locale'] = $language;

            if ($routeName === 'portfolio.show' && isset($routeParameters['slug'])) {
                $currentTranslation = \App\Models\ProjectTranslation::where('locale', app()->getLocale())
                    ->where('slug', $routeParameters['slug'])
                    ->first();

                $translation = $currentTranslation
                    ? \App\Models\ProjectTranslation::where('project_id', $currentTranslation->project_id)
                        ->where('locale', $language)
                        ->first()
                    : null;

                if ($translation) {
                    $hreflangRoutes[$language] = route('portfolio.show', [
                        'locale' => $language,
                        'slug' => $translation->slug,
                    ]);
                }
            } elseif ($routeName) {
                $hreflangRoutes[$language] = route($routeName, $parameters);
            }
        }
    @endphp

    @foreach ($hreflangRoutes as $language => $url)
        <link rel="alternate" hreflang="{{ $language }}" href="{{ $url }}">
    @endforeach

    <link rel="alternate" hreflang="x-default" href="{{ url('/ru') }}">
    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'VALRAD | Ideas into Digital Reality')">
    <meta property="og:description"
        content="@yield('description', 'VALRAD — Web Development, Creative Design and Digital Products.')">
    <meta property="og:url" content="{{ url()->current() }}">

    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'VALRAD | Ideas into Digital Reality')">
    <meta name="twitter:description"
        content="@yield('description', 'VALRAD — Web Development, Creative Design and Digital Products.')">

    @hasSection('og_image')
        <meta name="twitter:image" content="@yield('og_image')">
    @endif

    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>

<body>

    @include('components.header')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')

</body>

</html>