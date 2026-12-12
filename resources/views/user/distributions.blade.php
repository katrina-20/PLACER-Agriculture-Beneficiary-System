@extends('layouts.app')
@section('title', $status === 'Distributed' ? 'Assistance Given' : 'Beneficiary & Distribution')
@section('page-title', $status === 'Distributed' ? 'Assistance Given' : (auth()->user()->isAdmin() ? 'Distribution
    Monitoring' : 'Beneficiary & Distribution'))
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">BENEFICIARY ASSISTANCE</p>
            <h2>{{ $status === 'Distributed' ? 'Assistance Given Overview' : (auth()->user()->isAdmin() ? 'Distribution Monitoring' : 'Beneficiary & Distribution') }}
            </h2>
            <p>{{ $status === 'Distributed' ? 'Review completed assistance distributions and the beneficiaries who received them.' : 'Record assistance released to each registered farmer and monitor pending claims.' }}
            </p>
        </div>
        <div class="page-heading-actions"><a class="button button-outline" href="{{ route('dashboard') }}">← &nbsp;Back to
                Dashboard</a><a class="button button-primary" href="#record-distribution">＋ &nbsp;Record distribution</a>
        </div>
    </section>
    @unless ($status === 'Distributed')
        <section class="panel form-panel distribution-form" id="record-distribution">
            <div class="form-section-title"><span class="section-icon">⇢</span><span><strong>Record beneficiary
                        distribution</strong><small>Available stock is checked automatically before release.</small></span>
            </div>
            <form method="POST" action="{{ route('distributions.store') }}">@csrf<div class="form-grid"><label
                        class="form-field"><span>Beneficiary <i>*</i></span><select name="farmer_id" required>
                            <option value="">Select a farmer</option>
                            @foreach ($farmers as $farmer)
                                <option value="{{ $farmer->id }}">{{ $farmer->name }} · {{ $farmer->beneficiary_code }}
                                    ({{ $farmer->barangay }})
                                </option>
                            @endforeach
                        </select>
                    </label><label class="form-field"><span>Assistance program <i>*</i></span><select
                            name="assistance_program_id" required>
                            <option value="">Select a program</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->id }}">{{ $program->program_name }} · {{ $program->item }}
                                    ({{ number_format((float) $program->quantity, 2) }} {{ $program->unit }} left)
                                </option>
                            @endforeach
                        </select>
                    </label><label class="form-field"><span>Quantity <i>*</i></span><input name="quantity" type="number"
                            min="0.01" step="0.01" value="1" required></label><label
                        class="form-field"><span>Release date <i>*</i></span><input name="distribution_date" type="date"
                            value="{{ now()->toDateString() }}" required></label><label
                        class="form-field"><span>Status</span><select name="status">
                            <option value="Distributed">Distributed now</option>
                            <option value="Pending">Pending / scheduled</option>
                        </select></label><label class="form-field"><span>Received by</span><input name="received_by"
                            maxlength="140" placeholder="Beneficiary or representative"></label><label
                        class="form-field full"><span>Notes</span><input name="notes" maxlength="1000"
                            placeholder="Optional distribution notes"></label></div>
                <div class="form-actions"><button class="button button-primary">Save distribution →</button></div>
            </form>
        </section>
    @endunless
    <section class="panel records-panel">
        <div class="table-toolbar">
            <div>
                <strong>{{ $status === 'Distributed' ? 'Completed assistance records' : 'Distribution history' }}</strong><small
                    class="table-sub">A pending record only reduces stock when
                    marked as distributed.</small></div><span>{{ $distributions->total() }} records</span>
            <div class="row-actions">
                @if ($status)
                    <a class="small-action" href="{{ route('distributions.index') }}">All records</a>
                @endif
                <a class="text-link" href="{{ route('reports.export', ['type' => 'distributions']) }}">Export CSV ↓</a>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Beneficiary</th>
                        <th>Barangay</th>
                        <th>Program / Item</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($distributions as $row)
                        <tr>
                            <td>{{ $row->distribution_date?->format('M j, Y') }}</td>
                            <td><strong>{{ $row->farmer->name }}</strong><small
                                    class="table-sub">{{ $row->farmer->beneficiary_code }}</small></td>
                            <td>{{ $row->farmer->barangay }}</td>
                            <td>{{ $row->assistanceProgram->program_name }}<small
                                    class="table-sub">{{ $row->assistanceProgram->item }}</small></td>
                            <td>{{ number_format((float) $row->quantity, 2) }} {{ $row->assistanceProgram->unit }}</td>
                            <td><span class="status-pill {{ strtolower($row->status) }}">{{ $row->status }}</span></td>
                            <td>
                                @if ($row->status === 'Pending')
                                    <form method="POST" action="{{ route('distributions.status', $row) }}">@csrf
                                        @method('PATCH')<button class="small-action">Mark released</button></form>
                                @else<span class="muted">Complete</span>
                                @endif
                                <form method="POST" action="{{ route('distributions.delete', $row) }}" data-confirm="Delete this distribution record? Released stock will be returned to the program.">@csrf @method('DELETE')<button class="small-action danger-action" type="submit">Delete</button></form>
                            </td>
                    </tr>@empty<tr>
                            <td colspan="7" class="empty-state">Wala pay distribution records.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $distributions->links() }}</div>
    </section>
@endsection
