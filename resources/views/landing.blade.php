<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
    <meta charset="utf-8">
    <script>document.documentElement.className = document.documentElement.className.replace('no-js', 'js');</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('banua.nama') }} - Sewa Mobil Banjarmasin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
</head>
<body>
    @include('partials.navbar')

    <main>
        @include('partials.hero')
        @include('partials.keunggulan')
        @include('partials.armada')
        @include('partials.wisata')
        @include('partials.syarat')
    </main>

    @include('partials.kontak')
    @include('partials.wa-float')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('js/landing.js') }}" defer></script>
</body>
</html>
