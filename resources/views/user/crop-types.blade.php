@extends('layouts.app')
@section('title', 'Farmers by Crop Type')
@section('page-title', 'Farm Information')
@section('content')
    @php
        $cropTotal = max(1, (int) $totalFarmRecords);
        $cropColors = ['#18bd83', '#ffc328', '#ff786b', '#7386e9', '#14583b', '#45a3c7'];
        $cropOffset = 0;
    @endphp
    <section class="page-heading">
        <div>
            <p class="eyebrow">FARM INFORMATION</p>
            <h2>Farmers by Crop Type</h2>
            <p>Crop records, farmer counts, and cultivated area across {{ number_format($totalFarmers) }} farmer profiles.
            </p>
        </div><a class="button button-outline" href="{{ route('dashboard') }}">← &nbsp;Back to Dashboard</a>
    </section>

    <section class="crop-overview-grid">
        <article class="panel crop-overview-chart">
            <h2>Crop Proportions</h2>
            @if ($cropTypes->isNotEmpty())
                <div class="crop-chart-layout">
                    <div class="crop-donut" role="img" aria-label="Farm records by crop type">
                        <svg viewBox="0 0 42 42" aria-hidden="true">
                            <circle class="crop-donut-track" cx="21" cy="21" r="15.9155" />
                            <g transform="rotate(-90 21 21)">
                                @foreach ($cropTypes as $index => $crop)
                                    @php($percent = round(((int) $crop->farm_records / $cropTotal) * 100, 2))
                                    <circle cx="21" cy="21" r="15.9155" fill="none"
                                        stroke="{{ $cropColors[$index % count($cropColors)] }}" stroke-width="5"
                                        pathLength="100" stroke-dasharray="{{ $percent }} {{ 100 - $percent }}"
                                        stroke-dashoffset="{{ -$cropOffset }}" />
                                    @php($cropOffset += $percent)
                                @endforeach
                            </g>
                        </svg>
                        <span><strong>{{ number_format($totalFarmers) }}</strong><small>Farmers</small></span>
                    </div>
                    <ul class="crop-legend">
                        @foreach ($cropTypes as $index => $crop)
                            <li><i
                                    style="background:{{ $cropColors[$index % count($cropColors)] }}"></i><span>{{ $crop->crop_type }}</span><strong>{{ number_format(round(((int) $crop->farm_records / $cropTotal) * 100)) }}%</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <p class="empty-state">Wala pay crop records.</p>
            @endif
        </article>
        <div class="crop-summary-grid">
            @forelse ($cropTypes as $index => $crop)
                <a class="crop-summary-card" href="{{ route('farms.index', ['crop_type' => $crop->crop_type]) }}">
                    <span class="crop-summary-dot"
                        style="background:{{ $cropColors[$index % count($cropColors)] }}"></span>
                    <strong>{{ $crop->crop_type }}</strong>
                    <b>{{ number_format(round(((int) $crop->farm_records / $cropTotal) * 100)) }}%</b>
                    <small>{{ number_format($crop->farmers_count) }} farmers ·
                        {{ number_format((float) $crop->total_area, 1) }} ha</small>
                </a>
            @empty
                <div class="panel empty-state">Wala pay crop records.</div>
            @endforelse
        </div>
    </section>

    <section class="panel records-panel">
        <div class="panel-heading">
            <h2>Crop Type Distribution Details</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Crop Type</th>
                        <th>Farmers Count</th>
                        <th>Percentage</th>
                        <th>Top Barangay</th>
                        <th>Average Farm Size</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cropTypes as $crop)
                        <tr>
                            <td><a class="text-link"
                                    href="{{ route('farms.index', ['crop_type' => $crop->crop_type]) }}">{{ $crop->crop_type }}</a>
                            </td>
                            <td>{{ number_format($crop->farmers_count) }}</td>
                            <td>{{ number_format(((int) $crop->farm_records / $cropTotal) * 100, 1) }}%</td>
                            <td>{{ $topBarangays->get($crop->crop_type, collect())->first()?->barangay ?? '—' }}</td>
                            <td>{{ number_format((float) $crop->average_area, 2) }} ha</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">Wala pay crop records.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
