@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')
@section('content')
    @php
        $cropTotal = max(1, (int) $cropTypes->sum('total'));
        $cropColors = ['#18bd83', '#ffc328', '#ff786b', '#7386e9', '#14583b'];
        $cropOffset = 0;
        $greeting = now()->hour < 12 ? 'Good morning' : (now()->hour < 18 ? 'Good afternoon' : 'Good evening');
    @endphp
    <section class="welcome-card admin-welcome">
        <span class="admin-welcome-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22v-9" />
                <path d="M12 13C7 13 4 10 4 5c5 0 8 3 8 8Z" />
                <path d="M12 16c0-5 3-8 8-8 0 5-3 8-8 8Z" />
            </svg></span>
        <div>
            <h2>{{ $greeting }}, Municipal Agriculture Office!</h2>
            <p>Here's a comprehensive overview of the Placer agricultural assistance program.</p>
        </div>
    </section>
    <section class="metric-grid admin-metric-grid">
        <a class="metric-card admin-dashboard-link" href="{{ route('farmers.index') }}"><span class="metric-icon"><svg
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2" />
                </svg></span><span><small>Total Farmers</small><strong>{{ number_format($totalFarmers) }}</strong><em>Active
                    farmer profiles</em></span></a>
        <a class="metric-card admin-dashboard-link" href="{{ route('farmers.index', ['status' => 'Active']) }}"><span
                class="metric-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="9" cy="8" r="4" />
                    <path d="M2 21v-2a7 7 0 0 1 14 0v2M19 8v6m-3-3h6" />
                </svg></span><span><small>Registered
                    Farmers</small><strong>{{ number_format($activeFarmers) }}</strong><em>Currently active</em></span></a>
        <a class="metric-card admin-dashboard-link" href="{{ route('barangays.index') }}"><span class="metric-icon"><svg
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 10h18M5 10V7l7-4 7 4v3M5 20h14M7 10v7m5-7v7m5-7v7M3 17h18v3H3z" />
                </svg></span><span><small>Barangays</small><strong>{{ number_format($barangayCount) }}</strong><em>With
                    farmer records</em></span></a>
        <a class="metric-card admin-dashboard-link"
            href="{{ route('distributions.index', ['status' => 'Distributed']) }}"><span class="metric-icon"><svg
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 3v18m9-9H3" />
                    <circle cx="12" cy="12" r="9" />
                </svg></span><span><small>Assistance
                    Given</small><strong>{{ number_format($assistanceGiven) }}</strong><em>Completed
                    distributions</em></span></a>
    </section>
    <section class="dashboard-grid admin-dashboard-grid">
        <a class="panel admin-chart-panel assistance-chart admin-dashboard-link dashboard-drilldown"
            href="{{ route('distributions.overview') }}" aria-label="Open assistance distribution details">
            <div class="panel-heading">
                <h2>Assistance Distribution</h2>
            </div>
            @if ($programs->isNotEmpty())
                @php($maxDistributed = max(1, (float) $programs->max('distributed_quantity')))
                <div class="admin-bars">
                    @foreach ($programs->take(6) as $program)
                        <div class="admin-bar-column">
                            <strong>{{ number_format((float) $program->distributed_quantity) }}</strong>
                            <div class="admin-bar"
                                style="height: {{ max(8, round(((float) $program->distributed_quantity / $maxDistributed) * 100)) }}%">
                            </div><small>{{ $program->item }}</small>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="empty-state">No assistance programs yet.</p>
            @endif
        </a>
        <a class="panel admin-chart-panel crop-panel admin-dashboard-link dashboard-drilldown"
            href="{{ route('farmers.crop-types') }}" aria-label="Open crop type farm records">
            <div class="panel-heading">
                <h2>Farmers by Crop Type</h2>
            </div>
            @if ($cropTypes->isNotEmpty())
                <div class="crop-chart-layout">
                    <div class="crop-donut" role="img" aria-label="Farm records by crop type"><svg viewBox="0 0 42 42"
                            aria-hidden="true">
                            <circle class="crop-donut-track" cx="21" cy="21" r="15.9155" />
                            <g transform="rotate(-90 21 21)">
                                @foreach ($cropTypes as $cropIndex => $crop)
                                    @php($cropPercent = round(((int) $crop->total / $cropTotal) * 100, 2))
                                    <circle cx="21" cy="21" r="15.9155" fill="none"
                                        stroke="{{ $cropColors[$cropIndex % count($cropColors)] }}" stroke-width="5"
                                        pathLength="100" stroke-dasharray="{{ $cropPercent }} {{ 100 - $cropPercent }}"
                                        stroke-dashoffset="{{ -$cropOffset }}" />
                                    @php($cropOffset += $cropPercent)
                                @endforeach
                            </g>
                        </svg><span><strong>{{ number_format($totalFarmers) }}</strong><small>Farmers</small></span></div>
                    <ul class="crop-legend">
                        @foreach ($cropTypes as $cropIndex => $crop)
                            <li><i
                                    style="background:{{ $cropColors[$cropIndex % count($cropColors)] }}"></i><span>{{ $crop->crop_type }}</span><strong>{{ number_format(round(((int) $crop->total / $cropTotal) * 100)) }}%</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <p class="empty-state">No crop records yet.</p>
            @endif
        </a>
        <article class="panel admin-chart-panel weather-panel">
            <div class="panel-heading">
                <h2>Placer, Surigao del Norte</h2><span class="weather-refresh" aria-hidden="true">↻</span>
            </div>
            <div class="weather-current"><span class="weather-sun" aria-hidden="true">☼</span>
                <div><strong>28°C</strong><small>Partly Cloudy</small></div>
            </div>
            <div class="weather-details"><span><i aria-hidden="true">♧</i> Humidity: 78%</span><span><i
                        aria-hidden="true">≋</i> Wind: 12 km/h</span></div>
        </article>
    </section>
@endsection
