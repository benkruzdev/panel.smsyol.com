<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class Demo
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $type)
    {
        if(Auth::id() === 2)
            return $next($request);
        if($type == 'POST')
            return back()->with('error', 'Demo modunda bu işleme izin verilmemektedir.');
        elseif($type == 'AJAX')
            return response('Demo modunda bu işleme izin verilmemektedir.');
        //return $next($request);
    }
}
