<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name').' — Belajar AI santai untuk usia 50+')</title>
    <meta name="description" content="@yield('description', 'Panduan sederhana memakai AI di HP untuk usia 50+: menulis, mencari informasi, merencanakan usaha, dan tetap aman dari penipuan.')">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="Belajar AI santai untuk usia 50+. Tidak ada kata terlambat.">
    <meta property="og:image" content="{{ asset('img/logo.png') }}">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800;900&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1">
    @stack('head')
</head>
<body>
<header class="site-header">
    <div class="wrap">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('img/favicon.png') }}" alt="" width="48" height="48">
            Teman Belajar AI
        </a>
        @yield('header-right')
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="wrap">
        <div>
            <strong>Teman Belajar AI</strong><br>
            Belajar AI santai untuk usia 50+.
        </div>
        <div class="footer-links">
            <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
            <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
            @if (config('ebook.contact_email'))
                <a href="mailto:{{ config('ebook.contact_email') }}">{{ config('ebook.contact_email') }}</a>
            @endif
            @if ($wa = \App\Support\Ebook::waNumber(config('ebook.contact_whatsapp')))
                <a href="https://wa.me/{{ $wa }}" rel="noopener">WhatsApp</a>
            @endif
        </div>
        <div>&copy; {{ date('Y') }} Teman Belajar AI</div>
    </div>
</footer>
</body>
</html>
