@extends('representative.layouts.app')
@section('title')<title>{{ websiteTitle('Dashboard') }}</title>@endsection
@section('contents')

@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $chartTotal = $chart->sum(fn ($d) => $d['approved'] + $d['pending'] + $d['rejected']);
@endphp

<div class="rp-hero">
    <div>
        <small>{{ $greeting }} 👋</small>
        <h1>Welcome back, {{ Auth::user()->name }}!</h1>
        <p>Here's your activity overview for today. Register farmers in your area and track their approval here.</p>
    </div>
    <div class="rp-hero-actions">
        <span class="rp-hero-date"><i class="fa-regular fa-calendar"></i> {{ now()->format('l, d M Y') }}</span>
        <a href="{{ route('representative.farmerCreate') }}" class="rp-btn rp-btn-white"><i class="fa-solid fa-user-plus"></i> Add New Farmer</a>
    </div>
</div>

<div class="rp-stats">
    @foreach ($cards as [$label, $icon, $color, $value, $trend])
    <div class="rp-card rp-stat">
        <div class="rp-stat-top">
            <span class="rp-stat-label">{{ $label }}</span>
            <span class="rp-stat-icon {{ $color }}"><i class="fa-solid {{ $icon }}"></i></span>
        </div>
        <div class="rp-stat-num">{{ number_format($value) }}</div>
        {{-- More rejections or change requests is not good news, so those show in red. --}}
        @if ($trend)
        <span class="rp-stat-trend {{ in_array($color, ['red', 'amber']) ? 'down' : ($color == 'blue' ? 'info' : 'up') }}"><i class="fa-solid fa-arrow-trend-up"></i> +{{ $trend }} <span>this month</span></span>
        @else
        <span class="rp-stat-trend"><i class="fa-solid fa-minus"></i> <span>None this month</span></span>
        @endif
    </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="rp-card rp-card-pad h-100">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="rp-card-title mb-1">Submission Overview</h2>
                    <div class="text-muted" style="font-size:12.5px;">Last 7 days · {{ $chartTotal }} {{ \Illuminate\Support\Str::plural('submission', $chartTotal) }}</div>
                </div>
                <div class="rp-chart-legend">
                    <span><i style="background:var(--rp-green-600)"></i>Approved</span>
                    <span><i style="background:var(--rp-blue)"></i>Pending</span>
                    <span><i style="background:var(--rp-red)"></i>Rejected</span>
                </div>
            </div>
            <div class="rp-chart-wrap">
                <div class="rp-chart">
                    <div class="rp-chart-grid">
                        @foreach ([1, .75, .5, .25, 0] as $step)
                        <div><span>{{ round($chartMax * $step) }}</span></div>
                        @endforeach
                    </div>
                    @foreach ($chart as $day)
                    <div class="rp-chart-day" title="{{ $day['label'] }}: {{ $day['approved'] }} approved, {{ $day['pending'] }} pending, {{ $day['rejected'] }} rejected">
                        @foreach (['approved', 'pending', 'rejected'] as $key)
                        <div class="rp-chart-bar {{ $key }}" style="height:{{ $day[$key] / $chartMax * 100 }}%"></div>
                        @endforeach
                        <small>{{ $day['label'] }}</small>
                    </div>
                    @endforeach
                </div>
                @unless ($chartTotal)
                <div class="rp-chart-empty">
                    <i class="fa-solid fa-chart-column"></i>
                    <b>No submissions in the last 7 days</b>
                    <small>Add a farmer and the chart fills up here.</small>
                </div>
                @endunless
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="rp-card rp-card-pad h-100">
            <h2 class="rp-card-title">Quick Actions</h2>
            <div class="rp-quick">
                <a href="{{ route('representative.farmerCreate') }}" class="main">
                    <span class="ico"><i class="fa-solid fa-user-plus"></i></span>
                    <span class="txt"><b>Add New Farmer</b><small>Register a farmer in the field</small></span>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="{{ route('representative.farmers') }}">
                    <span class="ico"><i class="fa-solid fa-users"></i></span>
                    <span class="txt"><b>My Farmers</b><small>All farmers you registered</small></span>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="{{ route('representative.submissions') }}">
                    <span class="ico"><i class="fa-solid fa-clock-rotate-left"></i></span>
                    <span class="txt"><b>Submission History</b><small>Track every approval</small></span>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="{{ route('representative.farmers', ['status' => 'changes']) }}">
                    <span class="ico"><i class="fa-solid fa-pen-to-square"></i></span>
                    <span class="txt"><b>Needs Changes</b><small>Profiles the admin sent back</small></span>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="rp-card mt-4">
    <div class="d-flex align-items-center justify-content-between" style="padding:18px 20px 14px;">
        <div>
            <h2 class="rp-card-title mb-0">Recent Submissions</h2>
            <div class="text-muted" style="font-size:12.5px;">Your latest farmer profiles and their status</div>
        </div>
        <a href="{{ route('representative.submissions') }}" class="rp-btn rp-btn-light rp-btn-sm">View all <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="table-responsive">
        <table class="rp-table">
            <thead><tr><th>Farmer</th><th>Type</th><th class="rp-hide-sm">Date</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($recent as $submission)
                <tr>
                    <td>
                        @if ($submission->farmer)
                        <a href="{{ route('representative.farmerView', $submission->farmer_id) }}" class="rp-person">
                            @include('representative.partials.avatar', ['farmer' => $submission->farmer])
                            {{ $submission->farmer->name }}
                        </a>
                        @else — @endif
                    </td>
                    <td>{{ $submission->typeLabel() }}</td>
                    <td class="rp-hide-sm">{{ $submission->created_at->format('d M Y, h:i A') }}</td>
                    <td><span class="rp-pill {{ $submission->status }}">{{ $submission->statusLabel() }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4"><div class="rp-empty"><i class="fa-solid fa-seedling"></i>No submissions yet.<br><a href="{{ route('representative.farmerCreate') }}" class="rp-btn rp-btn-primary rp-btn-sm mt-3"><i class="fa-solid fa-plus"></i> Add your first farmer</a></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
