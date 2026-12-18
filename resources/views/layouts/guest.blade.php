<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') - Senden Banda Aceh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/senden.css') }}?v={{ file_exists(public_path('css/senden.css')) ? filemtime(public_path('css/senden.css')) : 1 }}">
</head>
<body>
<div class="auth">
    <section class="auth-panel">
        <div>
            <div class="logo">
                <span class="logo-mark">
                    <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                </span>
                <span class="logo-text">
                    <strong>SENDEN</strong>
                    <small>Antar barang Banda Aceh</small>
                </span>
            </div>

            <h1 style="margin-top: 48px;">@yield('panel_title')</h1>
            <p class="panel-text">@yield('panel_text')</p>

            @yield('panel_extra')
        </div>

        <svg class="route-map" viewBox="0 0 440 250" role="img" aria-label="Rute antar dari Peunayong ke Ulee Lheue">
            <g stroke="#ffffff" stroke-opacity=".12" stroke-width="2" fill="none">
                <path d="M0 52H440M0 112H440M0 176H440M0 226H440"/>
                <path d="M70 0V250M150 0V250M240 0V250M330 0V250M400 0V250"/>
                <path d="M0 230L200 150L440 190" stroke-opacity=".08"/>
            </g>
            <path d="M70 190C150 190 140 110 240 110S330 60 380 56" fill="none" stroke="#ffcf33" stroke-width="4" stroke-linecap="round" stroke-dasharray="2 11"/>
            <circle cx="70" cy="190" r="9" fill="#fff" stroke="#ffcf33" stroke-width="4"/>
            <circle cx="380" cy="56" r="11" fill="#c8102e" stroke="#fff" stroke-width="4"/>
            <text x="86" y="218" fill="#fff" font-family="Barlow, sans-serif" font-size="14" font-weight="600">Peunayong</text>
            <text x="372" y="90" fill="#fff" font-family="Barlow, sans-serif" font-size="14" font-weight="600" text-anchor="end">Ulee Lheue</text>
            <circle r="6" fill="#fff">
                <animateMotion dur="6s" repeatCount="indefinite" path="M70 190C150 190 140 110 240 110S330 60 380 56"/>
            </circle>
        </svg>
    </section>

    <main class="auth-main">
        <div class="auth-card">
            @if(session('success'))
                <div class="alert alert-ok" role="status">{{ session('success') }}</div>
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
        </div>
    </main>
</div>

<script>
    (function () {
        document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = btn.parentElement.querySelector('input');
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Sembunyikan' : 'Lihat';
            });
        });

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('svg').forEach(function (s) {
                if (s.pauseAnimations) { s.pauseAnimations(); }
            });
        }
    })();
</script>
</body>
</html>
