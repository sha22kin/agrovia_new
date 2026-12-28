<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ websiteTitle('Become a Representative') }}</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset(general()->favicon()) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="{{asset('public/libs/font-awesome-6.5.2/css/all.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ assetV('public/representative/css/rep.css') }}">
    @include('partials.translate')
</head>
<body class="rp">
@include('partials.langButton', ['class' => 'lang-corner'])
@php $err = fn ($field) => $errors->has($field) ? 'is-invalid' : ''; @endphp
<div class="rp-login">
    <div class="rp-login-card rp-register-card">
        <div class="rp-login-art">
            <a href="{{ route('index') }}" class="brand">
                <img src="{{ asset(general()->favicon()) }}" alt="">
                <span>{{ general()->title ?: 'Agroviea' }}</span>
            </a>
            <p>Better Farmers<br>Brighter Future</p>
            <ul class="rp-register-steps">
                <li><span>1</span>Fill in this form</li>
                <li><span>2</span>Our team checks and approves you</li>
                <li><span>3</span>Start registering farmers in your area</li>
            </ul>
        </div>

        <form action="{{ route('representative.register') }}" method="POST" class="rp-login-form">
            @csrf
            <h1>Become a Representative</h1>
            <p>Register farmers in your area and help them join {{ general()->title ?: 'Agroviea' }}.</p>

            <div class="rp-reg-grid">
                <div class="full">
                    <label class="rp-label" for="name">Full Name <span class="req">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="rp-input {{ $err('name') }}" placeholder="Your full name" maxlength="100" required autofocus>
                    @error('name')<div class="rp-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="rp-label" for="mobile">Phone Number <span class="req">*</span></label>
                    <input type="tel" id="mobile" name="mobile" value="{{ old('mobile') }}" class="rp-input {{ $err('mobile') }}" placeholder="01XXXXXXXXX" maxlength="20" required>
                    @error('mobile')<div class="rp-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="rp-label" for="email">Email <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="rp-input {{ $err('email') }}" placeholder="you@example.com" maxlength="100" required>
                    @error('email')<div class="rp-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="rp-label" for="district">Working District <span class="req">*</span></label>
                    <select id="district" name="district" class="rp-input {{ $err('district') }}" required>
                        <option value="">Select district</option>
                        @foreach ($districts as $district)
                        <option value="{{ $district->id }}" {{ old('district') == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                        @endforeach
                    </select>
                    @error('district')<div class="rp-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="rp-label" for="upazila">Working Upazila <span class="req">*</span></label>
                    <select id="upazila" name="upazila" class="rp-input {{ $err('upazila') }}" required>
                        <option value="">{{ $upazilas->isEmpty() ? 'Select a district first' : 'Select upazila' }}</option>
                        @foreach ($upazilas as $upazila)
                        <option value="{{ $upazila->id }}" {{ old('upazila') == $upazila->id ? 'selected' : '' }}>{{ $upazila->name }}</option>
                        @endforeach
                    </select>
                    @error('upazila')<div class="rp-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="rp-label" for="gender">Gender</label>
                    <select id="gender" name="gender" class="rp-input">
                        <option value="">Select gender</option>
                        @foreach (\App\Models\Farmer::GENDERS as $gender)
                        <option value="{{ $gender }}" {{ old('gender') == $gender ? 'selected' : '' }}>{{ $gender }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="rp-label" for="address">Address</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}" class="rp-input {{ $err('address') }}" placeholder="Village, union" maxlength="191">
                </div>
                <div>
                    <label class="rp-label" for="password">Password <span class="req">*</span></label>
                    <input type="password" id="password" name="password" class="rp-input {{ $err('password') }}" placeholder="At least 8 characters" minlength="8" required>
                    @error('password')<div class="rp-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="rp-label" for="password_confirmation">Confirm Password <span class="req">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="rp-input" minlength="8" required>
                </div>
                <div class="full">
                    <label style="display:flex;align-items:flex-start;gap:8px;font-size:13px;cursor:pointer;">
                        <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} style="accent-color:var(--rp-green-600);width:16px;height:16px;margin-top:2px;" required>
                        The information I gave is correct. I will register farmers only with their consent.
                    </label>
                    @error('terms')<div class="rp-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <button type="submit" class="rp-btn rp-btn-primary" style="width:100%;height:46px;margin-top:20px;">Register</button>

            <p style="margin:18px 0 0;text-align:center;color:var(--rp-muted);font-size:13px;">
                Already a representative? <a href="{{ route('representative.login') }}" style="font-weight:600;text-decoration:none;">Login</a>
            </p>
        </form>
    </div>
</div>
<script>
    document.getElementById('district').addEventListener('change', function () {
        var select = document.getElementById('upazila');
        select.innerHTML = '<option value="">' + (this.value ? 'Loading...' : 'Select a district first') + '</option>';
        if (!this.value) { return; }
        fetch(@json(route('representative.registerUpazilas', 0)).replace(/0$/, this.value), { headers: { 'Accept': 'application/json' } })
            .then(function (res) { return res.json(); })
            .then(function (list) {
                select.innerHTML = '<option value="">Select upazila</option>';
                list.forEach(function (u) { var o = document.createElement('option'); o.value = u.id; o.textContent = u.name; select.appendChild(o); });
            })
            .catch(function () { select.innerHTML = '<option value="">Could not load, try again</option>'; });
    });
</script>
</body>
</html>
