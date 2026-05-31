<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'specialization',
        'bio',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    
}
