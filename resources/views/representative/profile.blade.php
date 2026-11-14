@extends('representative.layouts.app')
@section('title')<title>{{ websiteTitle('My Profile') }}</title>@endsection
@section('contents')

<div class="rp-head">
    <div>
        <h1>My Profile</h1>
        <p>Your account details and password</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="rp-card rp-card-pad text-center">
            <img src="{{ $user->avatar(200) }}" alt="{{ $user->name }}" class="rp-avatar lg mx-auto">
            <h2 class="mt-3 mb-1" style="font-size:1.15rem;font-weight:700;">{{ $user->name }}</h2>
            <span class="rp-pill approved">Representative</span>
            <div class="d-flex justify-content-around mt-4 pt-3" style="border-top:1px solid var(--rp-line);">
                <div><div class="rp-stat-num m-0">{{ $farmerCount }}</div><small class="text-muted">Farmers</small></div>
                <div><div class="rp-stat-num m-0">{{ $approvedCount }}</div><small class="text-muted">Approved</small></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <form method="POST" enctype="multipart/form-data" class="rp-card mb-4">
            @csrf
            <input type="hidden" name="action" value="details">
            <div class="rp-section">
                <h6><i class="fa-solid fa-id-card"></i>Account Details</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="rp-label" for="name">Full Name <span class="req">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="rp-input @error('name') is-invalid @enderror" maxlength="100" required>
                        @error('name')<div class="rp-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="rp-label" for="mobile">Phone Number</label>
                        <input type="text" id="mobile" name="mobile" value="{{ old('mobile', $user->mobile) }}" class="rp-input @error('mobile') is-invalid @enderror" maxlength="20">
                        @error('mobile')<div class="rp-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="rp-label">Email</label>
                        <input type="text" value="{{ $user->email }}" class="rp-input" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="rp-label" for="photo">Photo</label>
                        <input type="file" id="photo" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
                        @error('photo')<div class="rp-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="rp-form-foot"><button type="submit" class="rp-btn rp-btn-primary">Save Changes</button></div>
        </form>

        <form method="POST" class="rp-card">
            @csrf
            <input type="hidden" name="action" value="password">
            <div class="rp-section">
                <h6><i class="fa-solid fa-lock"></i>Change Password</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="rp-label" for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="rp-input @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="rp-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="rp-label" for="password">New Password</label>
                        <input type="password" id="password" name="password" class="rp-input @error('password') is-invalid @enderror" minlength="8" required>
                        @error('password')<div class="rp-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="rp-label" for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="rp-input" minlength="8" required>
                    </div>
                </div>
            </div>
            <div class="rp-form-foot"><button type="submit" class="rp-btn rp-btn-primary">Change Password</button></div>
        </form>
    </div>
</div>

@endsection
