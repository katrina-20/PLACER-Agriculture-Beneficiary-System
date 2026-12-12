@extends('layouts.app')
@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">SYSTEM UPDATES</p>
            <h2>Notifications</h2>
            <p>Recent updates and alerts from the agriculture service system.</p>
        </div>
        <form method="POST" action="{{ route('notifications.read') }}">@csrf<button class="button button-outline">✓ &nbsp;Mark
                all as read</button></form>
    </section>
    <section class="notification-list">
        @forelse($notifications as $note)
            <article class="panel notification-item"><span
                    class="notification-icon {{ $note->kind }}">{{ $note->kind === 'success' ? '✓' : '♧' }}</span>
                <div class="notification-copy"><strong>{{ $note->title }}</strong>
                    <p>{{ $note->body }}</p><small>{{ $note->created_at->format('M j, Y · g:i A') }}</small>
                </div>
                @if (!$note->read_at)
                    <span class="new-label">NEW</span>
                @endif
            </article>
        @empty<div class="panel empty-state">You’re all caught up. Wala pay notifications.</div>
        @endforelse
        <div class="pagination-wrap">{{ $notifications->links() }}</div>
    </section>
@endsection
