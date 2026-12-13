@extends('layouts.app')
@section('title', 'Farmer Applications')
@section('page-title', 'Farmer Applications')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">BARANGAY SECRETARY</p>
            <h2>Submitted farmer applications</h2>
            <p>Send the soft copies to Municipal DA and track their review. Send the hard copies to DA for official documentation.</p>
        </div>
        <a class="button button-primary" href="{{ route('farmers.create') }}">＋ &nbsp;New application</a>
    </section>
    <section class="panel records-panel">
        <div class="table-toolbar">
            <div class="row-actions">
                <a class="small-action" href="{{ route('applications.index', ['status' => 'Pending']) }}">Pending</a>
                <a class="small-action" href="{{ route('applications.index', ['status' => 'Rejected']) }}">Rejected</a>
            </div>
            <span>{{ $applications->total() }} {{ strtolower($status) }} applications</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Farmer applicant</th><th>Required documents</th><th>Fee</th><th>Application status</th><th>Hard copies to DA</th></tr></thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td><strong>{{ $application->name }}</strong><small class="table-sub">Submitted {{ $application->created_at->format('M j, Y') }}</small>
                                @if ($application->approval_status === 'Rejected')<small class="table-sub">Reason: {{ $application->rejection_reason }}</small>@endif
                            </td>
                            <td><div class="row-actions">
                                <a class="small-action" href="{{ route('applications.document', [$application, 'rsbsa']) }}">Signed RSBSA</a>
                                <a class="small-action" href="{{ route('applications.document', [$application, 'national-id']) }}">National ID</a>
                                <a class="small-action" href="{{ route('applications.document', [$application, 'barangay-certification']) }}">Barangay certification</a>
                                <a class="small-action" href="{{ route('applications.document', [$application, 'tax-declaration']) }}">Tax declaration</a>
                            </div></td>
                            <td>₱{{ number_format($application->registration_fee, 2) }}<small class="table-sub">{{ $application->registration_fee_paid ? 'Collected' : 'Unpaid' }}</small></td>
                            <td><span class="status-pill {{ strtolower($application->approval_status) }}">{{ $application->approval_status }}</span></td>
                            <td>
                                @if ($application->hard_copy_sent_at)
                                    Sent {{ $application->hard_copy_sent_at->format('M j, Y') }}
                                @else
                                    <form method="POST" action="{{ route('applications.hard-copy-sent', $application) }}">@csrf @method('PATCH')
                                        <button class="small-action" type="submit">Mark hard copies sent to DA</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state">No {{ strtolower($status) }} applications.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $applications->links() }}</div>
    </section>
@endsection
