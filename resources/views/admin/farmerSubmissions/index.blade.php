@extends(adminTheme().'layouts.app')
@section('title')
<title>{{websiteTitle('Farmer Submissions')}}</title>
@endsection

@push('css')
<style type="text/css">
  .fs-tabs { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:14px; }
  .fs-tabs a { border:1px solid #e3ebf3; border-radius:16px; padding:4px 12px; font-size:13px; color:#555; }
  .fs-tabs a.active { background:#1c7a44; border-color:#1c7a44; color:#fff; }
  .fs-name { font-weight:600; color:#2a2e30; }
  .fs-data { font-size:12.5px; color:#4b5a52; margin:0; }
  .fs-data dt { float:left; clear:left; width:170px; color:#7b8a82; font-weight:400; }
  .fs-data dd { margin:0 0 2px 170px; }
  .fs-note { font-size:12.5px; margin-top:6px; color:#a94442; }
  .fs-photo { width:42px; height:42px; border-radius:50%; object-fit:cover; }
</style>
@endpush
@section('contents')

<div class="content-header row">
  <div class="content-header-left col-md-6 col-12 mb-2">
    <h3 class="content-header-title mb-0">Farmer Submissions</h3>
    <div class="row breadcrumbs-top">
      <div class="breadcrumb-wrapper col-12">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard </a></li>
          <li class="breadcrumb-item active">Farmer Submissions</li>
        </ol>
      </div>
    </div>
  </div>
  <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
    <div class="btn-group float-md-right" role="group">
      <a class="btn btn-outline-primary" href="{{route('admin.farmerSubmissions',['status'=>$status])}}"><i class="fa-solid fa-rotate"></i></a>
    </div>
  </div>
</div>

<div class="content-body">
  <section class="basic-elements">
    <div class="row">
      <div class="col-md-12">
        @include(adminTheme().'alerts')

        <div class="card">
          <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
            <h4 class="card-title">Farmer profiles sent by representatives</h4>
            <p class="mb-0 mt-1 text-muted" style="font-size:13px;">Approve a profile, reject it, or ask for changes. The representative sees your note and can edit and send the profile again.</p>
          </div>
          <div class="card-content">
            <div class="card-body">
              <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div class="fs-tabs">
                  @foreach(\App\Models\Farmer::STATUSES as $key => [$label])
                  <a href="{{route('admin.farmerSubmissions',['status'=>$key])}}" class="{{$status==$key?'active':''}}">{{$label}} ({{$counts[$key] ?? 0}})</a>
                  @endforeach
                </div>
                <form action="{{route('admin.farmerSubmissions')}}" class="mb-1">
                  <input type="hidden" name="status" value="{{$status}}">
                  <div class="input-group">
                    <input type="text" name="search" value="{{request()->search}}" placeholder="Farmer name or phone" class="form-control">
                    <button type="submit" class="btn btn-success btn-sm rounded-0">Search</button>
                  </div>
                </form>
              </div>

              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th style="min-width:340px;">Farmer</th>
                      <th style="min-width:160px;">Representative</th>
                      <th style="min-width:120px;">Sent</th>
                      <th style="min-width:240px;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($submissions as $submission)
                    <tr>
                      <td>
                        <div class="d-flex align-items-center mb-1" style="gap:10px;">
                          @if($submission->farmer?->photo())<img src="{{asset($submission->farmer->photo())}}" class="fs-photo" alt="">@endif
                          <div>
                            <div class="fs-name">{{$submission->data['name'] ?? $submission->farmer?->name}}</div>
                            <small class="text-muted">{{$submission->typeLabel()}}@if($submission->farmer) · {{$submission->farmer->code()}}@endif</small>
                          </div>
                        </div>
                        <dl class="fs-data">
                          @foreach(\App\Models\Farmer::FIELDS as $key => $label)
                            @if(($submission->data[$key] ?? null) && $key!='name')<dt>{{$label}}</dt><dd>{{$submission->data[$key]}}</dd>@endif
                          @endforeach
                        </dl>
                        @if($submission->review_note)<div class="fs-note"><b>Note:</b> {{$submission->review_note}}</div>@endif
                        @if($submission->reviewed_at)<small class="text-muted d-block mt-1">Reviewed {{$submission->reviewed_at->format('d-m-Y h:i A')}}{{$submission->reviewer ? ' by '.$submission->reviewer->name : ''}}</small>@endif
                      </td>
                      <td>
                        {{$submission->representative?->name ?: '—'}}
                        @if($submission->representative?->mobile)<br><small class="text-muted">{{$submission->representative->mobile}}</small>@endif
                        @if($submission->representative?->email)<br><small class="text-muted">{{$submission->representative->email}}</small>@endif
                      </td>
                      <td>{{$submission->created_at?->format('d-m-Y')}}<br><small class="text-muted">{{$submission->created_at?->diffForHumans()}}</small></td>
                      <td>
                        @if($submission->status=='pending')
                        <form action="{{route('admin.farmerSubmissionsReview',$submission->id)}}" method="post" class="d-inline">
                          @csrf
                          <input type="hidden" name="decision" value="approved">
                          <button type="submit" class="btn btn-sm btn-success">Approve</button>
                        </form>
                        <button type="button" class="btn btn-sm btn-outline-warning" data-toggle="collapse" data-target="#changes{{$submission->id}}">Request changes</button>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="collapse" data-target="#reject{{$submission->id}}">Reject</button>
                        @foreach(['changes' => ['warning','What should the representative change?','Send back for changes'], 'rejected' => ['danger','Reason the representative will see','Reject profile']] as $decision => [$color,$placeholder,$button])
                        <div class="collapse mt-1" id="{{$decision=='changes'?'changes':'reject'}}{{$submission->id}}">
                          <form action="{{route('admin.farmerSubmissionsReview',$submission->id)}}" method="post">
                            @csrf
                            <input type="hidden" name="decision" value="{{$decision}}">
                            <textarea name="review_note" rows="2" class="form-control mb-1" placeholder="{{$placeholder}}" required maxlength="1000"></textarea>
                            <button type="submit" class="btn btn-sm btn-{{$color}}">{{$button}}</button>
                          </form>
                        </div>
                        @endforeach
                        @else
                        <span class="text-muted">Already reviewed</span>
                        @endif
                      </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">No {{strtolower(\App\Models\Farmer::STATUSES[$status][0])}} submissions.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              {{$submissions->links('pagination')}}
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

@endsection
