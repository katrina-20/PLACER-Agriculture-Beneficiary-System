<nav class="nav-list" aria-label="Main navigation">
    @foreach ($navigation as [$label, $icon, $href, $activeRoute])
        <a class="nav-link {{ $activeRoute && request()->routeIs($activeRoute) ? 'active' : '' }}"
            href="{{ $href }}">
            <span class="nav-symbol" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                    stroke-linejoin="round">
                    @switch($icon)
                        @case('home')
                            <path d="m3 10 9-7 9 7" />
                            <path d="M5 9v11h14V9M9 20v-7h6v7" />
                        @break

                        @case('users')
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="10" cy="7" r="4" />
                            <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                        @break

                        @case('user-plus')
                            <path d="M15 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M19 8v6m-3-3h6" />
                        @break

                        @case('map-pin')
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        @break

                        @case('sprout')
                            <path d="M12 22v-9" />
                            <path d="M12 13C7 13 4 10 4 5c5 0 8 3 8 8Z" />
                            <path d="M12 16c0-5 3-8 8-8 0 5-3 8-8 8Z" />
                        @break

                        @case('hand-helping')
                            <path d="M8 13V5a2 2 0 1 1 4 0v6" />
                            <path d="M12 11V4a2 2 0 1 1 4 0v8" />
                            <path d="M16 10V6a2 2 0 1 1 4 0v9a7 7 0 0 1-7 7h-2a7 7 0 0 1-5.6-2.8L2 15a2 2 0 0 1 3-2.6L8 16" />
                        @break

                        @case('shield')
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" />
                            <path d="m9 12 2 2 4-4" />
                        @break

                        @case('truck')
                            <path d="M3 6h11v12H3zM14 10h4l3 3v5h-7z" />
                            <circle cx="7.5" cy="18" r="1.5" />
                            <circle cx="17.5" cy="18" r="1.5" />
                        @break

                        @case('chart')
                            <path d="M4 19V5m0 14h17" />
                            <path d="m7 14 4-4 3 2 6-7" />
                        @break

                        @case('users-cog')
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="10" cy="7" r="4" />
                            <path d="M19.4 15a3 3 0 1 0-2.8-4.1" />
                            <path d="m19.4 13 .8 1.4-.9.9-1.4-.8-1.4.8-.9-.9.8-1.4-.8-1.4.9-.9 1.4.8 1.4-.8.9.9z" />
                        @break

                        @case('bell')
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                            <path d="M10 21h4" />
                        @break

                        @case('settings')
                            <circle cx="12" cy="12" r="3" />
                            <path
                                d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4L7.3 15a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1L11 7.4h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1-.1 2Z" />
                        @break
                    @endswitch
                </svg>
            </span><span>{{ $label }}</span>
        </a>
    @endforeach
</nav>
