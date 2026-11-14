@extends('representative.layouts.app')
@section('title')<title>{{ websiteTitle('Farmer List') }}</title>@endsection
@section('contents')

<div class="rp-head">
    <div>
        <h1>Farmer List</h1>
        <p>Manage your farmers and their profiles</p>
    </div>
    <a href="{{ route('representative.farmerCreate') }}" class="rp-btn rp-btn-primary"><i class="fa-solid fa-plus"></i> Add Farmer</a>
</div>

<div class="rp-card">
    <form class="rp-filters" action="{{ route('representative.farmers') }}" id="rpFilters">
        <select name="status" onchange="this.form.submit()">
            <option value="">All Status</option>
            @foreach (\App\Models\Farmer::STATUSES as $key => [$label])
            <option value="{{ $key }}" {{ $status == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <select name="district" onchange="this.form.submit()">
            <option value="">All Locations</option>
            @foreach ($districts as $district)
            <option value="{{ $district->id }}" {{ request('district') == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
            @endforeach
        </select>
        <div class="grow">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or phone...">
        </div>
    </form>

    <div class="table-responsive">
        <table class="rp-table">
            <thead>
                <tr><th>#</th><th>Name</th><th>Phone</th><th class="rp-hide-sm">Location</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse ($farmers as $farmer)
                <tr>
                    <td>{{ $farmers->firstItem() + $loop->index }}</td>
                    <td>
                        <a href="{{ route('representative.farmerView', $farmer->id) }}" class="rp-person">
                            @include('representative.partials.avatar', ['farmer' => $farmer])
                            {{ $farmer->name }}
                        </a>
                    </td>
                    <td>{{ $farmer->phone }}</td>
                    <td class="rp-hide-sm">{{ collect([$farmer->district?->name, $farmer->upazila?->name])->filter()->implode(' › ') ?: '—' }}</td>
                    <td>
                        <span class="rp-pill {{ $farmer->status }}">{{ $farmer->statusLabel() }}</span>
                        @if ($farmer->review_note && in_array($farmer->status, ['rejected', 'changes']))
                        <div class="rp-note {{ $farmer->status }}">{{ \Illuminate\Support\Str::limit($farmer->review_note, 80) }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="rp-actions">
                            <a href="{{ route('representative.farmerView', $farmer->id) }}" title="View"><i class="fa-regular fa-eye"></i></a>
                            <a href="{{ route('representative.farmerEdit', $farmer->id) }}" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6">
                    <div class="rp-empty"><i class="fa-solid fa-users"></i>
                        @if ($status || request('district') || request('search'))No farmers match these filters.
                        @else You have not added any farmers yet. <a href="{{ route('representative.farmerCreate') }}">Add a farmer</a>.@endif
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($farmers->total())
    <div class="rp-table-foot">
        <span>Showing {{ $farmers->firstItem() }} to {{ $farmers->lastItem() }} of {{ $farmers->total() }} farmers</span>
        {{ $farmers->onEachSide(1)->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>

@endsection
