<!doctype html>
<html class="no-js" lang="tr">

<head>
    {!! $extra->header !!}
    <meta charset="utf-8">
    <!--====== Title ======-->
    <title>{{ $settings->title }}</title>

    <meta name="description" content="{{ $settings->description }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    </meta>
    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{ $settings->favicon }}" type="image/*">

    <!--====== Slick CSS ======-->
    <link rel="stylesheet" href="/home/themeTree/css/slick.css">

    <!--====== Font Awesome CSS ======-->
    <link rel="stylesheet" href="/home/themeTree/css/font-awesome.min.css">

    <!--====== Line Icons CSS ======-->
    <link rel="stylesheet" href="/home/themeTree/css/LineIcons.css">

    <!--====== Animate CSS ======-->
    <link rel="stylesheet" href="/home/themeTree/css/animate.css">

    <!--====== Magnific Popup CSS ======-->
    <link rel="stylesheet" href="/home/themeTree/css/magnific-popup.css">

    <!--====== Bootstrap CSS ======-->
    <link rel="stylesheet" href="/home/themeTree/css/bootstrap.min.css">

    <!--====== Default CSS ======-->
    <link rel="stylesheet" href="/home/themeTree/css/default.css">

    <!--====== Style CSS ======-->
    <link rel="stylesheet" href="/home/themeTree/css/style.css">
</head>
<style>
    .accordion>dt>a {
        display: block;
        position: relative;
        color: #222222;
        text-decoration: none;
        padding: 14px 20px;
        border-radius: 3px;
        border: 1px solid #e8e8e8;
    }

    .accordion>dt>a:hover {
        text-decoration: none;
        border-color: #ddd;
        background: #fbfbfb;
    }

    .accordion>dt>a.active {
        color: #fff;
        border-color: #f14836;
        background: #f14836;
        cursor: default;
    }

    .accordion>dt>a.active:after {
        color: #fff !important;
    }

    .accordion>dt>a:after {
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

    .accordion>dt>a.active:after,
    .accordion>dt>a.active:hover:after {
        content: "\f106";
        color: #111;
    }

    .accordion>dt>a:hover:after {
        color: #444;
    }

    .accordion>dd {
        margin-bottom: 10px;
        padding: 10px 20px 20px;
        font-size: 14px;
        line-height: 1.8;
        color: #777;
    }

    .accordion>dt>a,
    .accordion>dt>a:after,
    .toggle>dt>a,
    .toggle>dt>a:after {
        -webkit-transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
        -moz-transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
        -o-transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
        -ms-transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
        transition: all 0.27s cubic-bezier(0, 0, 0.58, 1);
    }

    .accordion>dt>a.active {
        pointer-events: none !important;
        cursor: default !important;
    }
</style>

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
    <div class="navbar-area headroom">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg">
                        <a class="navbar-brand" href="{{ url('') }}">
                            <img src="{{ $settings->logo }}" width="220px" alt="Logo">
                        </a>
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                            <ul id="nav" class="navbar-nav m-auto">
                                <li class="nav-item">
                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                </li>
                                <li class="nav-item">
                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                </li>
                                <li class="nav-item">
                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                </li>
                                <li class="nav-item active">
                                    <a href="#anasayfa">Anasayfa</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#hakkimizda">Hakkımızda </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#servis">Servisler</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#sss">S.S.S</a>
                                </li>
                                @if(!Auth::guest())
                                    <li class="nav-item">
                                        <a href="{{ route('home') }}">Panel</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('logout') }}">Çıkış Yap</a>
                                    </li>
                                @else
                                    <li class="nav-item">
                                        <a href="{{ route('loginHome') }}">Giriş Yap</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('registerHome') }}">Üye Ol</a>
                                    </li>
                                @endif

                            </ul>
                        </div> <!-- navbar collapse -->

                    </nav>
                </div>
                &nbsp;&nbsp;

                </nav> <!-- navbar -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
    </div> <!-- navbar area -->

    <div id="anasayfa" class="header-hero bg_cover d-lg-flex align-items-center" style="background-image: url(/home/themeTree/images/header-hero.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="header-hero-content">
                        <h1 class="hero-title wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s"><b> {{ $settings->title }}<br></b> <span>SMS</span> Onay Hizmeti</h1>
                        <p class="text wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.5s">Sosyal medya uygulamalarında, mesajlaşma ve mail uygulamalarında, e-ticaret ortamlarında ve bir çok platformda açılan hesapları onaylamak için tek kullanımlık onay mesajı gönderilir.
                            {{ $url }} yurtdışı telefon numarası satışı yaparak SMS onay hizmeti vermektedir.</p>
                        <div class="header-singup wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.8s">
                                <a href="{{ route('registerHome') }}" class="main-btn">Üye Ol</a>
                        </div>
                    </div> <!-- header hero content -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
        <div class="header-hero-image d-flex align-items-center wow fadeInRightBig" data-wow-duration="1s" data-wow-delay="1.1s">
            <img align="center" class="text-center" src="/home/themeTree/images/i4.svg" width="200" alt="Hero Image">
        </div> <!-- header hero image -->
    </div> <!-- header hero -->
</header>

<!--====== HEADER PART ENDS ======-->

<!--====== ABOUT PART START ======-->

<section id="hakkimizda" class="about-area pt-115">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="about-title text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
                    <h6 class="welcome">MERHABA</h6>
                    <h3 class="title"><span>Tecrübe, uygun fiyat, güven, otomatik sistem </span> gibi unsuraları göz önünde bulundurarak bizi tercih ettiğiniz için teşekkür ederiz.</h3>
                </div>
            </div>
        </div> <!-- row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="about-image mt-60 wow fadeIn text-center" data-wow-duration="1s" data-wow-delay="0.5s">
                    <img class="text-center" src="/home/smsdesk.png" width="500" alt="about">
                </div> <!-- about image -->
            </div>
        </div> <!-- row -->

    </div> <!-- container -->
</section>

<!--====== ABOUT PART ENDS ======-->

<!--====== OUR SERVICE PART START ======-->

<section id="servis" class="our-services-area pt-115">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8 col-sm-9">
                <div class="section-title text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
                    <h6 class="sub-title">Servislerimiz</h6>
                    <h4 class="title">Öne Çıkan <span>Servislerimiz</span></h4>
                </div> <!-- section title -->
            </div>
        </div> <!-- row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="our-services-tab pt-30">
                    <ul class="nav justify-content-center wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="active" id="business-tab" data-toggle="tab" href="#business" role="tab" aria-controls="business" aria-selected="true">
                                <i class="lni-share"></i> <span>Sosyal Medya</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a id="digital-tab" data-toggle="tab" href="#digital" role="tab" aria-controls="digital" aria-selected="false">
                                <i class="lni lni-cart-full"></i> <span>E-Ticaret <br> Platformları</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a id="market-tab" data-toggle="tab" href="#market" role="tab" aria-controls="market" aria-selected="false">
                                <i class="lni-bubble "></i> <span>Mail <br> Platformları</span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="business" role="tabpanel" aria-labelledby="business-tab">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="our-services-image mt-50">
                                        <img src="/home/themeTree/images/i1.svg" width="230" alt="service" align="center" class="text-center">
                                    </div> <!-- our services image -->
                                </div>
                                <div class="col-lg-6">
                                    <div class="our-services-content mt-45">
                                        <h3 class="services-title">Sosyal Medya <span>Platformlarında</span></h3>
                                        <br>
                                        <p style="font-size: 14px; margin-top: 5px">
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


                                    </div> <!-- our services content -->
                                </div>
                            </div> <!-- row -->
                        </div>

                        <div class="tab-pane fade" id="digital" role="tabpanel" aria-labelledby="digital-tab">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="our-services-image mt-50">
                                        <img src="/home/themeTree/images/i5.svg" width="140" alt="service" align="center" class="text-center">
                                    </div> <!-- our services image -->
                                </div>
                                <div class="col-lg-6">
                                    <div class="our-services-content mt-45">
                                        <h3 class="services-title"> E-Ticaret <span>Platformlarında</span></h3>
                                        <p style="font-size: 14px; margin-top: 5px">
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

                                    </div> <!-- our services content -->
                                </div>
                            </div> <!-- row -->
                        </div>

                        <div class="tab-pane fade" id="market" role="tabpanel" aria-labelledby="market-tab">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="our-services-image mt-50">
                                       <img src="/home/themeTree/images/i6.svg" width="200" alt="service" align="center" class="text-center">
                                    </div> <!-- our services image -->
                                </div>
                                <div class="col-lg-6">
                                    <div class="our-services-content mt-45">
                                        <h3 class="services-title">Mail <span>Platformlarında</span></h3>
                                        <p style="font-size: 14px; margin-top: 5px">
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
                                    </div> <!-- our services content -->
                                </div>
                            </div> <!-- row -->
                        </div>
                    </div> <!-- tab content -->
                </div> <!-- our services tab -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</section>

<!--====== OUR SERVICE PART ENDS ======-->

<!--====== SERVICE PART START ======-->

<section id="service" class="service-area pt-105">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-8">
                <div class="section-title wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
                    <h6 class="sub-title">NEDEN</h6>
                    <h4 class="title">Bizi <span>tercih etmelisiniz?</span></h4>
                </div> <!-- section title -->
            </div>
        </div> <!-- row -->
        <div class="service-wrapper mt-60 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.6s">
            <div class="row no-gutters justify-content-center">
                <div class="col-lg-4 col-md-7">
                    <div class="single-service d-flex">
                        <div class="service-icon">
                            <img src="/home/themeTree/images/service-1.png" alt="Icon">
                        </div>
                        <div class="service-content media-body">
                            <h4 class="service-title"> Sorunsuz, Hızlı, Güvenli</h4>
                            <p class="text">Sorunsuz, hızlı ve güvenli bir şekilde ödeme yapabilir. İstediğiniz ülkeden istediğiniz servisi satın alıp kullanabilirsiniz. Satın Al butonuna tıkladıktan sonra zaman kaybı olmadan numara ve onay kodu ekrana düşer.</p>
                        </div>
                        <div class="shape shape-1">
                            <img src="/home/themeTree/images/shape/shape-1.svg" alt="shape">
                        </div>
                        <div class="shape shape-2">
                            <img src="/home/themeTree/images/shape/shape-2.svg" alt="shape">
                        </div>
                    </div> <!-- single service -->
                </div>
                <div class="col-lg-4 col-md-7">
                    <div class="single-service service-border d-flex">
                        <div class="service-icon">
                            <img src="/home/themeTree/images/service-2.png" alt="Icon">
                        </div>
                        <div class="service-content media-body">
                            <h4 class="service-title">Servisler ve Ülkeler</h4>
                            <p class="text">67 ülke ve 73 servis ile en uygun fiyatlarla sizlere hizmet vermekteyiz. Tüm servislerimizi ve detayları görmek için üye olabilirsiniz.</p>
                        </div>
                        <div class="shape shape-3">
                            <img src="/home/themeTree/images/shape/shape-3.svg" alt="shape">
                        </div>
                    </div> <!-- single service -->
                </div>
                <div class="col-lg-4 col-md-7">
                    <div class="single-service d-flex">
                        <div class="service-icon">
                            <img src="/home/themeTree/images/service-3.png" alt="Icon">
                        </div>
                        <div class="service-content media-body">
                            <h4 class="service-title">Destek Ekibi</h4>
                            <p class="text">Herhangi bir sorun karşısında, 7 gün 24 saat Whatsapp, canlı destek ve destek talebi ile 3 ayrı bölümden bizlere ulaşabilir ve sorununuzu arz edebilirsiniz.</p>
                        </div>
                        <div class="shape shape-4">
                            <img src="/home/themeTree/images/shape/shape-4.svg" alt="shape">
                        </div>
                        <div class="shape shape-5">
                            <img src="/home/themeTree/images/shape/shape-5.svg" alt="shape">
                        </div>
                    </div> <!-- single service -->
                </div>
            </div> <!-- row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="service-btn text-center pt-25 pb-15">
                        <a class="main-btn main-btn-2" href="{{ route('registerHome') }}">Üye Ol</a>
                    </div> <!-- service btn -->
                </div>
            </div> <!-- row -->
        </div> <!-- service wrapper -->
    </div> <!-- container -->
</section>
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
                    Eğer ki aradığınız sorunun cevabını bu kısımda bulamadıysanız, canlı destekten veya Whatsapp destek hattımız üzerinden bizlere ulaşabilirsiniz.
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
<br><br><br><br><br>

<!--====== TESTIMONIAL PART ENDS ======-->



<!--====== CONTACT PART START ======-->


<!--====== CONTACT PART ENDS ======-->

<!--====== FOOTER PART START ======-->

<footer id="footer" class="footer-area bg_cover" style="background-image: url(/home/themeTree/images/footer-bg.jpg)">
    {!! $extra->footer !!}

    <div class="footer-copyright text-center">
    </div>
    </div> <!-- container -->
</footer>

<!--====== FOOTER PART ENDS ======-->

<!--====== BACK TOP TOP PART START ======-->

<a href="#" class="back-to-top"><i class="lni-chevron-up"></i></a>

<!--====== BACK TOP TOP PART ENDS ======-->




<!--====== Jquery js ======-->
<script src="/home/themeTree/js/vendor/jquery-1.12.4.min.js"></script>
<script src="/home/themeTree/js/vendor/modernizr-3.7.1.min.js"></script>

<!--====== Bootstrap js ======-->
<script src="/home/themeTree/js/popper.min.js"></script>
<script src="/home/themeTree/js/bootstrap.min.js"></script>

<!--====== Slick js ======-->
<script src="/home/themeTree/js/slick.min.js"></script>

<!--====== Isotope js ======-->
<script src="/home/themeTree/js/imagesloaded.pkgd.min.js"></script>
<script src="/home/themeTree/js/isotope.pkgd.min.js"></script>

<!--====== Counter Up js ======-->
<script src="/home/themeTree/js/waypoints.min.js"></script>
<script src="/home/themeTree/js/jquery.counterup.min.js"></script>

<!--====== Circles js ======-->
<script src="/home/themeTree/js/circles.min.js"></script>

<!--====== Appear js ======-->
<script src="/home/themeTree/js/jquery.appear.min.js"></script>

<!--====== WOW js ======-->
<script src="/home/themeTree/js/wow.min.js"></script>

<!--====== Headroom js ======-->
<script src="/home/themeTree/js/headroom.min.js"></script>

<!--====== Jquery Nav js ======-->
<script src="/home/themeTree/js/jquery.nav.js"></script>

<!--====== Scroll It js ======-->
<script src="/home/themeTree/js/scrollIt.min.js"></script>

<!--====== Magnific Popup js ======-->
<script src="/home/themeTree/js/jquery.magnific-popup.min.js"></script>

<!--====== Main js ======-->
<script src="/home/themeTree/js/main.js"></script>
<script src="/home/themeTwo/js/vendor/jquery-2.2.4.min.js"></script>
<script src="/home/themeTwo/js/dopeNav.js"></script>
<script src="/home/themeTwo/js/owl.carousel.min.js"></script>
<script src="/home/themeTwo/js/jquery.counterup.min.js"></script>
<script src="/home/themeTwo/js/main.js"></script>
</body>

</html>
