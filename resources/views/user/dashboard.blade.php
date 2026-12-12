@extends('layouts.app')
@section('title', 'User Dashboard')
@section('page-title', 'Dashboard')
@section('content')
    <section class="user-welcome">
        <div>
            <h2>Hello, {{ auth()->user()->name }}!</h2>
            <p>Barangay Secretary · {{ auth()->user()->barangay }}, Placer</p>
        </div>
        <span class="session-pill"><i></i>Active Session</span>
    </section>
    <section class="metric-grid user-metric-grid" aria-label="Barangay summary">
        <a class="metric-card admin-dashboard-link" href="{{ route('farmers.index') }}"><span class="metric-icon"><span
                    aria-hidden="true">♧</span></span><span><small>Total Registered
                    Farmers</small><strong>{{ number_format($totalFarmers) }}</strong></span></a>
        <a class="metric-card admin-dashboard-link"
            href="{{ route('distributions.index', ['status' => 'Distributed']) }}"><span class="metric-icon blue"><span
                    aria-hidden="true">▣</span></span><span><small>Assistance
                    Given</small><strong>{{ number_format($assistanceGiven) }}</strong></span></a>
        <a class="metric-card admin-dashboard-link" href="{{ route('farmers.index', ['status' => 'Active']) }}"><span
                class="metric-icon gold"><span aria-hidden="true">♙</span></span><span><small>Active
                    Beneficiaries</small><strong>{{ number_format($activeFarmers) }}</strong></span></a>
        <a class="metric-card admin-dashboard-link" href="{{ route('distributions.index', ['status' => 'Pending']) }}"><span
                class="metric-icon red"><span aria-hidden="true">⇥</span></span><span><small>Pending
                    Requests</small><strong>{{ number_format($pending) }}</strong></span></a>
    </section>
    <section class="dashboard-grid user-dashboard-grid">
        <a class="panel user-assistance-panel admin-dashboard-link" href="{{ route('assistance.index') }}"
            aria-label="Open assistance records">
            <div class="panel-heading">
                <h2>Assistance Distribution</h2><span class="text-link">View records →</span>
            </div>
            @php($maxDistributed = max(1, (float) $programs->max('distributed_quantity')))
            @forelse($programs->take(4) as $program)
                <div class="bar-row"><span>{{ $program->item }}</span>
                    <div class="bar-track">
                        <div class="bar-fill"
                            style="width:{{ max(5, round(((float) $program->distributed_quantity / $maxDistributed) * 100)) }}%">
                        </div>
                    </div><strong>{{ number_format((float) $program->distributed_quantity) }}</strong>
                </div>
            @empty<p class="empty-state">No assistance records yet.</p>
            @endforelse
        </a>
        <a class="panel user-activity-panel admin-dashboard-link" href="{{ route('distributions.index') }}"
            aria-label="Open recent activities">
            <div class="panel-heading">
                <h2>Recent Activities</h2><span class="text-link">View all →</span>
            </div>
            @forelse($activities as $activity)
                <div class="activity-row"><span
                        class="activity-dot {{ $activity->kind === 'pending' ? 'pending' : '' }}"></span>
                    <div>
                        <strong>{{ $activity->title }}</strong><small>{{ $activity->detail }}<br>{{ $activity->date?->format('M j, Y') }}</small>
                    </div>
                </div>
            @empty<p class="empty-state">No recent activities.</p>
            @endforelse
        </a>
    </section>
@endsection
