@extends(adminTheme().'layouts.app')
@section('title')
<title>{{websiteTitle($rep->name)}}</title>
@endsection

@push('css')
<style type="text/css">
  .rp-hero { display:flex; flex-wrap:wrap; align-items:center; gap:20px; }
  .rp-hero img { width:96px; height:96px; border-radius:50%; object-fit:cover; border:4px solid #fff; box-shadow:0 6px 16px rgba(16,40,26,.12); background:#eef3f0; }
  .rp-hero h3 { margin:0; font-weight:700; display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
  .rp-hero .meta { margin-top:6px; color:#6b7a71; font-size:13.5px; display:flex; flex-wrap:wrap; gap:6px 18px; }
  .rp-hero .meta i { color:#1c7a44; width:14px; }
  .rv-badge { display:inline-block; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:600; }
  .rv-badge.active, .rv-badge.approved { background:#e3f4e9; color:#1c7a44; }
  .rv-badge.pending, .rv-badge.waiting { background:#fff3d6; color:#b07800; }
  .rv-badge.rejected { background:#fde8e8; color:#c53030; }
  .rv-badge.changes { background:#ffeedf; color:#c25a0a; }
  .rv-stats { display:grid; grid-template-columns:repeat(5,1fr); gap:14px; }
  .rv-stat { border:1px solid #e3ebf3; border-radius:10px; padding:14px 16px; text-decoration:none !important; color:#2a2e30; display:block; }
  .rv-stat:hover, .rv-stat.active { border-color:#1c7a44; background:#f4faf6; }
  .rv-stat b { display:block; font-size:24px; line-height:1.1; }
  .rv-stat span { font-size:12.5px; color:#6b7a71; }
  .rv-info div { display:flex; justify-content:space-between; gap:14px; padding:9px 0; border-bottom:1px dashed #e3ebf3; font-size:13.5px; }
  .rv-info div:last-child { border-bottom:none; }
  .rv-info span { color:#6b7a71; }
  .rv-info b { font-weight:600; text-align:right; }
  .rv-farmer { display:flex; align-items:center; gap:10px; }
  .rv-farmer img, .rv-farmer .ini { width:36px; height:36px; border-radius:50%; object-fit:cover; flex:0 0 auto; }
  .rv-farmer .ini { display:flex; align-items:center; justify-content:center; background:#e3f4e9; color:#1c7a44; font-weight:700; font-size:12px; }
  .rv-note { font-size:12px; color:#c53030; margin-top:3px; }
  @media (max-width:991px){ .rv-stats { grid-template-columns:repeat(2,1fr); } }
</style>
@endpush
@section('contents')

@php
  $total = $statusCounts->sum();
  $area = collect([$rep->cityN?->name, $rep->districtN?->name, $rep->divitionN?->name])->filter()->implode(', ');
@endphp

<div class="content-header row">
  <div class="content-header-left col-md-6 col-12 mb-2">
    <h3 class="content-header-title mb-0">Representative Profile</h3>
    <div class="row breadcrumbs-top">
      <div class="breadcrumb-wrapper col-12">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard </a></li>
          <li class="breadcrumb-item"><a href="{{route('admin.representatives')}}">Representatives</a></li>
          <li class="breadcrumb-item active">{{$rep->name}}</li>
        </ol>
      </div>
    </div>
  </div>
  <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
    <div class="btn-group float-md-right" role="group">
      <a class="btn btn-outline-primary" href="{{route('admin.representatives')}}"><i class="fa-solid fa-arrow-left"></i> Back to list</a>
      <a class="btn btn-outline-primary" href="{{route('admin.usersCustomerAction',['edit',$rep->id])}}"><i class="fa-solid fa-user-pen"></i> Edit account</a>
    </div>
  </div>
</div>

<div class="content-body">
  @include(adminTheme().'alerts')

  <div class="card">
    <div class="card-body">
      <div class="rp-hero">
        <img src="{{$rep->avatar(200)}}" alt="{{$rep->name}}">
        <div class="flex-grow-1">
          <h3>{{$rep->name}}
            @if($rep->representative_approved_at)<span class="rv-badge active">Active</span>@else<span class="rv-badge waiting">Waiting for Approval</span>@endif
            @if(!$rep->status)<span class="rv-badge rejected">Account inactive</span>@endif
          </h3>
          <div class="meta">
            <span><i class="fa-solid fa-phone"></i> {{$rep->mobile ?: '—'}}</span>
            <span><i class="fa-regular fa-envelope"></i> {{$rep->email}}</span>
            @if($area)<span><i class="fa-solid fa-location-dot"></i> {{$area}}</span>@endif
            <span><i class="fa-regular fa-id-badge"></i> Rep ID: REP-{{str_pad($rep->id,5,'0',STR_PAD_LEFT)}}</span>
          </div>
        </div>
        <form action="{{route('admin.representativeAction',[$rep->id, $rep->representative_approved_at ? 'suspend' : 'approve'])}}" method="post" @if($rep->representative_approved_at) onsubmit="return confirm('Suspend {{addslashes($rep->name)}}? They will not be able to add farmers.')" @endif>
          @csrf
          @if($rep->representative_approved_at)
          <button type="submit" class="btn btn-outline-danger"><i class="fa-solid fa-ban"></i> Suspend</button>
          @else
          <button type="submit" class="btn btn-success"><i class="fa-solid fa-check"></i> Approve representative</button>
          @endif
        </form>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-4">
      <div class="card">
        <div class="card-header"><h4 class="card-title">Basic Information</h4></div>
        <div class="card-body pt-0 rv-info">
          <div><span>Full Name</span><b>{{$rep->name}}</b></div>
          <div><span>Phone</span><b>{{$rep->mobile ?: '—'}}</b></div>
          <div><span>Email</span><b>{{$rep->email}}</b></div>
          <div><span>Gender</span><b>{{$rep->gender ?: '—'}}</b></div>
          <div><span>Division</span><b>{{$rep->divitionN?->name ?: '—'}}</b></div>
          <div><span>District</span><b>{{$rep->districtN?->name ?: '—'}}</b></div>
          <div><span>Upazila</span><b>{{$rep->cityN?->name ?: '—'}}</b></div>
          <div><span>Address</span><b>{{$rep->address_line1 ?: '—'}}</b></div>
          <div><span>Registered</span><b>{{$rep->created_at?->format('d M Y')}}</b></div>
          <div><span>Approved</span><b>{{$rep->representative_approved_at?->format('d M Y') ?: 'Not yet'}}</b></div>
          <div><span>Last submission</span><b>{{$lastActive ? \Carbon\Carbon::parse($lastActive)->diffForHumans() : '—'}}</b></div>
          <div><span>Total submissions</span><b>{{$submissionCount}}</b></div>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h4 class="card-title">Recent Submissions</h4></div>
        <div class="card-body pt-0">
          @forelse($submissions as $submission)
          <div class="d-flex justify-content-between align-items-start py-1" style="border-bottom:1px dashed #e3ebf3;">
            <div>
              <div style="font-weight:600;">{{$submission->farmer?->name ?: '—'}}</div>
              <small class="text-muted">{{$submission->typeLabel()}} · {{$submission->created_at->format('d M Y')}}</small>
            </div>
            <span class="rv-badge {{$submission->status}}">{{$submission->statusLabel()}}</span>
          </div>
          @empty
          <p class="text-muted mb-0">No submissions yet.</p>
          @endforelse
          @if($submissionCount)
          <a href="{{route('admin.farmerSubmissions')}}" class="d-inline-block mt-1" style="font-size:13px;">Review pending submissions →</a>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card">
        <div class="card-header"><h4 class="card-title">Farmers ({{$total}})</h4></div>
        <div class="card-body pt-0">
          <div class="rv-stats mb-2">
            <a href="{{route('admin.representativeView',$rep->id)}}" class="rv-stat {{!$status?'active':''}}"><b>{{$total}}</b><span>All farmers</span></a>
            @foreach(\App\Models\Farmer::STATUSES as $key => [$label])
            <a href="{{route('admin.representativeView',[$rep->id,'status'=>$key])}}" class="rv-stat {{$status==$key?'active':''}}"><b>{{$statusCounts[$key] ?? 0}}</b><span>{{$label}}</span></a>
            @endforeach
          </div>

          <form action="{{route('admin.representativeView',$rep->id)}}" class="mb-1" style="max-width:340px;">
            @if($status)<input type="hidden" name="status" value="{{$status}}">@endif
            <div class="input-group">
              <input type="text" name="search" value="{{request()->search}}" placeholder="Farmer name or phone" class="form-control">
              <button type="submit" class="btn btn-success btn-sm rounded-0">Search</button>
            </div>
          </form>

          <div class="table-responsive">
            <table class="table table-bordered table-striped mb-1">
              <thead>
                <tr><th>#</th><th style="min-width:170px;">Farmer</th><th>Phone</th><th style="min-width:130px;">Location</th><th>Farm</th><th>Status</th></tr>
              </thead>
              <tbody>
                @forelse($farmers as $farmer)
                <tr>
                  <td>{{$farmers->firstItem() + $loop->index}}</td>
                  <td>
                    <div class="rv-farmer">
                      @if($farmer->photo())<img src="{{asset($farmer->photo())}}" alt="">
                      @else<span class="ini">{{collect(preg_split('/\s+/', trim($farmer->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('')}}</span>@endif
                      <div>
                        <div style="font-weight:600;">{{$farmer->name}}</div>
                        <small class="text-muted">{{$farmer->code()}}</small>
                      </div>
                    </div>
                  </td>
                  <td>{{$farmer->phone}}</td>
                  <td>{{$farmer->location() ?: '—'}}@if($farmer->village)<br><small class="text-muted">{{$farmer->village}}</small>@endif</td>
                  <td style="white-space:nowrap;">{{$farmer->landLabel() ?: '—'}}<br><small class="text-muted">{{$farmer->farming_type ?: '—'}}</small></td>
                  <td>
                    <span class="rv-badge {{$farmer->status}}">{{$farmer->statusLabel()}}</span>
                    @if($farmer->review_note && in_array($farmer->status,['rejected','changes']))<div class="rv-note">{{\Illuminate\Support\Str::limit($farmer->review_note,60)}}</div>@endif
                    <small class="text-muted d-block">Added {{$farmer->created_at->format('d-m-Y')}}</small>
                  </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No farmers {{$status || request()->search ? 'match these filters' : 'yet'}}.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{$farmers->links('pagination')}}
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
