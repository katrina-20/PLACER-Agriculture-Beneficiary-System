@extends('layouts.app')
@section('title', 'Farm Information')
@section('page-title', 'Farm Information')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">FARMER PROFILE</p>
            <h2>{{ request('crop_type') ? 'Farmers by Crop Type · ' . request('crop_type') : 'Farm Information' }}</h2>
            <p>{{ request('crop_type') ? 'Farm records for this crop type.' : 'Review crop types, cultivated area, and locations reported by registered farmers.' }}
            </p>
        </div>
        <div class="page-heading-actions"><a class="button button-outline" href="{{ route('dashboard') }}">← &nbsp;Back to
                Dashboard</a><a class="button button-primary" href="{{ route('farms.create') }}">＋ &nbsp;Add farm record</a>
        </div>
    </section>
    <section class="panel records-panel">
        <div class="table-toolbar">
            <span>{{ request('crop_type') ? 'Crop type: ' . request('crop_type') : 'Farm profiles' }}</span><span>{{ $farms->total() }}
                records</span></div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Farmer</th>
                        <th>Crop type</th>
                        <th>Area</th>
                        <th>Location / Barangay</th>
                        <th>Season</th>
                        <th>Notes</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($farms as $farm)
                        <tr>
                            <td><strong>{{ $farm->farmer->name }}</strong><small
                                    class="table-sub">{{ $farm->farmer->beneficiary_code }}</small></td>
                            <td>{{ $farm->crop_type }}</td>
                            <td>{{ number_format((float) $farm->area_ha, 2) }} ha</td>
                            <td>{{ $farm->location ?: $farm->farmer->barangay }}</td>
                            <td>{{ $farm->season }}</td>
                            <td>{{ $farm->notes ?: '—' }}</td>
                            <td>
                                <a class="small-action" href="{{ route('farms.edit', $farm) }}">Edit</a>
                                <form method="POST" action="{{ route('farms.delete', $farm) }}"
                                    data-confirm="Tangtangon kining farm record?"><button
                                        class="small-action danger-action">Remove</button>@csrf @method('DELETE')</form>
                            </td>
                    </tr>@empty<tr>
                            <td colspan="7" class="empty-state">Wala pay farm information. Idugang ang unang record.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $farms->links() }}</div>
    </section>
@endsection
