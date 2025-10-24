<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $host = request()->getHttpHost();
        $host = str_replace('www.', '', $host);
        if ($host !== 'panel.smsyol.com') exit('Geçersiz lisans kodu. www.SOFTLEARNX.com && www.SOFTLEARNX.com | +90 542 204 33 65');
        //
    }
}
