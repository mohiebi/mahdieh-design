@php
    $seo = $page['props']['seo'] ?? [];
    $seoLocale = $seo['locale'] ?? str_replace('_', '-', app()->getLocale());
    $seoTitle = $seo['title'] ?? 'Mahdieh Baghoolizadeh - Brand Identity Designer';
    $seoDescription = $seo['description'] ?? 'Brand identity, visual systems, and packaging design.';
    $seoImage = $seo['image'] ?? url('/og-image.png');
    $seoUrl = $seo['url'] ?? url()->current();
    $seoCanonical = $seo['canonical'] ?? $seoUrl;
    $seoRobots = $seo['robots'] ?? 'index, follow, max-image-preview:large';
    $seoType = $seo['type'] ?? 'website';
    $seoSiteName = $seo['siteName'] ?? 'Mahdieh Baghoolizadeh';
    $seoAlternates = $seo['alternates'] ?? [];
    $structuredData = $seo['structuredData'] ?? [];
@endphp
<!DOCTYPE html>
<html lang="{{ $seoLocale }}" dir="{{ $seoLocale === 'fa' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $seoTitle }}</title>
        <meta name="description" content="{{ $seoDescription }}">
        <meta name="robots" content="{{ $seoRobots }}">
        <link rel="canonical" href="{{ $seoCanonical }}">
        @foreach ($seoAlternates as $alternate)
            <link rel="alternate" hreflang="{{ $alternate['hreflang'] }}" href="{{ $alternate['url'] }}">
        @endforeach

        {{-- Open Graph --}}
        <meta property="og:type"        content="{{ $seoType }}">
        <meta property="og:site_name"   content="{{ $seoSiteName }}">
        <meta property="og:title"       content="{{ $seoTitle }}">
        <meta property="og:description" content="{{ $seoDescription }}">
        <meta property="og:image"       content="{{ $seoImage }}">
        @if (str_ends_with($seoImage, '/og-image.png'))
            <meta property="og:image:type"   content="image/png">
            <meta property="og:image:width"  content="1200">
            <meta property="og:image:height" content="630">
        @endif
        <meta property="og:url"         content="{{ $seoUrl }}">
        <meta property="og:locale"      content="{{ $seoLocale === 'de' ? 'de_DE' : 'en_US' }}">

        {{-- Twitter / X Card --}}
        <meta name="twitter:card"        content="summary_large_image">
        <meta name="twitter:title"       content="{{ $seoTitle }}">
        <meta name="twitter:description" content="{{ $seoDescription }}">
        <meta name="twitter:image"       content="{{ $seoImage }}">

        @foreach ($structuredData as $schema)
            <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach

        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx'])
        @inertiaHead
    </head>
    <body>
        @inertia
    </body>
</html>
