@php
    $navigation = [
        ['Dashboard', 'home', route('dashboard'), 'dashboard'],
        ['Farmer Registration', 'user-plus', route('farmers.create'), 'farmers.create'],
        ['Farmer Applications', 'users', route('applications.index'), 'applications.index'],
        ['Farmer Records', 'users', route('farmers.index'), 'farmers.index'],
        ['Farm Information', 'sprout', route('farms.index'), 'farms.index'],
        ['Assistance Records', 'hand-helping', route('assistance.index'), 'assistance.index'],
        ['Beneficiary & Distribution', 'truck', route('distributions.index'), 'distributions.index'],
        ['Reports', 'chart', route('reports.index'), 'reports.index'],
        ['Notifications', 'bell', route('notifications.index'), 'notifications.index'],
        ['Profile', 'settings', route('profile.index'), 'profile.index'],
        ['Settings', 'settings', route('settings.index'), 'settings.index'],
    ];
@endphp
@include('layouts.partials.sidebar-navigation', ['navigation' => $navigation])
