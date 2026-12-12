@extends('layouts.app')
@section('title', 'Assistance Distribution Overview')
@section('page-title', 'Distribution Monitoring')
@section('content')
    @php($maxQuantity = max(1, (float) $quantities->max('total_quantity')))
    <section class="page-heading">
        <div>
            <p class="eyebrow">DISTRIBUTION MONITORING</p>
            <h2>Assistance Distribution Overview</h2>
            <p>Completed assistance quantities and recent beneficiary distributions.</p>
        </div><a class="button button-outline" href="{{ route('dashboard') }}">← &nbsp;Back to Dashboard</a>
    </section>

    <section class="distribution-overview-grid">
        <article class="panel distribution-quantity-panel">
            <div class="panel-heading">
                <h2>Assistance Distribution Quantities</h2>
            </div>
            @if ($quantities->isNotEmpty())
                <div class="admin-bars distribution-overview-bars">
                    @foreach ($quantities->take(6) as $quantity)
                        <div class="admin-bar-column">
                            <strong>{{ number_format((float) $quantity->total_quantity, 0) }}</strong>
                            <div class="admin-bar"
                                style="height: {{ max(8, round(((float) $quantity->total_quantity / $maxQuantity) * 100)) }}%">
                            </div>
                            <small>{{ $quantity->item }}</small>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="empty-state">Wala pay completed distributions.</p>
            @endif
        </article>
        <article class="panel distribution-efficiency-panel">
            <div class="panel-heading">
                <h2>Distribution Efficiency</h2>
            </div>
            <div class="efficiency-content">
                <div class="efficiency-ring" style="--efficiency: {{ $efficiency }}%">
                    <span><strong>{{ $efficiency }}%</strong><small>Released</small></span></div>
                <div class="efficiency-stats">
                    <p><span class="efficiency-dot complete"></span><span><strong>{{ number_format($completed) }}</strong><small>Completed
                                distributions</small></span></p>
                    <p><span class="efficiency-dot pending"></span><span><strong>{{ number_format($pending) }}</strong><small>Pending
                                distributions</small></span></p>
                </div>
            </div>
        </article>
    </section>

    <section class="panel records-panel">
        <div class="panel-heading">
            <div>
                <h2>Recent Distribution Activities</h2>
                <p>Latest completed assistance records</p>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type of Distribution</th>
                        <th>Barangay</th>
                        <th>Beneficiary</th>
                        <th>Total Quantity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recent as $row)
                        <tr>
                            <td>{{ $row->distribution_date?->format('M j, Y') }}</td>
                            <td><strong>{{ $row->assistanceProgram->item }}</strong></td>
                            <td>{{ $row->farmer->barangay }}</td>
                            <td>{{ $row->farmer->name }}</td>
                            <td>{{ number_format((float) $row->quantity, 2) }} {{ $row->assistanceProgram->unit }}</td>
                            <td><span class="status-pill distributed">Distributed</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Wala pay completed assistance records.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="overview-table-footer"><span>Showing {{ $recent->count() }} recent records</span><a class="text-link"
                href="{{ route('distributions.index', ['status' => 'Distributed']) }}">View all assistance given →</a>
        </div>
    </section>
@endsection
