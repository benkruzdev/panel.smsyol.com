<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CronSettings;
use Illuminate\Http\Request;
use App\Models\Services as Service;
use App\Models\Categories;
use Illuminate\Support\Facades\Validator;

class Services extends Controller
{
    public function home()
    {
        $data = Service::query()
            ->join('categories', 'categories.id', '=', 'services.category_id')
            ->select('categories.title as ctitle', 'services.*')
            ->where('services.is_delete', 0)
            ->where('categories.is_delete', 0)
            ->get();
        return view('admin.services.home', compact('data'));
    }

    public function insertHome()
    {
        $category = Categories::query()->where('is_delete', false)->get();
        return view('admin.services.insert', compact('category'));
    }

    public function updateHome($id)
    {
        $category = Categories::query()->where('is_delete', false)->get();
        $service = Service::query()->where('is_delete', false)->find($id);
        if ($service === null)
            abort(404);
        return view('admin.services.update', compact('category', 'service'));
    }

    public function getCountry(Request $request)
    {
        $val = getCountry($request->provider);
        return response($val);
    }

    public function getServices(Request $request)
    {
        if ($request->country === '000')
            return response('Lütfen ülke seçin!');
        $val = getServices($request->provider, $request->country);
        return response($val);
    }
    public function getServicesAll(Request $request)
    {
        $val = getServicesAll($request->provider);
        return response()->json($val);
    }

    public function getPrice(Request $request)
    {
        if ($request->country === '000')
            return response('Lütfen ülke seçin!');
        if ($request->service === '000')
            return response('Lütfen servis seçin!');
        $val = getPrice($request->provider, $request->country, $request->service);
        $cronSettings = CronSettings::query()->first();

        $data = $val;
        if (is_numeric($data)) {
            $connect_web = simplexml_load_file('https://www.tcmb.gov.tr/kurlar/today.xml');
            if ($request->provider == 'pvapins' || $request->provider == 'smspva') {
                $kur = $connect_web->Currency[0]->ForexBuying;
                $style = ' DOLAR => ';
            } else {
                $kur = $connect_web->Currency[14]->ForexBuying;
                $style = ' RUBLE => ';
            }
            $dataTwo = $data;
            $kurTwo = $kur;

            $kur = floatval($data) * floatval($kur);
            $kur = number_format($kur, 1);
            $kur .= ' TL';

            $data = $data . $style . $kur;

            if (!isset($cronSettings->snow) || $cronSettings->snow === null || empty($cronSettings->snow))
                $cronSettings->snow = 220;

            $price = floatval($dataTwo) * floatval($kurTwo);
            $price = (floatval($price)) * floatval($cronSettings->snow) / 100;
            $price = number_format($price, 2);
        }

        $main = [
            'response' => $data,
            'price' => $price
        ];
        return response($main);
    }

    public function insert(Request $request)
    {
        $request->flash();
        $messages = [
            'category_id.required' => 'Lütfen kategori seçiniz.',
            'title.required' => 'Lütfen servis başlığı girin.',

            'amount.required' => 'Lütfen servis ücretini girin.',
            'amount.numeric' => 'Lütfen servis ücretini girin.',

            'provider.required' => 'Lütfen servis sağlayıcıyı seçin.',
            'provider_service.required' => 'Lütfen servis seçin.',
        ];
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|numeric',
            'title' => 'required',
            'amount' => 'required',
            'provider' => 'required',
            'provider_service' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());
        elseif ($request->country === '000' && $request->country != 0)
            return response('Lütfen ülke seçin.');
        elseif ($request->provider_service == '000')
            return response('Lütfen servis seçin.');
        elseif ($request->category_id == '000')
            return response('Lütfen kategori seçin.');


        $services = new Service();
        $services->category_id = $request->category_id;
        $services->title = $request->title;
        $services->amount = $request->amount;
        $services->provider = $request->provider;
        $services->country = $request->country;
        $services->auto_price = $request->auto_price;
        $services->provider_service = $request->provider_service;
        $services->save();

        return response('Servis başarıyla kaydedildi!');

    }

    public function update(Request $request)
    {
        $request->flash();
        $messages = [
            'category_id.required' => 'Lütfen kategori seçiniz.',
            'title.required' => 'Lütfen servis başlığı girin.',

            'amount.required' => 'Lütfen servis ücretini girin.',
            'amount.numeric' => 'Lütfen servis ücretini girin.',

            'provider.required' => 'Lütfen servis sağlayıcıyı seçin.',
            'provider_service.required' => 'Lütfen servis seçin.',
        ];
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|numeric',
            'title' => 'required',
            'amount' => 'required',
            'provider' => 'required',
            'provider_service' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());
        elseif ($request->country === '000' && $request->country != 0)
            return response('Lütfen ülke seçin.');
        elseif ($request->provider_service == '000')
            return response('Lütfen servis seçin.');
        elseif ($request->category_id == '000')
            return response('Lütfen kategori seçin.');

        if (!$request->id || empty($request->id))
            exit;


        $services = Service::query()->find($request->id);
        if ($services === null)
            exit;
        $services->category_id = $request->category_id;
        $services->title = $request->title;
        $services->amount = $request->amount;
        $services->provider = $request->provider;
        $services->country = $request->country;
        $services->auto_price = $request->auto_price;
        $services->provider_service = $request->provider_service;
        $services->save();

        return response('Servis başarıyla güncellendi!');
    }

    public function delete($id)
    {
        if (!$id)
            exit;
        Service::query()->where('id', $id)->update(['is_delete' => 1]);
        return back()->with('success', 'Servis başarıyla silindi!');
    }

    public function autoService(Request $request)
    {
        $messages = [
            'category_id.required' => 'Lütfen kategori seçiniz.',
            'provider.required' => 'Lütfen servis sağlayıcıyı seçin.',
            'provider_service.required' => 'Lütfen servis seçin.',
        ];
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|numeric',
            'provider' => 'required',
            'provider_service' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());
        elseif ($request->country === '000' && $request->country != 0)
            return response()->json(['error' => 'Lütfen ülke seçin.']);
        elseif ($request->provider_service == '000')
            return response()->json(['error' => 'Lütfen servis seçin.']);
        elseif ($request->category_id == '000')
            return response()->json(['error' => 'Lütfen kategori seçin.']);

        $cronSettings = CronSettings::query()->first();
        $connect_web = simplexml_load_file('https://www.tcmb.gov.tr/kurlar/today.xml');
        $kurUSD = $connect_web->Currency[0]->ForexBuying;
        $kurRuble = $connect_web->Currency[14]->ForexBuying;
        $serviceNumber = 0;
        $confirmTest = 0;

        if ($request->country !== 'all_country') {
            $test = Service::query()
                ->where('provider', $request->provider)
                ->where('country', $request->country)
                ->where('provider_service', $request->provider_service)
                ->first();
            if ($test !== null)
                return response()->json(['error' => 'Seçilen sağlayıcıya ve ülkeye bağlı olarak servis sisteme zaten kayıtlı!']);

            $serviceNumber = 1;
            try {
                $data = getPrice($request->provider, $request->country, $request->provider_service);
            } catch (\Exception $e) {
                $data = null;
            }

            if (is_numeric($data)) {
                if ($request->provider == 'pvapins' || $request->provider == 'smspva') {
                    $kur = $kurUSD;
                } else {
                    $kur = $kurRuble;
                }
                $dataTwo = $data;
                $kurTwo = $kur;

                $kur = floatval($data) * floatval($kur);
                $kur = number_format($kur, 1);

                if (!isset($cronSettings->snow) || $cronSettings->snow === null || empty($cronSettings->snow))
                    $cronSettings->snow = 220;

                $price = floatval($dataTwo) * floatval($kurTwo);
                $price = (floatval($price)) * floatval($cronSettings->snow) / 100;
                $price = number_format($price, 2);

                $titles = getCountry($request->provider);
                foreach ($titles as $item) {
                    if($item['id'] === $request->country)
                        $title = $item['country'];
                    else
                        $title = 'Belirsiz';
                }

                $services = new Service();
                $services->category_id = $request->category_id;
                $services->title = $title;
                $services->amount = $price;
                $services->provider = $request->provider;
                $services->country = $request->country;
                $services->auto_price = $request->auto_price;
                $services->provider_service = $request->provider_service;
                $services->save();
            }
        } else {
            try {
                $countryAll = getCountry($request->provider);
            } catch (\Exception $e) {
                $countryAll = null;
            }
            if ($countryAll === null || !isset($countryAll) || !is_array($countryAll))
                return response()->json(['error' => 'Seçilen ülke pasif durumda. Lütfen daha sonra tekrar deneyin.']);

           // $num = 1;
            foreach ($countryAll as $k => $v) {
                $test = Service::query()
                    ->where('provider', $request->provider)
                    ->where('country', $v['id'])
                    ->where('provider_service', $request->provider_service)
                    ->first();
                if($test !== null) $confirmTest += 1;
                if ($test === null) {
                    try {
                        $data = getPrice($request->provider, $v['id'], $request->provider_service);
                    } catch (\Exception $e) {
                        $data = null;
                    }

                    if (is_numeric($data)) {
                        if ($request->provider == 'pvapins' || $request->provider == 'smspva') {
                            $kur = $kurUSD;
                        } else {
                            $kur = $kurRuble;
                        }
                        $dataTwo = $data;
                        $kurTwo = $kur;

                        $kur = floatval($data) * floatval($kur);
                        $kur = number_format($kur, 1);

                        if (!isset($cronSettings->snow) || $cronSettings->snow === null || empty($cronSettings->snow))
                            $cronSettings->snow = 220;

                        $price = floatval($dataTwo) * floatval($kurTwo);
                        $price = (floatval($price)) * floatval($cronSettings->snow) / 100;
                        $price = number_format($price, 2);
                        //$title .= ' ['.$num.']';
                        $services = new Service();
                        $services->category_id = $request->category_id;
                        $services->title = $v['country'];
                        $services->amount = $price;
                        $services->provider = $request->provider;
                        $services->country = $v['id'];
                        $services->auto_price = $request->auto_price;
                        $services->provider_service = $request->provider_service;
                        $services->save();
                        $serviceNumber += 1;
                    }
                }
            }

        }

        return response()->json(['success' => 'Başarılı işlem! Toplam: ' . $serviceNumber . ' servis eklendi! Zaten kayıtlı olduğu için '. $confirmTest .' servis eklenmedi!']);
    }
    public function autoServiceHome(){
        $category = Categories::query()->where('is_delete', false)->get();
        return view('admin.services.autoService', compact('category'));
    }
}
