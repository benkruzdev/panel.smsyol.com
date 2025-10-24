<!doctype html>
<html class="no-js" lang="zxx">

<head>
    {!! $extra->header !!}
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $settings->title }}</title>
    <meta name="description" content="{{ $settings->description }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" href="{{ $settings->favicon }}" type="image/*">

    <!-- CSS here -->
    <link rel="stylesheet" href="/home/themeSix/css/bootstrap.min.css">
    <link rel="stylesheet" href="/home/themeSix/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/home/themeSix/css/magnific-popup.css">
    <link rel="stylesheet" href="/home/themeSix/css/font-awesome.min.css">
    <link rel="stylesheet" href="/home/themeSix/css/themify-icons.css">
    <link rel="stylesheet" href="/home/themeSix/css/nice-select.css">
    <link rel="stylesheet" href="/home/themeSix/css/flaticon.css">
    <link rel="stylesheet" href="/home/themeSix/css/gijgo.css">
    <link rel="stylesheet" href="/home/themeSix/css/animate.min.css">
    <link rel="stylesheet" href="/home/themeSix/css/slick.css">
    <link rel="stylesheet" href="/home/themeSix/css/slicknav.css">
    <link rel="stylesheet" href="/home/themeSix/css/style.css">
</head>

<body>
<style>
    .accordion > dt > a {
        display: block;
        position: relative;
        color: #222222;
        text-decoration: none;
        padding: 14px 20px;
        border-radius: 3px;
        border: 1px solid #e8e8e8;
    }

    .accordion > dt > a:hover {
        text-decoration: none;
        border-color: #ddd;
        background: #fbfbfb;
    }

    .accordion > dt > a.active {
        color: #fff;
        border-color: #3F8EF3;
        background: #3F8EF3;
        cursor: default;
    }

    .accordion > dt > a.active:after {
        color: #fff !important;
    }

    .accordion > dt > a:after {
        content: "\f107";
        width: 15px;
        height: 15px;
        margin-top: -8px;
        position: absolute;
        top: 50%;
        right: 10px;
        font-family: 'FontAwesome';
        speak: none;
        font-style: normal;
        font-weight: normal;
        font-variant: normal;
        text-transform: none;
        font-size: 15px;
        line-height: 15px;
        text-align: center;
        color: #999;
        -webkit-font-smoothing: antialiased;
    }

    .accordion > dt > a.active:after,
    .accordion > dt > a.active:hover:after {
        content: "\f106";
        color: #111;
    }

    .accordion > dt > a:hover:after {
        color: #444;
    }

    .accordion > dd {
        margin-bottom: 10px;
        padding: 10px 20px 20px;
        font-size: 14px;
        line-height: 1.8;
        color: #777;
    }

    .accordion > dt > a,
    .accordion > dt > a:after,
    .toggle > dt > a,
    .toggle > dt > a:after {
        -webkit-transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
        -moz-transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
        -o-transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
        -ms-transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
        transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
    }

    .accordion > dt > a.active {
        pointer-events: none !important;
        cursor: default !important;
    }
</style>

<header>
    <div class="header-area ">
        <div id="sticky-header" class="main-header-area">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-2">
                        <div class="logo">
                            <a href="{{ url('') }}">
                                <img src="{{ $settings->logo }}" width="220" alt="Logo">
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-7">
                        <div class="main-menu  d-none d-lg-block">
                            <nav>
                                <ul id="navigation">
                                    <li><a class="active" href="#anasayfa">Anasayfa</a></li>
                                    <li><a href="#hakkimizda">Hakkımızda</a></li>
                                    <li><a href="#hizmetlerimiz">Hizmetlerimiz</a></li>
                                    <li><a href="#sss">S.S.S</a></li>
                                    @if(!Auth::guest())
                                        <li><a href="{{ route('home') }}">Panel</a></li>
                                        <li><a href="{{ route('logout') }}">Çıkış</a></li>
                                    @else
                                        <li><a href="{{ route('loginHome') }}">Giriş Yap</a></li>
                                        <li><a href="{{ route('registerHome') }}">Üye Ol</a></li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</header>
<!-- header-end -->

<!-- slider_area_start -->
<div class="slider_area" id="anasayfa">
    <div class="single_slider  d-flex align-items-center slider_bg_1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-md-6">
                    <div class="slider_text ">
                        <h3 class="wow fadeInDown" data-wow-duration="1s" data-wow-delay=".1s">{{ $settings->title }}
                            <br>
                            <p class="wow fadeInLeft" data-wow-duration="1s" data-wow-delay=".1s">Sosyal medya
                                uygulamalarında, mesajlaşma ve mail uygulamalarında, e-ticaret ortamlarında ve bir çok
                                platformda açılan hesapları onaylamak için tek kullanımlık onay mesajı gönderilir.
                                {{ $url }} yurtdışı telefon numarası satışı yaparak SMS onay hizmeti vermektedir.</p>
                    </div>
                </div>
                <div class="col-xl-5 col-md-6">
                    <div class="phone_thumb wow fadeInDown" data-wow-duration="1.1s" data-wow-delay=".2s">
                        <img src="/home/themeSix/img/ilstrator/i4.svg" alt="" width="370">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- slider_area_end -->
<!-- service_area  -->
<div class="service_area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="section_title text-center  wow fadeInUp" data-wow-duration=".5s" data-wow-delay=".3s">
                    <h3>{{ $settings->title }}</h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-4">
                <div class="single_service text-center wow fadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                    <div class="thumb">
                        <img src="/home/themeSix/img/icon/2.svg" alt="">
                    </div>
                    <h3>Kendi numaranı <br>
                        Kendin seç!</h3>
                </div>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="single_service text-center wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".5s">
                    <div class="thumb">
                        <img src="/home/themeSix/img/icon/1.svg" alt="">
                    </div>
                    <h3>Otomatik sistem ile,<br>
                        Zaman kaybına son!</h3>
                </div>
            </div>
            <div class="col-lg-4 col-md-4">

                <div class="single_service text-center wow fadeInUp " data-wow-duration=".8s" data-wow-delay=".6s">
                    <div class="thumb">
                        <img src="/home/themeSix/img/icon/3.svg" alt="">
                    </div>
                    <h3>Hızlı onay hizmeti,
                        <br>Ucuz fiyat!
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>
<!--/ service_area  -->
<!-- service_area_2  -->
<div class="service_area_2">
    <div class="container">
        <center><img src="/home/themeSix/img/ilstrator/i5.svg" width="150" alt=""></center>
        <div class="service_content_wrap">
            <div class="row">
                <div class="col-lg-4 col-md-4">
                    <div class="single_service  wow fadeInUp" data-wow-duration=".5s" data-wow-delay=".3s">
                        <span>01</span>
                        <h3>Üye ol</h3>
                        <p>Hızlı ve ücretsiz bir şekilde üye olabilir ve işlemlere hız kesmeden devam edebilirsin.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="single_service  wow fadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                        <span>02</span>
                        <h3>Bakiyeni yükle</h3>
                        <p>Kredi/Banka Kartı, Havale/EFT, Bitcoin gibi farklı ödeme yöntemleri ile saniyeler içerisinde
                            bakiyeni yükle!</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4  wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".5s">
                    <div class="single_service">
                        <span>03</span>
                        <h3>Numara Al</h3>
                        <p>Tek bir tuş ile satın alabilir, istersen tek bir tuş ile iptal edebilirsin. Onay kodu
                            saniyeler içerisinde ekrana düşecektir!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--/ service_area_2  -->


<!-- about  -->
<div class="features_area " id="hakkimizda">
    <div class="container">
        <div class="features_main_wrap">
            <div class="row  align-items-center">
                <div class="col-xl-5 col-lg-5 col-md-6">
                    <div class="features_info2">
                        <h3>Hakkımızda</h3>
                        <p>Sosyal medya uygulamalarında, mesajlaşma ve mail uygulamalarında, e-ticaret ortamlarında ve
                            bir çok platformda açılan hesapları onaylamak için tek kullanımlık onay mesajı gönderilir.
                            {{ $url }} yurtdışı telefon numarası satışı yaparak SMS onay hizmeti vermektedir.</p>
                        <div class="about_btn">
                            <a class="boxed-btn4" href="{{ route('registerHome') }}">Üye Ol</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5 offset-xl-1 offset-lg-1 col-md-6 ">
                    <div class="about_draw wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".5s">
                        <img src="/home/themeSix/img/ilstrator_img/draw.png" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="features_main_wrap" id="hizmetlerimiz">
            <div class="row  align-items-center">
                <div class="col-xl-5 col-lg-5 offset-xl-1 offset-lg-1 col-md-6">
                    <div data-wow-duration=".4s" data-wow-delay=".3s">
                        <img src="/home/themeSix/img/ilstrator/i3.svg" width="250" alt="">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6">
                    <div class="features_info">
                        <h3 class="wow fadeInUp" data-wow-duration=".5s" data-wow-delay=".3s">Hizmetlerimiz
                            <p class="wow fadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">{{ $settings->title }},
                                SMS onay hizmetini sosyal medya, e-ticaret ve mail platformlarında
                                ve daha bir çok platform için alabilirsiniz. Facebook, Twitter, WhatsApp, Amazon, Viber,
                                Youtube, Office 360, Discord ve daha birçok servis sitemizde kullanıma hazırdır. Mobil
                                onay,
                                uygulamalarda açılan hesapların gizliliğini sağlamak ve platformları çeşitli
                                saldırılardan
                                korumak için uygulanan bir parola sistemidir.</p>
                            <ul>
                                <li class="wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".5s"> Hızlı ve güvenli
                                    alışveriş.
                                </li>
                                <li class="wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".6s"> Canlı destek ve
                                    WhatsApp destek hattı ile her konuda bizlere danışabilirsiniz.
                                </li>
                                <li class="wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".7s"> En uygun
                                    fiyatlar, en hızlı servisler.
                                </li>
                            </ul>

                            <div class="about_btn wow fadeInUp" data-wow-duration=".10s" data-wow-delay=".8s">
                                <a class="boxed-btn4" href="{{ route('registerHome') }}">Aramıza Katıl</a>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--/ about  -->

<div id="sss"></div>
<!-- accordion_area  -->
<br><br>
<section class="home-faq-section faq-section">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-4">
                <h2>Sıkça Sorulan Sorular</h2>
                <br>
                <p>
                    Hakkımızda merak edilen veya akılda kalan soruların cevaplarını burada bulabilirsiniz.
                </p>
                <p>
                    Eğer ki aradığınız sorunun cevabını bu kısımda bulamadıysanız, canlı destekten veya Whatsapp destek
                    hattımız üzerinden bizlere ulaşabilirsiniz.
                </p>
            </div>
            <div class="col-lg-7">
                <dl class="accordion">
                    @foreach($faq as $k => $v)
                        <dt>
                            <a {!! $loop->first ? 'class="active"' : null  !!} href="javascript:void(0)">{{ $v->question }}</a>
                        </dt>
                        <dd>
                            {{ $v->answer }}
                        </dd>
                    @endforeach
                </dl>
            </div>
        </div>
    </div>
</section>
<br><br><br><br>
<!--/ accordion_area  -->

{!! $extra->footer !!}

<div class="copy-right_text">
    <div class="container">
        <div class="footer_border"></div>
        <div class="row">
            <div class="col-xl-12">
            </div>
        </div>
    </div>
</div>
</footer>
<!--/ footer end  -->

<!-- JS here -->
<script src="/home/themeSix/js/vendor/modernizr-3.5.0.min.js"></script>
<script src="/home/themeSix/js/vendor/jquery-1.12.4.min.js"></script>
<script src="/home/themeSix/js/popper.min.js"></script>
<script src="/home/themeSix/js/bootstrap.min.js"></script>
<script src="/home/themeSix/js/owl.carousel.min.js"></script>
<script src="/home/themeSix/js/isotope.pkgd.min.js"></script>
<script src="/home/themeSix/js/ajax-form.js"></script>
<script src="/home/themeSix/js/waypoints.min.js"></script>
<script src="/home/themeSix/js/jquery.counterup.min.js"></script>
<script src="/home/themeSix/js/imagesloaded.pkgd.min.js"></script>
<script src="/home/themeSix/js/scrollIt.js"></script>
<script src="/home/themeSix/js/jquery.scrollUp.min.js"></script>
<script src="/home/themeSix/js/wow.min.js"></script>
<script src="/home/themeSix/js/nice-select.min.js"></script>
<script src="/home/themeSix/js/jquery.slicknav.min.js"></script>
<script src="/home/themeSix/js/jquery.magnific-popup.min.js"></script>
<script src="/home/themeSix/js/plugins.js"></script>
<script src="/home/themeSix/js/gijgo.min.js"></script>


<script src="/home/themeSix/js/main.js"></script>

<script src="/home/themeTwo/js/dopeNav.js"></script>
<script src="/home/themeTwo/js/owl.carousel.min.js"></script>
<script src="/home/themeTwo/js/jquery.counterup.min.js"></script>
<script src="/home/themeTwo/js/main.js"></script>

</body>

</html>
