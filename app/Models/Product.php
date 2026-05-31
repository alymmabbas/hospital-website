<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable=[
        'id',
        'name',
        'discription',
        'price',
        'quantity',
        'image'
    ];
    public function prescribtionItems(){
        return $this->hasMany(PrescriptionItem::class);
    }
    public function orderitems(){
        return $this->hasMany(OrderItem::class);
    }
}
