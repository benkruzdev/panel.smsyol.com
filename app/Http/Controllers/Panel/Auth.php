<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as Oturum;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
class Auth extends Controller
{
    public function loginHome(){
        if(Oturum::guest())
            return view('panel.inc.login');
        return redirect(route('home'));
    }
    public function login(Request $request){
        $control = $request->only('email','password');
        $remember_me = true;
        if(Oturum::attempt($control,$remember_me))
            return response('Başarılı bir şekilde giriş yapıldı!', 200);
        else
            return response('Kullanıcı adı veya şifre hatalı!',200);
    }

    public function logout(){
        Oturum::logout();
        return redirect(route('loginHome'));
    }
    public function registerHome(){
        if(Oturum::guest())
            return view('panel.inc.register');
        return redirect(route('home'));
    }
    public function registerPost(Request $request){
        $messages = [
            'name.required' => 'Lütfen adınızı ve soyadınızı girin.',
            'name.min' => 'Lütfen adınızı ve soyadınızı girin.',
            'name.string' => 'Lütfen geçerli bir şekilde adınızı ve soyadınızı girin.',

            'email.string' => 'Lütfen e-posta adresinizi girin.',
            'email.mail' => 'Lütfen geçerli bir e-posta adresi girin.',
            'email.email' => 'Lütfen geçerli bir e-posta adresi girin.',
            'email.unique' => 'Girmiş olduğunuz e-posta adresi sisteme zaten kayıtlı.',

            'password.confirmed' => 'Girmiş olduğunuz şifreler uyuşmamaktadır.',
            'password.required' => 'Lütfen şifrenizi girin.',
            'password_confirm.min' => 'Şifreniz en az 8 karakter olmalıdır.',
            'password.min' => 'Şifreniz en az 8 karakterden oluşmalıdır.'
        ];
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3',
            'email' => 'required|email|email:rfc,dns|unique:App\Models\User',
            'password' => 'required|min:8|required_with:password_confirm',
            'password_confirm' => 'min:8'
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        $insert = new User();
        $insert->name = $request->name;
        $insert->email = $request->email;
        $insert->password = bcrypt($request->password);
        $insert->save();

        Oturum::attempt(['email' => $insert->email, 'password' => $request->password], 1);

        return response('Başarılı bir şekilde üye oldunuz!');
    }

    public function profilePost(Request $request){
        $request->flash();
        $messages = [
            'name.required' => 'Lütfen adınızı ve soyadınızı girin.',
            'name.min' => 'Lütfen adınızı ve soyadınızı girin.',
            'name.string' => 'Lütfen geçerli bir şekilde adınızı ve soyadınızı girin.',

            'email.string' => 'Lütfen e-posta adresinizi girin.',
            'email.mail' => 'Lütfen geçerli bir e-posta adresi girin.',
            'email.email' => 'Lütfen geçerli bir e-posta adresi girin.',
        ];
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3',
            'email' => 'required|email|email:rfc,dns',
        ], $messages)->validate();

        $controller = User::query()->where('id', '!=', Oturum::id())->where('email', '=', $request->email)->first();
        if($controller)
            return back()->with('error', 'Girmiş olduğunuz e-posta adresi sisteme zaten kayıtlı');

        if($request->password){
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
        }

        $user = User::find(Oturum::id());
        if($user === null)
            return back();
        $user->name = $request->name;
        $user->email = $request->email;
        if($request->password)
            $user->password = bcrypt($request->password);
        $user->save();
        return back()->with('success', 'Profiliniz başarıyla güncellendi!');
    }

    public function profile(){
        return view('panel.profile.home');
    }
}
