@props([
    'title' => 'slira.id — Micro-Site Builder Instan Indonesia',
    'description' => 'Buat halaman micro-site cepat untuk kartu nama sales, undangan pernikahan digital, links hub masjid & UMKM, menu kafe QR, CV freelancer, dan promo produk di slira.id.',
    'canonical' => null,
    'robots' => 'index, follow',
    'ogType' => 'website',
    'ogImage' => null,
])

@php
    $resolvedTitle = str_contains($title, 'slira.id') ? $title : $title . ' | slira.id';
    $resolvedDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', (string) $description)), 155);
    $resolvedCanonical = $canonical ?: url()->current();
    $resolvedImage = $ogImage ?: asset('images/og-default-slira.jpg');
@endphp

<title>{{ $resolvedTitle }}</title>
<meta name="description" content="{{ $resolvedDesc }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $resolvedCanonical }}">

<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="slira.id">
<meta property="og:locale" content="id_ID">
<meta property="og:url" content="{{ $resolvedCanonical }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $resolvedDesc }}">
<meta property="og:image" content="{{ $resolvedImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $title }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $resolvedDesc }}">
<meta name="twitter:image" content="{{ $resolvedImage }}">
