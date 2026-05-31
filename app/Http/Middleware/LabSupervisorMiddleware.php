<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LabSupervisorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
   {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->role !== 'lab_supervisor') {
        abort(403);
    }

    return $next($request);
}
}
