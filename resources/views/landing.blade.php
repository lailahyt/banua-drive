<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
    <meta charset="utf-8">
    <script>document.documentElement.className = document.documentElement.className.replace('no-js', 'js');</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('banua.nama') }} - Sewa Mobil Banjarmasin, Lepas Kunci &amp; Dengan Driver</title>
    <meta name="description" content="{{ config('banua.deskripsi') }}">
    <meta name="theme-color" content="#0F4C5C">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Pratinjau saat dibagikan (WhatsApp, Facebook, X) --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ config('banua.nama') }}">
    <meta property="og:title" content="{{ config('banua.nama') }} - {{ config('banua.slogan') }}">
    <meta property="og:description" content="{{ config('banua.deskripsi') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ config('banua.nama') }}: sewa mobil lepas kunci dan dengan driver di Banjarmasin">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('banua.nama') }} - {{ config('banua.slogan') }}">
    <meta name="twitter:description" content="{{ config('banua.deskripsi') }}">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    {{-- Gambar hero dimuat paling awal karena itu yang pertama dilihat --}}
    <link rel="preload" as="image" href="{{ asset('images/hero-car.webp') }}" type="image/webp" fetchpriority="high">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
</head>
<body>
    <a class="visually-hidden-focusable bd-skip" href="#konten">Lewati ke konten utama</a>

    @include('partials.navbar')

    <main id="konten" tabindex="-1">
        @include('partials.hero')
        @include('partials.keunggulan')
        @include('partials.armada')
        @include('partials.wisata')
        @include('partials.syarat')
    </main>

    @include('partials.kontak')
    @include('partials.wa-float')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    <script src="{{ asset('js/landing.js') }}" defer></script>
</body>
</html>
