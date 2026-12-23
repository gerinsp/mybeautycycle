<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Panduan memilah kemasan skincare kosong, titik pengumpulan, dan program kemitraan My Beauty Cycle.">
    <meta name="theme-color" content="#f5f0e7">
    <title>@yield('title', 'My Beauty Cycle · Pengumpulan Kemasan Skincare')</title>
    <link rel="stylesheet" href="{{ asset('assets/site.css') . '?v=3' }}">
</head>
<body>
    <a class="skip" href="#main">Lewati ke konten</a>
    <header class="site-header">
        <div class="wrap site-nav">
            <x-brand />
            <nav aria-label="Menu utama">
                <a href="{{ route('home') }}#tentang">Tentang</a>
                <a href="{{ route('home') }}#cara-kerja">Cara kerja</a>
                <a href="{{ route('home') }}#lokasi">Lokasi</a>
                <a href="{{ route('home') }}#program">Program</a>
                <a href="{{ route('home') }}#hubungi">Kontak</a>
            </nav>
            @guest
                <a class="button button-small button-outline" href="{{ route('login') }}">Masuk <span aria-hidden="true">↗</span></a>
            @else
                @can('admin')
                    <a class="button button-small button-outline" href="{{ route('admin.dashboard') }}">Dashboard <span aria-hidden="true">↗</span></a>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="button button-small button-outline" type="submit">Keluar</button>
                    </form>
                @endcan
            @endguest
        </div>
    </header>
    <main id="main">@yield('content')</main>
    <footer class="site-footer">
        <div class="wrap footer-main">
            <div>
                <x-brand />
                <p>Konsep pengumpulan kemasan skincare dan perawatan diri.</p>
            </div>
            <div class="footer-links">
                <a href="#lokasi">Titik pengumpulan</a>
                <a href="#hubungi">Hubungi kami</a>
                <a href="{{ route('home', ['form' => 'mitra']) }}#hubungi">Ajukan kemitraan</a>
            </div>
        </div>
        <div class="wrap footer-bottom">
            <span>© {{ date('Y') }} My Beauty Cycle</span>
            <span>Prototipe ide bisnis. Lokasi dan jadwal bersifat contoh.</span>
        </div>
    </footer>
</body>
</html>
