<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorSlots;
use app\Models\User;

class DoctorSlotController extends Controller
{
    public function index(){
            $slots = DoctorSlots::paginate(5);
            return view('admin.slots.index', compact('slots'));
        }
            public function create(){
                $doctors = User::where('role', 'doctor')->where('is_active', true)->get();
               

    return view('admin.slots.create', compact('doctors' , ));
    
    }
    
    public function store(Request $request){
        $request->validate([
        "doctor_id"=> "required",
        "date"=>"required|date",
        "start_time"=>"required",
        "end_time"=>"required",
        "room_name"=>"required|string",
        
        ]);

    $user = DoctorSlots::create([
        'doctor_id' => $request->doctor_id,
        'date' => $request->date,
        'start_time'=>$request->start_time,
        'end_time'=>$request->end_time,
        'room_name'=>$request->room_name,
        'status'=>'available'
       
    ]);
    return redirect()->route('admin.slots.index')->with('success', 'slot created successfully');
    
    }
    public function show($doctor_id){
            $slots = DoctorSlots::with('doctor')->where('doctor_id', $doctor_id)->get();
            return view('admin.slots.show', compact('slots'));
        }
    public function edit(DoctorSlots $slot){
        return view('admin.slots.edit', compact('slot'));
    }
    public function update(Request $request, DoctorSlots $slot){
        $data = $request->validate([
            'date'=> 'required|date',
            'start_time'=> 'required',
            'end_time'=>'required',
            'room_name'=>'required'
        ]);
        $slot->update($data);
        return redirect()->route('admin.slots.show', $slot->doctor_id)->with('success', 'Slot updated');
    }
    public function destroy(DoctorSlots $slot){
        $doctor_id = $slot->doctor_id;
        $slot->delete();
        return redirect()->route('admin.slots.show', $slot->doctor_id)->with('success', 'Slot deleted');
    }    
}
