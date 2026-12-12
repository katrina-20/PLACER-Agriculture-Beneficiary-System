<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PLACER Agriculture Service')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>

<body class="{{ auth()->user()?->isAdmin() ? 'role-admin' : 'role-user' }}">
    @php
        $admin = auth()->check() && auth()->user()->isAdmin();
    @endphp
    @auth
        <div class="app-shell">
            <div class="mobile-scrim" data-close-menu></div>
            <aside class="sidebar" id="sidebar">
                <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark" aria-hidden="true"><svg
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 21v-9" />
                            <path d="M12 12C7 12 4 9 4 4c5 0 8 3 8 8Z" />
                            <path d="M12 15c0-5 3-8 8-8 0 5-3 8-8 8Z" />
                        </svg></span><span><strong>PLACER</strong><small>AGRICULTURE
                            SERVICE</small></span></a>
                @include($admin ? 'admin.sidebar' : 'user.sidebar')
                <div class="sidebar-spacer"></div>
                <nav class="sidebar-utility" aria-label="Account navigation">
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link sidebar-logout"
                            type="submit"><span class="nav-symbol" aria-hidden="true"><svg viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M10 17l5-5-5-5" />
                                    <path d="M15 12H3" />
                                    <path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6" />
                                </svg></span><span>Logout</span></button></form>
                </nav>
            </aside>
            <div class="main-column">
                <header class="topbar">
                    <div class="topbar-left"><button class="icon-button menu-toggle" type="button" data-menu-toggle
                            aria-label="Open navigation">☰</button>
                        <div>
                            <p class="topbar-kicker">PLACER AGRICULTURE SERVICE</p>
                            <h1>@yield('page-title', 'Dashboard')</h1>
                        </div>
                    </div>
                    <div class="topbar-right">
                        @if (!$admin)
                            <a class="notification-link" href="{{ route('notifications.index') }}"
                                aria-label="Notifications"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                    <path d="M10 21h4" />
                                </svg></a>
                        @endif
                        <span class="today-label">{{ now()->format('D, M j, Y') }}</span><span
                            class="avatar">{{ collect(explode(' ', auth()->user()->name))->take(2)->map(fn($n) => mb_substr($n, 0, 1))->implode('') }}</span><span
                            class="account-name"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role }}</small></span>
                        @if (!$admin)
                            <span class="account-caret" aria-hidden="true">⌄</span>
                        @endif
                    </div>
                </header>
                <main class="page-content">
                    @if (session('success'))
                        <div class="flash success" role="status">✓ {{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="flash error" role="alert"><strong>Palihog susiha ang gisulod:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @yield('content')
                    <footer class="page-footer">Municipality of Placer <span>·</span> Office of the Municipal Agriculturist
                    </footer>
                </main>
            </div>
        </div>
    @else
        @yield('guest-content')
    @endauth
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>

</html>
