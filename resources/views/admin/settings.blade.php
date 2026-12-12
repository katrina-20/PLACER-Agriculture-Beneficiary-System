@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'Settings')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">ACCOUNT SETTINGS</p>
            <h2>Settings</h2>
            <p>Keep your account secure by updating your password.</p>
        </div>
    </section>
    <section class="panel account-panel" id="account-settings">
        <div class="panel-heading">
            <div>
                <h2>Security Settings</h2>
                <p>Change the password for your PLACER Agriculture Service account.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('profile.password') }}">@csrf @method('PUT')
            <div class="form-grid">
                <label class="form-field full"><span>Current password <i>*</i></span><input type="password"
                        name="current_password" autocomplete="current-password" required></label>
                <label class="form-field"><span>New password <i>*</i></span><input type="password" name="password"
                        minlength="8" autocomplete="new-password" required></label>
                <label class="form-field"><span>Confirm new password <i>*</i></span><input type="password"
                        name="password_confirmation" minlength="8" autocomplete="new-password" required></label>
            </div>
            <div class="form-actions"><button class="button button-primary" type="submit">Update password →</button></div>
        </form>
    </section>
@endsection
