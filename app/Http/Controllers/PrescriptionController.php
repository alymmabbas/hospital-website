<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Product;

class PrescriptionController extends Controller
{
    public function show(Prescription $prescription){
        $prescription->load('items.product');
        return view('patient.prescriptions.show', compact('prescription'));
    }
    public function create(Appointment $appointment){
        $products = Product::all();
        return view('doctor.prescription.create', compact('appointment', 'products'));
    }
    public function store(Request $request){
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'diagnosis' => 'required|string',
            'notes' => 'nullable|string',
            'products' => 'nullable|array',
            'dose' => 'nullable|array',
            'duration' => 'nullable|array',
            'instructions' => 'nullable|array',
        ]);
        $prescription = Prescription::create([
            'appointment_id' => $request->appointment_id,
            'patient_id'=> Appointment::find($request->appointment_id)->patient_id,
            'doctor_id'=> auth()->id(),
            'diagnosis' => $request->diagnosis,
            'notes' => $request->notes,
        ]);
        if($request->products){
            foreach($request->products as $index => $product_id){
                PrescriptionItem::create([
                    "prescription_id" => $prescription->id,
                    'product_id' => $product_id,
                    'dose' => $request->dosage[$index],
                    'duration' => $request->duration[$index],
                    'instructions' => $request->instructions[$index] ?? null,
                ]);
            }
        }
        return redirect()->route('doctor.appointments.show', $request->appointment_id)->with('success', 'prescription added');
    }
    public function edit(Prescription $prescription){
        $products = Product::all();
        $prescription->load('items.product');
        return view('doctor.prescription.edit', compact('prescription','products'));
    }
    public function update(Request $request, Prescription $prescription){
        $request->validate([
            'diagnosis' => 'required|string',
            'notes'=> 'nullable|string'
        ]);
        $prescription->update([
            'diagnosis' => $request->diagnosis,
            'notes' => $request->notes,
        ]);
        return redirect()->route('doctor.appointments.show', $prescription->appointment_id)->with('success', 'prescription updated');
    }
}
