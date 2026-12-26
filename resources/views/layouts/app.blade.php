<!doctype html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body>
@php
    /** @var \App\Models\User $user */
    $user = auth()->user();
@endphp
<a class="skip-link" href="#konten">Lewati ke konten utama</a>
<header class="topbar">
    <button type="button" class="topbar-button menu-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-navigasi"><x-icon name="menu" /></button>
    <a class="brand" href="{{ route('dashboard') }}">SIMAPEL</a>
    <span class="brand-unit">BLSDM Komdigi Yogyakarta</span>
    <details class="account">
        <summary class="topbar-button">
            <x-icon name="account-circle" />
            <span class="account-name">{{ $user->name }}</span>
            <x-icon name="expand-more" class="account-chevron" />
        </summary>
        <div class="account-menu">
            <p class="account-role muted">{{ $user->role->label() }}</p>
            @include('partials.account-links')
        </div>
    </details>
</header>
<div class="layout">
    <aside class="sidebar" id="menu-navigasi" aria-label="Menu">
        <div class="sidebar-head">
            <div>
                <div class="brand">SIMAPEL</div>
                <div class="muted">BLSDM Komdigi Yogyakarta</div>
            </div>
            <button type="button" class="btn btn-outline btn-icon menu-close" aria-label="Tutup menu"><x-icon name="close" /></button>
        </div>

        @foreach ($navigation as $section)
            <div class="nav-section">
                <div class="nav-label" aria-hidden="true">{{ $section['label'] }}</div>
                <nav class="nav" aria-label="{{ $section['label'] }}">
                    @foreach ($section['items'] as $item)
                        <a href="{{ $item['url'] }}" @if ($item['active']) aria-current="page" @endif><x-icon :name="$item['icon']" />{{ $item['label'] }}</a>
                    @endforeach
                </nav>
            </div>
        @endforeach

        <div class="sidebar-account">
            <div class="sidebar-user">{{ $user->name }}</div>
            @include('partials.account-links')
        </div>
    </aside>

    <main class="content" id="konten" tabindex="-1">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
@yield('panel')
</body>
</html>
