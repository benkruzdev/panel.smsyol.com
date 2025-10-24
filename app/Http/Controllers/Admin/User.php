<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Numbers;
use App\Models\Payments;
use Illuminate\Http\Request;
use App\Models\User as Uye;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class User extends Controller
{
    public function home(){
        $data = Uye::all();
        return view('admin.users.home', compact('data'));
    }
    public function detail($name, $id){
        $data = Uye::find($id);
        if($data === null)
            abort(404);
        if(Str::slug($data->name, '-') != $name)
            abort(404);
        $number = Numbers::query()
            ->where('user_id', $id)
            ->join('services', 'services.id', '=', 'numbers.service_id')
            ->join('categories', 'categories.id', '=', 'services.category_id')
            ->select('numbers.*', 'services.title as serviceTitle', 'services.country', 'services.provider_service', 'categories.title as categoryTitle')
            ->orderBy('created_at', 'desc')
            ->get();
        $payment['bank'] = DB::table('bank_notifications')
            ->where('user_id', $id)
            ->join('banks', 'banks.id', '=', 'bank_notifications.bank_id')
            ->select('banks.title', 'bank_notifications.*')
            ->get();
        $payment['payment'] = Payments::query()
            ->where('user_id', $id)
            ->where('status', true)
            ->get();
        return view('admin.users.detail', compact('data', 'number', 'payment'));
    }
    public function generalSave($id, Request $request){
        $request->flash();
        $messages = [
            'name.required' => 'Lütfen adını ve soyadını girin.',
            'name.min' => 'Lütfen adını ve soyadını girin.',
            'name.string' => 'Lütfen geçerli bir şekilde adını ve soyadını girin.',

            'email.string' => 'Lütfen e-posta adresi girin.',
            'email.mail' => 'Lütfen geçerli bir e-posta adresi girin.',
            'email.email' => 'Lütfen geçerli bir e-posta adresi girin.',
        ];
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3',
            'email' => 'required|email|email:rfc,dns',
        ], $messages)->validate();

        $controller = Uye::query()->where('id', '!=', $id)->where('email', '=', $request->email)->first();
        if($controller)
            return back()->with('error', 'Girmiş olduğunuz e-posta adresi sisteme zaten kayıtlı');

        $user = Uye::find($id);
        if($user === null)
            return back();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->root = $request->root;
        $user->balance = $request->balance < 0 ? 0 : $request->balance;
        $user->status = $request->status == 'on' ? 0 : 1;
        $user->save();
        return back()->with('success', $user->name.' İsimli kullanıcı bilgileri başarıyla güncellendi!');
    }
    public function passwordSave($id, Request $request){
        $request->flash();
       
        $messages = [
            'password.confirmed' => 'Girmiş olduğunuz şifreler uyuşmamaktadır.',
            'password.required' => 'Lütfen şifre girin.',
            'password_confirm.min' => 'Şifre en az 8 karakter olmalıdır.',
            'password.min' => 'Şifre en az 8 karakterden oluşmalıdır.'
        ];
        $validator = Validator::make($request->all(), [
            'password' => 'required|min:8|required_with:password_confirm',
            'password_confirm' => 'min:8'
        ], $messages)->validate();

        $user = Uye::find($id);
        if($user === null)
            return back();
        $user->password = bcrypt($request->password);
        $user->save();
        return back()->with('success', $user->name.' İsimli kullanıcının şifresi başarıyla güncellendi!');
    }
    public function destroy($id)
    {
        if(!$id)
            exit;
        Uye::query()->where('id', $id)->delete();
        return back()->with('success','Üye başarıyla silindi!');
    }
}
