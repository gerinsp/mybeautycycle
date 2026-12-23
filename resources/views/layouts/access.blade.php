<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $register ? 'Daftar' : 'Masuk' }} · My Beauty Cycle</title>
    <link rel="stylesheet" href="{{ asset('assets/site.css') . '?v=3' }}">
    @livewireStyles
</head>
<body class="access-page">
    <div class="access-photo">
        <x-brand />
        <p>Skincare habis.<br>Kemasan lanjut.</p>
    </div>
    <main class="access-main">
        <a class="text-link" href="{{ route('home') }}"><span aria-hidden="true">←</span> Kembali ke beranda</a>
        <div class="access-box">
            <nav class="switcher" aria-label="Akses akun">
                <a href="{{ route('login') }}" @unless ($register) aria-current="page" @endunless>Masuk</a>
                <a href="{{ route('register') }}" @if ($register) aria-current="page" @endif>Daftar</a>
            </nav>
            {{ $slot }}
        </div>
    </main>
    @livewireScripts
</body>
</html>
