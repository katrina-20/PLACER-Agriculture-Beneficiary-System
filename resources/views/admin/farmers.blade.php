@extends('layouts.app')
@section('title', 'Farmer Records')
@section('page-title', $selectedStatus === 'Active' ? 'Registered Farmers' : (auth()->user()->isAdmin() ? 'Beneficiary
    Records' : 'Farmer Records'))
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">PLACER AGRICULTURE SERVICE</p>
            <h2>{{ $selectedStatus === 'Active' ? 'Registered Farmers' : (auth()->user()->isAdmin() ? 'Beneficiary Records' : 'Farmer Records') }}
            </h2>
            <p>{{ $selectedStatus === 'Active' ? 'Showing currently active registered farmer profiles.' : 'Manage registered agricultural service beneficiaries and household information.' }}
            </p>
        </div>
        <div class="page-heading-actions"><a class="button button-outline" href="{{ route('dashboard') }}">← &nbsp;Back to
                Dashboard</a>
        </div>
    </section>
    <section class="panel records-panel">
        <form class="table-toolbar" method="GET"><label class="search-box">⌕ <input name="q"
                    value="{{ request('q') }}" placeholder="Search name, beneficiary ID, or barangay"
                    aria-label="Search farmers"></label>
            @if ($selectedStatus)
                <input type="hidden" name="status" value="{{ $selectedStatus }}">
            @endif
            <span>{{ $farmers->total() }} records</span>
        </form>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Beneficiary ID</th>
                        <th>Farmer name</th>
                        <th>Barangay</th>
                        <th>Contact</th>
                        <th>Registration documents</th>
                        <th>Hard copy to DA</th>
                        <th>Household</th>
                        <th>Farm records</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($farmers as $farmer)
                        <tr>
                            <td><span class="record-code">{{ $farmer->beneficiary_code }}</span></td>
                            <td><strong>{{ $farmer->name }}</strong><small
                                    class="table-sub">{{ $farmer->sex }}{{ $farmer->age ? ' · ' . $farmer->age . ' yrs' : '' }}</small>
                            </td>
                            <td>{{ $farmer->barangay }}</td>
                            <td>{{ $farmer->contact ?: '—' }}</td>
                            <td><div class="row-actions">
                                @if ($farmer->rsbsa_form_path)<a class="small-action" href="{{ route('applications.document', [$farmer, 'rsbsa']) }}">RSBSA</a>@endif
                                @if ($farmer->national_id_path)<a class="small-action" href="{{ route('applications.document', [$farmer, 'national-id']) }}">National ID</a>@endif
                                @if ($farmer->barangay_certification_path)<a class="small-action" href="{{ route('applications.document', [$farmer, 'barangay-certification']) }}">Barangay certification</a>@endif
                                @if ($farmer->tax_declaration_path)<a class="small-action" href="{{ route('applications.document', [$farmer, 'tax-declaration']) }}">Tax declaration</a>@endif
                                @if (!$farmer->rsbsa_form_path && !$farmer->national_id_path && !$farmer->barangay_certification_path && !$farmer->tax_declaration_path)—@endif
                            </div></td>
                            <td>@if ($farmer->hard_copy_sent_at)
                                    Sent {{ $farmer->hard_copy_sent_at->format('M j, Y') }}
                                @elseif (!auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('applications.hard-copy-sent', $farmer) }}">@csrf @method('PATCH')<button class="small-action" type="submit">Mark sent to DA</button></form>
                                @else
                                    Not sent
                                @endif
                            </td>
                            <td>{{ $farmer->household_size }} members</td>
                            <td>{{ $farmer->farms_count }}</td>
                            <td><span class="status-pill {{ strtolower($farmer->status) }}">{{ $farmer->status }}</span>
                            </td>
                            <td>
                                <div class="row-actions"><a class="small-action"
                                        href="{{ route('farmers.edit', $farmer) }}">Edit</a>
                                    <form method="POST" action="{{ route('farmers.status', $farmer) }}">@csrf
                                        @method('PATCH')<button class="small-action muted-action"
                                            type="submit">{{ $farmer->status === 'Active' ? 'Deactivate' : 'Reactivate' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('farmers.delete', $farmer) }}" data-confirm="Delete this farmer record? Records linked to farms or distributions must be deactivated instead.">@csrf @method('DELETE')<button class="small-action danger-action" type="submit">Delete</button></form>
                                </div>
                            </td>
                        </tr>
                    @empty<tr>
                            <td colspan="10" class="empty-state">Walay farmer records nga nakit-an. I-register ang unang
                                benepisyaryo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $farmers->links() }}</div>
    </section>
@endsection
