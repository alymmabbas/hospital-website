<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Laravel\Fortify\Fortify;
use Illuminate\Pagination\Paginator;

Paginator::useBootstrap();

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    { 
            Fortify::redirects('login', function() {
    $role = auth()->user()->role;
    return match($role) {
        'admin'          => route('admin.dashboard'),
        'doctor'         => route('doctor.dashboard'),
        'patient'        => route('patient.dashboard'),
        'lab_supervisor' => route('lab.dashboard'),
        'pharmacist'     => route('pharmacist.dashboard'),
        default          => '/',
    };
}); 
 
    }
}
