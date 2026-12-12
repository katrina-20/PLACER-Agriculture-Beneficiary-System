@extends('layouts.app')
@section('title', 'Profile & Settings')
@section('page-title', auth()->user()->isAdmin() ? 'Profile & Settings' : 'Profile')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">ACCOUNT</p>
            <h2>{{ auth()->user()->isAdmin() ? 'Profile & Settings' : 'User Profile' }}</h2>
            <p>Update your contact details and keep your account secure.</p>
        </div>
    </section>
    <section class="panel account-panel">
        <div class="panel-heading">
            <div>
                <h2>Account details</h2>
                <p>Your PLACER Agriculture Service account information</p>
            </div><span
                class="avatar large-avatar">{{ collect(explode(' ', auth()->user()->name))->take(2)->map(fn($n) => mb_substr($n, 0, 1))->implode('') }}</span>
        </div>
        <form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')<div class="form-grid"><label
                    class="form-field"><span>Full name <i>*</i></span><input name="name" required maxlength="140"
                        value="{{ old('name', $user->name) }}"></label><label class="form-field"><span>Email address
                        <i>*</i></span><input type="email" name="email" required maxlength="180"
                        value="{{ old('email', $user->email) }}"></label><label class="form-field"><span>Contact
                        number</span><input name="contact" maxlength="30"
                        value="{{ old('contact', $user->contact) }}"></label><label class="form-field"><span>Account
                        role</span><input value="{{ $user->role }}" disabled></label>
                @if (!$user->isAdmin())
                    <label class="form-field"><span>Assigned barangay</span><input value="{{ $user->barangay }}"
                            disabled></label>
                @endif
            </div>
            <div class="form-actions"><button class="button button-primary">Save profile →</button></div>
        </form>
    </section>
    <section class="panel account-panel">
        <div class="panel-heading">
            <div>
                <h2>Change password</h2>
                <p>Use a strong password with at least 8 characters.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('profile.password') }}">@csrf @method('PUT')<div class="form-grid"><label
                    class="form-field full"><span>Current password <i>*</i></span><input type="password"
                        name="current_password" autocomplete="current-password" required></label><label
                    class="form-field"><span>New password <i>*</i></span><input type="password" name="password"
                        minlength="8" autocomplete="new-password" required></label><label class="form-field"><span>Confirm
                        new password <i>*</i></span><input type="password" name="password_confirmation" minlength="8"
                        autocomplete="new-password" required></label></div>
            <div class="form-actions"><button class="button button-primary">Update password →</button></div>
        </form>
    </section>
@endsection
