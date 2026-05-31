<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabRequest extends Model
{
    protected $fillable=[
        'id',
        'patient_id',
        'doctor_id',
        'appointment_id',
        'tests_required',
        'comments',
        'status'
    ];
     public $timestamps = false;
    public function doctor(){
        return $this->belongsTo(User::class, 'doctor_id');
    }
    public function patient(){
        return $this->belongsTo(User::class, 'patient_id');
    }
    public function appointment(){
        return $this->belongsTo(Appointment::class);
    }
    public function result(){
        return $this->hasOne(LabResult::class);
    }
}
