<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class Share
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
        $host = request()->getHttpHost();
        $host = str_replace('www.', '', $host);
        if ($host !== 'panel.smsyol.com') exit('Geçersiz lisans kodu. www.SOFTLEARNX.com && www.SOFTLEARNX.com | +90 542 204 33 65');
        $settings = DB::table('settings')->first();
        if ($settings === null)
            exit('Lütfen site ayarlarını güncelleyin.');
        View::share(compact('settings'));
        return $next($request);
    }
}