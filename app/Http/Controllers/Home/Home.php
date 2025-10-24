<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Home extends Controller
{
    public function home(){
        $extra = DB::table('extras')->first();

        $url = explode('/',url('')); $url = $url[2];
        $faq = DB::table('faqs')->where('status', true)->get();
        $theme = DB::table('settings')->select('theme')->first();
        $theme = $theme->theme;
        $arr = [
          1 => 'themeOne',
          2 => 'themeTwo',
          3 => 'themeTree',
          4 => 'themeFour',
          5 => 'themeFive',
          6 => 'themeSix',
        ];
        $theme = $arr[$theme];
        $theme = 'home.'.$theme;
        return view($theme, compact('url', 'faq', 'extra'));
    }
}
