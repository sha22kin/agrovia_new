@extends('representative.layouts.app')
@section('title')<title>{{ websiteTitle('Submission History') }}</title>@endsection
@section('contents')

<div class="rp-head">
    <div>
        <h1>Submission History</h1>
        <p>Track all farmer submissions and their approval status</p>
    </div>
</div>

<div class="rp-card">
    <form class="rp-filters" action="{{ route('representative.submissions') }}">
        <div class="grow">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by farmer name or ID...">
        </div>
        <select name="status" onchange="this.form.submit()">
            <option value="">All Status</option>
            @foreach (\App\Models\Farmer::STATUSES as $key => [$label])
            <option value="{{ $key }}" {{ $status == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </form>

    <div class="table-responsive">
        <table class="rp-table">
            <thead>
                <tr><th>#</th><th>Farmer Name</th><th class="rp-hide-sm">Submission Type</th><th class="rp-hide-sm">Submitted By</th><th>Date</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse ($submissions as $submission)
                <tr>
                    <td>{{ $submissions->firstItem() + $loop->index }}</td>
                    <td>
                        @if ($submission->farmer)
                        <a href="{{ route('representative.farmerView', $submission->farmer_id) }}" class="rp-person">
                            @include('representative.partials.avatar', ['farmer' => $submission->farmer])
                            {{ $submission->farmer->name }}
                        </a>
                        @else — @endif
                    </td>
                    <td class="rp-hide-sm">{{ $submission->typeLabel() }}</td>
                    <td class="rp-hide-sm">Representative</td>
                    <td>{{ $submission->created_at->format('d M Y') }}</td>
                    <td><span class="rp-pill {{ $submission->status }}">{{ $submission->statusLabel() }}</span></td>
                    <td>
                        <div class="rp-actions">
                            <button type="button" title="View" data-submission="{{ route('representative.submissionView', $submission->id) }}" data-name="{{ $submission->farmer?->name }}"><i class="fa-regular fa-eye"></i></button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7">
                    <div class="rp-empty"><i class="fa-solid fa-clock-rotate-left"></i>
                        @if ($status || request('search'))No submissions match these filters.@else No submissions yet. <a href="{{ route('representative.farmerCreate') }}">Add a farmer</a> to send the first one.@endif
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($submissions->total())
    <div class="rp-table-foot">
        <span>Showing {{ $submissions->firstItem() }} to {{ $submissions->lastItem() }} of {{ $submissions->total() }} submissions</span>
        {{ $submissions->onEachSide(1)->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>

<div class="modal fade rp-modal" id="rpSubmissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submission History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="rpSubmissionBody"></div>
            <div class="modal-footer">
                <button type="button" class="rp-btn rp-btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
    (function () {
        var modalEl = document.getElementById('rpSubmissionModal');
        var modal = new bootstrap.Modal(modalEl);
        var body = document.getElementById('rpSubmissionBody');
        document.querySelectorAll('[data-submission]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                modalEl.querySelector('.modal-title').textContent = 'Submission History' + (btn.dataset.name ? ' - ' + btn.dataset.name : '');
                body.innerHTML = '<div class="rp-empty">Loading...</div>';
                modal.show();
                fetch(btn.dataset.submission, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (res) { if (!res.ok) { throw res; } return res.text(); })
                    .then(function (html) { body.innerHTML = html; })
                    .catch(function () { body.innerHTML = '<div class="rp-empty">Could not load this submission. Please try again.</div>'; });
            });
        });
        // "View Full Data" inside the loaded timeline.
        body.addEventListener('click', function (e) {
            var toggle = e.target.closest('[data-toggle-data]');
            if (!toggle) { return; }
            var data = document.getElementById('rpSubmissionData');
            data.classList.toggle('d-none');
            toggle.textContent = data.classList.contains('d-none') ? 'View Full Data' : 'Hide Data';
        });
    })();
</script>
@endpush
