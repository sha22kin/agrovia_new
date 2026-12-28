{{-- Representative dashboard layout: dark green sidebar, white top bar. --}}
@php
    $authUser = Auth::user();
    $avatar = $authUser->avatar(80);
    $nav = [
        [route('representative.dashboard'), 'fa-house', 'Dashboard', request()->routeIs('representative.dashboard')],
        [route('representative.farmers'), 'fa-users', 'Farmers', request()->routeIs('representative.farmers', 'representative.farmerView', 'representative.farmerEdit')],
        [route('representative.farmerCreate'), 'fa-file-circle-plus', 'New Submission', request()->routeIs('representative.farmerCreate')],
        [route('representative.submissions'), 'fa-clock-rotate-left', 'Submission History', request()->routeIs('representative.submissions')],
        [route('representative.profile'), 'fa-user', 'My Profile', request()->routeIs('representative.profile')],
    ];
    $waiting = \App\Models\Farmer::where('representative_id', $authUser->id)->whereIn('status', ['rejected', 'changes'])->count();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('title')
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset(general()->favicon()) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="{{asset('public/libs/bootstrap-5.3.3/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('public/libs/font-awesome-6.5.2/css/all.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ assetV('public/representative/css/rep.css') }}">
    @stack('css')
    @include('partials.translate')
</head>
<body class="rp">

<aside class="rp-side" id="rpSide">
    <a href="{{ route('representative.dashboard') }}" class="rp-brand">
        <img src="{{ asset(general()->favicon()) }}" alt="">
        <span>{{ general()->title ?: 'Agroviea' }}</span>
    </a>
    <div class="rp-nav-label">Main menu</div>
    <nav class="rp-nav">
        @foreach ($nav as [$url, $icon, $label, $active])
        <a href="{{ $url }}" class="{{ $active ? 'active' : '' }}">
            <i class="fa-solid {{ $icon }}"></i>{{ $label }}
            @if ($label == 'Farmers' && $waiting)<span class="count" title="Rejected or need changes">{{ $waiting > 99 ? '99+' : $waiting }}</span>@endif
        </a>
        @endforeach

        @unless (request()->routeIs('representative.farmerCreate'))
        <div class="rp-side-cta">
            <b>Met a new farmer?</b>
            <small>Register them now and send the profile for approval.</small>
            <a href="{{ route('representative.farmerCreate') }}"><i class="fa-solid fa-plus"></i> Add Farmer</a>
        </div>
        @endunless
    </nav>
    <div class="rp-side-user">
        <img src="{{ $avatar }}" alt="">
        <div><b>{{ $authUser->name }}</b><small>Representative</small></div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" title="Logout"><i class="fa-solid fa-arrow-right-from-bracket"></i></button>
        </form>
    </div></aside>
<div class="rp-backdrop" id="rpBackdrop"></div>

<div class="rp-body">
    <header class="rp-top">
        <button type="button" class="rp-toggle" id="rpToggle" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
        <form action="{{ route('representative.farmers') }}" class="rp-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" value="{{ request()->routeIs('representative.farmers') ? request('search') : '' }}" placeholder="Search farmers...">
        </form>
        <div class="rp-top-right">
            @include('partials.langButton')
            <a href="{{ route('representative.farmers') }}" class="rp-icon-btn" title="{{ $waiting ? $waiting.' farmer profile(s) were rejected or need changes' : 'No updates' }}">
                <i class="fa-regular fa-bell"></i>
                @if ($waiting)<span class="dot">{{ $waiting > 99 ? '99+' : $waiting }}</span>@endif
            </a>
            <div class="dropdown">
                <a class="rp-user" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ $avatar }}" alt="{{ $authUser->name }}">
                    <span class="rp-user-text"><b>{{ $authUser->name }}</b><small>Representative</small></span>
                    <i class="fa-solid fa-chevron-down text-muted small"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li><a class="dropdown-item" href="{{ route('representative.profile') }}"><i class="fa-regular fa-user me-2"></i>My Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('index') }}" target="_blank"><i class="fa-solid fa-globe me-2"></i>Visit Website</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">@csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <main class="rp-main">
        @foreach (['success', 'error'] as $type)
            @if (session($type))
            <div class="rp-flash {{ $type }}"><i class="fa-solid {{ $type == 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>{{ session($type) }}</div>
            @endif
        @endforeach
        @yield('contents')
    </main>
</div>

<script src="{{asset('public/libs/bootstrap-5.3.3/js/bootstrap.bundle.min.js')}}"></script>
<script>
    (function () {
        var side = document.getElementById('rpSide'), back = document.getElementById('rpBackdrop');
        function toggle(open) { side.classList.toggle('open', open); back.classList.toggle('open', open); }
        document.getElementById('rpToggle').addEventListener('click', function () { toggle(!side.classList.contains('open')); });
        back.addEventListener('click', function () { toggle(false); });
    })();
</script>
@stack('js')
</body>
</html>
