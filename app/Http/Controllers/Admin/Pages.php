<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class Pages extends Controller
{
    public function bankNotification(){
        $data = DB::table('bank_notifications')
            ->join('banks', 'banks.id', '=', 'bank_notifications.bank_id')
            ->join('users', 'users.id', '=', 'bank_notifications.user_id')
            ->select('banks.title', 'bank_notifications.*', 'users.name as userName', 'users.id as userID')
            ->get();
        return view('admin.pages.bankNotification', compact('data'));
    }
    public function acceptBank($id){
        $data = DB::table('bank_notifications')
           ->find($id);
        if($data === null)
            return back();
        $user = User::query()->find($data->user_id);
        if($user === null)
            return back();
        $user->balance += $data->amount;
        $user->save();

        DB::table('bank_notifications')
            ->where('id', $id)
            ->update(['status' => 1]);

        return back()->with('success', 'Ödeme bildirimi başarıyla onaylandı. '.$user->name.' isimli kullanıcıya '.$data->amount.'TL verildi.');
    }
    public function rejectBank($id){
        $data = DB::table('bank_notifications')
           ->find($id);
        if($data === null)
            return back();

        DB::table('bank_notifications')
            ->where('id', $id)
            ->update(['status' => 2]);

        return back()->with('success', 'Ödeme bildirimi başarıyla reddedildi.');
    }

    public function paymentDetail(){
        $data = Payments::query()
            ->where('payments.status', true)
            ->join('users', 'users.id', '=', 'payments.user_id')
            ->select('payments.*', 'users.name as userName', 'users.id as userID', 'users.email')
            ->get();
        return view('admin.pages.payment', compact('data'));
    }
}
