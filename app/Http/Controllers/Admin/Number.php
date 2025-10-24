<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Numbers;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class Number extends Controller
{
    public function home()
    {
        $data = Numbers::query()
            ->join('services', 'services.id', '=', 'numbers.service_id')
            ->join('categories', 'categories.id', '=', 'services.category_id')
            ->join('users', 'users.id', '=', 'numbers.user_id')
            ->select('numbers.*', 'services.title as serviceTitle', 'services.country', 'services.provider_service', 'categories.title as categoryTitle', 'users.name')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.numbers.home', compact('data'));
    }

    public function cancelNumber($val)
    {
        $data = Numbers::query()
            ->where('numbers.id', $val)
            ->join('services', 'services.id', '=', 'numbers.service_id')
            ->select('numbers.*', 'services.title as serviceTitle', 'services.country', 'services.provider_service')
            ->first();
        if ($data->user_id != Auth::id() && !Auth::user()->root)
            exit;
        $now = Carbon::now();
        $time = Carbon::parse($data->created_at);
        $fark = $time->diffInSeconds($now, false);
        if ($fark > 0 && $fark <= 600) {
            if ($data->status == 'WAIT') {
                $root = $data->user_id;
                $return = getCancel($data->provider, $data->number_id, $data->id, $data->country, $data->provider_service, $data->price, $root);
            } else
                $return = false;
        } else
            $return = false;
        $msg = $return ? 'Numara başarıyla iptal edildi. Bakiye iade edildi.' : 'Numara zaman aşımına uğradığı için iptal edilememiştir.';
        return back()->with($return ? 'success' : 'error', $msg);
    }
}
