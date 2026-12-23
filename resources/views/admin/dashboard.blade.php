<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $tabs[$tab] }} · Admin My Beauty Cycle</title>
    <link rel="stylesheet" href="{{ asset('assets/site.css') . '?v=3' }}">
</head>
<body class="admin-page">
    <a class="skip" href="#main">Lewati ke konten</a>
    <aside class="admin-sidebar">
        <x-brand />
        <nav aria-label="Menu admin">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.dashboard', ['bagian' => $key]) }}"
                   @if ($key === $tab) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="admin-sidebar-actions">
            <a href="{{ route('home') }}">Lihat website <span aria-hidden="true">↗</span></a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="button button-small button-outline" type="submit">Keluar</button>
            </form>
        </div>
    </aside>
    <main id="main" class="admin-main">
        <p class="eyebrow"><span></span> Panel pengelola</p>
        <div class="admin-heading">
            <h1>{{ $tab === 'ringkasan' ? 'Dashboard Admin' : $tabs[$tab] }}</h1>
            <span class="admin-account">{{ auth()->user()->username }}</span>
        </div>
        @if (session('notice'))
            <p class="notice" role="status">{{ session('notice') }}</p>
        @endif
        @if ($errors->any())
            <ul class="error-box" role="alert">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif

        @if ($tab === 'ringkasan')
            <div class="admin-welcome">
                <h2>Halo, {{ auth()->user()->name }}.</h2>
                <p>Kelola titik pengumpulan dan program, serta baca pesan dan pengajuan yang dikirim lewat situs.</p>
            </div>
            <div class="stat-grid">
                @foreach ($counts as $key => $count)
                    <a class="stat-card" href="{{ route('admin.dashboard', ['bagian' => $key]) }}">
                        <span>{{ $tabs[$key] }}</span>
                        <strong>{{ $count }}</strong>
                        <span class="stat-action">Kelola <span aria-hidden="true">↗</span></span>
                    </a>
                @endforeach
            </div>
            <a class="text-link" href="{{ route('admin.dashboard', ['bagian' => 'konten']) }}">Ubah konten situs <span aria-hidden="true">↗</span></a>
        @elseif (in_array($tab, ['pesan', 'mitra'], true))
            @include('admin.inquiries')
        @else
            @if ($canCreate || $editing)
                @include('admin.editor')
            @endif
            <div class="admin-list">
                @forelse ($items as $item)
                    <article class="admin-entry">
                        <div>
                            <h2>{{ $item->name ?? $item->title }}</h2>
                            @if ($tab === 'lokasi')
                                <p>{{ $item->city }} · {{ $item->hours }}</p>
                            @elseif ($tab === 'program')
                                <p>{{ $item->category }}</p>
                            @else
                                <p>{{ ['hero' => 'Beranda', 'about' => 'Tentang Kami', 'guide' => 'Judul Cara Kerja', 'step-1' => 'Langkah 1', 'step-2' => 'Langkah 2', 'step-3' => 'Langkah 3'][$item->section] }}</p>
                            @endif
                        </div>
                        <div class="entry-actions">
                            @if ($canCreate)
                                <span class="status-pill">{{ $item->visible ? 'Tayang' : 'Draf' }}</span>
                            @endif
                            <a class="button button-small button-outline" href="{{ route('admin.dashboard', ['bagian' => $tab, 'edit' => $item->id]) }}#editor">Ubah</a>
                            @if ($canCreate)
                                <form method="POST" action="{{ route($tab === 'lokasi' ? 'admin.points.destroy' : 'admin.campaigns.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button button-small button-danger" type="submit">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="empty">Belum ada data.</p>
                @endforelse
            </div>
        @endif

        @if ($items?->hasPages())
            <nav class="pagination" aria-label="Halaman data">
                @if ($items->previousPageUrl()) <a href="{{ $items->previousPageUrl() }}">← Sebelumnya</a> @endif
                <span>Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>
                @if ($items->nextPageUrl()) <a href="{{ $items->nextPageUrl() }}">Berikutnya →</a> @endif
            </nav>
        @endif
    </main>
</body>
</html>
