@extends('representative.layouts.app')
@section('title')<title>{{ websiteTitle($farmer->exists ? 'Edit Farmer' : 'Add New Farmer') }}</title>@endsection
@section('contents')

@php
    $val = fn ($field, $default = null) => old($field, $default);
    $err = fn ($field) => $errors->has($field) ? 'is-invalid' : '';
@endphp

<a href="{{ $farmer->exists ? route('representative.farmerView', $farmer->id) : route('representative.farmers') }}" class="rp-back"><i class="fa-solid fa-arrow-left"></i> Back</a>
<div class="rp-head">
    <div>
        <h1>{{ $farmer->exists ? 'Edit Farmer' : 'Add New Farmer' }}</h1>
        <p>{{ $farmer->exists ? 'Saving sends the profile to the admin for approval again.' : 'Fill in the farmer\'s information. The admin reviews it before the profile is approved.' }}</p>
    </div>
</div>

@if ($farmer->exists && $farmer->review_note && in_array($farmer->status, ['rejected', 'changes']))
<div class="rp-status-box {{ $farmer->status }} mb-4">
    <span class="rp-pill {{ $farmer->status }}">{{ $farmer->statusLabel() }}</span>
    <p class="text-dark"><b>Admin:</b> {{ $farmer->review_note }}</p>
</div>
@endif

<form method="POST" enctype="multipart/form-data" class="rp-card" style="max-width:920px;">
    @csrf

    <div class="rp-section">
        <h6><i class="fa-solid fa-user"></i>Personal Information</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="rp-label" for="name">Full Name <span class="req">*</span></label>
                <input type="text" id="name" name="name" value="{{ $val('name', $farmer->name) }}" class="rp-input {{ $err('name') }}" placeholder="Enter farmer's name" maxlength="100" required>
                @error('name')<div class="rp-error">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="rp-label" for="phone">Phone Number <span class="req">*</span></label>
                <input type="tel" id="phone" name="phone" value="{{ $val('phone', $farmer->phone) }}" class="rp-input {{ $err('phone') }}" placeholder="01XXXXXXXXX" maxlength="20" required>
                @error('phone')<div class="rp-error">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="rp-label" for="date_of_birth">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ $val('date_of_birth', $farmer->date_of_birth?->format('Y-m-d')) }}" max="{{ now()->subDay()->format('Y-m-d') }}" class="rp-input {{ $err('date_of_birth') }}">
                @error('date_of_birth')<div class="rp-error">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="rp-label" for="gender">Gender</label>
                <select id="gender" name="gender" class="rp-input {{ $err('gender') }}">
                    <option value="">Select gender</option>
                    @foreach (\App\Models\Farmer::GENDERS as $gender)
                    <option value="{{ $gender }}" {{ $val('gender', $farmer->gender) == $gender ? 'selected' : '' }}>{{ $gender }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="rp-label">Photo</label>
                <div class="rp-photo-pick">
                    @if ($farmer->exists)
                        @include('representative.partials.avatar', ['farmer' => $farmer, 'class' => 'lg'])
                    @else
                        <span class="rp-avatar lg"><i class="fa-solid fa-user"></i></span>
                    @endif
                    <div>
                        <input type="file" name="photo" accept="image/*" class="form-control {{ $err('photo') }}" style="max-width:320px;">
                        <div class="text-muted small mt-1">Optional. JPG, PNG or WebP, up to 10 MB.</div>
                        @error('photo')<div class="rp-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rp-section">
        <h6><i class="fa-solid fa-location-dot"></i>Address Information</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="rp-label" for="district">District <span class="req">*</span></label>
                <select id="district" name="district" class="rp-input {{ $err('district') }}" required>
                    <option value="">Select district</option>
                    @foreach ($districts as $district)
                    <option value="{{ $district->id }}" {{ $val('district', $farmer->district_id) == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                    @endforeach
                </select>
                @error('district')<div class="rp-error">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="rp-label" for="upazila">Upazila <span class="req">*</span></label>
                <select id="upazila" name="upazila" class="rp-input {{ $err('upazila') }}" required>
                    <option value="">{{ $upazilas->isEmpty() ? 'Select a district first' : 'Select upazila' }}</option>
                    @foreach ($upazilas as $upazila)
                    <option value="{{ $upazila->id }}" {{ $val('upazila', $farmer->upazila_id) == $upazila->id ? 'selected' : '' }}>{{ $upazila->name }}</option>
                    @endforeach
                </select>
                @error('upazila')<div class="rp-error">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="rp-label" for="union_name">Union</label>
                <input type="text" id="union_name" name="union_name" value="{{ $val('union_name', $farmer->union_name) }}" class="rp-input {{ $err('union_name') }}" placeholder="Enter union name" maxlength="100">
            </div>
            <div class="col-md-6">
                <label class="rp-label" for="village">Village</label>
                <input type="text" id="village" name="village" value="{{ $val('village', $farmer->village) }}" class="rp-input {{ $err('village') }}" placeholder="Enter village name" maxlength="100">
            </div>
        </div>
    </div>

    <div class="rp-section">
        <h6><i class="fa-solid fa-seedling"></i>Land &amp; Farming</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="rp-label" for="land_holding">Land Holding (Decimal)</label>
                <input type="number" id="land_holding" name="land_holding" value="{{ $val('land_holding', $farmer->land_holding !== null ? rtrim(rtrim((string) $farmer->land_holding, '0'), '.') : null) }}" step="any" min="0" class="rp-input {{ $err('land_holding') }}" placeholder="e.g. 1.5">
                @error('land_holding')<div class="rp-error">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="rp-label" for="farming_type">Farming Type</label>
                <select id="farming_type" name="farming_type" class="rp-input {{ $err('farming_type') }}">
                    <option value="">Select farming type</option>
                    @foreach (\App\Models\Farmer::FARMING_TYPES as $type)
                    <option value="{{ $type }}" {{ $val('farming_type', $farmer->farming_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="rp-form-foot">
        <a href="{{ $farmer->exists ? route('representative.farmerView', $farmer->id) : route('representative.farmers') }}" class="rp-btn rp-btn-light">Cancel</a>
        <button type="submit" class="rp-btn rp-btn-primary"><i class="fa-solid fa-paper-plane"></i> Save &amp; Submit</button>
    </div>
</form>

@endsection

@push('js')
<script>
    // Upazilas of the chosen district.
    document.getElementById('district').addEventListener('change', function () {
        var select = document.getElementById('upazila');
        select.innerHTML = '<option value="">' + (this.value ? 'Loading...' : 'Select a district first') + '</option>';
        if (!this.value) { return; }
        fetch(@json(route('representative.upazilas', 0)).replace(/0$/, this.value), { headers: { 'Accept': 'application/json' } })
            .then(function (res) { return res.json(); })
            .then(function (list) {
                select.innerHTML = '<option value="">Select upazila</option>';
                list.forEach(function (u) {
                    var o = document.createElement('option');
                    o.value = u.id; o.textContent = u.name;
                    select.appendChild(o);
                });
            })
            .catch(function () { select.innerHTML = '<option value="">Could not load, try again</option>'; });
    });
</script>
@endpush
