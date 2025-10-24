<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use App\Models\Numbers;
use App\Models\Payments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class Home extends Controller
{
    public function home(){
        $data['categories'] = Categories::query()
            ->where('status', 1)
            ->where('is_delete', 0)
            ->orderBy('must', 'asc')
            ->get();

        $data['announcement'] = DB::table('announcements')
            ->where('status', 1)
            ->get();

        $data['number'] = Numbers::query()->where('user_id', Auth::id())->count();

        $one = Payments::query()
            ->where('user_id', Auth::id())
            ->where('status', true)
            ->sum('amount');

        $two = DB::table('bank_notifications')
            ->where('user_id', Auth::id())
            ->where('status', true)
            ->sum('amount');
        $data['amount'] = $one + $two;

        return view('panel.home', compact('data'));
    }
    public function contactHome(){
        return view('panel.contact');
    }
    public function contactPost(Request $request){
        $request->flash();
        $messages = [
            'subject.required' => 'Lütfen konuyu girin.',
            'message.required' => 'Lütfen mesajınızı girin.',
        ];
        $validator = Validator::make($request->all(), [
            'subject' => 'required',
            'message' => 'required',
        ], $messages)->validate();

        DB::table('contact_forms')->insert([
            'user_id' => Auth::id(),
            'ip_address' => getIP(),
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Form başarıyla gönderilidi. En kısa sürede e-posta adresinize cevap maili gönderilecektir.');
    }
}
