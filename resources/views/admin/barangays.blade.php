@extends('layouts.app')
@section('title', 'Barangay Monitoring')
@section('page-title', 'Barangay Monitoring')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">PLACER AGRICULTURE SERVICE</p>
            <h2>Barangay Monitoring Office</h2>
            <p>View farmer registration and agricultural support by barangay.</p>
        </div>
        <div class="page-heading-actions">
            <a class="button button-outline" href="{{ route('dashboard') }}">← &nbsp;Back to Dashboard</a>
            <button class="button button-primary" type="button" data-open-modal="barangay-modal">＋ &nbsp;Add Barangay</button>
        </div>
    </section>

    @if (auth()->user()->isAdmin())
        <dialog class="modal-card" id="barangay-modal">
            <form method="POST" action="{{ route('barangays.store') }}">
                @csrf
                <div class="modal-head">
                    <div>
                        <p class="eyebrow">BARANGAY DIRECTORY</p>
                        <h2>Add Barangay</h2>
                    </div>
                    <button class="icon-button" type="button" data-close-modal aria-label="Close">×</button>
                </div>
                <div class="form-grid">
                    <label class="form-field full"><span>Barangay name <i>*</i></span><input name="name" required
                            maxlength="120" placeholder="Enter barangay name"></label>
                </div>
                <div class="form-actions"><button class="button button-outline" type="button"
                        data-close-modal>Cancel</button><button class="button button-primary" type="submit">Save
                        barangay</button></div>
            </form>
        </dialog>
    @endif

    <section class="barangay-overview-row">
        <article class="metric-card barangay-total-card"><span class="metric-icon">⌖</span><span><small>Total
                    Barangays</small><strong>{{ number_format($barangays->count()) }}</strong></span></article>
        <div class="barangay-profile-grid" aria-label="Barangay profiles">
            @foreach ($barangays->take(5) as $barangay)
                <article class="barangay-profile-card">
                    <strong>{{ $barangay->barangay }}</strong>
                    <span>{{ number_format($barangay->farmers_count) }} farmer profiles</span>
                    <small>{{ number_format($barangay->active_farmers) }} ACTIVE FARMERS</small>
                </article>
            @endforeach
        </div>
    </section>

    <section class="panel records-panel barangay-summary-panel">
        <div class="panel-heading">
            <div>
                <h2>Barangay Agricultural Support Summary</h2>
                <p>Farmer profiles and completed assistance distributions</p>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Barangay</th>
                        <th>Total Farmers</th>
                        <th>Active Farmers</th>
                        <th>Farm Records</th>
                        <th>Most Requested Assistance</th>
                        <th>Assistance Received</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangays as $barangay)
                        @php($barangaySupport = $support->get($barangay->barangay, collect()))
                        <tr>
                            <td><strong>{{ $barangay->barangay }}</strong></td>
                            <td>{{ number_format($barangay->farmers_count) }}</td>
                            <td>{{ number_format($barangay->active_farmers) }}</td>
                            <td>{{ number_format($barangay->farm_records) }}</td>
                            <td>{{ $barangaySupport->first()?->item ?? '—' }}</td>
                            <td>{{ number_format($barangaySupport->sum('received_count')) }}</td>
                            <td>
                                <button class="small-action" type="button" data-open-modal="barangay-edit-{{ $barangay->id }}">Edit</button>
                                <dialog class="modal-card" id="barangay-edit-{{ $barangay->id }}">
                                    <form method="POST" action="{{ route('barangays.update', $barangay->id) }}">
                                        @csrf @method('PUT')
                                        <div class="modal-head"><div><p class="eyebrow">BARANGAY DIRECTORY</p><h2>Edit barangay</h2></div><button class="icon-button" type="button" data-close-modal aria-label="Close">×</button></div>
                                        <div class="form-grid"><label class="form-field full"><span>Barangay name <i>*</i></span><input name="name" value="{{ $barangay->barangay }}" required maxlength="120"></label></div>
                                        <div class="form-actions"><button class="button button-outline" type="button" data-close-modal>Cancel</button><button class="button button-primary" type="submit">Save changes</button></div>
                                    </form>
                                </dialog>
                                <form method="POST" action="{{ route('barangays.delete', $barangay->id) }}" data-confirm="Delete this barangay? Only unused barangays can be deleted.">
                                    @csrf @method('DELETE')<button class="small-action danger-action" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">Walay barangay records pa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
