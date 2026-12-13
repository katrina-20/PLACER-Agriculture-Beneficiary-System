@extends('layouts.app')
@section('title', 'Farmer Applications')
@section('page-title', 'Farmer Application Review')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">MUNICIPAL DEPARTMENT OF AGRICULTURE</p>
            <h2>Farmer applications</h2>
            <p>Review soft copies submitted by barangay secretaries before official registration.</p>
        </div>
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
                <thead><tr><th>Applicant</th><th>Barangay secretary</th><th>Documents</th><th>Fee</th><th>Hard copy to DA</th><th>Review</th></tr></thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td><strong>{{ $application->name }}</strong><small class="table-sub">{{ $application->barangay }} · {{ $application->created_at->format('M j, Y') }}</small></td>
                            <td>{{ $application->registrar?->name ?? '—' }}</td>
                            <td><div class="row-actions">
                                <a class="small-action" href="{{ route('applications.document', [$application, 'rsbsa']) }}">Signed RSBSA</a>
                                <a class="small-action" href="{{ route('applications.document', [$application, 'national-id']) }}">National ID</a>
                                <a class="small-action" href="{{ route('applications.document', [$application, 'barangay-certification']) }}">Barangay certification</a>
                                <a class="small-action" href="{{ route('applications.document', [$application, 'tax-declaration']) }}">Tax declaration</a>
                            </div></td>
                            <td>₱{{ number_format($application->registration_fee, 2) }}<small class="table-sub">{{ $application->registration_fee_paid ? 'Collected' : 'Unpaid' }}</small></td>
                            <td>{{ $application->hard_copy_sent_at?->format('M j, Y') ?? 'Not yet marked sent' }}</td>
                            <td>
                                @if ($application->approval_status === 'Pending')
                                    <form method="POST" action="{{ route('applications.review', $application) }}">
                                        @csrf
                                        <label class="form-field"><span>Reason if rejecting</span><textarea name="rejection_reason" rows="2" maxlength="1000" placeholder="Required only when rejecting"></textarea></label>
                                        <div class="row-actions">
                                            <button class="small-action" name="decision" value="Approved" type="submit">Approve</button>
                                            <button class="small-action danger-action" name="decision" value="Rejected" type="submit">Reject</button>
                                        </div>
                                    </form>
                                @else
                                    <span class="status-pill rejected">Rejected</span>
                                    <small class="table-sub">{{ $application->rejection_reason }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-state">No {{ strtolower($status) }} applications.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $applications->links() }}</div>
    </section>
@endsection
