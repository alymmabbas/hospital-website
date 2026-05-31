<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrescriptionItem extends Model
{
    protected $fillable =[
        'id',
        'prescription_id',
        'product_id',
        'dose',
        'duration',
        'instructions'

    ];
     public $timestamps = false;
    public function prescription(){
        return $this->belongsTo(Prescription::class);
    }
    public function product(){
        return $this->belongsTo(Product::class);
    }
}
