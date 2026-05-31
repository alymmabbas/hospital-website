<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\LabRequest;

class LabRequestController extends Controller
{
    public function index(){
        $labRequests = LabRequest::with(['patient', 'doctor'])->orderBy('id', 'desc')->paginate(5);
        return view('lab.requests.index', compact('labRequests'));
    }
    public function show(LabRequest $labRequest){
        $labRequest->load(['patient', 'doctor', 'result']);
        return view('lab.requests.show', compact('labRequest'));
    }
    public function create(Appointment $appointment){

        return view('doctor.lab.create', compact('appointment'));
    }
    public function store(Request $request){
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'tests_required' => 'required|string',
            'description' => 'nullable|string',
        ]);
        $appointment = Appointment::find($request->appointment_id);
        LabRequest::create([
            'appointment_id' => $request->appointment_id,
            'patient_id'=> $appointment->patient_id,
            'doctor_id' => auth()->id(),
            'tests_required' => $request->tests_required,
            'description' => $request->description,
            'status' => 'pending'
        ]);
        return redirect()->route('doctor.appointments.show', $request->appointment_id)->with('success', 'Lab Request Created');
    }

}
