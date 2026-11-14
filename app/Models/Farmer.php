<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    /********
     * Column:
     * id                =bigint(20):None,
     * representative_id =bigint(20):None the user who registered the farmer,
     * name              =varchar(100):None,
     * phone             =varchar(20):None unique,
     * date_of_birth     =date:null
     * gender            =varchar(10):null one of GENDERS,
     * district_id       =bigint(20):null countries, type 3
     * upazila_id        =bigint(20):null countries, type 4
     * union_name        =varchar(100):null
     * village           =varchar(100):null
     * land_holding      =decimal(10,2):null in decimal
     * farming_type      =varchar(40):null one of FARMING_TYPES,
     * status            =varchar(10):pending one of STATUSES,
     * review_note       =text:null the admin's reason for a rejection or the changes asked for
     * created_at        =timestamp:null
     * updated_at        =timestamp:null
     ****/

    // [label, css class]; the admin review gives a submission and its farmer one of these.
    public const STATUSES = [
        'pending'  => ['Pending', 'pending'],
        'approved' => ['Approved', 'approved'],
        'rejected' => ['Rejected', 'rejected'],
        'changes'  => ['Changes Requested', 'changes'],
    ];

    public const GENDERS = ['Male', 'Female', 'Other'];

    public const FARMING_TYPES = ['Crop', 'Vegetable', 'Crop & Vegetable', 'Fruit', 'Livestock', 'Poultry', 'Fisheries', 'Mixed Farming'];

    // The fields a submission keeps a copy of, with their labels.
    public const FIELDS = [
        'name' => 'Full Name', 'phone' => 'Phone Number', 'date_of_birth' => 'Date of Birth', 'gender' => 'Gender',
        'district' => 'District', 'upazila' => 'Upazila', 'union_name' => 'Union', 'village' => 'Village',
        'land_holding' => 'Land Holding (Decimal)', 'farming_type' => 'Farming Type',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'land_holding' => 'decimal:2',
    ];

    public function representative(){
        return $this->belongsTo(User::class, 'representative_id');
    }

    public function district(){
        return $this->belongsTo(Country::class, 'district_id');
    }

    public function upazila(){
        return $this->belongsTo(Country::class, 'upazila_id');
    }

    public function submissions(){
        return $this->hasMany(FarmerSubmission::class);
    }

    public function latestSubmission(){
        return $this->hasOne(FarmerSubmission::class)->latestOfMany();
    }

    public function imageFile(){
        return $this->hasOne(Media::class, 'src_id')->where('src_type', 9)->where('use_Of_file', 1);
    }

    public function photo(): ?string
    {
        return $this->imageFile ? $this->imageFile->file_url : null;
    }

    // "AGV-000123"
    public function code(): string
    {
        return 'AGV-'.str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    // "Dhanmondi, Dhaka"
    public function location(): string
    {
        return collect([$this->upazila?->name, $this->district?->name])->filter()->implode(', ');
    }

    // "2.5 Decimal"
    public function landLabel(): ?string
    {
        if ($this->land_holding === null) {
            return null;
        }
        return rtrim(rtrim(number_format((float) $this->land_holding, 2, '.', ''), '0'), '.').' Decimal';
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? ucfirst($this->status);
    }

    // The profile as shown in a submission: readable values, keyed like FIELDS.
    public function snapshot(): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'date_of_birth' => $this->date_of_birth?->format('d M Y'),
            'gender' => $this->gender,
            'district' => $this->district?->name,
            'upazila' => $this->upazila?->name,
            'union_name' => $this->union_name,
            'village' => $this->village,
            'land_holding' => $this->landLabel(),
            'farming_type' => $this->farming_type,
        ];
    }
}
