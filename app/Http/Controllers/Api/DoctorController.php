<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DoctorSlots;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = User::where('role', 'doctor')->where('is_active', true)->with('doctorProfile')->get()
                       ->map(function($doctor) {
                           return [
                               'id'             => $doctor->id,
                               'name'           => $doctor->name,
                               'specialization' => $doctor->doctorProfile->specialization ?? null,
                               'bio'            => $doctor->doctorProfile->bio ?? null,
                               'photo'          => $doctor->profile_picture ? asset('storage/' . $doctor->profile_picture) : null,
                            ];
                       });

        return response()->json(['doctors' => $doctors]);
    }

    public function show(User $doctor)
    {
        return response()->json([
            'doctor' => [
                'id'             => $doctor->id,
                'name'           => $doctor->name,
                'specialization' => $doctor->doctorProfile->specialization ?? null,
                'bio'            => $doctor->doctorProfile->bio ?? null,
                'photo'          => $doctor->profile_picture ? asset('storage/' . $doctor->profile_picture) : null,
                ]
        ]);
    }

    public function slots(User $doctor)
    {
        $slots = DoctorSlots::where('doctor_id', $doctor->id)->where('status', 'available')->whereDate('date', '>=', today())
                ->whereNotIn('date', function($query) use ($doctor) {
                               $query->select('date')->from('doctor_unavailabilities')->where('doctor_id', $doctor->id);
                           })->get();

        return response()->json([
            'doctor' => $doctor->name,
            'slots'  => $slots
        ]);
    }
}