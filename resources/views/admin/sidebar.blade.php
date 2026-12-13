@php
    $navigation = [
        ['Dashboard', 'home', route('dashboard'), 'dashboard'],
        ['Applications for Review', 'users', route('applications.index'), 'applications.index'],
        ['Barangays', 'map-pin', route('barangays.index'), 'barangays.index'],
        ['Farm Information', 'sprout', route('farms.index'), 'farms.index'],
        ['Agricultural Assistance', 'hand-helping', route('assistance.index'), 'assistance.index'],
        ['Beneficiary Management', 'shield', route('farmers.index'), 'farmers.index'],
        ['Distribution Monitoring', 'truck', route('distributions.index'), 'distributions.index'],
        ['Reports', 'chart', route('reports.index'), 'reports.index'],
        ['User Management', 'users-cog', route('users.index'), 'users.index'],
        ['Settings', 'settings', route('profile.index'), 'profile.index'],
    ];
@endphp
@include('layouts.partials.sidebar-navigation', ['navigation' => $navigation])
