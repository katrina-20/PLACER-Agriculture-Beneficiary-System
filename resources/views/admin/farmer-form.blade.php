@extends('layouts.app')
@section('title', $farmer->exists ? 'Edit Farmer' : 'Farmer Registration')
@section('page-title', $farmer->exists ? 'Edit Farmer Record' : 'Farmer Registration')
@section('content')
    <section class="page-heading farmer-page-heading">
        <div>
            <p class="eyebrow">BENEFICIARY MANAGEMENT</p>
            <h2>{{ $farmer->exists ? 'Update farmer details' : 'Register a farmer' }}</h2>
            <p>Enter accurate beneficiary, household, and barangay information.</p>
        </div><a class="button button-outline" href="{{ route('farmers.index') }}">← &nbsp;Back to records</a>
    </section>
    <form class="panel form-panel farmer-form-panel" method="POST"
        action="{{ $farmer->exists ? route('farmers.update', $farmer) : route('farmers.store') }}">@csrf @if ($farmer->exists)
            @method('PUT')
        @endif
        <div class="form-section-title"><span class="section-icon">♧</span><span><strong>Beneficiary
                    information</strong><small>Basic personal and household details</small></span></div>
        <div class="form-grid">
            <label class="form-field full"><span>Full name <i>*</i></span><input name="name"
                    value="{{ old('name', $farmer->name) }}" required maxlength="140"
                    placeholder="First name, middle name, last name"></label>
            <label class="form-field"><span>Sex <i>*</i></span><select name="sex" required>
                    @foreach (['Male', 'Female', 'Prefer not to say'] as $value)
                        <option @selected(old('sex', $farmer->sex ?: 'Prefer not to say') === $value)>{{ $value }}</option>
                    @endforeach
                </select>
            </label>
            <label class="form-field"><span>Age</span><input name="age" type="number" min="18" max="120"
                    value="{{ old('age', $farmer->age) }}" placeholder="Age"></label>
            <label class="form-field"><span>Contact number</span><input name="contact" type="tel"
                    value="{{ old('contact', $farmer->contact) }}" maxlength="30" placeholder="09XX XXX XXXX"></label>
            <label class="form-field"><span>Household size <i>*</i></span><input name="household_size" type="number"
                    min="1" max="100" value="{{ old('household_size', $farmer->household_size ?: 1) }}"
                    required></label>
            <label class="form-field"><span>Barangay <i>*</i></span>
                @if (auth()->user()->isAdmin())
                    <select name="barangay" required>
                        <option value="">Select barangay</option>
                        @foreach ($barangays as $barangay)
                            <option value="{{ $barangay->name }}" @selected(old('barangay', $farmer->barangay) === $barangay->name)>{{ $barangay->name }}
                            </option>
                        @endforeach
                    </select>
                @else<input value="{{ auth()->user()->barangay }}" disabled><input type="hidden" name="barangay"
                        value="{{ auth()->user()->barangay }}">
                @endif
            </label>
            <label class="form-field full"><span>Home address</span><input name="address"
                    value="{{ old('address', $farmer->address) }}" maxlength="220"
                    placeholder="Purok, sitio, or street address"></label>
            @if ($farmer->exists)
                <label class="form-field"><span>Beneficiary status</span><select name="status">
                        <option @selected(old('status', $farmer->status) === 'Active')>Active</option>
                        <option @selected(old('status', $farmer->status) === 'Inactive')>Inactive</option>
                    </select></label>
            @endif
        </div>
        <div class="form-actions"><a class="button button-outline" href="{{ route('farmers.index') }}">Cancel</a><button
                class="button button-primary" type="submit">{{ $farmer->exists ? 'Save changes' : 'Save registration' }}
                →</button></div>
    </form>
@endsection
