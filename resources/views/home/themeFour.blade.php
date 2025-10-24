<!DOCTYPE html>
<html lang="tr">

<head>
    {!! $extra->header !!}
    <title>{{ $settings->title }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Meta Description -->
    <meta name="description" content="{{ $settings->description }}">
    <!-- Meta Keyword -->
    <link rel="shortcut icon" href="{{ $settings->favicon }}" type="image/*">

    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,700" rel="stylesheet">
    <link rel="stylesheet" href="/home/themeFour/fonts/icomoon/style.css">

    <link rel="stylesheet" href="/home/themeFour/css/bootstrap.min.css">
    <link rel="stylesheet" href="/home/themeFour/css/jquery-ui.css">
    <link rel="stylesheet" href="/home/themeFour/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/home/themeFour/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="/home/themeFour/css/owl.theme.default.min.css">

    <link rel="stylesheet" href="/home/themeFour/css/jquery.fancybox.min.css">

    <link rel="stylesheet" href="/home/themeFour/css/bootstrap-datepicker.css">

    <link rel="stylesheet" href="/home/themeFour/fonts/flaticon/font/flaticon.css">

    <link rel="stylesheet" href="/home/themeFour/css/aos.css">

    <link rel="stylesheet" href="/home/themeFour/css/style.css">

</head>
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

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">


<div id="overlayer"></div>
<div class="loader">
    <div class="spinner-border text-primary" role="status">
        <span class="sr-only">Yükleniyor...</span>
    </div>
</div>

<div class="site-wrap" id="anasayfa">

    <div class="site-mobile-menu site-navbar-target">
        <div class="site-mobile-menu-header">
            <div class="site-mobile-menu-close mt-3">
                <span class="icon-close2 js-menu-toggle"></span>
            </div>
        </div>
        <div class="site-mobile-menu-body"></div>
    </div>


    <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner">

        <div class="container">
            <div class="row align-items-center">

                <div class="col-6 col-md-3 col-xl-4  d-block">
                    <h1 class="mb-0 site-logo">
                        <a href="{{ url('') }}" class="text-black h2 mb-0"><img src="{{ $settings->logo }}"
                                                                                width="220" alt="Logo"><span
                                class="text-primary"></span> </a></h1>
                </div>

                <div class="col-12 col-md-9 col-xl-8 main-menu">
                    <nav class="site-navigation position-relative text-right" role="navigation">

                        <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block ml-0 pl-0">
                            <li><a href="#anasayfa" class="nav-link">Anasayfa</a></li>
                            <li><a href="#hizmetimiz" class="nav-link">Hizmetimiz</a></li>
                            <li><a href="#hakkimizda" class="nav-link">Hakkımızda</a></li>
                            <li><a href="#sss" class="nav-link">S.S.S</a></li>
                            @if(!Auth::guest())
                                <li><a href="{{ route('home') }}" class="nav-link">Panel</a></li>
                                <li><a href="{{ route('logout') }}" class="nav-link">Çıkış Yap</a></li>
                            @else
                                <li><a href="{{ route('loginHome') }}" class="nav-link">Giriş Yap</a></li>
                                <li><a href="{{ route('registerHome') }}" class="nav-link">Üye Ol</a></li>
                            @endif
                        </ul>
                    </nav>
                </div>


                <div class="col-6 col-md-9 d-inline-block d-lg-none ml-md-0"><a href="#"
                                                                                class="site-menu-toggle js-menu-toggle text-black float-right"><span
                            class="icon-menu h3"></span></a></div>

            </div>
        </div>

    </header>


    <div class="site-blocks-cover" style="overflow: hidden;">
        <div class="container">
            <div class="row align-items-center justify-content-center">

                <div class="col-md-12" style="position: relative;" data-aos="fade-up" data-aos-delay="200">

                    <img src="/home/themeFour/images/undraw_gift_card_6ekc.svg" width="200" alt="Image"
                         class="img-fluid img-absolute">
                    <div class="row mb-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="col-lg-6 mr-auto">
                            <h1>{{ $settings->title }}</h1><br>
                            <p class="mb-5">
                                Sosyal medya uygulamalarında, mesajlaşma ve mail uygulamalarında, e-ticaret ortamlarında
                                ve bir çok platformda açılan hesapları onaylamak için tek kullanımlık onay mesajı
                                gönderilir.
                                {{ $url }} yurtdışı telefon numarası satışı yaparak SMS onay hizmeti vermektedir.
                            </p>
                            <div>
                                <a href="{{ route('registerHome') }}" class="btn btn-primary mr-2 mb-2">Şimdi Başla</a>
                            </div>
                        </div>


                    </div>

                </div>
            </div>
        </div>
    </div>


    <div class="site-section" id="hizmetimiz">
        <div class="container">
            <div class="row mb-5 justify-content-center text-center" data-aos="fade-up">
                <div class="col-7 text-center  mb-5">
                    <h2 class="section-title">Servislerimiz ve Hizmetimiz</h2>
                </div>
            </div>
            <div class="row align-items-stretch">
                <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up">

                    <div class="unit-4 d-block">
                        <div class="unit-4-icon mb-3">
                            <span class="icon-wrap"><span class="text-primary icon-autorenew"></span></span>
                        </div>
                        <div>
                            <h3>Hızlı!</h3>
                            <p>Alınan numaraya dakikalar içerisinde onay kodu gelmektedir. Onay kodu gelmez ise tek
                                bir tuş ile iptal edebilir ve bakiyenizi geri alabilirsiniz.</p>
                        </div>
                    </div>

                </div>
                <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="100">

                    <div class="unit-4 d-block">
                        <div class="unit-4-icon mb-3">
                            <span class="icon-wrap"><span class="text-primary icon-store_mall_directory"></span></span>
                        </div>
                        <div>
                            <h3>Sınırsız Ödeme Yöntemi!</h3>
                            <p>Bitcoin, Kredi/Banka Kartı, Havale/EFT gibi bir çok ödeme yönteminini içinde kendinize
                                uygun olanı seçin!</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4 mb-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="unit-4 d-block">
                        <div class="unit-4-icon mb-3">
                            <span class="icon-wrap"><span class="text-primary icon-shopping_basket"></span></span>
                        </div>
                        <div>
                            <h3>Servislerimiz</h3>
                            <p>Servislerimiz, stoklarımız ve fiyatlarımız size daha iyi hizmet verebilmek amacı ile
                                sürekli olarak güncellenmekte ve en uygun fiyat ile yayınlanmaktadır.</p>
                        </div>
                    </div>
                </div>
                <div class="feature-big">
                    <div class="container">
                        <div class="row mb-5 site-section">
                            <div class="col-lg-7 text-right" data-aos="fade-right">
                                <img src="/home/themeFour/images/undraw_gift_card_6ekc.svg" width="200" class="img-fluid">
                            </div>
                            <div class="col-lg-5 pl-lg-5 ml-auto">
                                <h2 class="text-black">60+ ülke, 40+ servis ile hizmetinizdeyiz!</h2>
                                <p class="mb-4">
                                    {{ $settings->title }}, SMS onay hizmetini sosyal medya, e-ticaret ve mail
                                    platformlarında
                                    ve daha bir çok platform için alabilirsiniz. Facebook, Twitter, WhatsApp, Amazon,
                                    Viber,
                                    Youtube, Office 360, Discord ve daha birçok servis sitemizde kullanıma hazırdır.
                                    Mobil onay,
                                    uygulamalarda açılan hesapların gizliliğini sağlamak ve platformları çeşitli
                                    saldırılardan
                                    korumak için uygulanan bir parola sistemidir.
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 row mb-5 site-section ">
                            <div class="col-lg-7 order-1 order-lg-2" data-aos="fade-left">
                                <img src="/home/themeFour/images/undraw_metrics_gtu7.svg" alt="Image" width="250"
                                     class="img-fluid">
                            </div>
                            <div class="col-lg-5 pr-lg-5 mr-auto mt-5 order-2 order-lg-1">
                                <h2 class="text-black">Mail Platformlarında</h2>
                                <p class="mb-4">
                                    Mail uygulamalarına giriş yapmak için mobil onay koduna ihtiyacınız varsa {{ $url }}
                                    yanınızda!
                                    Kolay bir şekilde sisteme giriş yapın ve ihtiyacınız olan servisi seçin, işte hepsi
                                    bu kadar.
                                    Ödemeniz bakiyenizden düşecektir. Mail Adresi Olmayan Kaldı Mı? Günümüzde öğrenci
                                    yahut çalışan
                                    olsun yetişkin bir insanın Gmail hesabına ihtiyacı oluyor. Microsoft, Gmail gibi
                                    mail
                                    platformlarında ihtiyacınız olan onay kodunu onaybizden.com sizlere çok hızlı bir
                                    şekilde
                                    ulaştıracaktır. İşleminiz Saniyeler İçinde Yapılır WhatsApp bilgi hattı
                                    karşılaştığınız
                                    problemleri çözmek ve size en iyi hizmeti vermek için bekliyor olacak. SMS onay
                                    hizmeti ve mobil
                                    onay kodu ile ilgili aklınıza takılan soruları sorabilirsiniz. SMS onay kodu
                                    gelmeden isteğinizi
                                    iptal edebilirsiniz.
                                </p>

                            </div>
                        </div>

                        <div class="row mb-5 site-section">
                            <div class="col-lg-7 text-right" data-aos="fade-right">
                                <img src="/home/themeFour/images/i3.svg" alt="Image" width="250" class="img-fluid">
                            </div>
                            <div class="col-lg-5 pl-lg-5 ml-auto mt-md-5">
                                <h2 class="text-black">Sosyal Medya Platformlarında</h2>
                                <p class="mb-4">
                                    Instagram ve Twitter gibi sosyal medya aplikasyonları hayatımızın vazgeçilmez birer
                                    parçası
                                    oldular. Çoğumuz tek hesap değil birden fazla hesap kullanıyoruz. Sahip olduğumuz
                                    işletmelere
                                    reklam amaçlı hesaplar açıyoruz. Onay Kodunuzu Hızlıca Alın Sosyal medya
                                    uygulamalarına kayıt
                                    olurken sizden istenen onay koduna
                                    {{ $url }} ile kolayca sahip olabilirsiniz. Facebook, Twitter, WhatsApp, Telegram,
                                    Viber olmak
                                    üzere yirmiden fazla uygulamada mobil onay kodu alabilirsiniz.
                                    {{ $url }} Uygun Fiyata Mobil Onay Kodu Dilediğiniz sosyal medya uygulamasında
                                    onlarca ülkeden
                                    mobil onay kodunuzu
                                    {{ $url }} ile 10 kuruştan başlayan fiyatlarla sahip olabilirsiniz. Yapmanız gereken
                                    tek şey
                                    işlem servis seçmek ve saniyeler içinde kodunuz ulaşmış olacak. Ödeme otomatik
                                    olarak
                                    bakiyenizden düşecek. Üstelik kod gelmeden iptal edilen servislerden ücret tahsil
                                    edilmez.
                                </p>

                            </div>
                        </div>

                        <div class="mt-5 row mb-5 site-section ">
                            <div class="col-lg-7 order-1 order-lg-2" data-aos="fade-left">
                                <img src="/home/themeFour/images/i5.svg" alt="Image" width="200" class="img-fluid">
                            </div>
                            <div class="col-lg-5 pr-lg-5 mr-auto mt-5 order-2 order-lg-1">
                                <h2 class="text-black">E-Ticaret Platformlarında</h2>
                                <p class="mb-4">
                                    Elektronik ticaret hacmi iyiden iyiye büyürken, gün geçtikçe daha fazla insana hitap
                                    eder hale
                                    geliyor. Haliyle e-ticaret platformlarında açılan hesaplar da artıyor. Bahsi geçen
                                    platformlarda
                                    hesap açmak için ihtiyacınız olan mobil onay kodunu
                                    {{ $url }} sitesinden uygun fiyata temin edebilirsiniz. E-Ticaret
                                    Servisleri {{ $url }}
                                    sitesinde Steam, Uber, PayPal gibi e-ticaret servislerinde kullanılmak üzere mobil
                                    onay kodu
                                    satın alabilirsiniz. Fiyatlar uygundur ve kod saniyeler içinde size ulaşmaktadır.
                                    Kodu almak
                                    için yapmanız gereken işlem sisteme giriş yapmak ve istediğiniz servisi ülkeyle
                                    beraber
                                    seçmektir. Online Destek Hizmetinizde bizlere ulaşarak destek alabilirsiniz.
                                    WhatsApp, Twitter,
                                    Instagram, Youtube ve diğer e-ticaret platformlarında
                                    {{ $url }} sitesinden mobil onay kodu alabilirsiniz.
                                </p>

                            </div>
                        </div>
                    </div>
                </div>


                <div class="site-section bg-light" id="hakkimizda">
                    <div class="container">
                        <div class="row mb-5">
                            <div class="col-12 text-center">
                                <h2 class="section-title mb-3">Hakkımızda</h2>
                            </div>
                        </div>
                        <div class="row mb-5">
                            <div class="col-lg-6" data-aos="fade-right">
                                <img src="/home/themeFour/images/undraw_bookmarks_r6up.svg" alt="Image"
                                     class="img-fluid">
                            </div>
                            <div class="col-lg-5 ml-auto pl-lg-5">
                                <h2 class="text-black mb-4 h3 font-weight-bold">
                                    Neden {{ $settings->title }}?</h2>
                                <p class="mb-4">İşletme politikalarını müşteri memnuniyeti odaklı inşa eden {{ $url }}
                                    anlaşılabilir ara
                                    yüzü ile kolay kullanılır tasarlandı. Herhangi bir problem ile karşılaşmanız
                                    durumunda
                                    WhatsApp iletişim hattıyla ve canlı destek hattıyla bizlere ulaşıp destek
                                    alabilirsiniz.</p>
                                <ul class="ul-check mb-5 list-unstyled success">
                                    <li>İstediğiniz numarayı saniyeler içerisinde alabilir, kullanabilir veya iptal edebilirsiniz.
                                    </li>
                                    <li>Aktarmak istediğiniz bakiye, otomatik olarak hesabınıza geçer. </li>
                                    <li>Onay kodunu dakikalar içerisinde alabilirsiniz.</li>
                                </ul>
                                <p><a href="{{ route('registerHome') }}" class="btn btn-primary">Daha Fazlası İçin</a>
                                </p>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <br><br><br><br>
            <section class="home-faq-section faq-section">
                <div class="container" id="sss">
                    <div class="row justify-content-between">
                        <div class="col-lg-4">
                            <h2>Sıkça Sorulan Sorular</h2>
                            <br>
                            <p>
                                Hakkımızda merak edilen veya akılda kalan soruların cevaplarını burada bulabilirsiniz.
                            </p>
                            <p>
                                Eğer ki aradığınız sorunun cevabını bu kısımda bulamadıysanız, canlı destekten veya
                                Whatsapp destek hattımız üzerinden bizlere ulaşabilirsiniz.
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

        </div>
    </div>
</div>

<div class="footer py-5 text-center">
    {!! $extra->footer !!}

    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <p class="mb-0">
                    <a href="#" class="p-3"><span class="icon-facebook"></span></a>
                    <a href="#" class="p-3"><span class="icon-twitter"></span></a>
                    <a href="#" class="p-3"><span class="icon-instagram"></span></a>
                    <a href="#" class="p-3"><span class="icon-linkedin"></span></a>
                    <a href="#" class="p-3"><span class="icon-pinterest"></span></a>
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <p class="mb-0">
            </div>
        </div>
    </div>
</div>
</div> <!-- .site-wrap -->

<script src="/home/themeFour/js/jquery-3.3.1.min.js"></script>
<script src="/home/themeFour/js/jquery-ui.js"></script>
<script src="/home/themeFour/js/popper.min.js"></script>
<script src="/home/themeFour/js/bootstrap.min.js"></script>
<script src="/home/themeFour/js/owl.carousel.min.js"></script>
<script src="/home/themeFour/js/jquery.countdown.min.js"></script>
<script src="/home/themeFour/js/bootstrap-datepicker.min.js"></script>
<script src="/home/themeFour/js/jquery.easing.1.3.js"></script>
<script src="/home/themeFour/js/aos.js"></script>
<script src="/home/themeFour/js/jquery.fancybox.min.js"></script>
<script src="/home/themeFour/js/jquery.sticky.js"></script>
<script src="/home/themeFour/js/main.js"></script>
<!--====== Main js ======-->

<script src="/home/themeTree/js/main.js"></script>
<script src="/home/themeTwo/js/dopeNav.js"></script>
<script src="/home/themeTwo/js/owl.carousel.min.js"></script>
<script src="/home/themeTwo/js/jquery.counterup.min.js"></script>
<script src="/home/themeTwo/js/main.js"></script>
</body>


</html>
