<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\DoctorSlots;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;
use Symfony\Contracts\Service\Attribute\Required;

class AdminController extends Controller
{
    public function index(){
        $totalDoctors = User::where('role', 'doctor')->count();
        $totalSupervisors = User::where('role', 'lab_supervisor')->count();
        $totalPharmacists = User::where('role' , 'pharmacist')->count();
        $totalPatients = User::where('role', 'patient')->count();
        $totalAppointments = Appointment::whereDate('created_at', today())->count();
        $totalOrders = Order::count();
        $totalProducts = Product::count();

        return view('admin.dashboard', compact(
        'totalDoctors',
        'totalPatients',
        'totalAppointments',
        'totalOrders',
        'totalProducts',
        'totalPharmacists',
        'totalSupervisors'
        ));

    }
     public function doctors(){
            $doctors = User::where('role', 'doctor')->with('doctorProfile')->paginate(5);
            return view('admin.doctors.index', compact('doctors'));
        }
        
    public function show($id){
        $doctor = User::where('role', 'doctor')->findOrFail($id);
        return view('admin.doctors.show', compact('doctor'));
    }
        public function createDoctor(){
        return view('admin.doctors.create');
    }
    
    public function storeDoctor(Request $request){
        $request->validate([
        "name"=> "required|string",
        "email"=>"required|email|unique:users,email",
        "password"=>"required|min:8",
        "phone"=>"required",
        "gender"=>"required",
        "date_of_birth"=>"required|date",
        'role' => 'required|in:doctor,lab_supervisor,pharmacist'
        ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password'=>bcrypt($request->password),
        'phone'=>$request->phone,
        'gender'=>$request->gender,
        'date_of_birth'=>$request->date_of_birth,
        'role'=> $request->role,
        'is_active' => true,
    ]);
    return redirect()->route('admin.dashboard')->with('success', 'Staff member created successfully');
    
    }
    public function changestatus(User $doctor){
        $doctor->update([
            'is_active'=> !$doctor->is_active
        ]);
        return redirect()->route('admin.doctors')->with('success', 'Doctor status updated');
    }
    public function labSupervisors()
    {
    $labSupervisors = User::where('role', 'lab_supervisor')
                          ->paginate(5);

    return view('admin.lab_supervisors.index', compact('labSupervisors'));
    }
    public function appointments(){
        $appointments = Appointment::with(['patient' , 'doctor', 'slot'])->latest()->paginate(5);
        return view('admin.appointments.index', compact('appointments'));
    }

    public function pharmacists()
    {
    $pharmacists = User::where('role', 'pharmacist')
                          ->paginate(5);

    return view('admin.pharmacist.index', compact('pharmacists'));
    }
}
