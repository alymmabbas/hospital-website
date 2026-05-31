<?php

namespace App\Http\Controllers;

use App\Models\LabResult;
use Illuminate\Http\Request;
use App\Models\LabRequest;  
use App\Notifications\LabResultUploaded;        

class LabResultController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'lab_request_id' => 'required|exists:lab_requests,id',
            'result' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'notes'=> 'nullable|string'
        ]);
        $labRequest = LabRequest::findOrFail($request->lab_request_id);

        $path = $request->file('result')->store('lab_results', 'public');
        $labResult = LabResult::create([
        'lab_request_id' => $labRequest->id,
        'lab_supervisor_id' => auth()->id(),
        'result' => $path,
        'notes' => $request->notes,
    ]);
    $labRequest = LabRequest::find($request->lab_request_id);

// Notify doctor
    $labRequest->doctor->notify(new LabResultUploaded($labResult));

// Notify patient
    $labRequest->patient->notify(new LabResultUploaded($labResult));

        $labRequest->update(['status' => 'completed']);
        return redirect()->route('lab.requests.index')->with('success', 'result Uploaded');
    }
    public function update(Request $request, LabResult $labResult){
        $request->validate([
            'doctor_comment' => 'required|string',
        ]);
        $labResult->update([
            'doctor_comment' => $request->doctor_comment
        ]);
        return redirect()->route('doctor.appointments.show', $labResult->labrequest->appointment_id)->with('sucess', 'Lab Result comment added');
    }
}
