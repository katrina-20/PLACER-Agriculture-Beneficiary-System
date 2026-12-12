@extends('layouts.app')
@section('title', $farm->exists ? 'Edit Farm Information' : 'Add Farm Information')
@section('page-title', 'Farm Information')
@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">FARMER PROFILE</p>
            <h2>{{ $farm->exists ? 'Edit farm information' : 'Add farm information' }}</h2>
            <p>Connect a crop and cultivated area to a registered farmer.</p>
        </div><a class="button button-outline" href="{{ route('farms.index') }}">← &nbsp;Back</a>
    </section>
    <form class="panel form-panel" method="POST" action="{{ $farm->exists ? route('farms.update', $farm) : route('farms.store') }}">@csrf @if ($farm->exists) @method('PUT') @endif<div class="form-section-title"><span
                class="section-icon">⌖</span><span><strong>Farm details</strong><small>Crop, area, and
                    location</small></span></div>
        <div class="form-grid">
            <label class="form-field full"><span>Farmer <i>*</i></span><select name="farmer_id" required>
                    <option value="">Select beneficiary</option>
                    @foreach ($farmers as $farmer)
                        <option value="{{ $farmer->id }}" @selected(old('farmer_id', $farm->farmer_id) == $farmer->id)>{{ $farmer->name }} ·
                            {{ $farmer->beneficiary_code }} ({{ $farmer->barangay }})</option>
                    @endforeach
                </select>
            </label>
            <label class="form-field"><span>Crop type <i>*</i></span><input name="crop_type" value="{{ old('crop_type', $farm->crop_type) }}"
                    required placeholder="Rice, corn, vegetables"></label><label class="form-field"><span>Farm area
                    (hectares) <i>*</i></span><input name="area_ha" type="number" step="0.01" min="0"
                    value="{{ old('area_ha', $farm->area_ha) }}" required></label>
            <label class="form-field"><span>Location / Barangay</span><input name="location" value="{{ old('location', $farm->location) }}"
                    placeholder="Farm location"></label><label class="form-field"><span>Cropping season
                    <i>*</i></span><select name="season">
                    @foreach (['Wet Season', 'Dry Season', 'Year-round', 'Other'] as $s)
                        <option @selected(old('season', $farm->season ?: 'Wet Season') === $s)>{{ $s }}</option>
                    @endforeach
                </select></label>
            <label class="form-field full"><span>Notes</span>
                <textarea name="notes" rows="3" placeholder="Irrigation, soil, or other notes">{{ old('notes', $farm->notes) }}</textarea>
            </label>
        </div>
        <div class="form-actions"><a class="button button-outline" href="{{ route('farms.index') }}">Cancel</a><button
                class="button button-primary">{{ $farm->exists ? 'Save changes' : 'Save farm record' }} →</button></div>
    </form>
@endsection
