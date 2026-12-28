<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ websiteTitle('Waiting for Approval') }}</title>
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
    <div class="rp-card rp-pending">
        <span class="rp-pending-icon"><i class="fa-solid fa-hourglass-half"></i></span>
        <h1>Waiting for Approval</h1>
        <p>Thank you, <b>{{ $user->name }}</b>. Your representative account is registered. Our team will check your details and approve your account soon.</p>
        <p>After approval you can log in and start registering farmers. You can open this page again to check.</p>
        <div class="rp-pending-info">
            <div><span>Phone</span><b>{{ $user->mobile ?: '—' }}</b></div>
            <div><span>Email</span><b>{{ $user->email }}</b></div>
            <div><span>Area</span><b>{{ collect([$user->cityN?->name, $user->districtN?->name])->filter()->implode(', ') ?: '—' }}</b></div>
            <div><span>Registered</span><b>{{ $user->created_at?->format('d M Y') }}</b></div>
        </div>
        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('representative.pending') }}" class="rp-btn rp-btn-primary"><i class="fa-solid fa-rotate"></i> Check again</a>
            <form action="{{ route('logout') }}" method="POST">@csrf
                <button type="submit" class="rp-btn rp-btn-light"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
