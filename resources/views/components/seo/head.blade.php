<!-- Primary Meta Tags -->
@php
$fullTitle = $fullTitle ?? $title ?? 'GITA - Geographic Investment Tourism Analytics';
$siteName = $siteName ?? 'GITA';
$locale = $locale ?? 'id_ID';
@endphp
<title>{{ $fullTitle }}</title>
<meta name="title" content="{{ $fullTitle }}">
<meta name="description" content="{{ $description ?? '' }}">
<meta name="keywords" content="{{ $keywords ?? '' }}">
<meta name="author" content="GITA - Geographic Investment Tourism Analytics">
{{-- Halaman publik diindeks secara default; kirim :noindex="true" untuk mengecualikan satu halaman. --}}
<meta name="robots" content="{{ !empty($noindex) ? 'noindex, nofollow' : 'index, follow' }}">
<meta name="language" content="Indonesian">
<meta name="revisit-after" content="7 days">
<meta name="theme-color" content="#2E7D32">

<!-- Canonical URL -->
@if(!empty($canonical))
    <link rel="canonical" href="{{ $canonical }}">
@else
    <link rel="canonical" href="{{ url()->current() }}">
@endif

<!-- Open Graph / Facebook -->
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:url" content="{{ $ogUrl ?? url()->current() }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description ?? '' }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ $locale }}">
@if(!empty($ogImage))
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:secure_url" content="{{ $ogImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $fullTitle }}">
@endif

<!-- Twitter -->
<meta name="twitter:card" content="{{ $twitterCard ?? 'summary_large_image' }}">
<meta name="twitter:url" content="{{ $ogUrl ?? url()->current() }}">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description ?? '' }}">
@if(!empty($twitterSite))
    <meta name="twitter:site" content="{{ $twitterSite }}">
@endif
@if(!empty($twitterCreator))
    <meta name="twitter:creator" content="{{ $twitterCreator }}">
@endif
@if(!empty($ogImage))
    <meta name="twitter:image" content="{{ $ogImage }}">
    <meta name="twitter:image:alt" content="{{ $fullTitle }}">
@endif

<!-- Additional SEO Meta -->
<meta name="format-detection" content="telephone=no">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="{{ $siteName }}">
<meta name="application-name" content="{{ $siteName }}">
<meta name="msapplication-TileColor" content="#2E7D32">
<meta name="msapplication-tap-highlight" content="no">

<!-- Schema.org Structured Data -->
@if(!empty($schema))
    {!! $schema !!}
@endif
