@extends('layouts.app')
@section('title', 'Assistance Records')
@section('page-title', auth()->user()->isAdmin() ? 'Assistance Programs' : 'Assistance Records')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">AGRICULTURAL SUPPORT</p>
            <h2>{{ auth()->user()->isAdmin() ? 'Assistance Programs' : 'Assistance Records' }}</h2>
            <p>Manage assistance inventory and track support available to registered beneficiaries.</p>
        </div>
        <div class="page-heading-actions"><a class="button button-outline" href="{{ route('dashboard') }}">← &nbsp;Back to
                Dashboard</a>
            @if (auth()->user()->isAdmin())
                <button class="button button-primary" type="button" data-open-modal="program-modal">＋ &nbsp;Add
                    program</button>
            @endif
        </div>
    </section>
    @if (auth()->user()->isAdmin())
        <dialog class="modal-card" id="program-modal">
            <form method="POST" action="{{ route('assistance.store') }}">@csrf<div class="modal-head">
                    <div>
                        <p class="eyebrow">NEW ASSISTANCE</p>
                        <h2>Add assistance program</h2>
                    </div><button class="icon-button" type="button" data-close-modal aria-label="Close">×</button>
                </div>
                <div class="form-grid"><label class="form-field full"><span>Program name <i>*</i></span><input
                            name="program_name" required maxlength="150"
                            placeholder="2026 Rice Support Program"></label><label class="form-field"><span>Assistance item
                            <i>*</i></span><input name="item" required maxlength="120"
                            placeholder="Organic fertilizer"></label><label class="form-field"><span>Release
                            date</span><input type="date" name="release_date"></label><label
                        class="form-field"><span>Available stock <i>*</i></span><input type="number" min="0"
                            step="0.01" name="quantity" required></label><label class="form-field"><span>Unit
                            <i>*</i></span><input name="unit" value="packs" required maxlength="40"></label><label
                        class="form-field"><span>Program status</span><select name="status">
                            <option>Scheduled</option>
                            <option>Ongoing</option>
                            <option>Completed</option>
                        </select></label><label class="form-field full"><span>Notes</span>
                        <textarea name="notes" rows="2"></textarea>
                    </label></div>
                <div class="form-actions"><button class="button button-outline" type="button"
                        data-close-modal>Cancel</button><button class="button button-primary">Save program</button></div>
            </form>
        </dialog>
    @endif
    <section class="program-grid">
        @forelse($programs as $program)
            <article class="panel program-card">
                <div class="program-card-top"><span class="program-icon">▣</span><span
                        class="status-pill {{ strtolower($program->status) }}">{{ $program->status }}</span></div>
                <p class="eyebrow">{{ $program->program_name }}</p>
                <h3>{{ $program->item }}</h3>
                <p class="program-date">Release date · {{ $program->release_date?->format('M j, Y') ?? 'To be scheduled' }}
                </p>
                <div class="stock-line"><span>Available
                        stock</span><strong>{{ number_format((float) $program->quantity, 2) }}
                        {{ $program->unit }}</strong></div>
                <div class="stock-track"><span
                        style="width:{{ min(100, max(4, (float) $program->quantity / 5)) }}%"></span>
                </div>
                <div class="stock-line distributed">
                    <span>Distributed</span><strong>{{ number_format((float) $program->distributed_quantity, 2) }}
                        {{ $program->unit }}</strong>
                </div>
                @if ($program->notes)
                    <p class="program-note">{{ $program->notes }}</p>
                @endif
                @if (auth()->user()->isAdmin())
                    <button class="small-action" type="button" data-open-modal="program-edit-{{ $program->id }}">Edit program</button>
                    <dialog class="modal-card" id="program-edit-{{ $program->id }}">
                        <form method="POST" action="{{ route('assistance.update', $program) }}">
                            @csrf @method('PUT')
                            <div class="modal-head"><div><p class="eyebrow">ASSISTANCE MANAGEMENT</p><h2>Edit program</h2></div><button class="icon-button" type="button" data-close-modal aria-label="Close">×</button></div>
                            <div class="form-grid">
                                <label class="form-field full"><span>Program name <i>*</i></span><input name="program_name" value="{{ $program->program_name }}" required maxlength="150"></label>
                                <label class="form-field"><span>Assistance item <i>*</i></span><input name="item" value="{{ $program->item }}" required maxlength="120"></label>
                                <label class="form-field"><span>Release date</span><input type="date" name="release_date" value="{{ $program->release_date?->format('Y-m-d') }}"></label>
                                <label class="form-field"><span>Available stock <i>*</i></span><input type="number" min="0" step="0.01" name="quantity" value="{{ $program->quantity }}" required></label>
                                <label class="form-field"><span>Unit <i>*</i></span><input name="unit" value="{{ $program->unit }}" required maxlength="40"></label>
                                <label class="form-field"><span>Program status</span><select name="status">@foreach (['Scheduled', 'Ongoing', 'Completed'] as $status)<option value="{{ $status }}" @selected($program->status === $status)>{{ $status }}</option>@endforeach</select></label>
                                <label class="form-field full"><span>Notes</span><textarea name="notes" rows="2">{{ $program->notes }}</textarea></label>
                            </div>
                            <div class="form-actions"><button class="button button-outline" type="button" data-close-modal>Cancel</button><button class="button button-primary" type="submit">Save changes</button></div>
                        </form>
                    </dialog>
                        <form method="POST" action="{{ route('assistance.delete', $program) }}"
                            data-confirm="I-delete kining assistance program?">@csrf @method('DELETE')<button
                                class="small-action danger-action">Delete program</button></form>
                @endif
            </article>
        @empty<div class="panel empty-state">Wala pay assistance programs.</div>
        @endforelse
    </section>
    <div class="pagination-wrap">{{ $programs->links() }}</div>
@endsection
