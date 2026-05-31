<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;


class Order extends Model
{
    protected $fillable=[
        'id',
        'prescription_id',
        'patient_id',
        'total_price',
        'status'
    ];
    public function patient(){
        return $this->belongsTo(User::class, "patient_id");
    }
    public function prescription(){
        return $this->belongsTo(Prescription::class);
    }
    public function orderitems(){
        return $this->hasMany(OrderItem::class);
    }
}
