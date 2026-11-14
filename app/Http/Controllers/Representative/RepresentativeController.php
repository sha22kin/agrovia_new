<?php

namespace App\Http\Controllers\Representative;

use Auth;
use Hash;
use App\Models\Country;
use App\Models\Farmer;
use App\Models\FarmerSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Dashboard of a field representative: registers farmers and sends their profiles to the admin, who
// approves, rejects or asks for changes (Admin\FarmerSubmissionsController). A representative only
// ever sees the farmers they registered.
class RepresentativeController extends Controller
{
    public function __construct(){
        // Until the admin approves a representative who signed up, every page shows the waiting page.
        $this->middleware(function ($request, $next){
            $user =Auth::user();
            if($user && $user->isRepresentative() && !$user->isApprovedRepresentative() && !$request->routeIs('representative.pending')){
                return redirect()->route('representative.pending');
            }
            return $next($request);
        })->except(['login','register']);
    }

    public function login(){
        if(Auth::check()){
            return redirect(dashboardUrl());
        }
        return view('representative.login');
    }

    // Anyone can apply to be a representative; the admin approves them (Admin\RepresentativesController).
    public function register(Request $r){
        if(Auth::check()){
            return redirect(dashboardUrl());
        }

        if($r->isMethod('post')){
            $r->merge([
                'name' => trim(preg_replace('/\s+/',' ',(string) $r->name)),
                'email' => trim((string) $r->email),
                'mobile' => $this->normalizePhone($r->mobile),
            ]);
            $r->validate([
                'name' => 'required|string|max:100',
                'mobile' => ['required','regex:/^01[3-9]\d{8}$/','unique:users,mobile'],
                'email' => 'required|email|max:100|unique:users,email',
                'gender' => ['nullable',Rule::in(Farmer::GENDERS)],
                'district' => ['required',Rule::exists('countries','id')->where('type',3)],
                'upazila' => ['required',Rule::exists('countries','id')->where('type',4)->where('parent_id',(int) $r->district)],
                'address' => 'nullable|string|max:191',
                'password' => 'required|string|min:8|max:100|confirmed',
                'terms' => 'accepted',
            ],[
                'mobile.regex' => 'Enter an 11 digit Bangladeshi mobile number, like 01712345678.',
                'mobile.unique' => 'This phone number is already registered. Please login instead.',
                'email.unique' => 'This email is already registered. Please login instead.',
                'upazila.exists' => 'Select an upazila of the chosen district.',
                'terms.accepted' => 'Please confirm that the information is correct.',
            ]);

            $user =new \App\Models\User();
            $user->name =$r->name;
            $user->email =$r->email;
            $user->mobile =$r->mobile;
            $user->gender =$r->gender ?: null;
            $user->district =(int) $r->district;
            $user->city =(int) $r->upazila;
            $user->division =Country::where('id',(int) $r->district)->value('parent_id');
            $user->address_line1 =trim((string) $r->address) ?: null;
            $user->password =Hash::make($r->password);
            $user->customer =false;
            $user->representative =true;
            $user->status =true;
            // The admin checks the person before approving, so no email code is asked for.
            $user->email_verified_at =now();
            $user->verify_code_status =1;
            $user->save();

            Auth::login($user);
            $r->session()->regenerate();

            return redirect()->route('representative.pending');
        }

        $districts =Country::where('type',3)->orderBy('name')->get(['id','name']);
        $upazilas =old('district') ? Country::where('type',4)->where('parent_id',old('district'))->orderBy('name')->get(['id','name']) : collect();

        return view('representative.register',compact('districts','upazilas'));
    }

    // Shown to a representative the admin has not approved (yet).
    public function pending(){
        $user =Auth::user();
        if($user->isApprovedRepresentative()){
            return redirect()->route('representative.dashboard');
        }
        return view('representative.pending',compact('user'));
    }

    // Upazilas of a district for the sign-up form (no login needed).
    public function registerUpazilas($district){
        return $this->upazilas($district);
    }

    public function dashboard(){
        $me =Auth::id();

        $counts =Farmer::where('representative_id',$me)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        $total =$counts->sum();

        // New farmers per status this month against last month, for the small trend under each card.
        $monthly =fn ($from,$to) => Farmer::where('representative_id',$me)->whereBetween('created_at',[$from,$to])
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        $thisMonth =$monthly(now()->startOfMonth(),now());
        $lastMonth =$monthly(now()->subMonthNoOverflow()->startOfMonth(),now()->subMonthNoOverflow()->endOfMonth());
        $trend =function ($status=null) use ($thisMonth,$lastMonth){
            $now =$status ? ($thisMonth[$status] ?? 0) : $thisMonth->sum();
            $before =$status ? ($lastMonth[$status] ?? 0) : $lastMonth->sum();
            return $before ? (int) round(($now-$before)/$before*100) : ($now ? 100 : 0);
        };

        $cards =[
            ['Total Farmers','fa-users','green',$total,$trend()],
            ['Pending Submissions','fa-file-arrow-up','blue',$counts['pending'] ?? 0,$trend('pending')],
            ['Approved Profiles','fa-user-check','lime',$counts['approved'] ?? 0,$trend('approved')],
            ['Rejected Submissions','fa-circle-xmark','red',$counts['rejected'] ?? 0,$trend('rejected')],
            ['Changes Requested','fa-pen-to-square','amber',$counts['changes'] ?? 0,$trend('changes')],
        ];

        // Submissions of the last 7 days by their status now.
        $days =collect(range(6,0))->map(fn ($n) => now()->subDays($n)->toDateString());
        $rows =FarmerSubmission::where('representative_id',$me)->where('created_at','>=',now()->subDays(6)->startOfDay())
            ->selectRaw('date(created_at) as day, status, count(*) as total')->groupBy('day','status')->get();
        $chart =$days->map(fn ($day) => [
            'label' => \Carbon\Carbon::parse($day)->format('M d'),
            'approved' => (int) $rows->where('day',$day)->where('status','approved')->sum('total'),
            'pending' => (int) $rows->where('day',$day)->whereIn('status',['pending','changes'])->sum('total'),
            'rejected' => (int) $rows->where('day',$day)->where('status','rejected')->sum('total'),
        ]);
        $chartMax =max(4,$chart->max(fn ($d) => max($d['approved'],$d['pending'],$d['rejected'])));

        $recent =FarmerSubmission::where('representative_id',$me)->with('farmer:id,name')->latest()->take(5)->get();

        return view('representative.dashboard',compact('cards','chart','chartMax','recent'));
    }

    public function farmers(Request $r){
        $me =Auth::id();
        $status =array_key_exists($r->status,Farmer::STATUSES) ? $r->status : null;

        $farmers =Farmer::where('representative_id',$me)
            ->with(['district:id,name','upazila:id,name','imageFile'])
            ->when($status,fn ($q) => $q->where('status',$status))
            ->when($r->district,fn ($q) => $q->where('district_id',(int) $r->district))
            ->when(trim((string) $r->search)!=='',function ($q) use ($r){
                $s =trim($r->search);
                $q->where(fn ($q2) => $q2->where('name','like','%'.$s.'%')->orWhere('phone','like','%'.$s.'%'));
            })
            ->latest()->latest('id')->paginate(10)->withQueryString();

        // Only the districts the representative's farmers are in.
        $districts =Country::whereIn('id',Farmer::where('representative_id',$me)->whereNotNull('district_id')->select('district_id'))
            ->orderBy('name')->get(['id','name']);

        return view('representative.farmers',compact('farmers','status','districts'));
    }

    // Add (no $id) or edit a farmer. Saving always sends the profile to the admin again.
    public function farmerForm(Request $r,$id=null){
        $me =Auth::id();
        $farmer =$id ? Farmer::where('representative_id',$me)->findOrFail($id) : new Farmer();

        if($r->isMethod('post')){
            $r->merge(['phone' => $this->normalizePhone($r->phone)]);
            $r->validate([
                'name' => 'required|string|max:100',
                'phone' => ['required','regex:/^01[3-9]\d{8}$/',Rule::unique('farmers','phone')->ignore($farmer->id)],
                'date_of_birth' => 'nullable|date|before:today|after:1900-01-01',
                'gender' => ['nullable',Rule::in(Farmer::GENDERS)],
                'district' => ['required',Rule::exists('countries','id')->where('type',3)],
                'upazila' => ['required',Rule::exists('countries','id')->where('type',4)->where('parent_id',(int) $r->district)],
                'union_name' => 'nullable|string|max:100',
                'village' => 'nullable|string|max:100',
                'land_holding' => 'nullable|numeric|min:0|max:99999999',
                'farming_type' => ['nullable',Rule::in(Farmer::FARMING_TYPES)],
                'photo' => 'nullable|image|max:10240',
            ],[
                'phone.regex' => 'Enter an 11 digit Bangladeshi mobile number, like 01712345678.',
                'phone.unique' => 'A farmer with this phone number is already registered.',
                'upazila.exists' => 'Select an upazila of the chosen district.',
            ]);

            $isNew =!$farmer->exists;
            $farmer->representative_id =$farmer->representative_id ?: $me;
            $farmer->name =trim($r->name);
            $farmer->phone =$r->phone;
            $farmer->date_of_birth =$r->date_of_birth ?: null;
            $farmer->gender =$r->gender ?: null;
            $farmer->district_id =(int) $r->district;
            $farmer->upazila_id =(int) $r->upazila;
            $farmer->union_name =trim((string) $r->union_name) ?: null;
            $farmer->village =trim((string) $r->village) ?: null;
            $farmer->land_holding =$r->filled('land_holding') ? $r->land_holding : null;
            $farmer->farming_type =$r->farming_type ?: null;
            $farmer->status ='pending';
            $farmer->review_note =null;
            $farmer->save();

            if($r->hasFile('photo')){
                uploadImageAsWebp($r->file('photo'),$farmer->id,9,1,$me,true,600);
            }

            $farmer->load(['district','upazila']);

            // A submission still waiting for the admin is brought up to date; otherwise a new one is sent.
            $submission =$isNew ? null : $farmer->submissions()->where('status','pending')->latest('id')->first();
            if(!$submission){
                $submission =new FarmerSubmission();
                $submission->farmer_id =$farmer->id;
                $submission->representative_id =$me;
                $submission->type =$isNew ? 'new' : 'update';
            }
            $submission->data =$farmer->snapshot();
            $submission->save();

            Session()->flash('success',$isNew ? 'Farmer added and sent for approval' : 'Changes saved and sent for approval');
            return redirect()->route('representative.farmerView',$farmer->id);
        }

        $districts =Country::where('type',3)->orderBy('name')->get(['id','name']);
        $upazilas =$farmer->district_id || old('district')
            ? Country::where('type',4)->where('parent_id',old('district',$farmer->district_id))->orderBy('name')->get(['id','name'])
            : collect();

        return view('representative.farmerForm',compact('farmer','districts','upazilas'));
    }

    public function farmerView($id){
        $farmer =Farmer::where('representative_id',Auth::id())
            ->with(['district','upazila','imageFile','submissions' => fn ($q) => $q->with('reviewer:id,name')->latest('id')])
            ->findOrFail($id);

        return view('representative.farmerView',compact('farmer'));
    }

    // Upazilas of a district for the farmer form.
    public function upazilas($district){
        return response()->json(Country::where('type',4)->where('parent_id',(int) $district)->orderBy('name')->get(['id','name']));
    }

    public function submissions(Request $r){
        $status =array_key_exists($r->status,Farmer::STATUSES) ? $r->status : null;

        $submissions =FarmerSubmission::where('representative_id',Auth::id())
            ->with(['farmer:id,name','farmer.imageFile','representative:id,name'])
            ->when($status,fn ($q) => $q->where('status',$status))
            ->when(trim((string) $r->search)!=='',function ($q) use ($r){
                $s =trim($r->search);
                $id =preg_replace('/\D/','',$s);
                $q->whereHas('farmer',fn ($f) => $f->where('name','like','%'.$s.'%')->when($id!=='',fn ($f2) => $f2->orWhere('id',(int) $id)));
            })
            ->latest()->latest('id')->paginate(10)->withQueryString();

        return view('representative.submissions',compact('submissions','status'));
    }

    // Timeline of one submission, loaded into the history modal.
    public function submissionView($id){
        $submission =FarmerSubmission::where('representative_id',Auth::id())
            ->with(['farmer','representative:id,name','reviewer:id,name'])->findOrFail($id);

        return view('representative.partials.submissionTimeline',compact('submission'));
    }

    public function profile(Request $r){
        $user =Auth::user();

        if($r->isMethod('post')){
            if($r->action=='password'){
                $r->validate([
                    'current_password' => 'required',
                    'password' => 'required|string|min:8|confirmed',
                ]);
                if(!Hash::check($r->current_password,$user->password)){
                    return back()->withErrors(['current_password' => 'The current password is not correct.']);
                }
                $user->password =Hash::make($r->password);
                $user->save();
                Session()->flash('success','Password changed');
                return back();
            }

            $r->validate([
                'name' => 'required|string|max:100',
                'mobile' => 'nullable|string|max:20',
                'photo' => 'nullable|image|max:10240',
            ]);
            $user->name =trim($r->name);
            $user->mobile =trim((string) $r->mobile) ?: null;
            $user->save();
            if($r->hasFile('photo')){
                uploadImageAsWebp($r->file('photo'),$user->id,6,1,$user->id,true,600);
            }
            Session()->flash('success','Profile updated');
            return back();
        }

        $farmerCount =Farmer::where('representative_id',$user->id)->count();
        $approvedCount =Farmer::where('representative_id',$user->id)->where('status','approved')->count();

        return view('representative.profile',compact('user','farmerCount','approvedCount'));
    }

    // "+880 1712-345678" -> "01712345678"
    private function normalizePhone($phone): string
    {
        $digits =preg_replace('/\D/','',(string) $phone);
        if(str_starts_with($digits,'880')){
            $digits =substr($digits,2);
        }
        return $digits;
    }
}
