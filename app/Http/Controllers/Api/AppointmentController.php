<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorSlots;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::where('patient_id', $request->user()->id)->with(['doctor', 'slot'])->latest()->get()
                        ->map(function($appointment) {
                            return [
                                    'id'       => $appointment->id,
                                    'doctor'   => $appointment->doctor->name,
                                    'date'     => $appointment->slot->date,
                                    'time'     => $appointment->slot->start_time,
                                    'room'     => $appointment->slot->room_name,
                                    'status'   => $appointment->status,
                                    ];
                                   });

        return response()->json(['appointments' => $appointments]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'slot_id'   => 'required|exists:doctor_slots,id',
            'doctor_id' => 'required|exists:users,id',
        ]);

        $slot = DoctorSlots::findOrFail($request->slot_id);

        if($slot->status !== 'available') {
            return response()->json([
                'message' => 'Slot is no longer available'
            ], 422);
        }

        $appointment = Appointment::create([
            'patient_id'     => $request->user()->id,
            'doctor_id'      => $request->doctor_id,
            'doctor_slot_id' => $request->slot_id,
            'status'         => 'confirmed',
        ]);

        $slot->update(['status' => 'booked']);

        return response()->json([
            'message'     => 'Appointment booked successfully',
            'appointment' => $appointment
        ], 201);
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        if($appointment->patient_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $appointment->update(['status' => 'cancelled']);
        $appointment->slot->update(['status' => 'available']);

        return response()->json([
            'message' => 'Appointment cancelled successfully'
        ]);
    }
}