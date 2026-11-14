<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmerSubmission extends Model
{
    /********
     * Column:
     * id                =bigint(20):None,
     * farmer_id         =bigint(20):None,
     * representative_id =bigint(20):None,
     * type              =varchar(10):new new, update
     * data              =json:null the profile as it was sent (Farmer::snapshot)
     * status            =varchar(10):pending one of Farmer::STATUSES,
     * review_note       =text:null
     * reviewed_by       =bigint(20):null the admin
     * reviewed_at       =timestamp:null
     * created_at        =timestamp:null
     * updated_at        =timestamp:null
     ****/

    public const TYPES = ['new' => 'New Profile', 'update' => 'Profile Update'];

    protected $casts = [
        'data' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function farmer(){
        return $this->belongsTo(Farmer::class);
    }

    public function representative(){
        return $this->belongsTo(User::class, 'representative_id');
    }

    public function reviewer(){
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    public function statusLabel(): string
    {
        return Farmer::STATUSES[$this->status][0] ?? ucfirst($this->status);
    }
}
