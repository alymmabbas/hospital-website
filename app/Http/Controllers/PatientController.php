<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DoctorSlots;
use App\Models\Order;



class PatientController extends Controller
{
    public function index(){
    $patient = auth()->user();

    $upcomingAppointments = Appointment::where('patient_id', $patient->id)
                                       ->where('status', 'confirmed')
                                       ->with(['doctor', 'slot'])
                                       ->latest()
                                       ->take(3)
                                       ->get();

    $totalOrders = Order::where('patient_id', $patient->id)->count();
    
    $pendingOrders = Order::where('patient_id', $patient->id)
                          ->where('status', 'pending')
                          ->count();

    return view('patient.dashboard', compact(
        'patient',
        'upcomingAppointments',
        'totalOrders',
        'pendingOrders'
    ));
}

    
    public function doctors(){
        $doctors = User::where('role', 'doctor')->where('is_active', true)->with('doctorProfile')->paginate(5);
        return view('patient.doctors', compact('doctors'));
    }
    public function slots(User $doctor){
        $slots = DoctorSlots::where('doctor_id', $doctor->id)->where('status', 'available')
        ->whereNotIn('date',function($query) use ($doctor){$query->select('date')->from('doctor_unavailabilities')->where('doctor_id', $doctor->id);
        })->whereDate('date', '>=', today())->get();
        return view('patient.slots', compact('slots', 'doctor'));
    }
    public function profile(){
        $patient = auth()->user();
        $appointments = Appointment::where('patient_id', $patient->id)->with(['doctor', 'slot', 'prescription'])->latest()->get();
        return view('patient.profile', compact('patient','appointments'));
    }
    public function history(User $doctor){
        $appointments = Appointment::where('patient_id', auth()->id())->where('doctor_id', $doctor->id)
        ->with(['slot', 'prescription.items','labRequests.result'])->latest()->get();
        return view('patient.history',compact('appointments','doctor'));
    }
    
}
