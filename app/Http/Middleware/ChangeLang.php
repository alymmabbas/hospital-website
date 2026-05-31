<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class ChangeLang
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(session()->has('lang') && session()->get('lang') == 'ar'){
            App::setLocale("ar");
        }else{
            App::setLocale("en");
        }
        return $next($request);
    }
}
