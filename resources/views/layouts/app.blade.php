<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Senden') - Senden Banda Aceh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/senden.css') }}?v={{ file_exists(public_path('css/senden.css')) ? filemtime(public_path('css/senden.css')) : 1 }}">
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar" aria-label="Menu utama">
        <a href="{{ route('dashboard') }}" class="logo">
            <span class="logo-mark">
                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </span>
            <span class="logo-text">
                <strong>SENDEN</strong>
                <small>Antar barang Banda Aceh</small>
            </span>
        </a>

        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                Dashboard
            </a>
            <a href="{{ route('shipments.index') }}" class="{{ request()->routeIs('shipments.index', 'shipments.show', 'shipments.edit') ? 'active' : '' }}">
                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                Daftar kiriman
            </a>
            <a href="{{ route('shipments.create') }}" class="{{ request()->routeIs('shipments.create') ? 'active' : '' }}">
                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                Kirim barang
            </a>
        </nav>

        <div class="side-user">
            <div class="who">
                <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->email }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout">
                    <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>
    <div class="scrim" id="scrim"></div>

    <div class="main">
        <header class="m-bar">
            <button type="button" id="menuBtn" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <strong>SENDEN</strong>
        </header>

        <main class="page">
            <div class="page-head">
                <div>
                    <h1>@yield('heading')</h1>
                    @hasSection('lead')
                        <p class="lead">@yield('lead')</p>
                    @endif
                </div>
                <div class="page-actions">
                    @yield('actions')
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-ok" role="status" data-autohide>{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-err" role="alert">
                    <strong>Ada isian yang perlu diperbaiki:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    (function () {
        var sidebar = document.getElementById('sidebar');
        var scrim = document.getElementById('scrim');
        var btn = document.getElementById('menuBtn');

        function setMenu(open) {
            sidebar.classList.toggle('open', open);
            scrim.classList.toggle('show', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        btn.addEventListener('click', function () { setMenu(!sidebar.classList.contains('open')); });
        scrim.addEventListener('click', function () { setMenu(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });

        var flash = document.querySelector('[data-autohide]');
        if (flash) {
            setTimeout(function () { flash.hidden = true; }, 6000);
        }
    })();
</script>
@stack('scripts')
</body>
</html>
