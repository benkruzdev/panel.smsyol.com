<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Numbers;
use App\Models\Payments;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use DateTimeZone;
use Illuminate\Support\Facades\DB;

class Homepage extends Controller
{
    public function home(){
        $data['numbers'] = Numbers::query()->count();
        $data['balanceUser'] = User::query()->sum('balance');
        $data['sumPayment'] = Payments::query()->where('status', true)->sum('amount');
        $data['sumBanks'] = DB::table('bank_notifications')->where('status', true)->sum('amount');
        $data['sumPayment'] += $data['sumBanks'];
        $data['user'] = User::query()->count();
        $getAPI = DB::table('api_keys')->first();
        try{
            if($getAPI->sms_activate)
                $data['smsactivate'] = getBalance('smsactivate');
            else
                $data['smsactivate'] = 0;
        }catch (\Exception $e){
            $data['smsactivate'] = 0;

        }
        try{
            if($getAPI->smspva)
                $data['smspva'] = getBalance('smspva');
            else
                $data['smspva'] = 0;
        }catch (\Exception $e){
            $data['smspva'] = 0;
        }
        try{
            if($getAPI->pvapins)
                $data['pvapins'] = getBalance('pvapins');
            else
                $data['pvapins'] = 0;
        }catch (\Exception $e){
            $data['pvapins'] = 0;
        }
        try{
            if($getAPI->sms_acktiwator)
                $data['smsacktiwator'] = getBalance('smsacktiwator');
            else
                $data['smsacktiwator'] = 0;
        }catch (\Exception $e){
            $data['smsacktiwator'] = 0;
        }
        try{
            if($getAPI->onlinesim)
                $data['onlinesim'] = getBalance('onlinesim');
            else
                $data['onlinesim'] = 0;
        }catch (\Exception $e){
            $data['onlinesim'] = 0;
        }
        try {
            if($getAPI->fivesim)
                $data['fivesim'] = getBalance('fivesim');
            else
                $data['fivesim'] = 0;
        }catch (\Exception $e){
            $data['fivesim'] = 0;
        }

        $data['users'] = User::query()->orderBy('id', 'desc')->limit(5)->get();

        //Chart.js Haftalık
        $weekStart = Carbon::now(new DateTimeZone('Europe/Istanbul'))->startOfWeek();
        $weekEnd = Carbon::now(new DateTimeZone('Europe/Istanbul'))->endOfWeek();

        $data['weekly'] = [
            1 => 0,
            2 => 0,
            3 => 0,
            4 => 0,
            5 => 0,
            6 => 0,
            7 => 0,
        ];
        $data['weeklyNumber'] = [
            1 => 0,
            2 => 0,
            3 => 0,
            4 => 0,
            5 => 0,
            6 => 0,
            7 => 0,
        ];

        $getirHafta = Payments::query()
            ->where('status', true)
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->get();

        $getirHaftaNumber = Numbers::query()
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->get();
        foreach ($getirHaftaNumber as $k => $v) {
            $day = new Carbon($v->created_at);
            $day = $day->dayOfWeek;
            $day = $day == 0 ? 7 : $day;
            $data['weeklyNumber'][$day] += 1;
        }
        foreach ($getirHafta as $k => $v) {
            $day = new Carbon($v->created_at);
            $day = $day->dayOfWeek;
            $day = $day == 0 ? 7 : $day;
            $data['weekly'][$day] += $v->amount;
        }

        //Chart.js Aylık
        $year = Carbon::now(new DateTimeZone('Europe/Istanbul'))->format('Y');

        $data['monthly'] = [
            '01' => 0,
            '02' => 0,
            '03' => 0,
            '04' => 0,
            '05' => 0,
            '06' => 0,
            '07' => 0,
            '08' => 0,
            '09' => 0,
            '10' => 0,
            '11' => 0,
            '12' => 0
        ];
        $data['monthlyNumber'] = [
            '01' => 0,
            '02' => 0,
            '03' => 0,
            '04' => 0,
            '05' => 0,
            '06' => 0,
            '07' => 0,
            '08' => 0,
            '09' => 0,
            '10' => 0,
            '11' => 0,
            '12' => 0
        ];

        $getirAy = Payments::query()
            ->where('status', true)
            ->whereYear('created_at', $year)
            ->get();

        $getirHaftaNumber = Numbers::query()
            ->whereYear('created_at', $year)
            ->get();

        foreach ($getirAy as $k => $v) {
            $ay = new Carbon($v->created_at);
            $ay = $ay->format('m');
            $data['monthly'][$ay] += $v->amount;
        }
        foreach ($getirHaftaNumber as $k => $v) {
            $ay = new Carbon($v->created_at);
            $ay = $ay->format('m');
            $data['monthlyNumber'][$ay] += 1;
        }
        return view('admin.home', compact('data'));
    }
    public function icon(){
        return view('admin.inc.icon');
    }
}
