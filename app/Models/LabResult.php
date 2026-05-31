<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabResult extends Model
{
    protected $fillable=[
        'id',
        'lab_request_id',
        'lab_supervisor_id',
        'result',
        'notes',
        'doctor_comment'
    ];
    public $timestamps = false;
    public function labRequest(){
        return $this->belongsTo(LabRequest::class);
    }
    public function uploaded_by(){
        return $this->belongsTo(User::class, 'lab_supervisor_id');
    }
}
