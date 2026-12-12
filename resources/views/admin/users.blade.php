@extends('layouts.app')
@section('title', 'User Management')
@section('page-title', 'User Management')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">SYSTEM ADMINISTRATION</p>
            <h2>Accounts and access</h2>
            <p>Create and maintain administrator and barangay secretary accounts.</p>
        </div>
        <a class="button button-primary" href="{{ route('users.create') }}">＋ Add user</a>
    </section>

    <section class="panel records-panel">
        <form class="table-toolbar" method="GET">
            <label class="search-box">⌕ <input name="q" value="{{ request('q') }}" placeholder="Search name, email, role, or barangay" aria-label="Search users"></label>
            <span>{{ $users->total() }} accounts</span>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Barangay</th><th>Contact</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($users as $managedUser)
                        <tr>
                            <td><strong>{{ $managedUser->name }}</strong></td>
                            <td>{{ $managedUser->email }}</td>
                            <td><span class="status-pill {{ $managedUser->isAdmin() ? 'active' : 'pending' }}">{{ $managedUser->role }}</span></td>
                            <td>{{ $managedUser->barangay ?: 'All barangays' }}</td>
                            <td>{{ $managedUser->contact ?: '—' }}</td>
                            <td class="action-cell">
                                <a class="small-action" href="{{ route('users.edit', $managedUser) }}">Edit</a>
                                @if (! $managedUser->is(auth()->user()))
                                    <form method="POST" action="{{ route('users.delete', $managedUser) }}" data-confirm="Delete this user account?">@csrf @method('DELETE')<button class="small-action danger-action" type="submit">Delete</button></form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-state">No user accounts match this search.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $users->links() }}</div>
    </section>
@endsection
