{{-- Steps of one submission, loaded into the history modal. Needs $submission. --}}
@php
    $reviewed = $submission->reviewed_at !== null;
    $icon = ['approved' => 'fa-check', 'rejected' => 'fa-xmark', 'changes' => 'fa-pen', 'pending' => 'fa-hourglass-half'];
@endphp
<ul class="rp-timeline">
    <li>
        <span class="dot"><i class="fa-solid fa-paper-plane"></i></span>
        <div class="head">
            <div>
                <b>Submission Created</b>
                <small>{{ $submission->created_at->format('d M Y, h:i A') }}</small>
                <small>{{ $submission->typeLabel() }} · Submitted by: {{ $submission->representative?->name ?: 'Representative' }} (Representative)</small>
            </div>
            <span class="rp-pill pending">Submitted</span>
        </div>
    </li>
    <li>
        <span class="dot {{ $submission->status }}"><i class="fa-solid {{ $icon[$submission->status] ?? 'fa-hourglass-half' }}"></i></span>
        <div class="head">
            <div>
                <b>Admin Review</b>
                @if ($reviewed)
                <small>{{ $submission->reviewed_at->format('d M Y, h:i A') }}</small>
                <small>Reviewed by: {{ $submission->reviewer?->name ?: 'Admin' }}</small>
                @else
                <small>Waiting for the admin to review it.</small>
                @endif
            </div>
            <span class="rp-pill {{ $submission->status }}">{{ $submission->statusLabel() }}</span>
        </div>
        @if ($submission->review_note)<div class="note"><b>Note:</b> {{ $submission->review_note }}</div>@endif
    </li>
    @if ($submission->status == 'approved')
    <li>
        <span class="dot"><i class="fa-solid fa-user-check"></i></span>
        <div class="head">
            <div>
                <b>{{ $submission->type == 'new' ? 'Profile Created' : 'Profile Updated' }}</b>
                <small>{{ $submission->reviewed_at->format('d M Y, h:i A') }}</small>
                <small>Farmer profile has been {{ $submission->type == 'new' ? 'created and activated' : 'updated' }}.</small>
            </div>
            <span class="rp-pill approved">Approved</span>
        </div>
    </li>
    @endif
</ul>

<div class="rp-data">
    <div class="d-flex align-items-center justify-content-between py-2">
        <b>Submitted Data</b>
        <button type="button" class="rp-btn rp-btn-light rp-btn-sm" data-toggle-data>View Full Data</button>
    </div>
    <div id="rpSubmissionData" class="d-none pb-2">
        @foreach (\App\Models\Farmer::FIELDS as $key => $label)
        <div class="rp-info-row"><span>{{ $label }}</span><b>{{ ($submission->data[$key] ?? null) ?: '—' }}</b></div>
        @endforeach
    </div>
</div>
