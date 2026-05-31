<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorUnavailability extends Model
{
    protected $fillable=[
        'id',
        'doctor_id',
        'date',
        'reason'
    ];
    public function doctor(){
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
