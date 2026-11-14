@extends('representative.layouts.app')
@section('title')<title>{{ websiteTitle('Dashboard') }}</title>@endsection
@section('contents')

<div class="rp-head">
    <div>
        <h1>Welcome back, {{ Auth::user()->name }}!</h1>
        <p>Here's your activity overview for today.</p>
    </div>
    <span class="rp-date"><i class="fa-regular fa-calendar"></i> Today, {{ now()->format('d M Y') }}</span>
</div>

<div class="rp-stats">
    @foreach ($cards as [$label, $icon, $color, $value, $trend])
    <div class="rp-card rp-stat">
        <div class="rp-stat-top">
            <span class="rp-stat-icon {{ $color }}"><i class="fa-solid {{ $icon }}"></i></span>
            <span class="rp-stat-label">{{ $label }}</span>
        </div>
        <div class="rp-stat-num">{{ number_format($value) }}</div>
        <div class="rp-stat-trend">
            @if ($trend > 0)<b class="up"><i class="fa-solid fa-arrow-up"></i> {{ $trend }}%</b>
            @elseif ($trend < 0)<b class="down"><i class="fa-solid fa-arrow-down"></i> {{ abs($trend) }}%</b>
            @else<b><i class="fa-solid fa-arrow-right"></i> 0%</b>@endif
            from last month
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="rp-card rp-card-pad h-100">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h2 class="rp-card-title m-0">Submission Overview (Last 7 Days)</h2>
                <div class="rp-chart-legend">
                    <span><i style="background:var(--rp-green-600)"></i>Approved</span>
                    <span><i style="background:var(--rp-blue)"></i>Pending</span>
                    <span><i style="background:var(--rp-red)"></i>Rejected</span>
                </div>
            </div>
            <div class="rp-chart">
                <div class="rp-chart-grid">
                    @foreach ([1, .75, .5, .25, 0] as $step)
                    <div><span>{{ round($chartMax * $step) }}</span></div>
                    @endforeach
                </div>
                @foreach ($chart as $day)
                <div class="rp-chart-day">
                    @foreach (['approved', 'pending', 'rejected'] as $key)
                    <div class="rp-chart-bar {{ $key }}" style="height:{{ $day[$key] / $chartMax * 100 }}%" title="{{ $day['label'] }}: {{ $day[$key] }} {{ $key }}"></div>
                    @endforeach
                    <small>{{ $day['label'] }}</small>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="rp-card rp-card-pad h-100">
            <h2 class="rp-card-title">Quick Actions</h2>
            <div class="rp-quick">
                <a href="{{ route('representative.farmerCreate') }}" class="main"><span class="ico"><i class="fa-solid fa-user-plus"></i></span>Add New Farmer<i class="fa-solid fa-chevron-right"></i></a>
                <a href="{{ route('representative.submissions') }}"><span class="ico"><i class="fa-solid fa-clock-rotate-left"></i></span>View Submission History<i class="fa-solid fa-chevron-right"></i></a>
                <a href="{{ route('representative.farmers', ['status' => 'changes']) }}"><span class="ico"><i class="fa-solid fa-pen-to-square"></i></span>Profiles Needing Changes<i class="fa-solid fa-chevron-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="rp-card mt-4">
    <div class="d-flex align-items-center justify-content-between" style="padding:18px 18px 14px;">
        <h2 class="rp-card-title m-0">Recent Submissions</h2>
        <a href="{{ route('representative.submissions') }}" class="rp-btn rp-btn-light rp-btn-sm">View all</a>
    </div>
    <div class="table-responsive">
        <table class="rp-table">
            <thead><tr><th>Farmer</th><th>Type</th><th class="rp-hide-sm">Date</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($recent as $submission)
                <tr>
                    <td>@if ($submission->farmer)<a href="{{ route('representative.farmerView', $submission->farmer_id) }}" class="rp-person">{{ $submission->farmer->name }}</a>@else — @endif</td>
                    <td>{{ $submission->typeLabel() }}</td>
                    <td class="rp-hide-sm">{{ $submission->created_at->format('d M Y') }}</td>
                    <td><span class="rp-pill {{ $submission->status }}">{{ $submission->statusLabel() }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4"><div class="rp-empty"><i class="fa-solid fa-seedling"></i>No submissions yet. <a href="{{ route('representative.farmerCreate') }}">Add your first farmer</a>.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
