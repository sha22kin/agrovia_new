@extends('representative.layouts.app')
@section('title')<title>{{ websiteTitle($farmer->name) }}</title>@endsection
@section('contents')

@php
    $statusText = [
        'approved' => 'Profile is verified and active.',
        'pending' => 'Waiting for the admin to review it.',
        'rejected' => 'The admin rejected this profile.',
        'changes' => 'The admin asked for changes. Edit the profile and save to send it again.',
    ][$farmer->status] ?? '';
    $rows = fn (array $items) => collect($items)->map(fn ($v, $k) => [$k, $v === null || $v === '' ? '—' : $v]);
@endphp

<a href="{{ route('representative.farmers') }}" class="rp-back rp-no-print"><i class="fa-solid fa-arrow-left"></i> Back to list</a>
<div class="rp-head"><div><h1>Farmer Profile</h1></div></div>

<div class="rp-card mb-4">
    <div class="rp-profile-cover"></div>
    <div class="rp-profile-head">
        @include('representative.partials.avatar', ['farmer' => $farmer, 'class' => 'lg'])
        <div class="flex-grow-1">
            <h2>{{ $farmer->name }} <span class="rp-pill {{ $farmer->status }}">{{ $farmer->statusLabel() }}</span></h2>
            <div class="rp-profile-meta">
                <span><i class="fa-solid fa-phone"></i> {{ $farmer->phone }}</span>
                @if ($farmer->location())<span><i class="fa-solid fa-location-dot"></i> {{ $farmer->location() }}</span>@endif
                <span><i class="fa-regular fa-id-card"></i> Farmer ID: {{ $farmer->code() }}</span>
            </div>
        </div>
        <a href="{{ route('representative.farmerEdit', $farmer->id) }}" class="rp-btn rp-btn-light rp-no-print"><i class="fa-solid fa-pen"></i> Edit Profile</a>
    </div>
    <div class="rp-tabs" role="tablist">
        <button type="button" class="active" data-tab="overview">Overview</button>
        <button type="button" data-tab="land">Land &amp; Farming</button>
        <button type="button" data-tab="history">Submission History</button>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="rp-tab active" id="tab-overview">
            <div class="rp-card rp-card-pad">
                <h3 class="rp-card-title">Basic Information</h3>
                <div class="rp-info-grid">
                @foreach ($rows([
                    'Name' => $farmer->name,
                    'Phone' => $farmer->phone,
                    'Date of Birth' => $farmer->date_of_birth?->format('d M Y'),
                    'Gender' => $farmer->gender,
                    'Location' => $farmer->location(),
                    'Union' => $farmer->union_name,
                    'Village' => $farmer->village,
                    'Farming Type' => $farmer->farming_type,
                    'Land Holding' => $farmer->landLabel(),
                ]) as [$label, $value])
                <div class="rp-info-row"><span>{{ $label }}</span><b>{{ $value }}</b></div>
                @endforeach
                </div>
            </div>
        </div>

        <div class="rp-tab" id="tab-land">
            <div class="rp-card rp-card-pad">
                <h3 class="rp-card-title">Land &amp; Farming</h3>
                <div class="rp-info-grid">
                @foreach ($rows([
                    'Land Holding' => $farmer->landLabel(),
                    'Farming Type' => $farmer->farming_type,
                    'District' => $farmer->district?->name,
                    'Upazila' => $farmer->upazila?->name,
                    'Union' => $farmer->union_name,
                    'Village' => $farmer->village,
                ]) as [$label, $value])
                <div class="rp-info-row"><span>{{ $label }}</span><b>{{ $value }}</b></div>
                @endforeach
                </div>
            </div>
        </div>

        <div class="rp-tab" id="tab-history">
            <div class="rp-card rp-card-pad">
                <h3 class="rp-card-title">Submission History</h3>
                <ul class="rp-timeline">
                    @forelse ($farmer->submissions as $submission)
                    <li>
                        <span class="dot {{ $submission->status }}"><i class="fa-solid {{ $submission->status == 'approved' ? 'fa-check' : ($submission->status == 'pending' ? 'fa-hourglass-half' : ($submission->status == 'rejected' ? 'fa-xmark' : 'fa-pen')) }}"></i></span>
                        <div class="head">
                            <div>
                                <b>{{ $submission->typeLabel() }}</b>
                                <small>Sent {{ $submission->created_at->format('d M Y, h:i A') }}</small>
                                @if ($submission->reviewed_at)
                                <small>Reviewed {{ $submission->reviewed_at->format('d M Y, h:i A') }}{{ $submission->reviewer ? ' by '.$submission->reviewer->name : '' }}</small>
                                @endif
                            </div>
                            <span class="rp-pill {{ $submission->status }}">{{ $submission->statusLabel() }}</span>
                        </div>
                        @if ($submission->review_note)<div class="note">{{ $submission->review_note }}</div>@endif
                    </li>
                    @empty
                    <li class="text-muted">No submissions yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="rp-card rp-card-pad mb-4">
            <h3 class="rp-card-title">Status</h3>
            <div class="rp-status-box {{ $farmer->status }}">
                <span class="rp-pill {{ $farmer->status }}">{{ $farmer->statusLabel() }}</span>
                <p>{{ $statusText }}</p>
                @if ($farmer->review_note && in_array($farmer->status, ['rejected', 'changes']))
                <p class="text-dark"><b>Admin:</b> {{ $farmer->review_note }}</p>
                @endif
            </div>
        </div>

        <div class="rp-card rp-card-pad rp-quick rp-no-print">
            <h3 class="rp-card-title">Quick Actions</h3>
            <a href="#" data-tab-link="history"><span class="ico"><i class="fa-solid fa-clock-rotate-left"></i></span><span class="txt"><b>Submission History</b><small>Every time it was sent</small></span><i class="fa-solid fa-chevron-right"></i></a>
            <a href="{{ route('representative.farmerEdit', $farmer->id) }}"><span class="ico"><i class="fa-solid fa-pen"></i></span><span class="txt"><b>Edit Profile</b><small>Saving sends it for approval</small></span><i class="fa-solid fa-chevron-right"></i></a>
            <a href="#" onclick="window.print();return false;"><span class="ico"><i class="fa-solid fa-print"></i></span><span class="txt"><b>Print Profile</b><small>Print or save as PDF</small></span><i class="fa-solid fa-chevron-right"></i></a>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
    (function () {
        function show(name) {
            document.querySelectorAll('.rp-tabs button').forEach(function (b) { b.classList.toggle('active', b.dataset.tab === name); });
            document.querySelectorAll('.rp-tab').forEach(function (t) { t.classList.toggle('active', t.id === 'tab-' + name); });
        }
        document.querySelectorAll('.rp-tabs button').forEach(function (b) { b.addEventListener('click', function () { show(b.dataset.tab); }); });
        document.querySelectorAll('[data-tab-link]').forEach(function (a) {
            a.addEventListener('click', function (e) { e.preventDefault(); show(a.dataset.tabLink); window.scrollTo({ top: 0, behavior: 'smooth' }); });
        });
        if (location.hash === '#history') { show('history'); }
    })();
</script>
@endpush
