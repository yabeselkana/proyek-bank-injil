@php
    $brand = $sections->get('brand');
    $contact = $sections->get('contact');
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#070f1c">
    <title>@yield('title', 'Dari Gelap Menuju Terang') · Proyek BANK Injil</title>
    <meta name="description" content="@yield('description', 'Mengenal Kristus, menghidupi Injil, dan membawa terang Kerajaan Allah melalui KPBI, PIPA, dan ABIM.')">
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('fonts/filament/filament/inter/index.css') }}">
    @vite(['resources/css/app.css', 'resources/css/experience.css', 'resources/css/narration.css', 'resources/css/motion.css', 'resources/css/inner-pages.css', 'resources/js/app.js'])
</head>
<body class="experience-site {{ request()->is('/') ? 'is-home' : 'is-inner' }}">
    <a class="skip-link" href="#main">Langsung ke konten</a>
    <div class="menu-backdrop" aria-hidden="true" hidden></div>
    <header class="site-header motion-header">
        <div class="nav-bar">
            <a class="brand header-hover" href="/" aria-label="Proyek BANK Injil — Beranda"><x-header-hover><img src="{{ \App\Support\SafeHtml::image($brand?->image) ?? asset('images/logo-pbi.png') }}" alt="{{ $brand?->title ?? 'Proyek BANK Injil' }}" width="175" height="71"></x-header-hover></a>
            <button class="menu-toggle header-hover" type="button" aria-label="Menu" aria-expanded="false" aria-controls="main-nav"><x-header-hover><span class="menu-lines" aria-hidden="true"><i></i><i></i></span><span class="menu-word">Menu</span></x-header-hover></button>
            <a class="header-portal header-hover" href="{{ auth()->check() ? '/peserta' : '/masuk' }}"><x-header-hover>{{ auth()->check() ? 'Peserta' : 'Masuk' }}</x-header-hover></a>
            <a class="header-start header-hover" href="/kpbi#formulir"><x-header-hover>Mulai di sini <span class="header-star" aria-hidden="true">✦</span></x-header-hover></a>
        </div>
            <nav id="main-nav" aria-label="Navigasi utama" data-lenis-prevent>
                @foreach(['/' => 'Beranda', '/about' => 'Tentang Kami', '/kpbi' => 'KPBI', '/pipa' => 'PIPA', '/abim' => 'ABIM', '/blog' => 'Kabar & Renungan'] as $url => $label)
                    <a href="{{ $url }}" @class(['nav-link', 'header-hover', 'active' => request()->getPathInfo() === $url]) @if(request()->getPathInfo() === $url) aria-current="page" @endif><x-header-hover>{{ $label }}</x-header-hover></a>
                @endforeach
                <a class="nav-link header-hover" href="{{ route('shop.index') }}" @if(request()->routeIs('shop.*')) aria-current="page" @endif><x-header-hover>Merchandise</x-header-hover></a>
                <a class="portal-link" href="{{ auth()->check() ? '/peserta' : '/masuk' }}"><x-pbi-icon name="user"/> {{ auth()->check() ? 'Ruang Peserta' : 'Masuk Peserta' }}</a>
            </nav>
    </header>
    <main id="main">@yield('content')</main>
    <footer class="site-footer">
        <div class="footer-motion-mark"><x-light-sculpture variant="blue" class="footer-sculpture"/><div class="footer-wordmark" aria-hidden="true">BANK<span>INJIL.</span></div></div>
        <div class="container footer-grid">
            <div class="footer-brand"><a class="brand" href="/"><img src="{{ \App\Support\SafeHtml::image($brand?->image) ?? asset('images/logo-pbi.png') }}" alt="Proyek BANK Injil" width="175" height="71" loading="lazy"></a><p>{{ $brand?->description ?? 'Gerakan pewartaan Kristus dan Kerajaan-Nya.' }}</p><span class="serif gold">{{ $brand?->eyebrow ?? 'Injil. Roh. Kerajaan.' }}</span></div>
            <div><h3>Jelajahi</h3><a href="/about">Tentang kami</a><a href="/kpbi">Kursus KPBI</a><a href="/pipa">Persekutuan PIPA</a><a href="/abim">Forum ABIM</a></div>
            <div><h3>Ambil bagian</h3><a href="/jadwal">Jadwal pertemuan</a><a href="/blog">Kabar & renungan</a><a href="{{ route('shop.index') }}">Merchandise</a><a href="/support">Dukung pelayanan</a><a href="/masuk">Portal peserta</a></div>
            <div><h3>{{ $contact?->title ?? 'Mari terhubung.' }}</h3><a href="{{ \App\Support\SafeHtml::url($contact?->button_url) }}" target="_blank" rel="noopener noreferrer">{{ $contact?->button_label ?? 'WhatsApp' }}</a>@foreach(['social-youtube', 'social-telegram'] as $key) @if($social = $sections->get($key))<a href="{{ \App\Support\SafeHtml::url($social->button_url) }}" target="_blank" rel="noopener noreferrer">{{ $social->title }}</a>@endif @endforeach<a href="/admin">Dashboard admin</a></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} {{ $brand?->title ?? 'PROYEK BANK INJIL' }}.</span><span>Dari hati yang diterangi, bagi dunia yang dikasihi.</span><a href="#main">Kembali ke atas ↑</a></div>
    </footer>
</body>
</html>
