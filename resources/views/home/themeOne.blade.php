<!doctype html>
<html class="no-js" lang="tr">
<head>
    {!! $extra->header !!}
    <meta charset="utf-8">
    <!--====== Title ======-->
    <title>{{ $settings->title }}</title>

    <meta name="description" content="{{ $settings->description }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{ $settings->favicon }}" type="image/*">

    <script src="/home/themeOne/js/vendor/modernizr-2.8.3.min.js"></script>
    <!--====== Animate CSS ======-->
    <link rel="stylesheet" href="/home/themeOne/assets/css/animate.css">

    <!--====== Line Icons CSS ======-->
    <link rel="stylesheet" href="/home/themeOne/assets/css/LineIcons.css">

    <!--====== Font Awesome CSS ======-->
    <link rel="stylesheet" href="/home/themeOne/assets/css/font-awesome.min.css">

    <!--====== Bootstrap CSS ======-->
    <link rel="stylesheet" href="/home/themeOne/assets/css/bootstrap.min.css">

    <!--====== Default CSS ======-->
    <link rel="stylesheet" href="/home/themeOne/assets/css/default.css">

    <!--====== Style CSS ======-->
    <link rel="stylesheet" href="/home/themeOne/assets/css/style.css">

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
            border-color: #4A6DF9;
            background: #4A6DF9;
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

</head>

<body>

<!--====== PRELOADER PART START ======-->

<div class="preloader">
    <div class="loader">
        <div class="ytp-spinner">
            <div class="ytp-spinner-container">
                <div class="ytp-spinner-rotator">
                    <div class="ytp-spinner-left">
                        <div class="ytp-spinner-circle"></div>
                    </div>
                    <div class="ytp-spinner-right">
                        <div class="ytp-spinner-circle"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--====== PRELOADER PART ENDS ======-->

<!--====== HEADER PART START ======-->

<header class="header-area">
    <div class="navbar-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg">
                        <a href="{{ url('') }}">
                            <img src="{{ $settings->logo }}" alt="Logo" width="40%" height="40%">
                        </a>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                            <ul id="nav" class="navbar-nav ml-auto">
                                <li class="nav-item active">
                                    <a class="page-scroll" href="#anasayfa">Anasayfa</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#hakkimizda">Hakkımızda</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#hizmetlerimiz">Hizmetlerimiz</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#sss">S.S.S</a>
                                </li>

                            </ul>
                        </div> <!-- navbar collapse -->
                        @if(!Auth::guest())
                            <div class="navbar-btn d-none d-sm-inline-block">
                                <a class="main-btn" data-scroll-nav="0" href="{{ route('home') }}">Panel</a>
                            </div>&nbsp&nbsp&nbsp&nbsp
                            <div class="navbar-btn d-none d-sm-inline-block">
                                <a class="main-btn" data-scroll-nav="0" href="{{ route('logout') }}">Çıkış Yap</a>
                            </div>
                        @else
                            <div class="navbar-btn d-none d-sm-inline-block">
                                <a class="main-btn" data-scroll-nav="0" href="{{ route('registerHome') }}">Üye Ol</a>
                            </div>&nbsp&nbsp&nbsp&nbsp
                            <div class="navbar-btn d-none d-sm-inline-block">
                                <a class="main-btn" data-scroll-nav="0" href="{{ route('loginHome') }}">Giriş Yap</a>
                            </div>
                        @endif

                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div id="anasayfa" class="header-hero bg_cover"
         style="background-image: url(/home/themeOne/assets/images/banner-bg.svg)">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="header-hero-content text-center">
                        <h3 class="header-sub-title wow fadeInUp" data-wow-duration="1.3s"
                            data-wow-delay="0.2s">{{ $settings->title }}</h3>
                        <h2 class="header-title wow fadeInUp" data-wow-duration="1.3s" data-wow-delay="0.5s">Mobil Onay
                            Hizmeti</h2>
                        <p class="text wow fadeInUp" data-wow-duration="1.3s"
                           data-wow-delay="0.8s">
                            Sosyal medya uygulamalarında, mesajlaşma ve mail uygulamalarında, e-ticaret ortamlarında ve bir çok platformda açılan hesapları onaylamak için tek kullanımlık onay mesajı gönderilir.
                            {{ $url }} yurtdışı telefon numarası satışı yaparak SMS onay hizmeti vermektedir.
                        </p>
                        <a href="{{ route('registerHome') }}" rel="nofollow"
                           class="main-btn wow fadeInUp" data-wow-duration="1.3s" data-wow-delay="1.1s">Üye Ol</a>
                        <a href="{{ route('loginHome') }}" rel="nofollow"
                           class="main-btn wow fadeInUp" data-wow-duration="1.3s" data-wow-delay="1.1s">Giriş Yap</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-hero-image text-center wow fadeIn" data-wow-duration="1.3s"
                         data-wow-delay="1.4s">
                        <img src="/home/smsdesk.png">
                    </div>
                </div>
            </div>
        </div>
        <div id="particles-1" class="particles"></div>
    </div>
</header>

<section id="hakkimizda" class="services-area pt-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="section-title text-center pb-40">
                    <div class="line m-auto"></div>
                    <h3 class="title"><span>Neden {{ $settings->title }}?</span></h3>
                </div> <!-- section title -->
            </div>
        </div> <!-- row -->
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-7 col-sm-8">
                <div class="single-services text-center mt-30 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
                    <div class="services-icon">
                        <img class="shape" src="/home/themeOne/assets/images/services-shape.svg" alt="shape">
                        <img class="shape-1" src="/home/themeOne/assets/images/services-shape-1.svg" alt="shape">
                        <i class="lni-baloon"></i>
                    </div>
                    <div class="services-content mt-30">
                        <h4 class="services-title">{{ $settings->title }}</h4>
                        <p class="text">
                            İşletme politikalarını müşteri memnuniyeti odaklı inşa eden {{ $url }} anlaşılabilir ara
                            yüzü ile kolay kullanılır tasarlandı. Herhangi bir problem ile karşılaşmanız durumunda
                            WhatsApp iletişim hattıyla ve canlı destek hattıyla bizlere ulaşıp destek alabilirsiniz.
                        </p>
                        <br><a href="{{ route('registerHome') }}">Üye Ol</a>
                    </div>
                </div> <!-- single services -->
            </div>
            <div class="col-lg-4 col-md-7 col-sm-8">
                <div class="single-services text-center mt-30 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                    <div class="services-icon">
                        <img class="shape" src="/home/themeOne/assets/images/services-shape.svg" alt="shape">
                        <img class="shape-1" src="/home/themeOne/assets/images/services-shape-2.svg" alt="shape">
                        <i class="lni-cog"></i>
                    </div>
                    <div class="services-content mt-30">
                        <h4 class="services-title"><a href="#">SMS Onayın Önemi?</a></h4>
                        <p class="text">
                            {{ $settings->title }}, SMS onay hizmetini sosyal medya, e-ticaret ve mail platformlarında
                            ve daha bir çok platform için alabilirsiniz. Facebook, Twitter, WhatsApp, Amazon, Viber,
                            Youtube, Office 360, Discord ve daha birçok servis sitemizde kullanıma hazırdır. Mobil onay,
                            uygulamalarda açılan hesapların gizliliğini sağlamak ve platformları çeşitli saldırılardan
                            korumak için uygulanan bir parola sistemidir.
                        </p>
                    </div>
                </div> <!-- single services -->
            </div>
            <div class="col-lg-4 col-md-7 col-sm-8">
                <div class="single-services text-center mt-30 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.8s">
                    <div class="services-icon">
                        <img class="shape" src="/home/themeOne/assets/images/services-shape.svg" alt="shape">
                        <img class="shape-1" src="/home/themeOne/assets/images/services-shape-3.svg" alt="shape">
                        <i class="lni-bolt-alt"></i>
                    </div>
                    <div class="services-content mt-30">
                        <h4 class="services-title"><a href="#">Hizmetimiz</a></h4>
                        <p class="text">
                            Dilediğiniz sosyal medya uygulamasında 80 ülkeden mobil onay kodunuzu {{ $url }} ile 30
                            kuruştan başlayan fiyatlarla sahip olabilirsiniz. Yapmanız gereken tek şey işlem servis
                            seçmek ve saniyeler içinde kodunuz ulaşmış olacak. Ödeme otomatik olarak bakiyenizden
                            düşecek. Üstelik kod gelmeden iptal edilen servislerden ücret tahsil edilmez.
                        </p>
                    </div>
                </div> <!-- single services -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</section>

<!--====== SERVICES PART ENDS ======-->

<!--====== ABOUT PART START ======-->

<section id="hizmetlerimiz" class="about-area pt-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-content mt-50 wow fadeInLeftBig" data-wow-duration="1s" data-wow-delay="0.5s">
                    <div class="section-title">
                        <div class="line"></div>
                        <h3 class="title">Sosyal Medya <span>Platformlarında</span></h3>
                    </div> <!-- section title -->
                    <p class="text">
                        Instagram ve Twitter gibi sosyal medya aplikasyonları hayatımızın vazgeçilmez birer parçası
                        oldular. Çoğumuz tek hesap değil birden fazla hesap kullanıyoruz. Sahip olduğumuz işletmelere
                        reklam amaçlı hesaplar açıyoruz. Onay Kodunuzu Hızlıca Alın Sosyal medya uygulamalarına kayıt
                        olurken sizden istenen onay koduna
                        {{ $url }} ile kolayca sahip olabilirsiniz. Facebook, Twitter, WhatsApp, Telegram, Viber olmak
                        üzere yirmiden fazla uygulamada mobil onay kodu alabilirsiniz.
                        {{ $url }} Uygun Fiyata Mobil Onay Kodu Dilediğiniz sosyal medya uygulamasında onlarca ülkeden
                        mobil onay kodunuzu
                        {{ $url }} ile 10 kuruştan başlayan fiyatlarla sahip olabilirsiniz. Yapmanız gereken tek şey
                        işlem servis seçmek ve saniyeler içinde kodunuz ulaşmış olacak. Ödeme otomatik olarak
                        bakiyenizden düşecek. Üstelik kod gelmeden iptal edilen servislerden ücret tahsil edilmez.
                    </p>
                </div> <!-- about content -->
            </div>
            <div class="col-lg-6">
                <div class="about-image text-center mt-50 wow fadeInRightBig" data-wow-duration="1s"
                     data-wow-delay="0.5s">
                    <img src="/home/themeOne/assets/images/about1.svg" alt="about">
                </div> <!-- about image -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
    <div class="about-shape-1">
        <img src="/home/themeOne/assets/images/about-shape-1.svg" alt="shape">
    </div>
</section>

<!--====== ABOUT PART ENDS ======-->

<!--====== ABOUT PART START ======-->

<section class="about-area pt-70">
    <div class="about-shape-2">
        <img src="/home/themeOne/assets/images/about-shape-2.svg" alt="shape">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6 order-lg-last">
                <div class="about-content mt-50 wow fadeInLeftBig" data-wow-duration="1s" data-wow-delay="0.5s">
                    <div class="section-title">
                        <div class="line"></div>
                        <h3 class="title">E-Ticaret<span> Platformlarında</span></h3>
                    </div> <!-- section title -->
                    <p class="text">
                        Elektronik ticaret hacmi iyiden iyiye büyürken, gün geçtikçe daha fazla insana hitap eder hale
                        geliyor. Haliyle e-ticaret platformlarında açılan hesaplar da artıyor. Bahsi geçen platformlarda
                        hesap açmak için ihtiyacınız olan mobil onay kodunu
                        {{ $url }} sitesinden uygun fiyata temin edebilirsiniz. E-Ticaret Servisleri {{ $url }}
                        sitesinde Steam, Uber, PayPal gibi e-ticaret servislerinde kullanılmak üzere mobil onay kodu
                        satın alabilirsiniz. Fiyatlar uygundur ve kod saniyeler içinde size ulaşmaktadır. Kodu almak
                        için yapmanız gereken işlem sisteme giriş yapmak ve istediğiniz servisi ülkeyle beraber
                        seçmektir. Online Destek Hizmetinizde bizlere ulaşarak destek alabilirsiniz. WhatsApp, Twitter,
                        Instagram, Youtube ve diğer e-ticaret platformlarında
                        {{ $url }} sitesinden mobil onay kodu alabilirsiniz.
                    </p>
                </div> <!-- about content -->
            </div>
            <div class="col-lg-6 order-lg-first">
                <div class="about-image text-center mt-50 wow fadeInRightBig" data-wow-duration="1s"
                     data-wow-delay="0.5s">
                    <img src="/home/themeOne/assets/images/about2.svg" alt="about">
                </div> <!-- about image -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</section>


<!--====== ABOUT PART START ======-->

<section class="about-area pt-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-content mt-50 wow fadeInLeftBig" data-wow-duration="1s" data-wow-delay="0.5s">
                    <div class="section-title">
                        <div class="line"></div>
                        <h3 class="title"><span>Mail</span> Platformlarında</h3>
                    </div> <!-- section title -->
                    <p class="text">
                        Mail uygulamalarına giriş yapmak için mobil onay koduna ihtiyacınız varsa {{ $url }} yanınızda!
                        Kolay bir şekilde sisteme giriş yapın ve ihtiyacınız olan servisi seçin, işte hepsi bu kadar.
                        Ödemeniz bakiyenizden düşecektir. Mail Adresi Olmayan Kaldı Mı? Günümüzde öğrenci yahut çalışan
                        olsun yetişkin bir insanın Gmail hesabına ihtiyacı oluyor. Microsoft, Gmail gibi mail
                        platformlarında ihtiyacınız olan onay kodunu onaybizden.com sizlere çok hızlı bir şekilde
                        ulaştıracaktır. İşleminiz Saniyeler İçinde Yapılır WhatsApp bilgi hattı karşılaştığınız
                        problemleri çözmek ve size en iyi hizmeti vermek için bekliyor olacak. SMS onay hizmeti ve mobil
                        onay kodu ile ilgili aklınıza takılan soruları sorabilirsiniz. SMS onay kodu gelmeden isteğinizi
                        iptal edebilirsiniz.
                    </p>
                </div> <!-- about content -->
            </div>
            <div class="col-lg-6">
                <div class="about-image text-center mt-50 wow fadeInRightBig" data-wow-duration="1s"
                     data-wow-delay="0.5s">
                    <img src="/home/themeOne/assets/images/about3.svg" alt="about">
                </div> <!-- about image -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
    <div class="about-shape-1">
        <img src="/home/themeOne/assets/images/about-shape-1.svg" alt="shape">
    </div>
</section>


<!--====== ABOUT PART ENDS ======-->
<br><br><br>
<section class="home-faq-section faq-section">
    <div class="container" id="sss">
        <div class="row justify-content-between">
            <div class="col-lg-4">
                <h2>Sıkça Sorulan Sorular</h2>
                <br><br>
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

<!--====== ABOUT PART ENDS ======-->


<!--====== FOOTER PART START ======-->

<footer id="footer" class="footer-area pt-120">
    {!! $extra->footer !!}
    <div class="container">
        <div class="subscribe-area wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
            <div class="row">
                <div class="col-lg-6">
                    <div class="subscribe-content mt-45">
                        <h2 class="subscribe-title">Sende aramıza katıl, <span>kendi numaranı seç!</span></h2>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="subscribe-form mt-50">
                        <form action="{{ route('registerHome') }}">
                            <input type="text" placeholder="E-Posta">
                            <button class="main-btn">Üye Ol</button>
                        </form>
                    </div>
                </div>
            </div> <!-- row -->
        </div> <!-- subscribe area -->

        <div class="footer-copyright">
            <div class="row">
                <div class="col-lg-12">
                    <div class="copyright d-sm-flex justify-content-between">
                        <div class="copyright-content">
                        </div> <!-- copyright content -->
                    </div> <!-- copyright -->
                </div>
            </div> <!-- row -->
        </div> <!-- footer copyright -->
    </div> <!-- container -->
    <div id="particles-2"></div>
</footer>

<!--====== FOOTER PART ENDS ======-->

<!--====== BACK TOP TOP PART START ======-->

<a href="#" class="back-to-top"><i class="lni-chevron-up"></i></a>

<!--====== BACK TOP TOP PART ENDS ======-->

<!--====== PART START ======-->

<!--
<section class="">
    <div class="container">
        <div class="row">
            <div class="col-lg-"></div>
        </div>
    </div>
</section>
-->

<!--====== PART ENDS ======-->


<script src="/home/themeTwo/js/vendor/jquery-2.2.4.min.js"></script>
<script src="/home/themeTwo/js/dopeNav.js"></script>
<script src="/home/themeTwo/js/owl.carousel.min.js"></script>
<script src="/home/themeTwo/js/jquery.counterup.min.js"></script>
<script src="/home/themeTwo/js/main.js"></script>

<!--====== Jquery js ======-->
<script src="/home/themeOne/assets/js/vendor/modernizr-3.7.1.min.js"></script>

<!--====== Bootstrap js ======-->
<script src="/home/themeOne/assets/js/popper.min.js"></script>
<script src="/home/themeOne/assets/js/bootstrap.min.js"></script>

<!--====== Plugins js ======-->
<script src="/home/themeOne/assets/js/plugins.js"></script>


<!--====== Scrolling Nav js ======-->
<script src="/home/themeOne/assets/js/jquery.easing.min.js"></script>
<script src="/home/themeOne/assets/js/scrolling-nav.js"></script>

<!--====== wow js ======-->
<script src="/home/themeOne/assets/js/wow.min.js"></script>

<!--====== Particles js ======-->
<script src="/home/themeOne/assets/js/particles.min.js"></script>

<!--====== Main js ======-->
<script src="/home/themeOne/assets/js/main.js"></script>
</body>

</html>
