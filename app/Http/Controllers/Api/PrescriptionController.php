<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function show(Request $request, Prescription $prescription)
    {
        if($prescription->patient_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $prescription->load('items.product');

        return response()->json([
            'prescription' => [
                'id'        => $prescription->id,
                'diagnosis' => $prescription->diagnosis,
                'notes'     => $prescription->notes,
                'doctor'    => $prescription->doctor->name,
                'date'      => $prescription->created_at->format('Y-m-d'),
                'items'     => $prescription->items->map(function($item) {
                    return [
                        'product'      => $item->product->name,
                        'dose'         => $item->dose,
                        'duration'     => $item->duration,
                        'instructions' => $item->instructions,
                        'price'        => $item->product->price,
                    ];
                })
            ]
        ]);
    }
}