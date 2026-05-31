<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\LabSupervisorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\LabRequestController;
use App\Http\Controllers\LabResultController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DoctorSlotController;
use App\Http\Controllers\PharmacistController;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    
    $role = auth()->user()->role;
    
    return match($role) {
        'admin'          => redirect()->route('admin.dashboard'),
        'doctor'         => redirect()->route('doctor.dashboard'),
        'patient'        => redirect()->route('patient.dashboard'),
        'lab_supervisor' => redirect()->route('lab.dashboard'),
        'pharmacist'     => redirect()->route('pharmacist.dashboard'),
        default          => redirect('/'),
    };

})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', function () {
    $doctors = User::where('role', 'doctor')->where('is_active', true)->with(['doctorProfile', 'doctorSlots' => function($query) {
                $query->where('status', 'available')->whereDate('date', '>=', today());}])
                ->get();

    return view('welcome', compact('doctors'));
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// Notifications
    Route::get('/notifications/{id}/read', function($id) {
        $notification = auth()->user()->notifications()->find($id);
        if($notification) { $notification->markAsRead(); } return redirect()->back();
    })->name('notifications.read');

    Route::get('/notifications/read-all', function() { auth()->user()->unreadNotifications->markAsRead();
        return redirect()->back();
    })->name('notifications.readAll');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // doctor handling
    Route::get('/doctors', [AdminController::class, 'doctors'])->name('doctors');
    Route::get('/doctors/create', [AdminController::class, 'createDoctor'])->name('doctors.create');
    Route::post('/doctors', [AdminController::class, 'storeDoctor'])->name('doctors.store');
    Route::get('/doctors/{doctor}', [AdminController::class, 'show'])->name('doctors.show');
    Route::patch('/docotr/{doctor}/changestatus', [AdminController::class, 'changestatus'])->name('doctors.changestatus');
    
    // slot handling
    Route::get('/slots', [DoctorSlotController::class, 'index'])->name('slots.index');
    Route::get('/slots/create', [DoctorSlotController::class, 'create'])->name('slots.create');
    Route::post('/slots', [DoctorSlotController::class, 'store'])->name('slots.store');
    Route::get('/slots/show/{doctor}', [DoctorSlotController::class, 'show'])->name('slots.show');
    Route::get('/slots/{slot}/edit', [DoctorSlotController::class, 'edit'])->name('slots.edit');
    Route::put('/slots/{slot}', [DoctorSlotController::class, 'update'])->name('slots.update');
    Route::delete('/slots/{slot}', [DoctorSlotController::class, 'destroy'])->name('slots.destroy');

    // product management
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

    // order management
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    
   
    //lab_supervisor
    Route::get('/lab_supervisors', [AdminController::class, 'labSupervisors'])->name('lab_supervisors.index');

    //pharmacist
    Route::get('/pharmacists', [AdminController::class, 'pharmacists'])->name('pharmacist.index');

    //Appointments
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments.index');
});

Route::middleware(['auth', 'pharmacist'])->prefix('pharmacist')->name('pharmacist.')->group(function () {
        Route::get('/dashboard', [PharmacistController::class, 'index'])->name('dashboard');

        // Products
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Orders
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    });


Route::middleware(['auth', 'doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'index'])->name('dashboard');
    

    // doctor profile
    Route::get('/profile/edit', [DoctorController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [DoctorController::class, 'updateProfile'])->name('profile.update');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');

    // Patient profile
    Route::get('/patients/{patient}', [DoctorController::class, 'patientProfile'])->name('patient.profile');

    // Prescriptions
    Route::get('/prescriptions/create/{appointment}', [PrescriptionController::class, 'create'])->name('prescriptions.create');
    Route::post('/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
    Route::get('/prescriptions/{prescription}/edit', [PrescriptionController::class, 'edit'])->name('prescriptions.edit');
    Route::put('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');

    // Lab requests
    Route::get('/lab-requests/create/{appointment}', [LabRequestController::class, 'create'])->name('lab.create');
    Route::post('/lab-requests', [LabRequestController::class, 'store'])->name('lab.store');

    // Lab results comment
    Route::put('/lab-results/{labResult}', [LabResultController::class, 'update'])->name('lab.result.update');

    // Unavailability
    Route::post('/unavailability', [DoctorController::class, 'storeUnavailability'])->name('unavailability.store');
    Route::delete('/unavailability/{unavailability}', [DoctorController::class, 'destroyUnavailability'])->name('unavailability.destroy');


    
});


Route::middleware(['auth', 'patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientController::class, 'index'])->name('dashboard');

    // Appointments
    Route::get('/doctors', [PatientController::class, 'doctors'])->name('doctors');
    Route::get('/doctors/{doctor}/slots', [PatientController::class, 'slots'])->name('slots');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::put('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

    // Profile & history
    Route::get('/profile', [PatientController::class, 'profile'])->name('profile');
    Route::get('/doctors/{doctor}/history', [PatientController::class, 'history'])->name('history');

    // Prescriptions
    Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');

    // Pharmacy
    Route::get('/pharmacy', [ProductController::class, 'shop'])->name('pharmacy');
    Route::get('/orders', [OrderController::class, 'patientOrders'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});


Route::middleware(['auth', 'lab_supervisor'])->prefix('lab')->name('lab.')->group(function () {
    Route::get('/dashboard', [LabSupervisorController::class, 'index'])->name('dashboard');
    Route::get('/requests', [LabRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{labRequest}', [LabRequestController::class, 'show'])->name('requests.show');
    Route::post('/results', [LabResultController::class, 'store'])->name('results.store');
});


//change language route
Route::get('/language/{lang}', function($lang) {
    if(in_array($lang, ['en', 'ar'])) {
        session(['lang' => $lang]);
    }
    return redirect()->back();
})->name('language.switch');

// Email verification routes
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');