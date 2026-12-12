@extends('layouts.app')
@section('title', 'Reports Management')
@section('page-title', 'Reports')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">DATA & INSIGHTS</p>
            <h2>Reports Management</h2>
            <p>Review beneficiary, assistance, and farm records. Export the current data to CSV.</p>
        </div>
    </section>
    <section class="export-grid">
        <article class="panel export-card"><span class="export-icon">♧</span>
            <div>
                <h3>Farmer Beneficiary List</h3>
                <p>Registration, contact, household, barangay, and status.</p>
            </div><a class="button button-outline" href="{{ route('reports.export', ['type' => 'farmers']) }}">Export CSV ↓</a>
        </article>
        <article class="panel export-card"><span class="export-icon blue">⇢</span>
            <div>
                <h3>Distribution History</h3>
                <p>Released and pending assistance by beneficiary.</p>
            </div><a class="button button-outline" href="{{ route('reports.export', ['type' => 'distributions']) }}">Export CSV
                ↓</a>
        </article>
        <article class="panel export-card"><span class="export-icon gold">▣</span>
            <div>
                <h3>Assistance Inventory</h3>
                <p>Program stocks and current status.</p>
            </div><a class="button button-outline" href="{{ route('reports.export', ['type' => 'programs']) }}">Export CSV
                ↓</a>
        </article>
    </section>
    <section class="panel report-preview">
        <div class="panel-heading">
            <div>
                <h2>Assistance program summary</h2>
                <p>Available and distributed quantities</p>
            </div><a class="text-link" href="{{ route('assistance.index') }}">Manage programs →</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Program</th>
                        <th>Item</th>
                        <th>Release date</th>
                        <th>Available</th>
                        <th>Distributed</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programs as $p)
                        <tr>
                            <td>{{ $p->program_name }}</td>
                            <td>{{ $p->item }}</td>
                            <td>{{ $p->release_date?->format('M j, Y') }}</td>
                            <td>{{ number_format((float) $p->quantity, 2) }} {{ $p->unit }}</td>
                            <td>{{ number_format((float) $p->distributed_quantity, 2) }} {{ $p->unit }}</td>
                            <td><span class="status-pill {{ strtolower($p->status) }}">{{ $p->status }}</span></td>
                    </tr>@empty<tr>
                            <td colspan="6" class="empty-state">Wala pay report data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="panel report-preview">
        <div class="panel-heading">
            <div>
                <h2>Recent farmer registrations</h2>
                <p>Latest beneficiary profiles</p>
            </div><a class="text-link" href="{{ route('farmers.index') }}">View all →</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Beneficiary ID</th>
                        <th>Name</th>
                        <th>Barangay</th>
                        <th>Farm records</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($farmers as $f)
                        <tr>
                            <td>{{ $f->beneficiary_code }}</td>
                            <td>{{ $f->name }}</td>
                            <td>{{ $f->barangay }}</td>
                            <td>{{ $f->farms_count }}</td>
                            <td><span class="status-pill {{ strtolower($f->status) }}">{{ $f->status }}</span></td>
                    </tr>@empty<tr>
                            <td colspan="5" class="empty-state">Wala pay registrations.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
