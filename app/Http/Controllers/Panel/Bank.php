<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class Bank extends Controller
{
    public function home(){
        $data = DB::table('banks')->get();
        return view('panel.bank.home', compact('data'));
    }
    public function notification(){
        $data = DB::table('bank_notifications')
            ->where('bank_notifications.user_id', Auth::id())
            ->join('banks', 'banks.id', '=', 'bank_notifications.bank_id')
            ->select('bank_notifications.*', 'banks.title as bankTitle')
            ->get();
        return view('panel.bank.notification', compact('data'));
    }
}
