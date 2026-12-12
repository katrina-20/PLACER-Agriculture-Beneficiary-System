@extends('layouts.app')
@section('title', $managedUser->exists ? 'Edit User' : 'Add User')
@section('page-title', 'User Management')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">SYSTEM ADMINISTRATION</p>
            <h2>{{ $managedUser->exists ? 'Update account details' : 'Create a user account' }}</h2>
            <p>Set the account role and barangay access for this login.</p>
        </div>
        <a class="button button-outline" href="{{ route('users.index') }}">← Back to users</a>
    </section>

    <form class="panel form-panel" method="POST" action="{{ $managedUser->exists ? route('users.update', $managedUser) : route('users.store') }}">
        @csrf
        @if ($managedUser->exists) @method('PUT') @endif
        <div class="form-grid">
            <label class="form-field"><span>Full name <i>*</i></span><input name="name" value="{{ old('name', $managedUser->name) }}" required maxlength="140"></label>
            <label class="form-field"><span>Email <i>*</i></span><input type="email" name="email" value="{{ old('email', $managedUser->email) }}" required maxlength="180" autocomplete="username"></label>
            <label class="form-field"><span>Account role <i>*</i></span><select name="role" required data-user-role>
                @foreach (['Administrator', 'Barangay Secretary'] as $role)
                    <option value="{{ $role }}" @selected(old('role', $managedUser->role ?: 'Barangay Secretary') === $role)>{{ $role }}</option>
                @endforeach
            </select></label>
            <label class="form-field"><span>Assigned barangay <i data-barangay-required>*</i></span><select name="barangay" data-user-barangay>
                <option value="">Select barangay</option>
                @foreach ($barangays as $barangay)
                    <option value="{{ $barangay->name }}" @selected(old('barangay', $managedUser->barangay) === $barangay->name)>{{ $barangay->name }}</option>
                @endforeach
            </select></label>
            <label class="form-field"><span>Contact number</span><input name="contact" value="{{ old('contact', $managedUser->contact) }}" maxlength="30"></label>
            <label class="form-field"><span>{{ $managedUser->exists ? 'New password' : 'Password' }} @unless ($managedUser->exists)<i>*</i>@endunless</span><input type="password" name="password" {{ $managedUser->exists ? '' : 'required' }} minlength="8" autocomplete="new-password"></label>
            <label class="form-field"><span>Confirm password</span><input type="password" name="password_confirmation" {{ $managedUser->exists ? '' : 'required' }} minlength="8" autocomplete="new-password"></label>
        </div>
        <div class="form-actions">
            <a class="button button-outline" href="{{ route('users.index') }}">Cancel</a>
            <button class="button button-primary" type="submit">{{ $managedUser->exists ? 'Save changes' : 'Create account' }} →</button>
        </div>
    </form>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const role = document.querySelector('[data-user-role]');
            const barangay = document.querySelector('[data-user-barangay]');
            const requiredMark = document.querySelector('[data-barangay-required]');
            const updateBarangayRequirement = () => {
                const secretary = role.value === 'Barangay Secretary';
                barangay.required = secretary;
                barangay.disabled = !secretary;
                requiredMark.hidden = !secretary;
            };
            role.addEventListener('change', updateBarangayRequirement);
            updateBarangayRequirement();
        });
    </script>
@endsection
