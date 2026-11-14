<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\Farmer;
use App\Models\FarmerSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// Review of the farmer profiles representatives send: approve, reject or ask for changes.
// The farmer gets the status of their latest reviewed submission.
class FarmerSubmissionsController extends Controller
{
    public function index(Request $r){
      $status =array_key_exists($r->status,Farmer::STATUSES) ? $r->status : 'pending';

      $submissions =FarmerSubmission::with(['farmer.imageFile','representative:id,name,mobile,email','reviewer:id,name'])
        ->where('status',$status)
        ->when(trim((string) $r->search)!=='',fn ($q) => $q->whereHas('farmer',fn ($f) => $f->where('name','like','%'.trim($r->search).'%')->orWhere('phone','like','%'.trim($r->search).'%')))
        ->latest()->latest('id')->paginate(20)->withQueryString();

      $counts =FarmerSubmission::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');

      return view(adminTheme().'farmerSubmissions.index',compact('submissions','status','counts'));
    }

    public function review(Request $r,$id){
      $r->validate([
        'decision' => 'required|in:approved,rejected,changes',
        'review_note' => 'required_unless:decision,approved|nullable|string|max:1000',
      ],[
        'review_note.required_unless' => 'Write what is wrong or what should be changed; the representative sees it.',
      ]);

      $submission =FarmerSubmission::with('farmer')->findOrFail($id);
      if($submission->status!='pending'){
        Session()->flash('error','This submission was already reviewed');
        return back();
      }

      $note =$r->decision=='approved' ? null : trim($r->review_note);
      $submission->status =$r->decision;
      $submission->review_note =$note;
      $submission->reviewed_by =Auth::id();
      $submission->reviewed_at =now();
      $submission->save();

      if($farmer =$submission->farmer){
        $farmer->status =$r->decision;
        $farmer->review_note =$note;
        $farmer->save();
      }

      Session()->flash('success','Submission '.strtolower(Farmer::STATUSES[$r->decision][0]));
      return back();
    }
}
