<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use App\Models\Numbers;
use App\Models\Services;
use Illuminate\Http\Request;
use App\Models\Numbers as Num;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class Number extends Controller
{
    public function home()
    {
        $data['categories'] = Categories::query()
            ->where('status', 1)
            ->where('is_delete', 0)
            ->orderBy('must', 'asc')
            ->get();
        return view('panel.numbers.home', compact('data'));
    }

    public function getMyNumber()
    {
        $data = Numbers::query()
            ->where('user_id', Auth::id())
            ->join('services', 'services.id', '=', 'numbers.service_id')
            ->join('categories', 'categories.id', '=', 'services.category_id')
            ->select('numbers.*', 'services.title as serviceTitle', 'services.country', 'services.provider_service', 'categories.title as categoryTitle')
            ->orderBy('created_at', 'desc')
            ->get();
        foreach ($data as $k => $val) {
            if ($val->status == 'WAIT') {
                $response = getMessage($val->provider, $val->number_id, $val->id, $val->country, $val->provider_service, $val->number);
                if (isset($response)) {
                    if ($response == 'WAIT') {
                        $data[$k]->status = 'WAIT';
                    } elseif ($response == 'CANCEL') {
                        $data[$k]->status = 'CANCEL';
                    } else {
                        $data[$k]->status = 'OK';
                        $data[$k]->number = $response;
                    }
                }
                if ($data[$k]->status == 'WAIT') {
                    $now = Carbon::now();
                    $time = Carbon::parse($val->created_at);
                    $fark = $time->diffInSeconds($now, false);
                    if ($fark > 0 && $fark <= 600) {
                        $data[$k]->time = gmdate('i:s', $fark);
                        $data[$k]->timer = 1;
                    } else
                        $data[$k]->timer = 0;
                }
            }

        }
        return response($data);
    }

    public function myNumber()
    {
        return view('panel.numbers.myNumber');
    }

    public function getInfo(Request $request)
    {
        $data['service'] = Services::query()
            ->where('category_id', $request->id)
            ->where('is_delete', 0)
            ->get();
        $data['category'] = Categories::query()->find($request->id);

        return response($data, '200');
    }

    public function getStock(Request $request)
    {
        $service = Services::query()->find($request->val);
        if ($service === null)
            exit;
        $data = getStock($service->provider, $service->country, $service->provider_service);
        return $data;
    }

    public function getNumber(Request $request)
    {
        if ($request->val === 'zero')
            return response('Lütfen servis seçin.');
        $service = Services::query()->find($request->val);
        if ($service === null)
            return response('Lütfen servis seçin.');
        if (Auth::user()->balance >= $service->amount) {
            $data = getNumber($service->provider, $service->country, $service->provider_service, $service->amount, $request->val);
            if (!$data)
                return response('Servis şuan kullanılabilir değil, lütfen başka servis deneyin.');
            else
                return response('Tebrikler! Numara başarıyla alındı. Yönlendiriliyor. Satın alınan numara: ' . $data);
        } else {
            return response('Yetersiz bakiye. Lütfen bakiye yükleyin.');
        }

    }

    public function cancelNumber(Request $request)
    {
        $data = Numbers::query()
            ->where('numbers.id', $request->val)
            ->join('services', 'services.id', '=', 'numbers.service_id')
            ->select('numbers.*', 'services.title as serviceTitle', 'services.country', 'services.provider_service')
            ->first();
        if($data->user_id != Auth::id() && !Auth::user()->root)
            exit;
        $now = Carbon::now();
        $time = Carbon::parse($data->created_at);
        $fark = $time->diffInSeconds($now, false);
        if ($fark > 0 && $fark <= 600) {
            if ($data->status == 'WAIT') {
                $return = getCancel($data->provider, $data->number_id, $data->id, $data->country, $data->provider_service, $data->price);
            }else
                $return = false;
        }else
            $return = false;
        $msg = $return ? 1 : 0;
        return response($msg);

    }
}
