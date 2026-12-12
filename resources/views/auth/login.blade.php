@extends('layouts.app')
@section('title', 'Welcome to PLACER')
@section('guest-content')
    @php
        $loginRole = old('login_role', 'admin');
        $loginRole = in_array($loginRole, ['admin', 'user'], true) ? $loginRole : 'admin';
    @endphp
    <main class="login-page">
        <section class="login-hero"><img class="login-image" src="{{ asset('images/placer-login.jpg') }}"
                alt="PLACER Agriculture Service beneficiary registration and distribution monitoring system, shown over a farm landscape">
        </section>
        <section class="login-brand-banner" aria-label="PLACER Agriculture Service">
            <div class="login-brand-mark">♧</div>
            <div class="login-brand-copy">
                <div class="login-brand-name">PLACER <small>AGRICULTURE SERVICE</small></div>
                <h2>Beneficiary Registration and Distribution Monitoring System</h2>
                <p>Empowering local farmers, streamlining resource distribution, and cultivating a more sustainable,
                    prosperous Placer.</p>
            </div>
        </section>
        <section class="login-side">
            <section class="login-card">
                <div class="login-leaf">♧</div>
                <h1>Welcome to PLACER</h1>
                <p class="login-subtitle">Municipal Agriculture Office Management System</p>
                <div class="login-tabs" role="group" aria-label="Choose account type">
                    <button class="login-tab {{ $loginRole === 'admin' ? 'active' : '' }}" type="button"
                        data-login-role="admin"
                        aria-pressed="{{ $loginRole === 'admin' ? 'true' : 'false' }}">Administrator</button>
                    <button class="login-tab {{ $loginRole === 'user' ? 'active' : '' }}" type="button"
                        data-login-role="user" aria-pressed="{{ $loginRole === 'user' ? 'true' : 'false' }}">Barangay
                        User</button>
                </div>
                <form method="POST" action="{{ route('login.store') }}" class="login-form">@csrf
                    <input type="hidden" name="login_role" value="{{ $loginRole }}" data-login-role-value>
                    <label class="field-label" for="email">Email address</label>
                    <div class="input-wrap"><span>♙</span><input id="email" type="email" name="email"
                            value="{{ old('email') }}" autocomplete="username" required></div>
                    <label class="field-label" for="password">Password</label>
                    <div class="input-wrap"><span>▣</span><input id="password" type="password" name="password"
                            autocomplete="current-password" required><button type="button" data-toggle-password
                            aria-label="Show password">◉</button></div>
                    <div class="login-options"><label><input type="checkbox" name="remember"> Remember
                            me</label><span>Municipality of Placer</span></div>
                    <button class="button button-primary login-submit" type="submit"><span
                            data-login-button>{{ $loginRole === 'admin' ? 'Admin-Login' : 'User-Login' }}</span>
                        <span>→</span></button>
                </form>
                <div class="login-org"><strong>▦ &nbsp;Municipality of Placer</strong><small>Office of the Municipal
                        Agriculturist</small></div>
                <p class="login-quote">“Tabang para sa magsasaka, mas maunlad na Placer.”</p>
                @if ($errors->any())
                    <div class="login-error">{{ $errors->first() }}</div>
                @endif
            </section>
        </section>
    </main>
@endsection
