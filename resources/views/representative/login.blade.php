<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ websiteTitle('Representative Login') }}</title>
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
<div class="rp-login">
    <div class="rp-login-card">
        <div class="rp-login-art">
            <a href="{{ route('index') }}" class="brand">
                <img src="{{ asset(general()->favicon()) }}" alt="">
                <span>{{ general()->title ?: 'Agroviea' }}</span>
            </a>
            <p>Better Farmers<br>Brighter Future</p>
        </div>

        {{-- Posts to the normal login, which sends a representative to their dashboard. --}}
        <form action="{{ route('login') }}" method="POST" class="rp-login-form">
            @csrf
            <h1>Representative Login</h1>
            <p>Login to your {{ general()->title ?: 'Agroviea' }} representative account</p>

            @if (session('status'))<div class="rp-flash error">{{ session('status') }}</div>@endif

            <div class="mb-3" style="margin-bottom:18px;">
                <label class="rp-label" for="username">Email / Phone</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" class="rp-input @error('username') is-invalid @enderror" placeholder="Enter your email or phone number" required autofocus>
                @error('username')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:18px;">
                <label class="rp-label" for="password">Password</label>
                <div class="rp-pass">
                    <input type="password" id="password" name="password" class="rp-input @error('password') is-invalid @enderror" placeholder="Enter your password" required>
                    <button type="button" id="rpEye" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                </div>
                @error('password')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;font-size:13px;">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="remember" value="1" style="accent-color:var(--rp-green-600);width:16px;height:16px;"> Remember me
                </label>
                <a href="{{ route('forgotPassword') }}" style="font-weight:600;text-decoration:none;">Forgot password?</a>
            </div>

            <button type="submit" class="rp-btn rp-btn-primary" style="width:100%;height:46px;">Login</button>

            <p style="margin:22px 0 0;text-align:center;color:var(--rp-muted);font-size:13px;">
                Not a representative yet? <a href="{{ route('representative.register') }}" style="font-weight:600;text-decoration:none;">Register here</a>
            </p>
        </form>
    </div>
</div>
<script>
    document.getElementById('rpEye').addEventListener('click', function () {
        var input = document.getElementById('password'), show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        this.innerHTML = '<i class="fa-regular ' + (show ? 'fa-eye-slash' : 'fa-eye') + '"></i>';
    });
</script>
</body>
</html>
