@extends('layouts.site')

@section('content')
@php
    $hero = $sections->get('hero');
    $about = $sections->get('about');
    $guide = $sections->get('guide');
@endphp
<section class="hero">
    <img class="hero-photo" src="{{ asset('assets/' . $hero->imageFile()) }}" alt=""
         width="1440" height="960" fetchpriority="high">
    <div class="wrap hero-layout">
        <div class="hero-copy">
            <p class="eyebrow"><span></span> Program pengumpulan kemasan</p>
            <h1>{{ $hero->title }}</h1>
            <p class="hero-description">{{ $hero->description }}</p>
            <div class="hero-actions">
                <a class="button button-light" href="#lokasi">{{ $hero->cta_label }} <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="#cara-kerja">Lihat cara kerja <span aria-hidden="true">↓</span></a>
            </div>
        </div>
    </div>
</section>
@if (session('notice') && ! request()->has('form'))
    <div class="wrap top-notice"><p class="notice" role="status">{{ session('notice') }}</p></div>
@endif

<section class="section wrap about" id="tentang">
    <div class="about-image">
        <img src="{{ asset('assets/pengumpulan.jpg') }}" width="1100" height="1100" loading="lazy"
             alt="Tangan memasukkan botol skincare kosong ke dalam kardus pengumpulan">
    </div>
    <div class="about-copy">
        <p class="eyebrow"><span></span> Tentang kami</p>
        <h2>{{ $about->title }}</h2>
        <p>{{ $about->description }}</p>
        <a class="text-link" href="{{ route('home', ['form' => 'mitra']) }}#hubungi">Peluang kemitraan <span aria-hidden="true">↗</span></a>
    </div>
</section>

<section class="section guide" id="cara-kerja">
    <div class="wrap">
        <div class="section-lead">
            <p class="eyebrow"><span></span> Cara kerja</p>
            <h2>{{ $guide->title }}</h2>
            <p>{{ $guide->description }}</p>
        </div>
        <ol class="steps">
            @foreach (['step-1', 'step-2', 'step-3'] as $key)
                @php($step = $sections->get($key))
                <li>
                    <span class="step-index" aria-hidden="true">{{ $loop->iteration }}</span>
                    <h3>{{ $step->title }}</h3>
                    <p>{{ $step->description }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section class="section wrap" id="lokasi">
    <div class="section-top">
        <div class="section-lead">
            <p class="eyebrow"><span></span> Titik pengumpulan</p>
            <h2>Cari tempat setor kemasan.</h2>
            <p>Cek jadwal dan jenis kemasan yang diterima di setiap lokasi.</p>
        </div>
        <form class="search-form" method="GET" action="{{ route('home') }}#lokasi" role="search">
            <label for="location-search">Cari kota atau nama lokasi</label>
            <div class="search-row">
                <input id="location-search" type="search" name="lokasi" maxlength="100" value="{{ $search }}" placeholder="Contoh: Bandung">
                <button class="button" type="submit">Cari</button>
            </div>
        </form>
    </div>
    @if ($search !== '')
        <p class="search-results">Hasil untuk “{{ $search }}” · {{ $points->count() }} lokasi
            <a href="{{ route('home') }}#lokasi">Hapus pencarian</a>
        </p>
    @endif
    <div class="card-grid">
        @forelse ($points as $point)
            <article class="location-card">
                <p class="item-label">{{ $point->city }}</p>
                <h3>{{ $point->name }}</h3>
                <p>{{ $point->address }}</p>
                <dl>
                    <div><dt>Jadwal</dt><dd>{{ $point->hours }}</dd></div>
                    <div><dt>Kemasan</dt><dd>{{ $point->packagingTypes->pluck('name')->implode(', ') }}</dd></div>
                </dl>
                @if ($point->notes)
                    <p class="small-note">{{ $point->notes }}</p>
                @endif
            </article>
        @empty
            <p class="empty">Belum ada titik pengumpulan yang sesuai.</p>
        @endforelse
    </div>
</section>

<section class="section programs" id="program">
    <div class="wrap">
        <div class="section-lead">
            <p class="eyebrow"><span></span> Program &amp; kampanye</p>
            <h2>Ikut atau mulai program bersama.</h2>
        </div>
        <div class="card-grid">
            @forelse ($campaigns as $campaign)
                <article class="program-card">
                    <p class="item-label">{{ $campaign->category }}</p>
                    <h3>{{ $campaign->title }}</h3>
                    <p>{{ $campaign->description }}</p>
                    @if ($campaign->starts_on)
                        <p class="small-note">{{ $campaign->starts_on->translatedFormat('j F Y') }}@if ($campaign->ends_on) – {{ $campaign->ends_on->translatedFormat('j F Y') }}@endif</p>
                    @else
                        <p class="small-note">Jadwal akan diumumkan</p>
                    @endif
                    <a class="text-link" href="{{ route('home', ['form' => 'mitra', 'program' => $campaign->id]) }}#hubungi">Ajukan kerja sama <span aria-hidden="true">↗</span></a>
                </article>
            @empty
                <p class="empty">Belum ada program yang diumumkan.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="section wrap contact" id="hubungi">
    <div class="section-lead">
        <p class="eyebrow"><span></span> Kontak &amp; kemitraan</p>
        <h2>Ada pertanyaan atau ide kerja sama?</h2>
        <p>Kirim pesan untuk bertanya tentang pengumpulan kemasan, mengusulkan lokasi, atau membahas program dengan tim My Beauty Cycle.</p>
        <p class="small-note">Kontak contoh: halo@mybeautycycle.example</p>
    </div>
    <div class="form-panel">
        <nav class="switcher" aria-label="Jenis formulir">
            <a href="{{ route('home', ['form' => 'kontak']) }}#hubungi" @if ($form === 'kontak') aria-current="page" @endif>Pesan kontak</a>
            <a href="{{ route('home', ['form' => 'mitra']) }}#hubungi" @if ($form === 'mitra') aria-current="page" @endif>Ajukan kemitraan</a>
        </nav>
        @if (session('notice') && request()->has('form'))
            <p class="notice" role="status">{{ session('notice') }}</p>
        @endif
        @if ($errors->getBag($form)->any())
            <ul class="error-box" role="alert">
                @foreach ($errors->getBag($form)->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form class="form-grid" method="POST" action="{{ route('inquiries.store') }}">
            @csrf
            <input type="hidden" name="type" value="{{ $form }}">
            <label>Nama
                <input name="name" autocomplete="name" maxlength="100" required value="{{ old('name', auth()->user()?->name) }}">
            </label>
            <label>Email
                <input name="email" type="email" autocomplete="email" maxlength="255" required value="{{ old('email', auth()->user()?->email) }}">
            </label>
            <label>Nomor telepon <span class="optional">(opsional)</span>
                <input name="phone" type="tel" autocomplete="tel" maxlength="32" value="{{ old('phone') }}">
            </label>
            <label>Subjek
                <input name="subject" maxlength="120" required value="{{ old('subject') }}">
            </label>
            @if ($form === 'mitra')
                <label>Nama instansi
                    <input name="organization" autocomplete="organization" maxlength="120" required value="{{ old('organization') }}">
                </label>
                <label>Jenis mitra
                    <select name="partner_type_id" required>
                        <option value="">Pilih jenis mitra</option>
                        @foreach ($partnerTypes as $type)
                            <option value="{{ $type->id }}" @selected(old('partner_type_id') == $type->id)>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Program <span class="optional">(opsional)</span>
                    <select name="campaign_id">
                        <option value="">Pilih program</option>
                        @foreach ($campaigns as $campaign)
                            <option value="{{ $campaign->id }}" @selected(old('campaign_id', request()->integer('program')) == $campaign->id)>{{ $campaign->title }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Lokasi usulan <span class="optional">(opsional)</span>
                    <input name="proposed_location" maxlength="255" value="{{ old('proposed_location') }}">
                </label>
            @endif
            <label class="form-wide">{{ $form === 'mitra' ? 'Kebutuhan kerja sama' : 'Isi pesan' }}
                <textarea name="message" rows="4" maxlength="3000" required>{{ old('message') }}</textarea>
            </label>
            <div class="form-wide">
                <button class="button" type="submit">{{ $form === 'mitra' ? 'Kirim pengajuan' : 'Kirim pesan' }} <span aria-hidden="true">↗</span></button>
            </div>
        </form>
    </div>
</section>
@endsection
