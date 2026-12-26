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
    <details class="menu year-picker">
        <summary class="topbar-button"><span class="sr-only">Tahun anggaran: </span>{{ $selectedFiscalYear?->label() ?? 'Belum ada TA' }}<x-icon name="expand-more" class="menu-chevron" /></summary>
        <div class="menu-panel">
            @if ($fiscalYears->isEmpty())
                <p class="menu-note muted">Belum ada tahun anggaran.</p>
            @else
                <form method="POST" action="{{ route('fiscal-years.select') }}">
                    @csrf
                    @foreach ($fiscalYears as $year)
                        <button type="submit" class="account-link" name="fiscal_year_id" value="{{ $year->id }}" @if ($year->is($selectedFiscalYear)) aria-current="true" @endif>
                            <span>{{ $year->label() }}</span><span class="muted">{{ $year->status->label() }}</span>
                            @if ($year->is($selectedFiscalYear))<x-icon name="check" />@endif
                        </button>
                    @endforeach
                </form>
            @endif
            @can('manage-organization')
                <a class="account-link menu-foot" href="{{ route('fiscal-years.index') }}">Kelola tahun anggaran dan akademi</a>
            @endcan
        </div>
    </details>
    @if ($actionCount !== null)
        <button type="button" class="topbar-button bell" data-open-dialog="panel-tindakan" aria-haspopup="dialog" aria-label="Perlu tindakan, {{ $actionCount }} tindakan">
            <x-icon name="notifications" />
            @if ($actionCount > 0)<span class="bell-count" aria-hidden="true">{{ $actionCount > 99 ? '99+' : $actionCount }}</span>@endif
        </button>
    @endif
    <details class="menu account">
        <summary class="topbar-button">
            <x-icon name="account-circle" />
            <span class="account-name">{{ $user->name }}</span>
            <x-icon name="expand-more" class="menu-chevron" />
        </summary>
        <div class="menu-panel">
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
@includeWhen($actionCount !== null, 'partials.action-panel')
@yield('panel')
</body>
</html>
