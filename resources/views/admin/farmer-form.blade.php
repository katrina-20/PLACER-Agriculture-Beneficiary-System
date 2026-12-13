@extends('layouts.app')
@section('title', $farmer->exists ? 'Edit Farmer' : 'Farmer Registration')
@section('page-title', $farmer->exists ? 'Edit Farmer Record' : 'Farmer Registration')
@section('content')
    <section class="page-heading farmer-page-heading">
        <div>
            <p class="eyebrow">BENEFICIARY MANAGEMENT</p>
            <h2>{{ $farmer->exists ? 'Update farmer details' : 'Register a farmer' }}</h2>
            <p>Submit the farmer’s details and required documents for Municipal DA review.</p>
        </div><a class="button button-outline" href="{{ route('farmers.index') }}">← &nbsp;Back to records</a>
    </section>
    <form class="panel form-panel farmer-form-panel" method="POST" enctype="multipart/form-data"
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
            <div class="form-field full">
                <span>Document references</span>
                <p><a href="https://www.da.gov.ph/wp-content/uploads/2025/03/RSBSA-Enrollment-Form-December-2023.pdf" target="_blank" rel="noopener">Download official DA RSBSA form</a></p>
                <p><a href="{{ asset('forms/barangay-certification-draft.html') }}" target="_blank" rel="noopener">Open printable barangay certification draft</a></p>
                <small>The National ID must be the farmer’s actual ID. Get the Tax Declaration copy from the farmer or Municipal Assessor.</small>
            </div>
            @php
                $documentFields = [
                    'rsbsa_form' => ['label' => 'Signed RSBSA enrollment form', 'path' => 'rsbsa_form_path', 'type' => 'rsbsa', 'help' => 'Use the DA form completed and signed by the farmer.'],
                    'national_id' => ['label' => 'Photocopy or Digital National ID', 'path' => 'national_id_path', 'type' => 'national-id', 'help' => 'Upload the farmer’s actual ID; do not use a sample.'],
                    'barangay_certification' => ['label' => 'Barangay certification confirming farm or farm work on the land', 'path' => 'barangay_certification_path', 'type' => 'barangay-certification', 'help' => 'Must be verified and issued by the barangay.'],
                    'tax_declaration' => ['label' => 'Tax declaration', 'path' => 'tax_declaration_path', 'type' => 'tax-declaration', 'help' => 'Upload an actual property record issued by the Assessor.'],
                ];
            @endphp
            @foreach ($documentFields as $field => $document)
                @php($hasDocument = filled($farmer->{$document['path']}))
                <label class="form-field"><span>{{ $document['label'] }} <i>{{ $hasDocument ? '' : '*' }}</i></span>
                    <input name="{{ $field }}" type="file" accept=".jpg,.jpeg,.png,.pdf" @if (!$hasDocument) required @endif>
                    <small>{{ $hasDocument ? 'Optional replacement. ' : 'Required document. ' }}{{ $document['help'] }} JPG, PNG, or PDF; max 5 MB.</small>
                    @if ($hasDocument)
                        <a href="{{ route('applications.document', [$farmer, $document['type']]) }}">View current document</a>
                    @endif
                </label>
            @endforeach
            @if (! $farmer->exists)
                <label class="form-field full"><span>Registration fee <i>*</i></span>
                    <input value="₱150.00" disabled>
                    <span class="fee-confirmation"><input type="checkbox" name="registration_fee_confirmation" value="1" required @checked(old('registration_fee_confirmation'))>
                        <span>I confirm that the ₱150 registration fee was collected.</span></span>
                </label>
            @endif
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
