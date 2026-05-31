<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable=[
        'id',
        'patient_id',
        'doctor_id',
        'doctor_slot_id',
        'status',
        'notes'
    ];
    public function doctor(){
        return $this->belongsTo(User::class, 'doctor_id');
    }
    public function patient(){
        return $this->belongsTo(User::class, 'patient_id');
    }
    public function slot(){
        return $this->belongsTo(DoctorSlots::class, 'doctor_slot_id');
    }
    public function prescription(){
        return $this->hasOne(Prescription::class);
    }
    public function labrequests(){
        return $this->hasMany(LabRequest::class);
    }
}
