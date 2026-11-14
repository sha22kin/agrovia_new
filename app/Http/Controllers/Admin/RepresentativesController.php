<?php

namespace App\Http\Controllers\Admin;

use App\Models\Farmer;
use App\Models\FarmerSubmission;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// Field representatives: approve the ones who signed up, and see each one's farmers and submissions.
class RepresentativesController extends Controller
{
    public const TABS = ['active' => 'Active', 'pending' => 'Waiting for Approval', 'all' => 'All'];

    public function index(Request $r){
      $tab =array_key_exists($r->tab,self::TABS) ? $r->tab : 'active';

      $base =User::where('representative',1);
      $counts =[
        'active' => (clone $base)->whereNotNull('representative_approved_at')->count(),
        'pending' => (clone $base)->whereNull('representative_approved_at')->count(),
        'all' => (clone $base)->count(),
      ];

      $representatives =$base->with(['districtN:id,name','cityN:id,name','imageFile'])
        ->when($tab=='active',fn ($q) => $q->whereNotNull('representative_approved_at'))
        ->when($tab=='pending',fn ($q) => $q->whereNull('representative_approved_at'))
        ->when(trim((string) $r->search)!=='',function ($q) use ($r){
          $s =trim($r->search);
          $q->where(fn ($q2) => $q2->where('name','like','%'.$s.'%')->orWhere('email','like','%'.$s.'%')->orWhere('mobile','like','%'.$s.'%'));
        })
        ->withCount([
          'farmers',
          'farmers as approved_farmers_count' => fn ($q) => $q->where('status','approved'),
          'farmers as pending_farmers_count' => fn ($q) => $q->where('status','pending'),
        ])
        ->latest()->paginate(20)->withQueryString();

      return view(adminTheme().'representatives.index',compact('representatives','tab','counts'));
    }

    public function show(Request $r,$id){
      $rep =User::where('representative',1)->with(['districtN:id,name','cityN:id,name','divitionN:id,name','imageFile'])->findOrFail($id);

      $statusCounts =Farmer::where('representative_id',$rep->id)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
      $status =array_key_exists($r->status,Farmer::STATUSES) ? $r->status : null;

      $farmers =Farmer::where('representative_id',$rep->id)
        ->with(['district:id,name','upazila:id,name','imageFile'])
        ->when($status,fn ($q) => $q->where('status',$status))
        ->when(trim((string) $r->search)!=='',fn ($q) => $q->where(fn ($q2) => $q2->where('name','like','%'.trim($r->search).'%')->orWhere('phone','like','%'.trim($r->search).'%')))
        ->latest()->latest('id')->paginate(15)->withQueryString();

      $submissions =FarmerSubmission::where('representative_id',$rep->id)->with(['farmer:id,name','reviewer:id,name'])->latest()->take(8)->get();
      $submissionCount =FarmerSubmission::where('representative_id',$rep->id)->count();
      $lastActive =FarmerSubmission::where('representative_id',$rep->id)->max('created_at');

      return view(adminTheme().'representatives.show',compact('rep','statusCounts','status','farmers','submissions','submissionCount','lastActive'));
    }

    // approve: can register farmers; suspend: back to the waiting page (their farmers stay).
    public function action($id,$action){
      $rep =User::where('representative',1)->findOrFail($id);
      $rep->representative_approved_at =$action=='approve' ? now() : null;
      $rep->save();

      Session()->flash('success',$action=='approve' ? $rep->name.' is approved and can now add farmers' : $rep->name.' is suspended and cannot add farmers');
      return back();
    }
}
