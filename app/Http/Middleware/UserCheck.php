<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::guest())
            return redirect(route('loginHome'));
        if(!Auth::user()->status){
            Auth::logout();
            return redirect(route('loginHome'))->with('error', 'Üyeliğiniz yasaklanmıştır.');
        }
        return $next($request);
    }
}
