<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categories as Category;
use App\Models\Coupons;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class Coupon extends Controller
{
    public function home()
    {
        $data['coupons'] = Coupons::query()->where('is_delete', false)->get();
        $data['logs'] = DB::table('coupon_logs')
            ->join('coupons', 'coupons.id', '=', 'coupon_logs.coupon_id')
            ->join('users', 'users.id', '=', 'coupon_logs.user_id')
            ->select('coupon_logs.*', 'users.name', 'users.email', 'users.id as userID')
            ->get();
        return view('admin.coupon.home', compact('data'));
    }

    public function save(Request $request)
    {
        $request->flash();
        $messages = [
            'code.required' => 'Lütfen kupon kodunu girin.',
            'amount.required' => 'Lütfen bakiye miktarını girin.',
            'amount.numeric' => 'Lütfen bakiye miktarını girin.',
            'amount.min' => 'Bakiye miktarı minimum 1 olmalıdır.',
        ];
        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'amount' => 'required|numeric|min:1',
            'status' => 'required|numeric',
        ], $messages)->validate();

        $new = new Coupons();
        $new->code = $request->code;
        $new->stock = $request->stock;
        $new->amount = $request->amount;
        $new->expire = $request->expire;
        $new->status = $request->status;
        $new->save();

        return back()->with('success', 'Kupon kodu başarıyla kaydedildi!');
    }
    public function update(Request $request)
    {
        $messages = [
            'code.required' => 'Lütfen kupon kodunu girin.',
            'amount.required' => 'Lütfen bakiye miktarını girin.',
            'amount.numeric' => 'Lütfen bakiye miktarını girin.',
            'amount.min' => 'Bakiye miktarı minimum 1 olmalıdır.',
        ];
        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'amount' => 'required|numeric|min:1',
            'status' => 'required|numeric',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        $new = Coupons::query()->find($request->id);
        if($new === null)
            exit;
        $new->code = $request->code;
        $new->stock = $request->stock;
        $new->amount = $request->amount;
        $new->expire = $request->expire;
        $new->status = $request->status;
        $new->save();

        return response('Kupon kodu başarıyla güncellendi!');
    }
    public function delete($id)
    {
        if(!$id)
            exit;
        Coupons::query()->where('id', $id)->update(['is_delete' => 1]);
        return back()->with('success','Kupon başarıyla silindi!');
    }
    public function get(Request $request)
    {
        if (!$request->id)
            exit;
        $find = Coupons::query()->where('is_delete', false)->where('id', $request->id)->first();
        if ($find === null)
            exit;
        $find->expire = $find->expire !== null ? date('Y-m-d\TH:i', strtotime($find->expire)) : null;
        return response($find);
    }
}
