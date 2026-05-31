<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSlots extends Model
{
    protected $fillable = [
        'id',
        'doctor_id',
        'date',
        'start_time',
        'end_time',
        'room_name',
        'status'
    ];

    public function doctor(){
        return $this->belongsTo(User::class, 'doctor_id');
    }
    public function appointment(){
        return $this->hasOne(Appointment::class, 'doctor_slot_id');
    }
}
