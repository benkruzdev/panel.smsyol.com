<?php

use App\Models\Numbers as Num;
use Illuminate\Support\Facades\Auth;
use \Illuminate\Support\Facades\DB as DB;
use App\Models\User;
use Illuminate\Support\Facades\Route;
function is_active($route){
    if(Route::currentRouteName() == $route)
        return 'active';
    return null;
}

function getSmsActivateServices($service = null)
{
    $t = [
        "full" => "Full Rent",
        "vk" => "vk.com",
        "ok" => "ok.ru",
        "wa" => "Whatsapp",
        "vi" => "Viber",
        "tg" => "Telegram",
        "wb" => "WeChat",
        "go" => "Google,youtube,Gmail",
        "av" => "avito",
        "fb" => "facebook",
        "tw" => "Twitter",
        "ub" => "Uber",
        "qw" => "Qiwi",
        "gt" => "Gett",
        "sn" => "OLX",
        "ig" => "Instagram",
        "ss" => "hezzl",
        "ym" => "youla.ru",
        "ma" => "Mail.ru",
        "mm" => "Microsoft",
        "uk" => "Airbnb",
        "me" => "Line messenger",
        "mb" => "Yahoo",
        "we" => "DrugVokrug",
        "bd" => "5ka.ru",
        "kp" => "HQ Trivia",
        "dt" => "Delivery Club",
        "ya" => "Yandex",
        "mt" => "Steam",
        "oi" => "Tinder",
        "fd" => "Mamba",
        "zz" => "DENT",
        "kt" => "KakaoTalk",
        "pm" => "AOL",
        "tn" => "LinkedIN",
        "qq" => "Tencent QQ",
        "mg" => "Magnit",
        "pf" => "pof.com",
        "yl" => "Yalla",
        "kl" => "kolesa.kz",
        "po" => "premium.one",
        "nv" => "Naver",
        "nf" => "Netflix",
        "iq" => "icq",
        "ob" => "Onlinerby",
        "kb" => "kufarby",
        "im" => "Imo",
        "mc" => "Michat",
        "ds" => "Discord",
        "vv" => "Seosprint",
        "ji" => "Monobank",
        "lf" => "TikTok/Douyin",
        "hu" => "Ukrnet",
        "wg" => "Skout",
        "rz" => "EasyPay",
        "vf" => "Q12 Trivia",
        "ny" => "Pyro Music",
        "rr" => "Wolt",
        "fe" => "CliQQ",
        "la" => "ssoidnet",
        "zh" => "Zoho",
        "gp" => "Ticketmaster",
        "am" => "Amazon",
        "ly" => "Olacabs",
        "tc" => "Rambler",
        "dp" => "ProtonMail",
        "pg" => "NRJ Music Awards",
        "yf" => "Citymobil",
        "op" => "MIRATORG",
        "fx" => "PGbonus",
        "qr" => "MEGA",
        "yk" => "СпортМастер",
        "ls" => "Careem",
        "bl" => "BIGO LIVE",
        "mu" => "MyMusicTaste",
        "fu" => "Snapchat",
        "bf" => "Keybase",
        "sg" => "OZON",
        "uu" => "Wildberries",
        "ua" => "BlaBlaCar",
        "ab" => "Alibaba",
        "iv" => "Inboxlv",
        "zy" => "Nttgame",
        "gd" => "Surveytime",
        "fy" => "Mylove",
        "ce" => "mosru",
        "tl" => "Truecaller",
        "hm" => "Globus",
        "tx" => "Bolt",
        "ka" => "Shopee",
        "pl" => "Перекресток",
        "ip" => "Burger King",
        "cm" => "Prom",
        "hw" => "AliPay",
        "de" => "Karusel",
        "jc" => "IVI",
        "rl" => "inDriver",
        "df" => "Happn",
        "ui" => "RuTube",
        "up" => "Magnolia",
        "nz" => "Foodpanda",
        "kf" => "Weibo",
        "ri" => "BillMill",
        "cc" => "Quipp",
        "lr" => "Okta",
        "za" => "JDcom",
        "da" => "MTS CashBack",
        "ug" => "Fiqsy",
        "sq" => "KuCoinPlay",
        "zr" => "Papara",
        "xv" => "Wish",
        "cx" => "Icrypex",
        "cw" => "PaddyPower",
        "li" => "Baidu",
        "dz" => "Dominos Pizza",
        "xz" => "paycell",
        "rd" => "Lenta",
        "qb" => "Payberry",
        "hz" => "Drom",
        "gl" => "GlobalTel",
        "zk" => "Deliveroo",
        "ia" => "Socios",
        "xl" => "Wmaraci",
        "yi" => "Yemeksepeti",
        "ew" => "Nike",
        "ae" => "myGLO",
        "gb" => "YouStar",
        "cy" => "РСА",
        "qm" => "RosaKhutor",
        "dh" => "eBay",
        "yb" => "Система Город",
        "qe" => "GG",
        "yw" => "Grindr",
        "uz" => "OffGamers",
        "gx" => "Hepsiburadacom",
        "re" => "Coinbase",
        "tj" => "dbrUA",
        "ts" => "PayPal",
        "rt" => "hily",
        "sf" => "SneakersnStuff",
        "sv" => "Dostavista",
        "qi" => "32red",
        "bz" => "Blizzard",
        "db" => "ezbuy",
        "vw" => "CoinField",
        "zl" => "Airtel",
        "wf" => "Airtel",
        "lw" => "MrGreen",
        "co" => "Rediffmail",
        "ey" => "miloan",
        "ge" => "Paytm",
        "os" => "Dhani",
        "ql" => "CMTcuzdan",
        "cq" => "Mercado",
        "xk" => "DiDi",
        "py" => "Monese",
        "rv" => "Kotak811",
        "jl" => "Hopi",
        "pr" => "Trendyol",
        "pu" => "Justdating",
        "dk" => "Pairs",
        "fm" => "Touchance",
        "ph" => "SnappFood",
        "sw" => "NCsoft",
        "nr" => "Tosla",
        "hy" => "Ininal",
        "tr" => "Paysend",
        "pq" => "CDkeys",
        "ff" => "AVON",
        "sd" => "dodopizza",
        "ry" => "McDonalds",
        "le" => "E bike Gewinnspiel",
        "hr" => "JKF",
        "qa" => "MyFishka",
        "wc" => "Craigslist",
        "kw" => "Foody",
        "jg" => "Grab",
        "mj" => "Zalo",
        "eu" => "LiveScore",
        "ll" => "888casino",
        "ed" => "Gamer",
        "pp" => "Huya",
        "th" => "WestStein",
        "xr" => "Tango",
        "iz" => "Global24",
        "tk" => "МВидео",
        "rx" => "Sheerid",
        "ki" => "99app",
        "my" => "CAIXA",
        "zm" => "OfferUp",
        "tq" => "Swvl",
        "au" => "Haraj",
        "ei" => "Taksheel",
        "rp" => "hamrahaval",
        "pa" => "Gamekit",
        "fs" => "Şikayet var",
        "ul" => "Getir",
        "cf" => "irancell",
        "bt" => "Alfa",
        "ud" => "Disney Hotstar",
        "qu" => "Agroinform",
        "un" => "humblebundle",
        "rm" => "Faberlic",
        "uo" => "CafeBazaar",
        "ti" => "cryptocom",
        "nk" => "Gittigidiyor",
        "jm" => "mzadqatar",
        "lp" => "Algida",
        "si" => "Cita Previa",
        "fj" => "Potato Chat",
        "pt" => "Bitaqaty",
        "qc" => "Праймериз 2020",
        "yo" => "Amasia",
        "ve" => "Dream11",
        "qh" => "Oriflame",
        "iu" => "Bykea",
        "ib" => "Immowelt",
        "zv" => "Digikala",
        "jb" => "Wing Money",
        "vn" => "Yaay",
        "wn" => "GameArena",
        "bj" => "Вита экспресс",
        "st" => "Auchan",
        "ev" => "Picpay",
        "qn" => "Blued",
        "cd" => "SpotHit",
        "vo" => "Brand20ua",
        "il" => "IQOS",
        "dx" => "Powerkredite",
        "el" => "Bisu",
        "dn" => "Paxful",
        "lk" => "PurePlatfrom",
        "vc" => "Banqi",
        "wj" => "1хbet",
        "wk" => "Mobile01",
        "jj" => "Aitu",
        "ot" => "Any other",
    ];
    if($service === null)
        return $t;
    return $t[$service] ?? 'No Name';
}

function turkishLang($service = null){
    $dil = [
        "Russia" => "Rusya",
        "Ukraine" => "Ukrayna",
        "Kazakhstan" => "Kazakistan",
        "Philippines" => "Filipinler",
        "Myanmar" => "Myanmar",
        "Indonesia" => "Endonezya",
        "Malaysia" => "Malezya",
        "Kenya" => "Kenya",
        "Vietnam" => "Vietnam",
        "Kyrgyzstan" => "Kırgızistan",
        "USA" => "Amerika Birleşik Devletleri",
        "Israel" => "İsrail",
        "Poland" => "Polonya",
        "England" => "İngiltere",
        "Madagascar" => "Madagaskar",
        "DCongo" => "DCongo",
        "Nigeria" => "Nijerya",
        "Egypt" => "Mısır",
        "India" => "Hindistan",
        "Ireland" => "İrlanda",
        "Haiti" => "Haiti",
        "Ivory" => "Fildişi",
        "Gambia" => "Gambiya",
        "Serbia" => "Sırbistan",
        "Yemen" => "Yemen",
        "Southafrica" => "Güney Afrika",
        "Romania" => "Romanya",
        "Colombia" => "Kolombiya",
        "Estonia" => "Estonya",
        "Azerbaijan" => "Azerbaycan",
        "Canada" => "Kanada",
        "Morocco" => "Fas",
        "Ghana" => "Gana",
        "Argentina" => "Arjantin",
        "Uzbekistan" => "Özbekistan",
        "Cameroon" => "Kamerun",
        "Chad" => "Çad",
        "Germany" => "Almanya",
        "Lithuania" => "Litvanya",
        "Croatia" => "Hırvatistan",
        "Sweden" => "İsveç",
        "Iraq" => "Irak",
        "Netherlands" => "Hollanda",
        "Latvia" => "Letonya",
        "Austria" => "Avusturya",
        "Belarus" => "Belarus",
        "Thailand" => "Tayland",
        "Saudiarabia" => "Suudi Arabistan",
        "Mexico" => "Meksika",
        "Taiwan" => "Tayvan",
        "Spain" => "İspanya",
        "Iran" => "İran",
        "Algeria" => "Cezayir",
        "Bangladesh" => "Bangladeş",
        "Senegal" => "Senegal",
        "Turkey" => "Türkiye",
        "Czech" => "Çek",
        "Srilanka" => "Srilanka",
        "Peru" => "Peru",
        "Pakistan" => "Pakistan",
        "Newzealand" => "Yeni Zelanda",
        "Guinea" => "Gine",
        "Mali" => "Mali",
        "Venezuela" => "Venezuela",
        "Ethiopia" => "Etiyopya",
        "Brazil" => "Brezilya",
        "Afghanistan" => "Afganistan",
        "Uganda" => "Uganda",
        "Angola" => "Angola",
        "Cyprus" => "Kıbrıs",
        "France" => "Fransa",
        "Papua" => "Papua",
        "Mozambique" => "Mozambik",
        "Nepal" => "Nepal",
        "Belgium" => "Belçika",
        "Bulgaria" => "Bulgaristan",
        "Hungary" => "Macaristan",
        "Moldova" => "Moldova",
        "Italy" => "İtalya",
        "Paraguay" => "Paraguay",
        "Honduras" => "Honduras",
        "Tunisia" => "Tunus",
        "Nicaragua" => "Nikaragua",
        "Timorleste" => "Timor oku",
        "Bolivia" => "Bolivya",
        "Costarica" => "Kosta Rika",
        "Guatemala" => "Guatemala",
        "Uae" => "Birleşik Arap Emirlikleri",
        "Zimbabwe" => "Zimbabve",
        "Puertorico" => "Porto Riko",
        "Sudan" => "Sudan",
        "Togo" => "Togo",
        "Kuwait" => "Kuveyt",
        "Salvador" => "Salvador",
        "Libyan" => "Libya",
        "Jamaica" => "Jamaika",
        "Trinidad" => "Trinidad",
        "Ecuador" => "Ekvador",
        "Swaziland" => "Svaziland",
        "Oman" => "Umman",
        "Bosnia" => "Bosna",
        "Dominican" => "Dominik Cumhuriyeti",
        "Syrian" => "Suriye",
        "Qatar" => "Katar",
        "Panama" => "Panama",
        "Cuba" => "Küba",
        "Mauritania" => "Moritanya",
        "Sierraleone" => "Sierra Leone",
        "Jordan" => "Ürdün",
        "Portugal" => "Portekiz",
        "Barbados" => "Barbados",
        "Burundi" => "Burundi",
        "Benin" => "Benin",
        "Bahamas" => "Bahamalar",
        "Botswana" => "Botsvana",
        "Grenada" => "Grenada",
        "Georgia" => "Gürcistan",
        "Greece" => "Yunanistan",
        "Guineabissau" => "Gineabissau",
        "Guyana" => "Guyana",
        "Saintkitts" => "Saintkitts",
        "Liberia" => "Liberya",
        "Lesotho" => "Lesoto",
        "Malawi" => "Malawi",
        "Namibia" => "Namibya",
        "Niger" => "Nijer",
        "Rwanda" => "Ruanda",
        "Tajikistan" => "Tacikistan",
        "Bahrain" => "Bahreyn",
        "Reunion" => "Reunion",
        "Zambia" => "Zambiya",
        "Armenia" => "Ermenistan",
        "Somalia" => "Somali",
        "Furkinafaso" => "Furkinafaso",
        "Gabon" => "Gabon",
        "Albania" => "Arnavutluk",
        "Turkmenistan" => "Türkmenistan",
        "Antiguabarbuda" => "Antigua ve Barbuda",
        "Norway" => "Norveç",
        "Australia" => "Avustralya",
        "Russian Federation" => "Rusya",
        "United Kingdom" => "İngiltere",
        "United States" => "Amerika Birleşik Devletleri",
        "Paraguya" => "Paraguay",
        "UK" => "İngiltere",
        "UK2" => "İngiltere 2",
        "USA-V" => "Amerika Birleşik Devletleri",
        "USA2" => "Amerika Birleşik Devletleri 2",
        "South Africa" => "Güney Afrika",
        "Switzerland" => "İsviçre",
        "UAE" => "Birleşik Arap Emirlikleri",
        "Tanzania" => "Tanzanya",
        "Djibouti" => "Cibuti",
        "Congo Democratic" => "Kongo Demokratik",
        "Congo (Republic)" => "Kongo (Cumhuriyet)",
        "China" => "Çin",
        "Burkina Faso" => "Burkina Faso",
        "Cote D’Ivoire" => "Fildişi Sahili",
        "Papua New Guinea" => "Papua Yeni Gine",
        "Maldives" => "Maldivler",
        "Laos" => "Poland",
        "Cambodia" => "Kamboçya",
        "Viet Nam" => "Vietnam",
        "Saudi Arabia" => "Suudi Arabistan",
        "Sri Lanka" => "Sri Lanka",
        "Bhutan" => "Butan",
        "Russian" => "Rusya",
        "Czech Republic" => "Çek Cumhuriyeti",
        "East Timor" => "Doğu Timor",
        "Costa Rica" => "Kosta Rika",
        "UK1" => "İngiltere",
        "Bosnia and Herzegovania" => "Bosna",
        "Burkina faso" => "Burkina Faso",
        "Antigua and Barbuda" => "Antigua ve Barbuda",
        "afghanistan" => "Afganistan",
        "albania" => "Arnavutluk",
        "algeria" => "Cezayir",
        "angola" => "Angola",
        "antiguaandbarbuda" => "Antigua ve Barbuda",
        "armenia" => "Ermenistan",
        "argentina" => "Arjantin",
        "Japan" => "Japonya",
        "Finland" => "Finlandiya",
        "Denmark" => "Danimarka",
        "australia" => "Avustralya",
        "austria" => "Avusturya",
        "azerbaijan" => "Azerbaycan",
        "bahrain" => "Bahreyn",
        "bangladesh" => "Bangladeş",
        "barbados" => "Barbados",
        "belarus" => "Belarus",
        "belgium" => "Belçika",
        "benin" => "Benin",
        "bhutane" => "Butan",
        "bih" => "Bih",
        "bolivia" => "Bolivya",
        "botswana" => "Botsvana",
        "brazil" => "Brezilya",
        "bulgaria" => "Bulgaristan",
        "burkinafaso" => "Burkinafaso",
        "burundi" => "Burundi",
        "cambodia" => "Kamboçya",
        "cameroon" => "Kamerun",
        "canada" => "Kanada",
        "caymanislands" => "Cayman Adaları",
        "chad" => "Çad",
        "china" => "Çin",
        "colombia" => "Kolombiya",
        "congo" => "Kongo",
        "costarica" => "Kostarika",
        "croatia" => "Hırvatistan",
        "cyprus" => "Kıbrıs",
        "czech" => "Çek",
        "djibouti" => "Cibuti",
        "dominicana" => "Dominicana",
        "easttimor" => "Doğu Timur",
        "ecuador" => "Ekvador",
        "egypt" => "Mısır",
        "england" => "İngiltere",
        "equatorialguinea" => "Ekvator Ginesi",
        "estonia" => "Estonya",
        "ethiopia" => "Etiyopya",
        "finland" => "Finlandiya",
        "france" => "Fransa",
        "frenchguiana" => "Fransız Guyanası",
        "gabon" => "Gabon",
        "gambia" => "Gambiya",
        "georgia" => "Gürcistan",
        "germany" => "Almanya",
        "ghana" => "Gana",
        "guadeloupe" => "Guadeloupe",
        "guatemala" => "Guatemala",
        "guinea" => "Gine",
        "guineabissau" => "Gineabissau",
        "guyana" => "Guyana",
        "haiti" => "Haiti",
        "honduras" => "Honduras",
        "hungary" => "Macaristan",
        "india" => "Hindistan",
        "indonesia" => "Endonezya",
        "iran" => "İran",
        "iraq" => "Irak",
        "ireland" => "İrlanda",
        "israel" => "İsrail",
        "italy" => "İtalya",
        "ivorycoast" => "Fildişi Sahili",
        "jamaica" => "Jamaika",
        "jordan" => "Ürdün",
        "kazakhstan" => "Kazakistan",
        "kenya" => "Kenya",
        "kuwait" => "Kuveyt",
        "laos" => "Laos",
        "latvia" => "Letonya",
        "lesotho" => "Lesotho",
        "liberia" => "Liberya",
        "libya" => "Libya",
        "lithuania" => "Litvanya",
        "luxembourg" => "Lüksemburg",
        "macau" => "Macau",
        "madagascar" => "Madagaskar",
        "malawi" => "Malavi",
        "malaysia" => "Malezya",
        "maldives" => "Maldivler",
        "mali" => "Mali",
        "mauritania" => "Moritanya",
        "mauritius" => "Mauritius",
        "mexico" => "Meksika",
        "moldova" => "Moldova",
        "mongolia" => "Moğolistan",
        "montenegro" => "Karadağ",
        "morocco" => "Fas",
        "mozambique" => "Mozambik",
        "myanmar" => "Myanmar",
        "namibia" => "Namibya",
        "nepal" => "Nepal",
        "netherlands" => "Hollanda",
        "newzealand" => "Yeni Zelanda",
        "nicaragua" => "Nikaragua",
        "nigeria" => "Nijerya",
        "norway" => "Norveç",
        "oman" => "Umman",
        "pakistan" => "Pakistan",
        "panama" => "Panama",
        "papuanewguinea" => "Papua Yeni Gine",
        "paraguay" => "Paraguay",
        "peru" => "Peru",
        "philippines" => "Filipinler",
        "poland" => "Polanya",
        "portugal" => "Portekiz",
        "puertorico" => "Porto Riko",
        "qatar" => "Katar",
        "reunion" => "Reunion",
        "romania" => "Romanya",
        "russia" => "Rusya",
        "rwanda" => "Rwanda",
        "saintkittsandnevis" => "Saintkittsandnevis",
        "saintlucia" => "Aziz Lucia",
        "saintvincentandgrenadines" => "Aziz Vincent ve Grenadines",
        "salvador" => "Salvador",
        "saudiarabia" => "Suudi Arabistan",
        "senegal" => "Senegal",
        "serbia" => "Sırbistan",
        "sierraleone" => "Sierra leone",
        "slovakia" => "Slovakya",
        "slovenia" => "Slovenya",
        "somalia" => "Somali",
        "southafrica" => "Güney Afrika",
        "spain" => "İspanya",
        "srilanka" => "Sri Lanka",
        "sudan" => "Sudan",
        "suriname" => "Surinam",
        "swaziland" => "Svaziland",
        "sweden" => "İsveç",
        "switzerland" => "İsviçre",
        "syria" => "Suriye",
        "taiwan" => "Tayvan",
        "tajikistan" => "Tacikistan",
        "tanzania" => "Tanzanya",
        "thailand" => "Tayland",
        "tit" => "Baştankara",
        "togo" => "Togo",
        "tunisia" => "Tunus",
        "turkey" => "Türkiye",
        "turkmenistan" => "Türkmenistan",
        "uae" => "Birleşik Arap Emirlikleri",
        "uganda" => "Uganda",
        "ukraine" => "Ukrayna",
        "uruguay" => "Uruguay",
        "usa" => "Amerika Birleşik Devletleri",
        "uzbekistan" => "Özbekistan",
        "venezuela" => "Venezuela",
        "vietnam" => "Vietnam",
        "yemen" => "Yemen",
        "zambia" => "Zambia",
        "zimbabwe" => "Zimbabve",
        "Belorussia" => "Belarus",
        "Ivory Coast" => "Fildişi Sahili",
    ];
    return $dil[$service] ?? $service;
}

function getApi()
{
    return DB::table('api_keys')->first();
}

function eksiBakiye($price)
{
    $user = User::query()->find(Auth::user()->id);
    $user->balance -= $price;
    $user->save();
}

function artıBakiye($price, $root)
{
    if ($root == 0)
        $user = User::query()->find(Auth::user()->id);
    else
        $user = User::query()->find($root);
    $user->balance += $price;
    $user->save();
}

function statusSave($id, $status, $msg = null)
{
    $num = Num::query()->find($id);
    $num->status = $status;
    if (!empty($msg))
        $num->message = $msg;
    $num->save();
}

function arrayto($data)
{
    if (is_object($data)) {
        $data = get_object_vars($data);
    }

    if (is_array($data)) {
        return array_map(__FUNCTION__, $data);
    } else {
        return $data;
    }
}

function getIP()
{
    if (isset($_SERVER["HTTP_CLIENT_IP"]))
        $ip = $_SERVER["HTTP_CLIENT_IP"];
    else if (isset($_SERVER["HTTP_X_FORWARDED_FOR"]))
        $ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
    else if (isset($_SERVER["HTTP_CF_CONNECTING_IP"]))
        $ip = $_SERVER["HTTP_CF_CONNECTING_IP"];
    else
        $ip = $_SERVER["REMOTE_ADDR"];
    return $ip;
}

function getCountry($provider)
{
    $api = getApi();
    $sms_activate = $api->sms_activate;
    $sms_acktiwator = $api->sms_acktiwator;
    if ($provider === 'smsactivate') {
        $url = 'https://sms-activate.ru/stubs/handler_api.php?api_key=' . $sms_activate . '&action=getCountries';
        $data = [];
        $file = file_get_contents($url);
        if($file == 'BAD_KEY')
            return false;
        $file = arrayto(json_decode($file));
        foreach ($file as $value) {
            array_push($data, [
                'id' => $value['id'],
                'country' => turkishLang($value['eng'])
            ]);
        }
    } elseif ($provider === 'smspva') {
        $url = 'https://smspva.com/api/rent.php?method=getcountries';
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        $file = $file['data'];
        foreach ($file as $value) {
            array_push($data, [
                'id' => $value['code'],
                'country' => turkishLang($value['name'])
            ]);
        }
    } elseif ($provider === 'smsacktiwator') {
        $file = '[{"id":"RU","country":"Rusya"},{"id":"UA","country":"Ukrayna"},{"id":"KZ","country":"Kazakistan"},{"id":"UZ","country":"Özbekistan"},{"id":"SE","country":"İsveç"},{"id":"BL","country":"Belarus"},{"id":"GB","country":"Büyük Britanya"},{"id":"MD","country":"Moldova"},{"id":"ID","country":"Endonezya"},{"id":"EE","country":"Estonya"}]';
        $data = [];
        $file = arrayto(json_decode($file));
        foreach ($file as $value) {
            array_push($data, [
                'id' => $value['id'],
                'country' => turkishLang($value['country'])
            ]);
        }
    } elseif ($provider === 'fivesim') {
        $file = '[{"id":"afghanistan","name":"afghanistan"},{"id":"albania","name":"albania"},{"id":"algeria","name":"algeria"},{"id":"angola","name":"angola"},{"id":"antiguaandbarbuda","name":"antiguaandbarbuda"},{"id":"argentina","name":"argentina"},{"id":"armenia","name":"armenia"},{"id":"australia","name":"australia"},{"id":"austria","name":"austria"},{"id":"azerbaijan","name":"azerbaijan"},{"id":"bahrain","name":"bahrain"},{"id":"bangladesh","name":"bangladesh"},{"id":"barbados","name":"barbados"},{"id":"belarus","name":"belarus"},{"id":"belgium","name":"belgium"},{"id":"benin","name":"benin"},{"id":"bhutane","name":"bhutane"},{"id":"bih","name":"bih"},{"id":"bolivia","name":"bolivia"},{"id":"botswana","name":"botswana"},{"id":"brazil","name":"brazil"},{"id":"bulgaria","name":"bulgaria"},{"id":"burkinafaso","name":"burkinafaso"},{"id":"burundi","name":"burundi"},{"id":"cambodia","name":"cambodia"},{"id":"cameroon","name":"cameroon"},{"id":"canada","name":"canada"},{"id":"caymanislands","name":"caymanislands"},{"id":"chad","name":"chad"},{"id":"china","name":"china"},{"id":"colombia","name":"colombia"},{"id":"congo","name":"congo"},{"id":"costarica","name":"costarica"},{"id":"croatia","name":"croatia"},{"id":"cyprus","name":"cyprus"},{"id":"czech","name":"czech"},{"id":"djibouti","name":"djibouti"},{"id":"dominicana","name":"dominicana"},{"id":"easttimor","name":"easttimor"},{"id":"ecuador","name":"ecuador"},{"id":"egypt","name":"egypt"},{"id":"england","name":"england"},{"id":"equatorialguinea","name":"equatorialguinea"},{"id":"estonia","name":"estonia"},{"id":"ethiopia","name":"ethiopia"},{"id":"finland","name":"finland"},{"id":"france","name":"france"},{"id":"frenchguiana","name":"frenchguiana"},{"id":"gabon","name":"gabon"},{"id":"gambia","name":"gambia"},{"id":"georgia","name":"georgia"},{"id":"germany","name":"germany"},{"id":"ghana","name":"ghana"},{"id":"guadeloupe","name":"guadeloupe"},{"id":"guatemala","name":"guatemala"},{"id":"guinea","name":"guinea"},{"id":"guineabissau","name":"guineabissau"},{"id":"guyana","name":"guyana"},{"id":"haiti","name":"haiti"},{"id":"honduras","name":"honduras"},{"id":"hungary","name":"hungary"},{"id":"india","name":"india"},{"id":"indonesia","name":"indonesia"},{"id":"iran","name":"iran"},{"id":"iraq","name":"iraq"},{"id":"ireland","name":"ireland"},{"id":"israel","name":"israel"},{"id":"italy","name":"italy"},{"id":"ivorycoast","name":"ivorycoast"},{"id":"jamaica","name":"jamaica"},{"id":"jordan","name":"jordan"},{"id":"kazakhstan","name":"kazakhstan"},{"id":"kenya","name":"kenya"},{"id":"kuwait","name":"kuwait"},{"id":"laos","name":"laos"},{"id":"latvia","name":"latvia"},{"id":"lesotho","name":"lesotho"},{"id":"liberia","name":"liberia"},{"id":"libya","name":"libya"},{"id":"lithuania","name":"lithuania"},{"id":"luxembourg","name":"luxembourg"},{"id":"macau","name":"macau"},{"id":"madagascar","name":"madagascar"},{"id":"malawi","name":"malawi"},{"id":"malaysia","name":"malaysia"},{"id":"maldives","name":"maldives"},{"id":"mali","name":"mali"},{"id":"mauritania","name":"mauritania"},{"id":"mauritius","name":"mauritius"},{"id":"mexico","name":"mexico"},{"id":"moldova","name":"moldova"},{"id":"mongolia","name":"mongolia"},{"id":"montenegro","name":"montenegro"},{"id":"morocco","name":"morocco"},{"id":"mozambique","name":"mozambique"},{"id":"myanmar","name":"myanmar"},{"id":"namibia","name":"namibia"},{"id":"nepal","name":"nepal"},{"id":"netherlands","name":"netherlands"},{"id":"newzealand","name":"newzealand"},{"id":"nicaragua","name":"nicaragua"},{"id":"nigeria","name":"nigeria"},{"id":"norway","name":"norway"},{"id":"oman","name":"oman"},{"id":"pakistan","name":"pakistan"},{"id":"panama","name":"panama"},{"id":"papuanewguinea","name":"papuanewguinea"},{"id":"paraguay","name":"paraguay"},{"id":"peru","name":"peru"},{"id":"philippines","name":"philippines"},{"id":"poland","name":"poland"},{"id":"portugal","name":"portugal"},{"id":"puertorico","name":"puertorico"},{"id":"qatar","name":"qatar"},{"id":"reunion","name":"reunion"},{"id":"romania","name":"romania"},{"id":"russia","name":"russia"},{"id":"rwanda","name":"rwanda"},{"id":"saintkittsandnevis","name":"saintkittsandnevis"},{"id":"saintlucia","name":"saintlucia"},{"id":"saintvincentandgrenadines","name":"saintvincentandgrenadines"},{"id":"salvador","name":"salvador"},{"id":"saudiarabia","name":"saudiarabia"},{"id":"senegal","name":"senegal"},{"id":"serbia","name":"serbia"},{"id":"sierraleone","name":"sierraleone"},{"id":"slovakia","name":"slovakia"},{"id":"slovenia","name":"slovenia"},{"id":"somalia","name":"somalia"},{"id":"southafrica","name":"southafrica"},{"id":"spain","name":"spain"},{"id":"srilanka","name":"srilanka"},{"id":"sudan","name":"sudan"},{"id":"suriname","name":"suriname"},{"id":"swaziland","name":"swaziland"},{"id":"sweden","name":"sweden"},{"id":"switzerland","name":"switzerland"},{"id":"syria","name":"syria"},{"id":"taiwan","name":"taiwan"},{"id":"tajikistan","name":"tajikistan"},{"id":"tanzania","name":"tanzania"},{"id":"thailand","name":"thailand"},{"id":"tit","name":"tit"},{"id":"togo","name":"togo"},{"id":"tunisia","name":"tunisia"},{"id":"turkey","name":"turkey"},{"id":"turkmenistan","name":"turkmenistan"},{"id":"uae","name":"uae"},{"id":"uganda","name":"uganda"},{"id":"ukraine","name":"ukraine"},{"id":"uruguay","name":"uruguay"},{"id":"usa","name":"usa"},{"id":"uzbekistan","name":"uzbekistan"},{"id":"venezuela","name":"venezuela"},{"id":"vietnam","name":"vietnam"},{"id":"yemen","name":"yemen"},{"id":"zambia","name":"zambia"},{"id":"zimbabwe","name":"zimbabwe"}]';
        $file = arrayto(json_decode($file));
        $data = [];
        foreach ($file as $value) {
            array_push($data, [
                'id' => $value['id'],
                'country' => turkishLang($value['name'])
            ]);
        }
    } elseif ($provider === 'onlinesim') {
        $file = '[{"id":"49","name":"Germany"},{"id":"7","name":"Russia"},{"id":"357","name":"Cyprus"},{"id":"44","name":"United Kingdom"},{"id":"34","name":"Spain"},{"id":"33","name":"France"},{"id":"1","name":"USA"},{"id":"62","name":"Indonesia"},{"id":"63","name":"Philippines"},{"id":"86","name":"China"},{"id":"380","name":"Ukraine"},{"id":"77","name":"Kazakhstan"},{"id":"375","name":"Belorussia"},{"id":"40","name":"Romania"},{"id":"420","name":"Czech"},{"id":"48","name":"Poland"},{"id":"43","name":"Austria"},{"id":"381","name":"Serbia"},{"id":"371","name":"Latvia"},{"id":"372","name":"Estonia"},{"id":"373","name":"Moldova"},{"id":"998","name":"Uzbekistan"},{"id":"967","name":"Yemen"},{"id":"234","name":"Nigeria"},{"id":"509","name":"Haiti"},{"id":"225","name":"Ivory Coast"},{"id":"233","name":"Ghana"},{"id":"213","name":"Algeria"},{"id":"95","name":"Myanmar"},{"id":"27","name":"South Africa"},{"id":"46","name":"Sweden"}]';
        $file = arrayto(json_decode($file));
        $data = [];
        foreach ($file as $value) {
            array_push($data, [
                'id' => $value['id'],
                'country' => turkishLang($value['name'])
            ]);
        }
    } elseif ($provider === 'pvapins') {
        $file = '[{"id":"164:brazil","name":"Brazil"},{"id":"61:colombia","name":"Colombia"},{"id":"59:peru","name":"Peru"},{"id":"58:usa","name":"USA"},{"id":"153:usa2","name":"USA2"},{"id":"60:tunisia","name":"Tunisia"},{"id":"62:uk","name":"UK"},{"id":"63:zambia","name":"Zambia"},{"id":"65:venezuela","name":"Venezuela"},{"id":"66:guatemala","name":"Guatemala"},{"id":"67:south africa","name":"South Africa"},{"id":"68:switzerland","name":"Switzerland"},{"id":"69:botswana","name":"Botswana"},{"id":"70:lesotho","name":"Lesotho"},{"id":"71:malawi","name":"Malawi"},{"id":"72:namibia","name":"Namibia"},{"id":"73:uae","name":"UAE"},{"id":"74:zimbabwe","name":"Zimbabwe"},{"id":"75:mozambique","name":"Mozambique"},{"id":"76:uganda","name":"Uganda"},{"id":"77:tanzania","name":"Tanzania"},{"id":"78:kenya","name":"Kenya"},{"id":"79:djibouti","name":"Djibouti"},{"id":"80:somalia","name":"Somalia"},{"id":"81:ethiopia","name":"Ethiopia"},{"id":"82:sudan","name":"Sudan"},{"id":"83:angola","name":"Angola"},{"id":"84:congo democratic","name":"Congo Democratic"},{"id":"85:congo (republic)","name":"Congo (Republic)"},{"id":"86:cameroon","name":"Cameroon"},{"id":"87:chad","name":"Chad"},{"id":"150:china","name":"China"},{"id":"88:nigeria","name":"Nigeria"},{"id":"89:ghana","name":"Ghana"},{"id":"90:liberia","name":"Liberia"},{"id":"91:benin","name":"Benin"},{"id":"92:togo","name":"Togo"},{"id":"93:niger","name":"Niger"},{"id":"94:burkina faso","name":"Burkina Faso"},{"id":"95:cote d\u2019ivoire","name":"Cote D\u2019Ivoire"},{"id":"96:guinea","name":"Guinea"},{"id":"97:mali","name":"Mali"},{"id":"98:senegal","name":"Senegal"},{"id":"99:gambia","name":"Gambia"},{"id":"100:libya","name":"Libya"},{"id":"101:algeria","name":"Algeria"},{"id":"102:egypt","name":"Egypt"},{"id":"103:papua new guinea","name":"Papua New Guinea"},{"id":"104:thailand","name":"Thailand"},{"id":"105:philippines","name":"Philippines"},{"id":"106:indonesia","name":"Indonesia"},{"id":"107:malaysia","name":"Malaysia"},{"id":"108:maldives","name":"Maldives"},{"id":"109:bangladesh","name":"Bangladesh"},{"id":"110:laos","name":"Laos"},{"id":"111:cambodia","name":"Cambodia"},{"id":"112:viet nam","name":"Viet Nam"},{"id":"113:iran","name":"Iran"},{"id":"114:nepal","name":"Nepal"},{"id":"115:qatar","name":"Qatar"},{"id":"116:bahrain","name":"Bahrain"},{"id":"117:israel","name":"Israel"},{"id":"118:oman","name":"Oman"},{"id":"119:saudi arabia","name":"Saudi Arabia"},{"id":"120:kuwait","name":"Kuwait"},{"id":"121:iraq","name":"Iraq"},{"id":"122:jordan","name":"Jordan"},{"id":"123:myanmar","name":"Myanmar"},{"id":"124:sri lanka","name":"Sri Lanka"},{"id":"125:afghanistan","name":"Afghanistan"},{"id":"126:pakistan","name":"Pakistan"},{"id":"127:india","name":"India"},{"id":"128:bhutan","name":"Bhutan"},{"id":"129:mexico","name":"Mexico"},{"id":"130:turkey","name":"Turkey"},{"id":"131:armenia","name":"Armenia"},{"id":"132:portugal","name":"Portugal"},{"id":"133:germany","name":"Germany"},{"id":"134:poland","name":"Poland"},{"id":"135:moldova","name":"Moldova"},{"id":"136:belarus","name":"Belarus"},{"id":"137:ukraine","name":"Ukraine"},{"id":"138:russian","name":"Russian"},{"id":"139:estonia","name":"Estonia"},{"id":"140:norway","name":"Norway"},{"id":"141:czech republic","name":"Czech Republic"},{"id":"142:romania","name":"Romania"},{"id":"143:hungary","name":"Hungary"},{"id":"144:spain","name":"Spain"},{"id":"145:france","name":"France"},{"id":"146:belgium","name":"Belgium"},{"id":"162:argentina","name":"Argentina"},{"id":"147:netherlands","name":"Netherlands"},{"id":"158:ecuador","name":"Ecuador"},{"id":"148:madagascar","name":"Madagascar"},{"id":"161:nicaragua","name":"Nicaragua"},{"id":"149:taiwan","name":"Taiwan"},{"id":"151:morocco","name":"Morocco"},{"id":"152:east timor","name":"East Timor"},{"id":"154:salvador","name":"Salvador"},{"id":"155:costa rica","name":"Costa Rica"},{"id":"157:uzbekistan","name":"Uzbekistan"},{"id":"159:uk1","name":"UK1"}]';
        $file = arrayto(json_decode($file));
        $data = [];
        foreach ($file as $value) {
            array_push($data, [
                'id' => $value['id'],
                'country' => turkishLang($value['name'])
            ]);
        }
    }
    return $data;

}

function getServices($provider, $country)
{
    $api = getApi();
    $sms_activate = $api->sms_activate;
    $sms_acktiwator = $api->sms_acktiwator;
    $pvapins = $api->pvapins;
    $onlinesim = $api->onlinesim;
    if ($provider === 'smsactivate') {
        $data = [];
        /*
        $url = 'https://sms-activate.ru/stubs/handler_api.php?api_key=' . $sms_activate . '&action=getRentServicesAndCountries&country=' . $country;
        $file = file_get_contents($url);
        if($file == 'BAD_KEY')
            return false;
        $file = arrayto(json_decode($file));
        if (isset($file['services'])) {
        */
            foreach (getSmsActivateServices() as $key => $value) {
                array_push($data, [
                    'id' => $key,
                    'name' => $value
                ]);
            }
        //}
    } elseif ($provider === 'smspva') {
        $data = '[{"id":"opt28","name":"1688.com"},{"id":"opt86","name":"Adidas & Nike"},{"id":"opt46","name":"Airbnb"},{"id":"opt44","name":"Amazon"},{"id":"opt901","name":"Amazon (Incoming call) Voice"},{"id":"opt10","name":"AOL"},{"id":"opt38","name":"Auto.RU"},{"id":"opt59","name":"Avito"},{"id":"opt56","name":"Badoo"},{"id":"opt118","name":"Band.us"},{"id":"opt25","name":"BetFair"},{"id":"opt81","name":"Bolt"},{"id":"opt3","name":"BurgerKing"},{"id":"opt89","name":"Careem"},{"id":"opt39","name":"CDKeys.com"},{"id":"opt76","name":"CityMobil"},{"id":"opt112","name":"CoinBase"},{"id":"opt51","name":"CONTACT"},{"id":"opt26","name":"Craigslist"},{"id":"opt99","name":"Dent"},{"id":"opt92","name":"DiDi"},{"id":"opt45","name":"Discord"},{"id":"opt27","name":"Dodopizza + PapaJohns"},{"id":"opt40","name":"DoorDash"},{"id":"opt32","name":"Drom.RU"},{"id":"opt31","name":"Drug Vokrug"},{"id":"opt2","name":"Facebook"},{"id":"opt43","name":"FastMail"},{"id":"opt6","name":"Fiverr"},{"id":"opt13","name":"Fotostrana"},{"id":"opt78","name":"FullContact"},{"id":"opt68","name":"G2A.COM"},{"id":"opt77","name":"Gameflip"},{"id":"opt35","name":"GetTaxi"},{"id":"opt108","name":"Glovo | Raketa"},{"id":"opt1","name":"GMail, YTube"},{"id":"opt30","name":"GrabTaxi"},{"id":"opt9001","name":"Grailed"},{"id":"opt47","name":"HQ Trivia"},{"id":"opt103","name":"ICard"},{"id":"opt16","name":"Instagram"},{"id":"opt94","name":"JD.com"},{"id":"opt71","name":"KakaoTalk"},{"id":"opt0","name":"Kriptomat.io"},{"id":"opt113","name":"KuCoinPlay"},{"id":"opt115","name":"Kufar"},{"id":"opt60","name":"Lazada"},{"id":"opt37","name":"Line Messenger"},{"id":"opt8","name":"LinkedIn"},{"id":"opt42","name":"LiveScore"},{"id":"opt105","name":"LocalBitcoins"},{"id":"opt114","name":"Locanto.com"},{"id":"opt75","name":"Lyft"},{"id":"opt33","name":"Mail.RU"},{"id":"opt4","name":"Mail.ru Group"},{"id":"opt100","name":"Mamba"},{"id":"opt17","name":"MeetMe"},{"id":"opt96","name":"MiChat"},{"id":"opt110","name":"MiL.k"},{"id":"opt7","name":"MS Office 365"},{"id":"opt15","name":"MS, Bing, HotMail"},{"id":"opt48","name":"MTS Cashback"},{"id":"opt73","name":"Naver"},{"id":"opt116","name":"Neteller"},{"id":"opt101","name":"Netflix"},{"id":"opt5","name":"OD"},{"id":"opt95","name":"OlaCabs"},{"id":"opt70","name":"OLX + goods.ru"},{"id":"opt19","name":"OTHER"},{"id":"opt109","name":"Paddy Power"},{"id":"opt83","name":"PayPal + Ebay"},{"id":"opt84","name":"POF.com"},{"id":"opt97","name":"Post Bank"},{"id":"opt107","name":"Prom.UA"},{"id":"opt57","name":"Proton Mail"},{"id":"opt18","name":"Qiwi"},{"id":"opt53","name":"Rambler"},{"id":"opt111","name":"RSA"},{"id":"opt82","name":"Saicmobility"},{"id":"opt22","name":"SEOsprint.net"},{"id":"opt49","name":"Skout"},{"id":"opt117","name":"Skrill"},{"id":"opt90","name":"Snapchat"},{"id":"opt58","name":"Steam"},{"id":"opt98","name":"Streetbees"},{"id":"opt91","name":"Suomi24"},{"id":"opt55","name":"TAN (micropayment)"},{"id":"opt61","name":"TaoBao"},{"id":"opt74","name":"Taxi Maksim"},{"id":"opt29","name":"Telegram"},{"id":"opt34","name":"Tencent QQ"},{"id":"opt14","name":"The Insiders"},{"id":"opt52","name":"Ticketmaster"},{"id":"opt104","name":"TikTok"},{"id":"opt9","name":"Tinder"},{"id":"opt21","name":"Tinkoff + EasyPay"},{"id":"opt66","name":"Twilio"},{"id":"opt41","name":"Twitter"},{"id":"opt72","name":"Uber"},{"id":"opt85","name":"Venmo"},{"id":"opt11","name":"Viber"},{"id":"opt69","name":"VK"},{"id":"opt24","name":"WebMoney&ENUM"},{"id":"opt67","name":"WeChat"},{"id":"opt54","name":"Weebly"},{"id":"opt80","name":"WESTSTEIN"},{"id":"opt20","name":"WhatsAPP"},{"id":"opt65","name":"Yahoo"},{"id":"opt88","name":"Yalla.live"},{"id":"opt23","name":"Yandex"},{"id":"opt93","name":"Zoho"}]';
        $data = json_decode($data, 1);
    } elseif ($provider === 'smsacktiwator') {
        $url = 'https://sms-acktiwator.ru/api/numbersstatus/' . $sms_acktiwator . '?code=' . $country;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            array_push($data, [
                'fiyat' => $value['cost'],
                'id' => $value['id'],
                'name' => $value['name']
            ]);
        }
    } elseif ($provider === 'fivesim') {
        $url = 'https://5sim.net/v1/guest/products/' . $country . '/any';
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            array_push($data, [
                'id' => $key,
                'name' => $key
            ]);
        }
    } elseif ($provider === 'onlinesim') {
        $url = 'https://onlinesim.ru/api/getNumbersStats.php?apikey=' . $onlinesim . '&country=' . $country;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        if (isset($file['services'])) {
            foreach ($file['services'] as $key => $value) {
                array_push($data, [
                    'id' => $value['slug'],
                    'name' => $value['service']
                ]);
            }
        }
    } elseif ($provider === 'pvapins') {
        $country = explode(':', $country);
        $country = $country[1];
        $url = 'https://api.PVAPins.com/user/api/get_rates.php?customer=' . $pvapins . '&country=' . $country;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            array_push($data, [
                'fiyat' => $value['rate'],
                'id' => $value['app_id'],
                'name' => $value['app']
            ]);
        }
    }
    return $data;
}

function getServicesAll($provider)
{
    $api = getApi();
    $sms_activate = $api->sms_activate;
    $sms_acktiwator = $api->sms_acktiwator;
    $pvapins = $api->pvapins;
    $onlinesim = $api->onlinesim;
    if ($provider === 'smsactivate') {
        $data = [];
        $dataTwo = getSmsActivateServices();
        foreach ($dataTwo as $key => $value) {
            array_push($data, [
                'id' => $key,
                'name' => $value
            ]);
        }
    } elseif ($provider === 'smspva') {
        $data = '[{"id":"opt28","name":"1688.com"},{"id":"opt86","name":"Adidas & Nike"},{"id":"opt46","name":"Airbnb"},{"id":"opt44","name":"Amazon"},{"id":"opt901","name":"Amazon (Incoming call) Voice"},{"id":"opt10","name":"AOL"},{"id":"opt38","name":"Auto.RU"},{"id":"opt59","name":"Avito"},{"id":"opt56","name":"Badoo"},{"id":"opt118","name":"Band.us"},{"id":"opt25","name":"BetFair"},{"id":"opt81","name":"Bolt"},{"id":"opt3","name":"BurgerKing"},{"id":"opt89","name":"Careem"},{"id":"opt39","name":"CDKeys.com"},{"id":"opt76","name":"CityMobil"},{"id":"opt112","name":"CoinBase"},{"id":"opt51","name":"CONTACT"},{"id":"opt26","name":"Craigslist"},{"id":"opt99","name":"Dent"},{"id":"opt92","name":"DiDi"},{"id":"opt45","name":"Discord"},{"id":"opt27","name":"Dodopizza + PapaJohns"},{"id":"opt40","name":"DoorDash"},{"id":"opt32","name":"Drom.RU"},{"id":"opt31","name":"Drug Vokrug"},{"id":"opt2","name":"Facebook"},{"id":"opt43","name":"FastMail"},{"id":"opt6","name":"Fiverr"},{"id":"opt13","name":"Fotostrana"},{"id":"opt78","name":"FullContact"},{"id":"opt68","name":"G2A.COM"},{"id":"opt77","name":"Gameflip"},{"id":"opt35","name":"GetTaxi"},{"id":"opt108","name":"Glovo | Raketa"},{"id":"opt1","name":"GMail, YTube"},{"id":"opt30","name":"GrabTaxi"},{"id":"opt9001","name":"Grailed"},{"id":"opt47","name":"HQ Trivia"},{"id":"opt103","name":"ICard"},{"id":"opt16","name":"Instagram"},{"id":"opt94","name":"JD.com"},{"id":"opt71","name":"KakaoTalk"},{"id":"opt0","name":"Kriptomat.io"},{"id":"opt113","name":"KuCoinPlay"},{"id":"opt115","name":"Kufar"},{"id":"opt60","name":"Lazada"},{"id":"opt37","name":"Line Messenger"},{"id":"opt8","name":"LinkedIn"},{"id":"opt42","name":"LiveScore"},{"id":"opt105","name":"LocalBitcoins"},{"id":"opt114","name":"Locanto.com"},{"id":"opt75","name":"Lyft"},{"id":"opt33","name":"Mail.RU"},{"id":"opt4","name":"Mail.ru Group"},{"id":"opt100","name":"Mamba"},{"id":"opt17","name":"MeetMe"},{"id":"opt96","name":"MiChat"},{"id":"opt110","name":"MiL.k"},{"id":"opt7","name":"MS Office 365"},{"id":"opt15","name":"MS, Bing, HotMail"},{"id":"opt48","name":"MTS Cashback"},{"id":"opt73","name":"Naver"},{"id":"opt116","name":"Neteller"},{"id":"opt101","name":"Netflix"},{"id":"opt5","name":"OD"},{"id":"opt95","name":"OlaCabs"},{"id":"opt70","name":"OLX + goods.ru"},{"id":"opt19","name":"OTHER"},{"id":"opt109","name":"Paddy Power"},{"id":"opt83","name":"PayPal + Ebay"},{"id":"opt84","name":"POF.com"},{"id":"opt97","name":"Post Bank"},{"id":"opt107","name":"Prom.UA"},{"id":"opt57","name":"Proton Mail"},{"id":"opt18","name":"Qiwi"},{"id":"opt53","name":"Rambler"},{"id":"opt111","name":"RSA"},{"id":"opt82","name":"Saicmobility"},{"id":"opt22","name":"SEOsprint.net"},{"id":"opt49","name":"Skout"},{"id":"opt117","name":"Skrill"},{"id":"opt90","name":"Snapchat"},{"id":"opt58","name":"Steam"},{"id":"opt98","name":"Streetbees"},{"id":"opt91","name":"Suomi24"},{"id":"opt55","name":"TAN (micropayment)"},{"id":"opt61","name":"TaoBao"},{"id":"opt74","name":"Taxi Maksim"},{"id":"opt29","name":"Telegram"},{"id":"opt34","name":"Tencent QQ"},{"id":"opt14","name":"The Insiders"},{"id":"opt52","name":"Ticketmaster"},{"id":"opt104","name":"TikTok"},{"id":"opt9","name":"Tinder"},{"id":"opt21","name":"Tinkoff + EasyPay"},{"id":"opt66","name":"Twilio"},{"id":"opt41","name":"Twitter"},{"id":"opt72","name":"Uber"},{"id":"opt85","name":"Venmo"},{"id":"opt11","name":"Viber"},{"id":"opt69","name":"VK"},{"id":"opt24","name":"WebMoney&ENUM"},{"id":"opt67","name":"WeChat"},{"id":"opt54","name":"Weebly"},{"id":"opt80","name":"WESTSTEIN"},{"id":"opt20","name":"WhatsAPP"},{"id":"opt65","name":"Yahoo"},{"id":"opt88","name":"Yalla.live"},{"id":"opt23","name":"Yandex"},{"id":"opt93","name":"Zoho"}]';
        $data = json_decode($data, 1);
    } elseif ($provider === 'smsacktiwator') {
        $url = 'https://sms-acktiwator.ru/api/numbersstatus/' . $sms_acktiwator;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            array_push($data, [
                'id' => $value['id'],
                'name' => $value['name']
            ]);
        }
    } elseif ($provider === 'fivesim') {
        $url = 'https://5sim.net/v1/guest/products/any/any';
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            array_push($data, [
                'id' => $key,
                'name' => $key
            ]);
        }
    } elseif ($provider === 'onlinesim') {
        $url = 'https://onlinesim.ru/api/getNumbersStats.php?apikey=' . $onlinesim;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        if (isset($file['services'])) {
            foreach ($file['services'] as $key => $value) {
                array_push($data, [
                    'id' => $value['slug'],
                    'name' => $value['service']
                ]);
            }
        }
    } elseif ($provider === 'pvapins') {
        $url = 'https://api.PVAPins.com/user/api/get_rates.php?customer=' . $pvapins.'&country=russian';
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            array_push($data, [
                'id' => $value['app_id'],
                'name' => $value['app']
            ]);
        }
    }
    return $data;
}

function getPrice($provider, $country, $service)
{
    $api = getApi();
    $sms_activate = $api->sms_activate;
    $sms_acktiwator = $api->sms_acktiwator;
    $smspva = $api->smspva;
    $pvapins = $api->pvapins;
    $onlinesim = $api->onlinesim;

    if ($provider === 'smsactivate') {
        $url = 'https://sms-activate.ru/stubs/handler_api.php?api_key=' . $sms_activate . '&action=getPrices&service=' . $service . '&country=' . $country;
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        $data = $file[$country][$service]['cost'];
    } elseif ($provider === 'smspva') {
        $url = 'http://smspva.com/priemnik.php?metod=get_service_price&service=' . $service . '&apikey=' . $smspva . '&country=' . $country;
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        $data = $file['price'];
    } elseif ($provider === 'smsacktiwator') {
        $url = 'https://sms-acktiwator.ru/api/numbersstatus/' . $sms_acktiwator . '?code=' . $country;
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            if ($value['id'] == $service)
                $data = $value['cost'];
        }
    } elseif ($provider === 'fivesim') {
        $url = 'https://5sim.net/v1/guest/products/' . $country . '/any';
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            if ($key == $service)
                $data = $value['Price'];
        }
    } elseif ($provider === 'onlinesim') {
        $url = 'https://onlinesim.ru/api/getNumbersStats.php?apikey=' . $onlinesim . '&country=' . $country;
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        if (isset($file['services'])) {
            foreach ($file['services'] as $key => $value) {
                if ($value['slug'] == $service)
                    $data = $value['price'];
            }
        }
        $data = !empty($data) ? $data : 'Belirsiz';
    } elseif ($provider === 'pvapins') {
        $country = explode(':', $country);
        $country = $country[1];
        $url = 'https://api.PVAPins.com/user/api/get_rates.php?customer=' . $pvapins . '&country=' . $country;
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            if ($value['app_id'] == $service)
                $data = $value['rate'];
        }
    } else {
        exit;
    }
    return $data;
}

function getAutoPrice($provider, $country, $service)
{
    $api = getApi();
    $sms_activate = $api->sms_activate;
    $sms_acktiwator = $api->sms_acktiwator;
    $smspva = $api->smspva;
    $pvapins = $api->pvapins;
    $onlinesim = $api->onlinesim;

    if ($provider === 'smsactivate') {
        $url = 'https://sms-activate.ru/stubs/handler_api.php?api_key=' . $sms_activate . '&action=getPrices&service=' . $service . '&country=' . $country;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        $data = $file[$country][$service]['cost'];
    } elseif ($provider === 'smspva') {
        $url = 'http://smspva.com/priemnik.php?metod=get_service_price&service=' . $service . '&apikey=' . $smspva . '&country=' . $country;
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        $data = $file['price'];
    } elseif ($provider === 'smsacktiwator') {
        $url = 'https://sms-acktiwator.ru/api/numbersstatus/' . $sms_acktiwator . '?code=' . $country;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            if ($value['id'] == $service)
                $data = $value['cost'];
        }
    } elseif ($provider === 'fivesim') {
        $url = 'https://5sim.net/v1/guest/products/' . $country . '/any';
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            if ($key == $service)
                $data = $value['Price'];
        }
    } elseif ($provider === 'onlinesim') {
        $url = 'https://onlinesim.ru/api/getNumbersStats.php?apikey=' . $onlinesim . '&country=' . $country;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        if (isset($file['services'])) {
            foreach ($file['services'] as $key => $value) {
                if ($value['id'] == $service)
                    $data = $value['price'];
            }
        }
        $data = !empty($data) ? $data : 'Belirsiz';
    } elseif ($provider === 'pvapins') {
        $country = explode(':', $country);
        $country = $country[1];
        $url = 'https://api.PVAPins.com/user/api/get_rates.php?customer=' . $pvapins . '&country=' . $country;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            if ($value['app_id'] == $service)
                $data = $value['rate'];
        }
    } else {
        exit;
    }
    return $data;
}

function getStock($provider, $country, $service)
{

    $api = getApi();
    $sms_activate = $api->sms_activate;
    $sms_acktiwator = $api->sms_acktiwator;
    $smspva = $api->smspva;
    $pvapins = $api->pvapins;
    $onlinesim = $api->onlinesim;

    if ($provider === 'smsactivate') {
        $url = 'https://sms-activate.ru/stubs/handler_api.php?api_key=' . $sms_activate . '&action=getPrices&service=' . $service . '&country=' . $country;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        $data = $file[$country][$service]['count'];
    } elseif ($provider === 'smspva') {
        $url = 'http://smspva.com/priemnik.php?metod=get_count_new&service=' . $service . '&apikey=' . $smspva . '&country=' . $country;
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        if (isset($file['online']))
            $data = $file['online'];
        else
            $data = 'Belirsiz';
    } elseif ($provider === 'smsacktiwator') {
        $url = 'https://sms-acktiwator.ru/api/numbersstatus/' . $sms_acktiwator . '?code=' . $country;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            if ($value['id'] == $service)
                $data = $value['count'];
        }
    } elseif ($provider === 'fivesim') {
        $url = 'https://5sim.net/v1/guest/products/' . $country . '/any';
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        foreach ($file as $key => $value) {
            if ($key == $service)
                $data = $value['Qty'];
        }
    } elseif ($provider === 'onlinesim') {
        $url = 'https://onlinesim.ru/api/getNumbersStats.php?apikey=' . $onlinesim . '&country=' . $country . '&service=' . $service;
        $data = [];
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        if (isset($file['services'])) {
            foreach ($file['services'] as $key => $value) {
                $data = $value['count'];
            }
        }
        $data = !empty($data) ? $data : rand(0,3000);
    } elseif ($provider === 'pvapins') {
        $data = rand(0,3000);
    } else {
        exit;
    }
    return $data ?? 'Belirsiz';
}

function getNumber($provider, $country, $service, $price, $serviceId)
{

    $api = getApi();
    $sms_activate = $api->sms_activate;
    $sms_acktiwator = $api->sms_acktiwator;
    $smspva = $api->smspva;
    $pvapins = $api->pvapins;
    $onlinesim = $api->onlinesim;
    $fivesim = $api->fivesim;
    if ($provider === 'smsactivate') {
        $url = 'https://sms-activate.ru/stubs/handler_api.php?api_key=' . $sms_activate . '&action=getNumber&service=' . $service . '&country=' . $country;
        $file = file_get_contents($url);
        $data = explode(':', $file);
        $errors = [
            'NO_NUMBERS',
            'NO_BALANCE',
            'BAD_ACTION',
            'BAD_SERVICE',
            'BAD_KEY',
            'BANNED',
            'WRONG_EXCEPTION_PHONE'
        ];
        if (in_array($data[0], $errors)) {
            $data = false;
        } else {
            $numData = [
                'user_id' => Auth::user()->id,
                'number_id' => $data[1],
                'number' => $data[2],
                'price' => $price,
                'provider' => $provider,
                'status' => 'WAIT',
                'service_id' => $serviceId,

            ];
            Num::create($numData);
            eksiBakiye($price);
            $data = $data[2];
        }
    } elseif ($provider === 'smspva') {
        $url = 'http://smspva.com/priemnik.php?metod=get_number&service=' . $service . '&apikey=' . $smspva . '&country=' . $country;
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if ($data['response'] != 1) {
            $data = false;
        } else {
            $numData = [
                'user_id' => Auth::user()->id,
                'number_id' => $data['id'],
                'number' => $data['number'],
                'price' => $price,
                'provider' => $provider,
                'status' => 'WAIT',
                'service_id' => $serviceId
            ];
            Num::create($numData);
            eksiBakiye($price);
            $data = $data['number'];
        }
    } elseif ($provider === 'smsacktiwator') {
        $url = 'https://sms-acktiwator.ru/api/getnumber/' . $sms_acktiwator . '?code=' . $country . '&id=' . $service;
        $data = [];
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if (!isset($data['number'])) {
            $data = false;
        } else {
            $numData = [
                'user_id' => Auth::user()->id,
                'number_id' => $data['id'],
                'number' => $data['number'],
                'price' => $price,
                'provider' => $provider,
                'status' => 'WAIT',
                'service_id' => $serviceId
            ];
            Num::create($numData);
            eksiBakiye($price);
            $data = $data['number'];
        }

    } elseif ($provider === 'fivesim') {
        $url = 'http://api1.5sim.net/stubs/handler_api.php?api_key=' . $fivesim . '&action=getNumber&service=' . $service . '&forward=0&operator=any&country=' . $country;
        $file = file_get_contents($url);

        $data = explode(':', $file);

        if ($data[0] == 'NO_NUMBERS' || $data[0] == 'NO_BALANCE') return $data = false;

        $urls = 'http://api1.5sim.net/stubs/handler_api.php?api_key=' . $fivesim . '&action=setStatus&status=1&forward=0&id='.$data[2];
        file_get_contents($urls);

        $numData = [
            'user_id' => Auth::user()->id,
            'number_id' => $data[1],
            'number' => $data[2],
            'price' => $price,
            'provider' => $provider,
            'service_id' => $serviceId,
            'status' => 'WAIT',
        ];
        Num::create($numData);
        eksiBakiye($price);
        $data = $data[2];
    } elseif ($provider === 'onlinesim') {
        $url = 'https://onlinesim.ru/api/getNum.php?apikey=' . $onlinesim . '&country=' . $country . '&service=' . $service;
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if ($data['response'] != 1) {
            $data = false;
        } else {
            $urlTwo = 'https://onlinesim.ru/api/getState.php?apikey=' . $onlinesim . '&tzid=' . $data['tzid'];
            $fileTwo = file_get_contents($urlTwo);
            $dataTwo = arrayto(json_decode($fileTwo));

            $numData = [
                'user_id' => Auth::user()->id,
                'number_id' => $data['tzid'],
                'number' => $dataTwo[0]['number'],
                'price' => $price,
                'provider' => $provider,
                'service_id' => $serviceId,
                'status' => 'WAIT',
            ];
            Num::create($numData);
            eksiBakiye($price);
            $data = $dataTwo[0]['number'];
        }
    } elseif ($provider === 'pvapins') {
        $url = 'http://api.PVAPins.com/user/api/get_number.php?customer=' . $pvapins . '&app=' . $service . '&country=' . $country;
        $data = file_get_contents($url);
        $errors = [
            'Customer Not Found.',
            'App Not Found.',
            'Country Not Found.',
            'New Numbers registration in progress, please wait or check back later.',
            'Error 102, check back later.',
            'App or Country Not Found.',
        ];
        if (in_array($data, $errors)) {
            $data = false;
        } else {
            $numData = [
                'user_id' => Auth::user()->id,
                'number_id' => $data['tzid'],
                'number' => 'Bekleniyor',
                'price' => $price,
                'provider' => $provider,
                'status' => 'WAIT',
                'service_id' => $serviceId
            ];
            Num::create($numData);
            eksiBakiye($price);
            $data = 'Bekleniyor';
        }
    } else {
        exit;
    }
    return $data ?? 'Belirsiz';
}

function getMessage($provider, $id, $numId, $country, $service, $number)
{
    $api = getApi();
    $sms_activate = $api->sms_activate;
    $sms_acktiwator = $api->sms_acktiwator;
    $smspva = $api->smspva;
    $pvapins = $api->pvapins;
    $onlinesim = $api->onlinesim;
    $fivesim = $api->fivesim;

    if ($provider === 'smsactivate') {
        $url = 'https://sms-activate.ru/stubs/handler_api.php?api_key=' . $sms_activate . '&action=getStatus&id=' . $id;
        $file = file_get_contents($url);
        $answers = [
            'STATUS_WAIT_CODE',
            'STATUS_WAIT_RETRY',
            'STATUS_WAIT_RESEND',
            'STATUS_CANCEL',
        ];
        if ($file == 'STATUS_WAIT_CODE') {
            statusSave($numId, 'WAIT');
            $data = 'WAIT';
        } elseif ($file == 'STATUS_CANCEL' || $file == 'CANCEL') {
            statusSave($numId, 'CANCEL');
            $data = 'CANCEL';
        } elseif (!in_array($file, $answers)) {
            $data = explode(":", $file);
            $data = $data[1];
            statusSave($numId, 'OK', $data);
        } else {
            $data = false;
        }

    } elseif ($provider === 'smspva') {
        $url = 'http://smspva.com/priemnik.php?metod=get_sms&service=' . $service . '&apikey=' . $smspva . '&country=' . $country . '&id=' . $id;
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if ($data['response'] == 2) {
            statusSave($numId, 'WAIT');
            $data = 'WAIT';
        } elseif ($data['response'] == 1) {
            $data = $data['sms'];
            statusSave($numId, 'OK', $data);
        } else {
            $data = 'CANCEL';
            statusSave($numId, 'CANCEL');
        }
    } elseif ($provider === 'smsacktiwator') {
        $url = 'https://sms-acktiwator.ru/api/getlatestcode/' . $sms_acktiwator . '?id=' . $id;
        $data = [];
        $file = file_get_contents($url);
        if (!isset($file) || empty($file)) {
            statusSave($numId, 'WAIT');
            $data = 'WAIT';
        } else {
            $data = $file;
            statusSave($numId, 'OK', $data);
        }

    } elseif ($provider === 'fivesim') {
        $url = 'http://api1.5sim.net/stubs/handler_api.php?api_key='.$fivesim.'&action=getStatus&id='.$id;
        $file = file_get_contents($url);
        $answers = [
            'STATUS_WAIT_CODE',
            'STATUS_WAIT_RETRY',
            'STATUS_WAIT_RESEND',
            'STATUS_CANCEL',
            'NO_ACTIVATION',
            'BAD_KEY',
            'BAD_ACTION',
            'ERROR_SQL',
            'NO_ACTIVATION'
        ];
        if ($file == 'STATUS_WAIT_CODE') {
            statusSave($numId, 'WAIT');
            $data = 'WAIT';
        } elseif ($file == 'STATUS_CANCEL' || $file == 'NO_ACTIVATION') {
            statusSave($numId, 'CANCEL');
            $data = 'CANCEL';
        } elseif (!in_array($file, $answers)) {
            $data = explode(":", $file);
            $data = $data[1];
            statusSave($numId, 'OK', $data);
        } else {
            $data = false;
        }
    } elseif ($provider === 'onlinesim') {
        $url = 'https://onlinesim.ru/api/getState.php?apikey=' . $onlinesim . '&tzid=' . $id;
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if(isset($data[0]))
            $data = $data[0];
        if ($data['response'] == 'TZ_NUM_WAIT') {
            statusSave($numId, 'WAIT');
            $data = 'WAIT';
        } elseif ($data['response'] == 'TZ_NUM_ANSWER') {
            $data = $data['msg'];
            statusSave($numId, 'OK', $data);
        }else{
            statusSave($numId, 'CANCEL');
            $data = 'CANCEL';
        }
    } elseif ($provider === 'pvapins') {
        $url = 'http://api.PVAPins.com/user/api/get_sms.php?customer=' . $pvapins . '&app=' . $service . '&country=' . $country . '&number=' . $number;
        $data = file_get_contents($url);
        $errors = [
            'Customer Not Found.',
            'Number Not Found.',
            'Your balance is expired.',
            'Error 102, check back later.',
        ];
        if ($data == 'You have not received any code yet.') {
            statusSave($numId, 'WAIT');
            $data = 'WAIT';
        } elseif (!in_array($data, $errors)) {
            exit;
        }
    } else {
        exit;
    }
    return $data ?? 'WAIT';
}

function getCancel($provider, $id, $numId, $country, $service, $price, $root = 0)
{
    $api = getApi();
    $sms_activate = $api->sms_activate;
    $sms_acktiwator = $api->sms_acktiwator;
    $smspva = $api->smspva;
    $pvapins = $api->pvapins;
    $onlinesim = $api->onlinesim;
    $fivesim = $api->fivesim;

    if ($provider === 'smsactivate') {
        $url = 'https://sms-activate.ru/stubs/handler_api.php?api_key=' . $sms_activate . '&action=setStatus&status=8&id=' . $id;
        $file = file_get_contents($url);
        if ($file == "ACCESS_CONFIRM_GET" || $file == "ACCESS_CANCEL") {
            $data = true;
            statusSave($numId, 'CANCEL');
            artıBakiye($price, $root);
        }
    } elseif ($provider === 'smspva') {
        $url = 'http://smspva.com/priemnik.php?metod=denial&service=' . $service . '&apikey=' . $smspva . '&country=' . $country . '&id=' . $id;
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if(isset($data[0]))
            $data = $data[0];
        if ($data['response'] == 1) {
            $data = true;
            statusSave($numId, 'CANCEL');
            artıBakiye($price, $root);
        }
    } elseif ($provider === 'smsacktiwator') {
        $url = 'https://sms-acktiwator.ru/api/setstatus/' . $sms_acktiwator . '?id=' . $id . '&status=1';
        $data = [];
        $file = file_get_contents($url);
        if ($file == 1) {
            $data = true;
            statusSave($numId, 'CANCEL');
            artıBakiye($price, $root);
        }

    } elseif ($provider === 'fivesim') {
        $url = 'http://api1.5sim.net/stubs/handler_api.php?api_key=' . $fivesim . '&action=setStatus&status=-1&forward=0&id='.$id;
        $file = file_get_contents($url);
        if ($file == 'ACCESS_CANCEL') {
            $data = true;
            statusSave($numId, 'CANCEL');
            artıBakiye($price, $root);
        }
    } elseif ($provider === 'onlinesim') {
        $url = 'https://onlinesim.ru/api/setOperationOk.php?apikey=' . $onlinesim . '&tzid=' . $id.'&ban=1';
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if(isset($data[0]))
            $data = $data[0];
        if ($data['response'] == 1) {
            $data = true;
            statusSave($numId, 'CANCEL');
            artıBakiye($price, $root);
        }else{
            $data = 0;
        }
    } elseif ($provider === 'pvapins') {
        $data = true;
        statusSave($numId, 'CANCEL');
        artıBakiye($price, $root);
    } else {
        exit;
    }
    return $data ?? false;
}

function getBalance($provider)
{
    $api = getApi();
    $sms_activate = $api->sms_activate;
    $fivesim = $api->fivesim;
    $sms_acktiwator = $api->sms_acktiwator;
    $smspva = $api->smspva;
    $pvapins = $api->pvapins;
    $onlinesim = $api->onlinesim;

    if ($provider === 'smsactivate') {
        $url = 'https://sms-activate.ru/stubs/handler_api.php?api_key=' . $sms_activate . '&action=getBalance';
        $file = file_get_contents($url);
        $data = explode(':', str_replace('ACCESS_BALANCE:', '', $file));
        if ($data[0] != 'BAD_KEY' && $data[0] != 'ERROR_SQL')
            $data = $data[0];
        else
            $data = 0;
    } elseif ($provider === 'smspva') {
        $url = 'http://smspva.com/priemnik.php?metod=get_balance&&apikey=' . $smspva;
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if ($data['response'] == 1) {
            $data = $data['balance'];
        } else
            $data = 'OK';
    } elseif ($provider === 'smsacktiwator') {
        $url = 'https://sms-acktiwator.ru/api/getbalance/' . $sms_acktiwator;
        $file = file_get_contents($url);
        $file = arrayto(json_decode($file));
        if (!is_array($file))
            $data = $file;
        else
            $data = 0;
    } elseif ($provider === 'fivesim') {
        $url = 'http://api2.5sim.net/stubs/handler_api.php?api_key=' . $fivesim . '&action=getBalance';
        $file = file_get_contents($url);
        $data = explode(':', str_replace('ACCESS_BALANCE:', '', $file));
        if ($data[0] != 'NO_KEY' && $data[0] != 'BAD_KEY')
            $data = $data[0];
        else
            $data = 22;
    } elseif ($provider === 'onlinesim') {
        $url = 'https://onlinesim.ru/api/getBalance.php?apikey=' . $onlinesim;
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if ($data['response'] == 1)
            $data = $data['balance'];
        else
            $data = 0;
    } elseif ($provider === 'pvapins') {
        $url = 'https://api.PVAPins.com/user/api/get_balance.php?customer=' . $pvapins;
        $file = file_get_contents($url);
        $data = arrayto(json_decode($file));
        if (isset($data['balance'])) {
            $data = $data['balance'];
        } else {
            $data = 0;
        }
    } else {
        exit;
    }
    return $data ?? false;
}

