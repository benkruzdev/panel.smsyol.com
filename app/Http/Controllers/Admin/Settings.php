<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class Settings extends Controller
{
    public function home()
    {
        $extra = DB::table('extras')->first();
        $api = DB::table('api_keys')->first();
        $bank = DB::table('banks')->get();
        $payment = DB::table('payment_methods')->first();
        $cron = DB::table('cron_settings')->first();
        return view('admin.settings.home', compact('api', 'payment', 'bank', 'cron', 'extra'));
    }

    public function generalSetting(Request $request)
    {
        $request->flash();
        $messages = [
            'title.required' => 'Lütfen site başlığını girin.',
            'description.required' => 'Lütfen site açıklamasını girin.',

            'logo.image' => 'Sadece resim yükleyebilirsiniz. Desteklenen formatlar: jpeg,png,jpg,svg',
            'logo.size' => 'Logo 2MB boyutundan fazla olmamalıdır!',
            'logo.mimes' => 'Sadece resim yükleyebilirsiniz. Desteklenen formatlar: jpeg,png,jpg,svg',

            'favicon.image' => 'Sadece resim yükleyebilirsiniz. Desteklenen formatlar: jpeg,png,jpg,svg',
            'favicon.size' => 'Favicon 2MB boyutundan fazla olmamalıdır!',
            'favicon.mimes' => 'Sadece resim yükleyebilirsiniz. Desteklenen formatlar: jpeg,png,jpg,svg',
        ];
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'min_pay' => 'required|numeric',
            'theme' => 'required|numeric',
        ], $messages)->validate();

        $settings = DB::table('settings')->first();

        if ($request->hasFile('logo')) {
            $validator = Validator::make($request->all(), [
                'logo' => 'image|max:2048|mimes:jpeg,png,jpg,svg'
            ], $messages)->validate();

            $filename = uniqid() . '.' . $request->logo->getClientOriginalExtension();
            $request->logo->move(public_path('panel/upload/'), $filename);
            $request->logo = '/panel/upload/' . $filename;
            @unlink(public_path('panel/upload/' . $settings->logo));
        } else
            $request->logo = $settings->logo;

        if ($request->hasFile('favicon')) {
            $validator = Validator::make($request->all(), [
                'favicon' => 'image|max:2048|mimes:jpeg,png,jpg,svg'
            ], $messages)->validate();

            $filename = uniqid() . '.' . $request->favicon->getClientOriginalExtension();
            $request->favicon->move(public_path('panel/upload/'), $filename);
            $request->favicon = '/panel/upload/' . $filename;
            @unlink(public_path('panel/upload/' . $settings->favicon));
        } else
            $request->favicon = $settings->favicon;

        DB::table('settings')->update($request->except('_token', 'logo', 'favicon'));
        DB::table('settings')->update(['favicon' => $request->favicon]);
        DB::table('settings')->update(['logo' => $request->logo]);
        return back()->with('success', 'Genel ayarlar başarıyla güncellendi!');
    }

    public function apiSettings(Request $request)
    {
        DB::table('api_keys')->update($request->except('_token'));
        return back()->with('success', 'API Ayarları başarıyla güncellendi!');
    }
    public function extraSettings(Request $request)
    {
        DB::table('extras')->update($request->except('_token'));
        return back()->with('success', 'Extra Ayarlar başarıyla güncellendi!');
    }
    public function cronSettings(Request $request)
    {
        if($request->status == 1){
            if($request->snow === null)
                return back()->with('error', 'Cron otomatik fiyatlandırma durumunu aktif olarak işaretlediniz fakat kâr oranını girmediniz.');
        }
        DB::table('cron_settings')->update($request->except('_token'));
        return back()->with('success', 'Cron Ayarları başarıyla güncellendi!');
    }

    public function paymentMethod(Request $request)
    {
        DB::table('settings')->update(['payment_method' => $request->payment_type]);
        DB::table('payment_methods')->update($request->except('_token', 'payment_type'));
        return back()->with('success', 'Ödeme Yöntemleri başarıyla güncellendi!');
    }

    public function newBank(Request $request)
    {
        $messages = [
            'name.required' => 'Lütfen hesap sahibinin adını ve soyadını girin.',
            'title.required' => 'Lütfen banka seçiniz.',
        ];
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'name' => 'required',
        ], $messages);

        if(!$request->iban && !$request->account_no)
            return response('Lütfen hesap numarasını yada IBAN numarasını girin.');

        if ($validator->fails())
            return response($validator->errors()->first());

        DB::table('banks')->insert([
            'title' => $request->title,
            'iban' => $request->iban,
            'name' => $request->name,
            'account_no' => $request->account_no
        ]);

        return response('Banka başarıyla eklendi!');
    }
    public function deleteBank($id)
    {
        if(!$id)
            exit;
        DB::table('banks')->delete($id);
        return back()->with('success','Banka başarıyla silindi!');
    }
}
