<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'doctor' => \App\Http\Middleware\DoctorMiddleware::class,
            'patient' => \App\Http\Middleware\PatientMiddleware::class,
            'lab_supervisor' => \App\Http\Middleware\LabSupervisorMiddleware::class,
            'pharmacist' => \App\Http\Middleware\PharmacistMiddleware::class,
            'changeLang' => \App\Http\Middleware\ChangeLang::class,
        ]);
        $middleware->web(append:[
            \App\Http\Middleware\ChangeLang::class
        ]);
        $middleware->api(prepend: [
        \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
