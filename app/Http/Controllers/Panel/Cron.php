<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\CronSettings;
use App\Models\Services;
use Illuminate\Http\Request;

class Cron extends Controller
{
    public function run($pass)
    {
        set_time_limit(-1);
        ini_set('max_execution_time', -1);
        $cronSettings = CronSettings::query()->first();
        if($cronSettings->pass != $pass)
            return response('Hatalı şifre!');
        if (!$cronSettings->status || $cronSettings->snow === null)
            return response('OK');
        if(!isset($cronSettings->snow) || $cronSettings->snow === null || empty($cronSettings->snow))
            $cronSettings->snow = 220;

        $services = Services::query()
            ->where('is_delete', false)
            ->where('auto_price', true)
            ->get();

        $connect_web = simplexml_load_file('http://www.tcmb.gov.tr/kurlar/today.xml');
        $kur = $connect_web->Currency[14]->ForexBuying;
        $kurUSD = $connect_web->Currency[0]->ForexBuying;
        foreach($services as $service){
            try {
                $data = getAutoPrice($service->provider, $service->country, $service->provider_service);
            }catch (\Exception $e){
                $data = 0;
            }
            if ($data > 0) {
                if($service->provider == 'pvapins' || $service->provider == 'smspva') $price = floatval($data) * floatval($kurUSD);
                else $price = floatval($data) * floatval($kur);
                $math = (floatval($price)) * floatval($cronSettings->snow) / 100;
                Services::query()->where('id', $service->id)->update(['amount' => $math]);
            }
        }

        return response('OK!');
    }
}
