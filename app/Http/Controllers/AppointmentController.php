<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\DoctorSlots;
use Illuminate\Http\Request;
use App\Notifications\AppointmentBooked;

class AppointmentController extends Controller
{
    public function index(){
        $appointments = Appointment::where('doctor_id', auth()->id())->with('patient','slot')->latest()->paginate(5);
        return view('doctor.appointments.index', compact('appointments'));
    }
    public function show(Appointment $appointment){
        $appointment->load([
            'patient', 'slot', 'prescription.items.product', 'labRequests.result'
        ]);
        return view('doctor.appointments.show' , compact('appointment'));
    }
    public function update(Request $request, Appointment $appointment){
        $appointment ->update(['status' => 'completed']);
        return redirect()->back()->with('success', 'Appointment Completed');
    }
    public function store(Request $request){
        $request->validate([
            'doctor_slot_id' => 'required|exists:doctor_slots,id',
            'doctor_id'=>'required|exists:users,id'
        ]);
        $slot = DoctorSlots::findOrFail($request->doctor_slot_id);
        if ($slot->status !== 'available'){
            return redirect()->back()->with('error','Slot is not available');
        }
        $appointment = Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $request->doctor_id,
            'doctor_slot_id' => $request->doctor_slot_id,
            'status' => 'confirmed'
        ]);

        $appointment->doctor->notify(new AppointmentBooked($appointment));

        $slot->update(['status' => 'booked']);
        return redirect()->route('patient.dashboard')->with('success', 'Appointment Booked');
    }
    public function cancel(Appointment $appointment){
        $appointment->update(['status' => 'cancelled']);
        $appointment->slot->update(['status' => 'available']);
        return redirect()->route('patient.dashboard')->with('success', 'Appointment Cancelled');
    }
    
}
