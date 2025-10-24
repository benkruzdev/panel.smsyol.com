<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Coupons;
use App\Models\Payments;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

use Shopier\Enums\ProductType;
use Shopier\Enums\WebsiteIndex;
use Shopier\Exceptions\NotRendererClassException;
use Shopier\Exceptions\RendererClassNotFoundException;
use Shopier\Exceptions\RequiredParameterException;
use Shopier\Models\Address;
use Shopier\Models\Buyer;
use Shopier\Renderers\AutoSubmitFormRenderer;
use Shopier\Models\ShopierResponse;
use Shopier\Shopier;
use DateTimeZone;
class Balance extends Controller
{
    public function home()
    {
        $controller = [];
        $controller = collect($controller);
        $controller['bank'] = DB::table('banks')->count();
        $banks = DB::table('banks')->get();
        $paymentMethod = DB::table('settings')->select('payment_method')->first();
        $paymentMethod = $paymentMethod->payment_method;
        if ($paymentMethod == 1)
            $selectPayment = 'Shopier';
        elseif ($paymentMethod == 2)
            $selectPayment = 'PayTR';
        elseif ($paymentMethod == 3)
            $selectPayment = 'Shipy';
        elseif ($paymentMethod == 4)
            $selectPayment = 'WeePay';
        elseif ($paymentMethod == 5)
            $selectPayment = 'İyzico';
        $paymentAPI = DB::table('payment_methods')->first();
        if(empty($paymentAPI->payiyo_merchant_id) || empty($paymentAPI->payiyo_public_key) || empty($paymentAPI->payiyo_secret_key))
            $payiyo = false;
        else
            $payiyo = true;



        return view('panel.balance.addBalance', compact('controller', 'selectPayment', 'payiyo', 'banks'));
    }

    public function addBalance(Request $request)
    {
        $request->flash();
        $messages = [
            'amount.required' => 'Lütfen bakiye miktarını girin.',
            'amount.numeric' => 'Lütfen bakiye miktarını girin.',
            'phone.required' => 'Lütfen telefon numaranızı girin.',
            'phone.numeric' => 'Lütfen telefon numaranızı girin.',
        ];
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric',
            'phone' => 'required|numeric|min:10',
        ], $messages)->validate();

        $request->amount = intval($request->amount);
        $minPay = DB::table('settings')->select('min_pay')->first();
        if($request->amount < $minPay->min_pay)
            return back()->with('error', 'Minimum ödeme tutarı: '.$minPay->min_pay.'TL');

        $paymentMethod = DB::table('settings')->select('payment_method')->first();
        $paymentMethod = $paymentMethod->payment_method;
        if(isset($request->btc) && $request->btc == 1)
            $paymentMethod = 6;

        $paymentAPI = DB::table('payment_methods')->first();

        if ($paymentMethod == 1) {
            $email = Auth::user()->email;
            $payment_amount = (int)$request->amount;
            $returnID = rand(10000, 9999999);
            $user_phone = $request->phone;

            $nameArray = explode(' ', Auth::user()->name);
            if (count($nameArray) >= 3) {
                $name = $nameArray[0] . ' ' . $nameArray[1];
                $surname = $nameArray[2] ?? null;
            } else {
                $name = $nameArray[0];
                $surname = $nameArray[1] ?? null;
            }
            $shopier = new Shopier($paymentAPI->shopier_api_key, $paymentAPI->shopier_api_secret); //API Bilgilerini giriyoruz.
            $buyer = new Buyer([
                'id' => 101,
                'name' => $name,
                'surname' => $surname,
                'email' => $email,
                'phone' => $user_phone
            ]);

            $address = new Address([
                'address' => 'Kızılay Mh.',
                'city' => 'Ankara',
                'country' => 'Turkey',
                'postcode' => '06100',
            ]);
            $params = $shopier->getParams();

            $params->setWebsiteIndex($paymentAPI->shopier_site_index ?? 1);

            $params->setBuyer($buyer);
            $params->setAddress($address);

            $params->setOrderData($returnID, $payment_amount, route('balance.callback'));
            $params->setProductData('Bakiye', ProductType::DOWNLOADABLE_VIRTUAL);
            try {

                /**
                 * Otomatik ödeme sayfasına yönlendiren renderer
                 *
                 * @var AutoSubmitFormRenderer $renderer
                 */
                Payments::insertPayment(Auth::id(), $returnID, 'Shopier - Kredi Kartı', $request->phone, (int)$request->amount);
                $renderer = $shopier->createRenderer(AutoSubmitFormRenderer::class);
                $shopier->goWith($renderer);

            } catch (RequiredParameterException $e) {
                return back()->with('error', 'Eksik parametre!');
            } catch (NotRendererClassException $e) {
                return back()->with('error', 'Hata: AbstractRenderer');
                // $shopier->createRenderer(...) metodunda verilen class adı AbstractRenderer sınıfından türetilmemiş !
            } catch (RendererClassNotFoundException $e) {
                return back()->with('error', 'Hata: Class bulunamadı.');
                // $shopier->createRenderer(...) metodunda verilen class bulunamadı !
            }

        }
        elseif ($paymentMethod == 2) {
            $user_ip = $_SERVER["REMOTE_ADDR"];
            $merchant_id = $paymentAPI->paytr_merchant_id;
            $merchant_key = $paymentAPI->paytr_merchant_key;
            $merchant_salt = $paymentAPI->paytr_merchant_salt;
            $email = Auth::user()->email;
            $payment_amount = (int)$request->amount * 100;
            $merchant_oid = rand(10000, 9999999);
            $user_name = Auth::user()->name;
            $user_address = "Istanbul Kadikoy 34001";
            $user_phone = $request->phone;
            $merchant_ok_url = url('');
            $merchant_fail_url = url('');
            $user_basket = base64_encode("BALANCE: " . $merchant_oid);
            $debug_on = 0;
            $test_mode = 0;
            $no_installment = 0;
            $max_installment = 0;
            $currency = 'TL';
            $hash_str = $merchant_id . $user_ip . $merchant_oid . $email . $payment_amount . $user_basket . $no_installment . $max_installment . $currency . $test_mode;
            $paytr_token = base64_encode(hash_hmac('sha256', $hash_str . $merchant_salt, $merchant_key, true));
            $post_vals = array(
                'merchant_id' => $merchant_id,
                'user_ip' => $user_ip,
                'merchant_oid' => $merchant_oid,
                'email' => $email,
                'payment_amount' => $payment_amount,
                'paytr_token' => $paytr_token,
                'user_basket' => $user_basket,
                'debug_on' => $debug_on,
                'no_installment' => $no_installment,
                'max_installment' => $max_installment,
                'user_name' => $user_name,
                'user_address' => $user_address,
                'user_phone' => $user_phone,
                'merchant_ok_url' => $merchant_ok_url,
                'merchant_fail_url' => $merchant_fail_url,
                'timeout_limit' => '30',
                'currency' => $currency,
                'test_mode' => $test_mode
            );

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://www.paytr.com/odeme/api/get-token");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_vals);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            $result = @curl_exec($ch);
            if (curl_errno($ch))
                $results = false;
            curl_close($ch);
            $result = json_decode($result, 1);
            if (isset($result) && $result['status'] == 'success') {
                Payments::insertPayment(Auth::id(), $merchant_oid, 'Kredi Kartı - PayTR', $request->phone, (int)$request->amount);
            }
            return view('panel.balance.PayTR', compact('result'));
        }
        elseif ($paymentMethod == 3) {
            /*
                API Versiyon: 2
                Güncelleme Tarihi: 27.07.2020
            */

            $returnID = rand(10000, 9999999); // İşlem tamamlandığında size gönderilecek veri, INT veya STRING olabilir.
            $usrIp = $_SERVER["REMOTE_ADDR"]; // Ödeme yapacak kullanıcının IP adresi.
            $amount = (float)$request->amount; // Ödenecek tutar, TL cinsinden.
            $apiKey = $paymentAPI->shipy_api_key; // Gizli API anahtarınız
            $usrName = Auth::user()->name; // Ödeme yapacak kullanıcınızın adı, soyadı.
            $usrAddress = "Istanbul Kadikoy 34001"; // Ödeme yapacak kullanıcınızın adresi.
            $usrPhone = $request->phone; // Ödeme yapacak kullanıcınızın telefon numarası.
            $usrEmail = Auth::user()->email; // Ödeme yapacak kullanıcınızın e-posta adresi.
            if ($request->type == 0) {
                $currency = "TRY"; // Ödeme yapılacak para birimi. (TRY, EUR, USD, GBP)
                $pageLang = "TR"; // Ödeme sayfası dil seçeneği (TR, EN, DE, AR, ES, FR)
                $mailLang = "TR"; // Ödeme sonra bilgilendirme e-maili dil seçeneği (TR, EN)
                $installment = 0; // Taksit seçeneği tanımlaması (0: Tek Çekim, 3,6,9,12: Taksit Sayısı)
                $fields = [
                    "usrIp" => $usrIp,
                    "usrName" => $usrName,
                    "usrAddress" => $usrAddress,
                    "usrPhone" => $usrPhone,
                    "usrEmail" => $usrEmail,
                    "amount" => $amount,
                    "returnID" => $returnID,
                    "currency" => $currency,
                    "pageLang" => $pageLang,
                    "mailLang" => $mailLang,
                    "installment" => $installment,
                    "apiKey" => $apiKey
                ];
            } else {
                $fields = [
                    "usrIp" => $usrIp,
                    "usrName" => $usrName,
                    "usrAddress" => $usrAddress,
                    "usrPhone" => $usrPhone,
                    "usrEmail" => $usrEmail,
                    "amount" => $amount,
                    "returnID" => $returnID,
                    "apiKey" => $apiKey
                ];
            }

            $postvars = http_build_query($fields);
            $ch = curl_init();
            $type = $request->type == 1 ? 'mobile' : 'credit_card';
            $typeTwo = $request->type == 1 ? 'Mobil Ödeme - Shipy' : 'Kredi Kartı - Shipy';
            $uri = "https://api.shipy.dev/pay/" . $type;

            curl_setopt_array($ch, array(
                CURLOPT_URL => $uri,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => http_build_query($fields),
            ));

            $result = curl_exec($ch);
            $err = curl_error($ch);
            if (isset($err))
                return back()->with('error', 'Bir sorun oluştu, hata: ' . $err);

            Payments::insertPayment(Auth::id(), $returnID, $typeTwo, $request->phone, (float)$request->amount);

            if ($request->type == 0) {
                $result = json_decode($result, true);
                if ($result['status'] == "success") {
                    $link = $result['link'];
                    return redirect($link); // Müşteriyi sistemin bize gönderdiği ödeme sayfasına yönlendiriyoruz.
                } else return back()->with('error', 'Bir sorun oluştu, hata kodu: ' . $result["message"]);
            } else {
                print_r($result);
            }
            curl_close($ch);
        }
        elseif ($paymentMethod == 4) {
            $Auth = [
                'bayiId' => $paymentAPI->weepay_dealer_id,
                'apiKey' => $paymentAPI->weepay_api_key,
                'secretKey' => $paymentAPI->weepay_secret_key,
            ];
            $Data = [
                'orderId' => rand(10000, 9999999),
                'ipAddress' => '185.203.169.211',
                'locale' => 'tr',
                'currency' => 'TL',
                'paidPrice' => intval($request->amount),
                'installmentNumber' => 0,
                'callBackUrl' => route('balance.callback'),
            ];
            $nameArray = explode(' ', Auth::user()->name);
            if (count($nameArray) >= 3) {
                $name = $nameArray[0] . ' ' . $nameArray[1];
                $surname = $nameArray[2] ?? null;
            } else {
                $name = $nameArray[0];
                $surname = $nameArray[1] ?? null;
            }
            $Customer = [
                'customerId' => Auth::id(),
                'customerName' => $name,
                'customerSurname' => $surname,
                'gsmNumber' => $request->phone,
                'email' => Auth::user()->email,
                'identityNumber' => 23123456789,
                'city' => 'istanbul',
                'country' => 'Turkey',

            ];
            $Products = [
                0 => [
                    'productId' => 1,
                    'name' => 'Bakiye',
                    'productPrice' => intval($request->amount),
                    'itemType' => 'VIRTUAL',
                ]
            ];
            $BillingAddress = [
                'contactName' => 'İstanbul   / ' . Auth::user()->name,
                'address' => 'ISTANBUL TURKİYE 0034',
                'city' => 'ISTANBUL',
                'country' => 'Turkey',
                "zipCode" => 34164
            ];
            $ShippingAddress = [
                'contactName' => 'İstanbul   / ' . Auth::user()->name,
                'address' => 'ISTANBUL TURKİYE 0034',
                'city' => 'ISTANBUL',
                'country' => 'Turkey',
                "zipCode" => 34164
            ];
            $datas = [
                'Auth' => $Auth,
                'Data' => $Data,
                'Customer' => $Customer,
                'Products' => $Products,
                'BillingAddress' => $BillingAddress,
                'ShippingAddress' => $ShippingAddress,
            ];
            //dd($data);
            $data = json_encode($datas);
            $ch = curl_init();
            curl_setopt_array($ch, array(
                CURLOPT_URL => 'https://api.weepay.co/Payment/PaymentCreate',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_SSL_VERIFYPEER => 0,
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $data,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($data)
                ]
            ));

            Payments::insertPayment(Auth::id(), $Data['orderId'], 'WeePay - Kredi Kartı', $request->phone, (int)$request->amount);

            $result = curl_exec($ch);
            $result = json_decode($result, 1);
            curl_close($ch);

            return view('panel.balance.WeePay', compact('result'));


        }
        elseif ($paymentMethod == 5) {
            $email = Auth::user()->email;
            $payment_amount = (int)$request->amount;
            $returnID = rand(10000, 9999999);
            $user_phone = $request->phone;

            $nameArray = explode(' ', Auth::user()->name);
            if (count($nameArray) >= 3) {
                $name = $nameArray[0] . ' ' . $nameArray[1];
                $surname = $nameArray[2] ?? null;
            } else {
                $name = $nameArray[0];
                $surname = $nameArray[1] ?? null;
            }

            $options = new \Iyzipay\Options();
            $options->setApiKey($paymentAPI->iyzico_api_key);
            $options->setSecretKey($paymentAPI->iyzico_secret_key);
            $options->setBaseUrl("https://sandbox-api.iyzipay.com");

            $istek = new \Iyzipay\Request\CreateCheckoutFormInitializeRequest();
            $istek->setLocale(\Iyzipay\Model\Locale::TR);
            $istek->setConversationId($returnID);
            $istek->setPrice($payment_amount);
            $istek->setPaidPrice($payment_amount);
            $istek->setCurrency(\Iyzipay\Model\Currency::TL);
            $istek->setBasketId($returnID);
            $istek->setPaymentGroup(\Iyzipay\Model\PaymentGroup::PRODUCT);
            $istek->setCallbackUrl(route('balance.callback'));
            $istek->setEnabledInstallments(array(2, 3, 6, 9));

            $buyer = new \Iyzipay\Model\Buyer();
            $buyer->setId(Auth::id());
            $buyer->setName($name);
            $buyer->setSurname($surname);
            $buyer->setGsmNumber($user_phone);
            $buyer->setEmail($email);
            $buyer->setIdentityNumber("74300864791");
            $buyer->setRegistrationAddress("Nidakule Göztepe, Merdivenköy Mah. Bora Sok. No:1");
            $buyer->setIp($_SERVER["REMOTE_ADDR"]);
            $buyer->setCity("Istanbul");
            $buyer->setCountry("Turkey");

            $istek->setBuyer($buyer);
            $shippingAddress = new \Iyzipay\Model\Address();
            $shippingAddress->setContactName(Auth::user()->name);
            $shippingAddress->setCity("Istanbul");
            $shippingAddress->setCountry("Turkey");
            $shippingAddress->setAddress("Nidakule Göztepe, Merdivenköy Mah. Bora Sok. No:1");
            $shippingAddress->setZipCode("34742");
            $istek->setShippingAddress($shippingAddress);

            $billingAddress = new \Iyzipay\Model\Address();
            $billingAddress->setContactName(Auth::user()->name);
            $billingAddress->setCity("Istanbul");
            $billingAddress->setCountry("Turkey");
            $billingAddress->setAddress("Nidakule Göztepe, Merdivenköy Mah. Bora Sok. No:1");
            $billingAddress->setZipCode("34742");
            $istek->setBillingAddress($billingAddress);

            $basketItems = array();
            $firstBasketItem = new \Iyzipay\Model\BasketItem();
            $firstBasketItem->setId(1);
            $firstBasketItem->setName("Balance");
            $firstBasketItem->setCategory1("Balance Site");
            $firstBasketItem->setItemType(\Iyzipay\Model\BasketItemType::PHYSICAL);
            $firstBasketItem->setPrice($payment_amount);
            $basketItems[0] = $firstBasketItem;
            $istek->setBasketItems($basketItems);

            $checkoutFormInitialize = \Iyzipay\Model\CheckoutFormInitialize::create($istek, $options);
            Payments::insertPayment(Auth::id(), $returnID, 'İyzico - Kredi Kartı', $request->phone, (int)$request->amount);

            return view('panel.balance.iyzico', compact('checkoutFormInitialize'));
        }
        elseif ($paymentMethod == 6) {
            $email = Auth::user()->email;
            $payment_amount = (int)$request->amount;
            $returnID = rand(10000, 9999999);
            $user_phone = $request->phone;

            $nameArray = explode(' ', Auth::user()->name);
            if (count($nameArray) >= 3) {
                $name = $nameArray[0] . ' ' . $nameArray[1];
                $surname = $nameArray[2] ?? null;
            } else {
                $name = $nameArray[0];
                $surname = $nameArray[1] ?? null;
            }
            $post_vals = [
                'merchant_id' => $paymentAPI->payiyo_merchant_id,
                'public_key' => $paymentAPI->payiyo_public_key,
                'secret_key' => $paymentAPI->payiyo_secret_key,
                'order_id' => $returnID,
                'amount' => $payment_amount,
                'currency' => 'tl',
                'user_ip' => $_SERVER["REMOTE_ADDR"],
            ];
            $header = [
                "X-SECURITY:PayiyoSystemV1",
                "X-Public-Key:".$paymentAPI->payiyo_public_key
            ];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api.payiyo.com/odeme.php");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_vals);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            $result = @curl_exec($ch);
            curl_close($ch);
            $result = json_decode($result, 1);
            if (isset($result['btc_address']) && isset($result['amount']) && isset($result['base64'])) {
                Payments::insertPayment(Auth::id(), $returnID, 'Bitcoin - Payiyo', $request->phone, (int)$request->amount);
            }else
                return back()->with('error', 'Bir sorun oluştu');

            return view('panel.balance.payiyo', compact('result'));
        }
    }
    public function CompletedPayiyo(Request $request){
        $paymentAPI = DB::table('payment_methods')->first();

        $ip = getIP();

        if($ip == '95.217.203.169' || $ip == '2a01:4f9:4a:46aa::2'){
            if($request->merchant_id != $paymentAPI->payiyo_merchant_id || $request->public_key != $paymentAPI->payiyo_public_key || $request->secret_key != $paymentAPI->payiyo_secret_key)
                return response('OK');
            else{
                if($request->status == 'OK'){
                    $payment = Payments::query()->where('payment_id', $request->order_id)->first();
                    if ($payment === null) {
                        return 'OK';
                    } elseif ($payment->status == 1) {
                        return 'OK';
                    } else {
                        $payment->status = 1;
                        $payment->save();
                        $user = User::query()->find($payment->user_id);
                        $user->balance += $payment->amount;
                        $user->save();
                    }
                    return 'OK';
                }
            }

        }
    }
    public function Completed(Request $request)
    {
        $paymentMethod = DB::table('settings')->select('payment_method')->first();
        $paymentMethod = $paymentMethod->payment_method;
        $paymentAPI = DB::table('payment_methods')->first();

        if ($paymentMethod == 1) {
            $shopierResponse = ShopierResponse::fromPostData();
            $payment = Payments::query()->where('payment_id', $request->platform_order_id)->first();
            if (!$shopierResponse->hasValidSignature($paymentAPI->shopier_api_secret)) {
                return redirect(route('balance.callback.status', [$payment->payment_id]));
            }
            if ($payment !== null) {
                if($payment->status != 1){
                    $payment->status = 1;
                    $payment->save();
                    $user = User::query()->find($payment->user_id);
                    $user->balance += $payment->amount;
                    $user->save();
                }
            }
            return redirect(route('balance.callback.status', [$request->platform_order_id]));

        } elseif ($paymentMethod == 2) {
            $merchant_key = $paymentAPI->paytr_merchant_key;
            $merchant_salt = $paymentAPI->paytr_merchant_salt;
            $hash = base64_encode(hash_hmac('sha256', $request->merchant_oid . $merchant_salt . $request->status . $request->total_amount, $merchant_key, true));
            if ($hash != $request->hash) {
                die('PAYTR notification failed: bad hash');
            }
            if ($request->status == 'success') {
                $payment = Payments::query()->where('payment_id', $request->merchant_oid)->first();
                if ($payment === null) {
                    return 'OK';
                } elseif ($payment->status == 1) {
                    return 'OK';
                } else {
                    $payment->status = 1;
                    $payment->save();
                    $user = User::query()->find($payment->user_id);
                    $user->balance += $payment->amount;
                    $user->save();
                }
            }
            return 'OK';
        } elseif ($paymentMethod == 3) {
            $ip = getIP();
            if ($ip != "144.91.111.2")
                exit("SHIPY: Request sent by wrong IP: " . $ip);
            if (!isset($request->returnID) || !isset($request->paymentType) || !isset($request->paymentAmount) ||
                !isset($request->paymentHash) || !isset($request->paymentID) || !isset($request->paymentCurrency)) {
                exit("SHIPY: Missing value sent.");
            }
            $apiKey = $paymentAPI->shipy_api_key; // Gizli API anahtarınız

            $returnID = $request->returnID; // Ödeme isteğini gönderirken belirlediğiniz return id
            $paymentID = $request->paymentID; // Shipy tarafından belirlenmiş işlem ID'si
            $paymentType = $request->paymentType; // Ödeme kanalı. "eft" => Havale / EFT, "credit_card" => Kredi Kartı / Ön Ödemeli Kart, "mobile" => Mobil Ödeme
            $paymentAmount = $request->paymentAmount; // Ödeme yapılan tutar
            $paymentCurrency = $request->paymentCurrency; // Ödeme yapılan tutar
            $paymentHash = $request->paymentHash; // Shipy tarafından gönderilen hash

            $hashtr = $paymentID . $returnID . $paymentType . $paymentAmount . $paymentCurrency . $apiKey;
            $hashbytes = mb_convert_encoding($hashtr, "ISO-8859-9");
            $hash = base64_encode(sha1($hashbytes, true));
            if ($hash != $paymentHash)
                return response(["status" => "error", "message" => "paymentHash is not vaild."], 403);

            $payment = Payments::query()->where('payment_id', $returnID)->first();
            if ($payment === null) {
                return 'OK';
            } elseif ($payment->status == 1) {
                return 'OK';
            } else {
                $payment->status = 1;
                $payment->save();
                $user = User::query()->find($payment->user_id);
                $user->balance += $payment->amount;
                $user->save();
            }
            return 'OK';
        } elseif ($paymentMethod == 4) {
            $status = $request->status;
            if ($status == 'success') {
                $payment = Payments::query()->where('payment_id', $request->orderId)->first();
                if ($payment === null) {
                    exit;
                } elseif ($payment->status == 1) {
                    exit;
                } else {
                    $payment->status = 1;
                    $payment->save();
                    $user = User::query()->find($payment->user_id);
                    $user->balance += $payment->amount;
                    $user->save();
                }
                return redirect(route('balance.callback.status', [$payment->payment_id]));
            }
        }elseif ($paymentMethod == 5) {
            $options = new \Iyzipay\Options();
            $options->setApiKey($paymentAPI->iyzico_api_key);
            $options->setSecretKey($paymentAPI->iyzico_secret_key);
            $options->setBaseUrl("https://sandbox-api.iyzipay.com");

            $req = new \Iyzipay\Request\RetrieveCheckoutFormRequest();
            $req->setLocale(\Iyzipay\Model\Locale::TR);
            $req->setToken($request->token);

            $checkoutForm = \Iyzipay\Model\CheckoutForm::retrieve($req, $options);
            if ($checkoutForm->getStatus() == 'success') {
                $payment = Payments::query()->where('payment_id', $checkoutForm->getBasketId())->first();
                if ($payment === null) {
                    exit;
                } elseif ($payment->status == 1) {
                    exit;
                } else {
                    $payment->status = 1;
                    $payment->save();
                    $user = User::query()->find($payment->user_id);
                    $user->balance += $payment->amount;
                    $user->save();
                }
            }
            return redirect(route('balance.callback.status', [$payment->payment_id]));
        }
    }

    public function status($id)
    {
        $payment = Payments::query()->where('payment_id', $id)->first();
        if ($payment === null) {
            abort(404);
        } elseif (Auth::id() != $payment->user_id) {
            abort(404);
        } else {
            $user = User::query()->find($payment->user_id);
            $name = $user->name;
            $amount = $payment->amount;
            $status = $payment->status ? true : false;
            return view('panel.balance.completed', compact('name', 'amount', 'status'));
        }
    }

    public function shipy($shipy, $status)
    {
        if ($status == 'tamamlandi')
            $status = 'success';
        else
            $status = false;
        return view('panel.balance.shipy', compact('status'));
    }

    public function bankSave(Request $request){
        $request->flash();
        $messages = [
            'amount.required' => 'Lütfen bakiye miktarını girin.',
            'amount.numeric' => 'Lütfen bakiye miktarını girin.',
            'name.required' => 'Lütfen ödemeyi gönderen kişiyi girin.',
        ];
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'amount' => 'required|numeric',
            'bank_id' => 'required|numeric',
            'type' => 'required',
        ], $messages)->validate();

        DB::table('bank_notifications')
            ->insert([
               'bank_id' => $request->bank_id,
               'user_id' => Auth::id(),
               'name' => $request->name,
               'amount' => $request->amount,
               'type' => $request->type,
            ]);
        return redirect(route('bank.notification'))->with('success', 'Ödeme bildirimi başarıyla onaylandı!');
    }

    public function coupon(Request $request){
        if(!isset($request->code) || $request->code === null || empty($request->code))
            return response('Lütfen kupon kodunu girin.');

        $coupon = Coupons::query()
            ->where('is_delete', false)
            ->where('status', true)
            ->where('code', $request->code)
            ->first();

        if($coupon === null) return response('Girmiş olduğunuz koda ait kupon bulunamadı!');

        if($coupon->expire !== null){
            $now = Carbon::now(new DateTimeZone('Europe/Istanbul'));
            $expire = Carbon::parse($coupon->expire);

            $last = $now->diffInMinutes($expire, false);
            if($last <= 0)
                return response('Girmiş olduğunuz kupon kodunun son kullanma tarihi geçmiş.');
        }

        if($coupon->stock !== null && $coupon->stock <= 0) return response('Girilen kupon koduna ait stok bulunamadı!');

        $test = DB::table('coupon_logs')
            ->where('coupon_id', $coupon->id)
            ->where('user_id', Auth::id())
            ->first();

        if($test !== null) return response('Girmiş olduğunuz kupon kodunu daha önce zaten kullanmışsınız.');

        $user = User::query()->find(Auth::id());
        $user->balance += $coupon->amount;
        $user->save();

        DB::table('coupon_logs')->insert([
           'user_id' => Auth::id(),
           'coupon_id' => $coupon->id,
           'amount' => $coupon->amount,
           'code' => $coupon->code,
        ]);
        if($coupon->stock !== null){
            $coupon->stock -= 1;
            $coupon->save();
        }
        return response('Kupon kodu başarıyla uygulandı!');
    }
}
