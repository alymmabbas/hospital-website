<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\DoctorUnavailability;
use App\Models\LabRequest;
use Illuminate\Http\Request;
use App\Models\User;


class DoctorController extends Controller
{
    public function index(){
        $doctor = auth()->user();
        $totalAppointments = Appointment::where('doctor_id', $doctor->id)->count();
        $todayAppointments = Appointment::where('doctor_id', $doctor->id)->whereHas('slot', function($query){
            $query->whereDate('date', today());
        })->count();
        $pendingLabRequests = LabRequest::where('doctor_id', $doctor->id)->where('status', 'pending')->count();
        $unavailabilities = DoctorUnavailability::where('doctor_id', $doctor->id)->whereDate('date', '>=', today())->get();

        return view('doctor.dashboard', compact('doctor','unavailabilities', 'totalAppointments', 'todayAppointments', 'pendingLabRequests'));
    }
    public function editProfile(){
        $doctor = auth()->user()->load('doctorProfile');
        return view('doctor.profile.edit', compact('doctor'));
    }
    public function updateProfile(Request $request){
        $request ->validate([
            'specialization' => 'required|string',
            'bio'=>'nullable|string',

        ]);
        auth()->user()->doctorprofile()->updateOrCreate([
            'user_id' => auth()->id()],[
                'specialization' => $request->specialization,
                'bio' => $request->bio
            ]);
        return redirect()->route('doctor.dashboard')->with('success', 'Profile updated');
    }
    public function storeUnavailability(Request $request){
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'reason' => 'nullable|string'
        ]);
        DoctorUnavailability::create([
            'doctor_id' => auth()->id(),
            'date' => $request->date,
            'reason' => $request->reason,
        ]);
        return redirect()->route('doctor.dashboard')->with('sucess', 'day is marked unavailable');

    }
    public function destroyUnavailability(DoctorUnavailability $unavailability){
        $unavailability->delete();
        return redirect()->route('doctor.dashboard')->with('success', 'day is marked available');
    }
    public function patientProfile(User $patient){
        $appointments = Appointment::where('patient_id', $patient->id)->where('doctor_id', auth()->id())->with('slot', 'prescription.items', 'labRequests.result')
        ->latest()->get();
        return view('doctor.patient.profile', compact('patient','appointments'));
    }
}
