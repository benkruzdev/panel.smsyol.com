<!DOCTYPE html>
<html lang="tr" class="no-js">

<head>
{!! $extra->header !!}
    <!-- Mobile Specific Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon-->
    <link rel="shortcut icon" href="{{ $settings->favicon }}" type="image/*">
    <!-- Author Meta -->
    <meta name="author" content="">
    <!-- Meta Description -->
    <meta name="description" content="{{ $settings->description }}">
    <!-- Meta Keyword -->
    <!-- meta character set -->
    <meta charset="UTF-8">
    <!-- Site Title -->
    <title>{{ $settings->title }}</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins:400,300,500,600,700" rel="stylesheet">

    <!--
CSS
============================================= -->

    <link rel="stylesheet" href="/home/themeTwo/css/font-awesome.min.css">
    <link rel="stylesheet" href="/home/themeTwo/css/bootstrap.min.css">
    <link rel="stylesheet" href="/home/themeTwo/css/themify-icons.css">
    <link rel="stylesheet" href="/home/themeTwo/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/home/themeTwo/css/style.css">
    <link rel="stylesheet" href="/home/themeTwo/css/responsive.css">

</head>

<body>

<!-- Preloader -->
<div id="loader-wrapper">
    <div id="loader"></div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>

<!-- Start header section -->
<header class="header-area" id="header-area">
    <div class="dope-nav-container breakpoint-off">
        <div class="container">
            <div class="row">
                <!-- dope Menu -->
                <nav class="dope-navbar justify-content-between" id="dopeNav">

                    <!-- Logo -->
                    <a class="nav-brand" href="{{ url('') }}">
                        <img src="{{ $settings->logo }}" alt="Logo" width="180%" height="140%"> </a>
                    </a>

                    <!-- Navbar Toggler -->
                    <div class="dope-navbar-toggler">
                            <span class="navbarToggler">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                    </div>

                    <!-- Menu -->
                    <div class="dope-menu">

                        <!-- close btn -->
                        <div class="dopecloseIcon">
                            <div class="cross-wrap">
                                <span class="top"></span>
                                <span class="bottom"></span>
                            </div>
                        </div>

                        <!-- Nav Start -->
                        <div class="dopenav">
                            <ul id="nav">
                                <li>
                                    <a href="#banner-section">Anasayfa</a>
                                </li>
                                <li>
                                    <a href="#about-section">Hakkımızda</a>
                                </li>
                                <li>
                                    <a href="#sss">S.S.S</a>
                                </li>
                                @if(!Auth::guest())
                                    <li>
                                        <a href="{{ route('home') }}">Panel</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('logout') }}">Çıkış Yap</a>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ route('loginHome') }}">Giriş Yap</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('registerHome') }}">Üye Ol</a>
                                    </li>
                                @endif
                            </ul>

                        </div>
                        <!-- Nav End -->
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
<!-- Start header section -->

<!-- Start banner section -->
<section class="banner-section relative section-gap-full" id="banner-section">
    <div class="overlay overlay-bg"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 banner-left">
                <h1 class="text-uppercase">{{ $settings->title }}</h1>
                <p>Sosyal medya uygulamalarında, mesajlaşma ve mail uygulamalarında, e-ticaret ortamlarında ve bir çok platformda açılan hesapları onaylamak için tek kullanımlık onay mesajı gönderilir.
                    {{ $url }} yurtdışı telefon numarası satışı yaparak SMS onay hizmeti vermektedir.</p>
                <a class="video-btn primary-btn" href="{{ route('registerHome') }}">Üye Ol</a>
            </div>
            <div class="col-md-6 banner-right text-center">
                <img class="img-fluid" src="/home/themeTwo/img/i4.svg" width="230" alt="">
            </div>
        </div>
    </div>
    <div class="wave">
        <svg class="nectar-shape-divider" fill="" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 300"
             preserveAspectRatio="none">
            <path
                d="M 1000 299 l 2 -279 c -155 -36 -310 135 -415 164 c -102.64 28.35 -149 -32 -232 -31 c -80 1 -142 53 -229 80 c -65.54 20.34 -101 15 -126 11.61 v 54.39 z"></path>
            <path
                d="M 1000 286 l 2 -252 c -157 -43 -302 144 -405 178 c -101.11 33.38 -159 -47 -242 -46 c -80 1 -145.09 54.07 -229 87 c -65.21 25.59 -104.07 16.72 -126 10.61 v 22.39 z"></path>
            <path
                d="M 1000 300 l 1 -230.29 c -217 -12.71 -300.47 129.15 -404 156.29 c -103 27 -174 -30 -257 -29 c -80 1 -130.09 37.07 -214 70 c -61.23 24 -108 15.61 -126 10.61 v 22.39 z"></path>
        </svg>
    </div>
</section>
<!-- End banner section -->


<!-- Start about section -->
<section class="about-section section-gap-full relative" id="about-section">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-6 col-md-12 about-left">
                <img class="img-fluid" src="/home/smsdesk.png" width="500" alt="">
            </div>
            <div class="col-lg-5 col-md-7 about-right">
                <h3>Neden {{ $settings->title }}?</h3>
                <h1>Hakkımızda</h1>
                <ul>
                    <li class="d-flex">
                        <div class="icon">
                            <span class="ti-layout-media-center-alt"></span>
                        </div>
                        <div class="details">
                            <h4>Müşteri Odaklı</h4>
                            <p>
                                İşletme politikalarını müşteri memnuniyeti odaklı inşa eden {{ $url }} anlaşılabilir ara
                                yüzü ile kolay kullanılır tasarlandı. Herhangi bir problem ile karşılaşmanız durumunda
                                WhatsApp iletişim hattıyla ve canlı destek hattıyla bizlere ulaşıp destek alabilirsiniz.
                            </p>
                        </div>
                    </li>
                    <li class="d-flex">
                        <div class="icon">
                            <span class="ti-crown"></span>
                        </div>
                        <div class="details">
                            <h4>Yüksek Kalite</h4>
                            <p>
                                Dilediğiniz sosyal medya uygulamasında 80 ülkeden mobil onay kodunuzu {{ $url }} ile 30
                                kuruştan başlayan fiyatlarla sahip olabilirsiniz. Yapmanız gereken tek şey işlem servis
                                seçmek ve saniyeler içinde kodunuz ulaşmış olacak. Ödeme otomatik olarak bakiyenizden
                                düşecek. Üstelik kod gelmeden iptal edilen servislerden ücret tahsil edilmez.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="floating-shapes">
            <span data-parallax='{"x": 150, "y": -20, "rotateZ":500}'>
                <img src="/home/themeTwo/img/shape/fl-shape-1.png" alt="">
            </span>
        <span data-parallax='{"x": 250, "y": 150, "rotateZ":500}'>
                <img src="/home/themeTwo/img/shape/fl-shape-2.png" alt="">
            </span>
        <span data-parallax='{"x": -180, "y": 80, "rotateY":2000}'>
                <img src="/home/themeTwo/img/shape/fl-shape-3.png" alt="">
            </span>
        <span data-parallax='{"x": -20, "y": 180}'>
                <img src="/home/themeTwo/img/shape/fl-shape-4.png" alt="">
            </span>
        <span data-parallax='{"x": 300, "y": 70}'>
                <img src="/home/themeTwo/img/shape/fl-shape-5.png" alt="">
            </span>
        <span data-parallax='{"x": 250, "y": 180, "rotateZ":1500}'>
                <img src="/home/themeTwo/img/shape/fl-shape-6.png" alt="">
            </span>
        <span data-parallax='{"x": 180, "y": 10, "rotateZ":2000}'>
                <img src="/home/themeTwo/img/shape/fl-shape-7.png" alt="">
            </span>
        <span data-parallax='{"x": 60, "y": -100}'>
                <img src="/home/themeTwo/img/shape/fl-shape-9.png" alt="">
            </span>
        <span data-parallax='{"x": -30, "y": 150, "rotateZ":1500}'>
                <img src="/home/themeTwo/img/shape/fl-shape-10.png" alt="">
            </span>
    </div>
</section>
<!-- End about section -->

<!-- Start feature section -->
<section class="feature-section section-gap-full" id="feature-section">
    <div class="container">
        <div class="row align-items-center feature-wrap">
            <div class="col-lg-4 header-left">
                <h1>
                    Aramıza Katıl, Kendi Numaranı Kendin Seç!
                </h1>
                <a class="primary-btn" href="{{ route('registerHome') }}">Üye Ol
                    <span class="ti-arrow-right"></span>
                </a>
            </div>
            <div class="col-lg-8">
                <div class="row features-wrap">
                    <div class="col-md-6">
                        <div class="single-feature relative">
                            <div class="overlay overlay-bg"></div>
                            <span class="ti-palette"></span>
                            <h3>80+ Ülke, Ucuz Fiyat!</h3>
                            <p>
                                {{ $settings->title }} olarak 80+ ülke, 100+ servis ve ucuz fiyatlarımızla müşterilerimizin yanındayız! acebook, Twitter, WhatsApp, Amazon, Viber,
                                Youtube, Office 360, Discord ve daha birçok servis sitemizde kullanıma hazırdır.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="single-feature relative">
                            <div class="overlay overlay-bg"></div>
                            <span class="ti-share"></span>
                            <h3>Sosyal Medyada</h3>
                            <p>
                                {{ $settings->title }}, SMS onay hizmetini sosyal medya, e-ticaret ve mail platformlarında
                                ve daha bir çok platform için alabilirsiniz. Facebook, Twitter, WhatsApp, Amazon, Viber,
                                Youtube, Office 360, Discord ve daha birçok servis sitemizde kullanıma hazırdır.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="single-feature relative">
                            <div class="overlay overlay-bg"></div>
                            <span class="ti-loop"></span>
                            <h3>E-Ticaret Sitelerinde</h3>
                            <p>
                                Elektronik ticaret hacmi iyiden iyiye büyürken, gün geçtikçe daha fazla insana hitap eder hale
                                geliyor. Haliyle e-ticaret platformlarında açılan hesaplar da artıyor. Bahsi geçen platformlarda
                                hesap açmak için ihtiyacınız olan mobil onay kodunu
                                {{ $url }} sitesinden uygun fiyata temin edebilirsiniz.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="single-feature relative">
                            <div class="overlay overlay-bg"></div>
                            <span class="ti-comments"></span>
                            <h3>Mail Platformlarında</h3>
                            <p>
                                Mail uygulamalarına giriş yapmak için mobil onay koduna ihtiyacınız varsa {{ $url }} yanınızda!
                                Kolay bir şekilde sisteme giriş yapın ve ihtiyacınız olan servisi seçin, işte hepsi bu kadar.
                                Ödemeniz bakiyenizden düşecektir.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End feature section -->
<!-- Start explore section -->

<!-- End explore section -->
<!-- Start faq section -->
<section class="home-faq-section faq-section">
    <div class="container" id="sss">
        <div class="row justify-content-between">
            <div class="col-lg-4">
                <h2>Sıkça Sorulan Sorular</h2>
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
<!-- End faq section -->

<!-- Start download section -->
<section class="download-section section-gap-full" id="download-section">
    <div class="container">
        <div class="row download-wrap justify-items-between align-items-center">
            <div class="col-lg-6">
                <h1>Aramıza Katıl, Kendi Numaranı Kendin Seç!</h1>
            </div>
            @if(!Auth::guest())
            <div class="col-lg-6 dload-btn">
                <a href="{{ route('home') }}" class="primary-btn">
                    <span>Panel</span>
                </a>
                <a href="{{ route('logout') }}" class="primary-btn">
                    <span>Çıkış Yap</span>
                </a>
            </div>
            @else
            <div class="col-lg-6 dload-btn">
                <a href="{{ route('loginHome') }}" class="primary-btn">
                    <span>Giriş Yap</span>
                </a>
                <a href="{{ route('registerHome') }}" class="primary-btn">
                    <span>Üye Ol</span>
                </a>
            </div>
            @endif
        </div>
    </div>
</section>
<!-- End download section -->

<!-- Start footer section -->
<footer class="footer-section section-gap-half">
    {!! $extra->footer !!}

    <div class="container">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<center>
        </center>
    </div>
</footer>
<!-- End footer section -->

<div class="scroll-top">
    <i class="ti-angle-up"></i>
</div>

<!--
JS
============================================= -->
<script src="/home/themeTwo/js/vendor/jquery-2.2.4.min.js"></script>
<script src="/home/themeTwo/js/vendor/popper.min.js"></script>
<script src="/home/themeTwo/js/jquery.easing.1.3.js"></script>
<script src="/home/themeTwo/js/vendor/bootstrap.min.js"></script>
<script src="/home/themeTwo/js/jquery.parallax-scroll.js"></script>
<script src="/home/themeTwo/js/dopeNav.js"></script>
<script src="/home/themeTwo/js/owl.carousel.min.js"></script>
<script src="/home/themeTwo/js/waypoints.min.js"></script>
<script src="/home/themeTwo/js/jquery.stellar.min.js"></script>
<script src="/home/themeTwo/js/jquery.counterup.min.js"></script>
<script src="/home/themeTwo/js/main.js"></script>
</body>

</html>
