@extends(adminTheme().'layouts.app')
@section('title')
<title>{{websiteTitle('Representatives')}}</title>
@endsection

@push('css')
<style type="text/css">
  .rv-tabs { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:14px; }
  .rv-tabs a { border:1px solid #e3ebf3; border-radius:16px; padding:4px 12px; font-size:13px; color:#555; }
  .rv-tabs a.active { background:#1c7a44; border-color:#1c7a44; color:#fff; }
  .rv-person { display:flex; align-items:center; gap:10px; }
  .rv-person img { width:40px; height:40px; border-radius:50%; object-fit:cover; background:#eef3f0; }
  .rv-name { font-weight:600; color:#2a2e30; }
  .rv-num { display:inline-block; min-width:28px; padding:2px 8px; border-radius:10px; font-size:12px; font-weight:600; text-align:center; }
  .rv-num.total { background:#eef3f0; color:#2a2e30; }
  .rv-num.ok { background:#e3f4e9; color:#1c7a44; }
  .rv-num.wait { background:#fff3d6; color:#b07800; }
  .rv-badge { display:inline-block; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:600; }
  .rv-badge.active { background:#e3f4e9; color:#1c7a44; }
  .rv-badge.pending { background:#fff3d6; color:#b07800; }
</style>
@endpush
@section('contents')

<div class="content-header row">
  <div class="content-header-left col-md-6 col-12 mb-2">
    <h3 class="content-header-title mb-0">Representatives</h3>
    <div class="row breadcrumbs-top">
      <div class="breadcrumb-wrapper col-12">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard </a></li>
          <li class="breadcrumb-item active">Representatives</li>
        </ol>
      </div>
    </div>
  </div>
  <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
    <div class="btn-group float-md-right" role="group">
      <a class="btn btn-outline-primary" href="{{route('representative.register')}}" target="_blank" title="The page people use to sign up"><i class="fa-solid fa-link"></i> Sign-up page</a>
      <a class="btn btn-outline-primary" href="{{route('admin.representatives',['tab'=>$tab])}}"><i class="fa-solid fa-rotate"></i></a>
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
            <h4 class="card-title">Field representatives</h4>
            <p class="mb-0 mt-1 text-muted" style="font-size:13px;">People sign up at <a href="{{route('representative.register')}}" target="_blank">{{route('representative.register')}}</a>. They can add farmers only after you approve them.</p>
          </div>
          <div class="card-content">
            <div class="card-body">
              <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div class="rv-tabs">
                  @foreach(\App\Http\Controllers\Admin\RepresentativesController::TABS as $key => $label)
                  <a href="{{route('admin.representatives',['tab'=>$key])}}" class="{{$tab==$key?'active':''}}">{{$label}} ({{$counts[$key]}})</a>
                  @endforeach
                </div>
                <form action="{{route('admin.representatives')}}" class="mb-1">
                  <input type="hidden" name="tab" value="{{$tab}}">
                  <div class="input-group">
                    <input type="text" name="search" value="{{request()->search}}" placeholder="Name, phone or email" class="form-control">
                    <button type="submit" class="btn btn-success btn-sm rounded-0">Search</button>
                  </div>
                </form>
              </div>

              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th style="min-width:220px;">Representative</th>
                      <th>Phone</th>
                      <th style="min-width:150px;">Area</th>
                      <th style="min-width:170px;">Farmers</th>
                      <th>Joined</th>
                      <th>Status</th>
                      <th style="min-width:170px;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($representatives as $rep)
                    <tr>
                      <td>{{$representatives->firstItem() + $loop->index}}</td>
                      <td>
                        <a href="{{route('admin.representativeView',$rep->id)}}" class="rv-person">
                          <img src="{{$rep->avatar(80)}}" alt="">
                          <div>
                            <div class="rv-name">{{$rep->name}}</div>
                            <small class="text-muted">{{$rep->email}}</small>
                          </div>
                        </a>
                      </td>
                      <td>{{$rep->mobile ?: '—'}}</td>
                      <td>{{collect([$rep->cityN?->name, $rep->districtN?->name])->filter()->implode(', ') ?: '—'}}</td>
                      <td>
                        <span class="rv-num total" title="Total">{{$rep->farmers_count}}</span> total
                        <span class="rv-num ok ml-1" title="Approved">{{$rep->approved_farmers_count}}</span>
                        <span class="rv-num wait" title="Pending">{{$rep->pending_farmers_count}}</span>
                      </td>
                      <td>{{$rep->created_at?->format('d-m-Y')}}</td>
                      <td>
                        @if($rep->representative_approved_at)<span class="rv-badge active">Active</span>
                        @else<span class="rv-badge pending">Waiting</span>@endif
                      </td>
                      <td>
                        <a href="{{route('admin.representativeView',$rep->id)}}" class="btn btn-sm btn-primary"><i class="fa-regular fa-eye"></i> View</a>
                        <form action="{{route('admin.representativeAction',[$rep->id, $rep->representative_approved_at ? 'suspend' : 'approve'])}}" method="post" class="d-inline" @if($rep->representative_approved_at) onsubmit="return confirm('Suspend {{addslashes($rep->name)}}? They will not be able to add farmers.')" @endif>
                          @csrf
                          @if($rep->representative_approved_at)
                          <button type="submit" class="btn btn-sm btn-outline-danger">Suspend</button>
                          @else
                          <button type="submit" class="btn btn-sm btn-success">Approve</button>
                          @endif
                        </form>
                      </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted">No representatives here yet.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              {{$representatives->links('pagination')}}
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

@endsection
