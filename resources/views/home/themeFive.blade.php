<!doctype html>
<html class="no-js" lang="tr">

<head>
    {!! $extra->header !!}
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $settings->title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings->description }}">
    <link rel="shortcut icon" href="{{ $settings->favicon }}" type="image/*">
    <link rel="stylesheet" href="/home/themeFive//css/bootstrap.min.css">
    <link rel="stylesheet" href="/home/themeFive//css/owl.carousel.min.css">
    <link rel="stylesheet" href="/home/themeFive//css/magnific-popup.css">
    <link rel="stylesheet" href="/home/themeFive//css/font-awesome.min.css">
    <link rel="stylesheet" href="/home/themeFive//css/themify-icons.css">
    <link rel="stylesheet" href="/home/themeFive//css/nice-select.css">
    <link rel="stylesheet" href="/home/themeFive//css/flaticon.css">
    <link rel="stylesheet" href="/home/themeFive//css/gijgo.css">
    <link rel="stylesheet" href="/home/themeFive//css/animate.min.css">
    <link rel="stylesheet" href="/home/themeFive//css/slick.css">
    <link rel="stylesheet" href="/home/themeFive//css/slicknav.css">
    <link rel="stylesheet" href="/home/themeFive//css/style.css">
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
                                    <li><a href="#anasayfa">Anasayfa</a></li>
                                    <li><a href="#hakkimizda">Hakkımızda</a></li>
                                    <li><a href="#servisler">Servislerimiz</a></li>
                                    <li><a href="#sss">S.S.S</a></li>
                                    @if(!Auth::guest())
                                        <li><a href="{{ route('home') }}">Panel</a></li>
                                        <li><a href="{{ route('logout') }}">Çıkış Yap</a></li>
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

<div class="shap_big_2 d-none d-lg-block">
    <img src="/home/themeFive//img/ilstrator/body_shap_2.png" alt="">
</div>
<!-- slider_area_start -->
<div class="slider_area" id="anasayfa">
    <div class="shap_img_1 d-none d-lg-block">
        <img src="/home/themeFive//img/ilstrator/body_shap_1.png" alt="">
    </div>
    <div class="poly_img">
        <img src="/home/themeFive//img/ilstrator/poly.png" alt="">
    </div>
    <div class="single_slider  d-flex align-items-center slider_bg_1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-10 offset-xl-1">
                    <div class="slider_text text-center">
                        <div class="text">
                            <h3>
                                {{ $settings->title }}
                            </h3>
                            <p> Sosyal medya uygulamalarında, mesajlaşma ve mail uygulamalarında, e-ticaret ortamlarında ve bir çok platformda açılan hesapları onaylamak için tek kullanımlık onay mesajı gönderilir.
                                {{ $url }} yurtdışı telefon numarası satışı yaparak SMS onay hizmeti vermektedir.
                            <p><br>
                                <a class="boxed-btn3" href="{{ route('registerHome') }}">Üye Ol</a>
                        </div>
                        <div class="d-none d-sm-none d-md-block text-center">
                            <img class="" src="/home/smsdesk.png" width="450" alt="">
                        </div>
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
            <div class="col-xl-4 col-md-4">
                <div class="single_service text-center">
                    <div class="icon">
                        <img src="/home/themeFive//img/svg_icon/seo_1.svg" alt="">
                    </div>
                    <h3>Neden Biz?</h3>
                    <p>Müşteri memnuniyetinin önemini kavramış bir şekilde, en iyi fiyatlarla hizmet etmeye
                        çalışmaktayız. Sistemimiz sürekli olarak güncellenmekte ve sizin talep ettiğiniz unsurlar göz
                        önünde bulundurulmaktadır. Whatsapp hattımız, canlı destek hattımız ve mail ile bizlere çok
                        kolay bir şekilde ulaşabilirsiniz.</p>
                </div>
            </div>
            <div class="col-xl-4 col-md-4">
                <div class="single_service text-center">
                    <div class="icon">
                        <img src="/home/themeFive//img/svg_icon/seo_2.svg" alt="">
                    </div>
                    <h3>Hizmetlerimiz</h3>
                    <p>{{ $settings->title }}, SMS onay hizmetini sosyal medya, e-ticaret ve mail platformlarında
                        ve daha bir çok platform için alabilirsiniz. Facebook, Twitter, WhatsApp, Amazon, Viber,
                        Youtube, Office 360, Discord ve daha birçok servis sitemizde kullanıma hazırdır. Mobil onay,
                        uygulamalarda açılan hesapların gizliliğini sağlamak ve platformları çeşitli saldırılardan
                        korumak için uygulanan bir parola sistemidir.</p>

                </div>
            </div>
            <div class="col-xl-4 col-md-4">
                <div class="single_service text-center">
                    <div class="icon">
                        <img src="/home/themeFive//img/svg_icon/seo_3.svg" alt="">
                    </div>
                    <h3>{{ $settings->title }}</h3>
                    <p>İşletme politikalarını müşteri memnuniyeti odaklı inşa eden {{ $url }} anlaşılabilir ara
                        yüzü ile kolay kullanılır tasarlandı. Herhangi bir problem ile karşılaşmanız durumunda
                        WhatsApp iletişim hattıyla ve canlı destek hattıyla bizlere ulaşıp destek alabilirsiniz.</p><br>
                </div>
            </div>
        </div>

    </div>
</div>
<!--/ service_area  -->

<!-- compapy_info  -->
<div class="compapy_info" id="hakkimizda">
    <div class="container">
        <div class="row">
            <div class="col-xl-5 col-md-5">
                <div class="man_thumb">
                    <img src="/home/themeFive//img/ilstrator/man.png" alt="">
                </div>
            </div>
            <div class="col-xl-7 col-md-7">
                <div class="company_info">
                    <h3>Hakkımızda</h3>
                    <p>Sosyal medya uygulamalarında, mesajlaşma ve mail uygulamalarında, e-ticaret ortamlarında ve bir çok platformda açılan hesapları onaylamak için tek kullanımlık onay mesajı gönderilir.
                        {{ $url }} yurtdışı telefon numarası satışı yaparak SMS onay hizmeti vermektedir.</p>

                    <a href="{{ route('registerHome') }}" class="boxed-btn3">Aramıza Katıl!</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!--/ compapy_info  -->

<!-- case_study_area  -->
<div class="case_study_area case_bg_1" id="servisler">
    <div class="patrn_1 d-none d-lg-block">
        <img src="/home/themeFive//img/pattern/patrn_1.png" alt="">
    </div>
    <div class="patrn_2 d-none d-lg-block">
        <img src="/home/themeFive//img/pattern/patrn.png" alt="">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="section_title text-center mb-95 white_text">
                    <h3>Öne Çıkan Servislerimiz</h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="case_active owl-carousel">
                    <div class="single_study text-center">
                        <div class="subheading">
                            <h4><a href="{{ route('registerHome') }}">WhatsApp</a></h4>
                            <p>60 kuruştan başlayan fiyatlarla!</p>
                        </div>
                    </div>
                    <div class="single_study text-center">
                        <div class="subheading">
                            <h4><a href="{{ route('registerHome') }}">Instagram</a></h4>
                            <p>30 kuruştan başlayan fiyatlarla!</p>
                        </div>
                    </div>
                    <div class="single_study text-center">
                        <div class="subheading">
                            <h4><a href="{{ route('registerHome') }}">Facebook</a></h4>
                            <p>40 kuruştan başlayan fiyatlarla!</p>
                        </div>
                    </div>
                    <div class="single_study text-center">
                        <div class="subheading">
                            <h4><a href="{{ route('registerHome') }}">Discord</a></h4>
                            <p>20 kuruştan başlayan fiyatlarla!</p>
                        </div>
                    </div>
                    <div class="single_study text-center">
                        <div class="subheading">
                            <h4><a href="{{ route('registerHome') }}">Google | Youtube | GMail</a></h4>
                            <p>80 kuruştan başlayan fiyatlarla!</p>
                        </div>
                    </div>
                    <div class="single_study text-center">
                        <div class="subheading">
                            <h4><a href="{{ route('registerHome') }}">Snapchat</a></h4>
                            <p>35 kuruştan başlayan fiyatlarla!</p>
                        </div>
                    </div>
                    <div class="single_study text-center">
                        <div class="subheading">
                            <h4><a href="{{ route('registerHome') }}">Daha fazlası!</a></h4>
                            <p>45+ Servisimiz, 65+ ülke ile hizmetinizdeyiz!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--/ case_study_area  -->
<div id="sss"></div>
<!-- accordion_area  -->
<br><br><br><br>
<section class="home-faq-section faq-section" style="margin-bottom: 100px">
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
<!--/ accordion_area  -->

<footer class="footer">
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

<!-- JS here -->
<script src="/home/themeFive//js/vendor/modernizr-3.5.0.min.js"></script>
<script src="/home/themeFive//js/vendor/jquery-1.12.4.min.js"></script>
<script src="/home/themeFive//js/popper.min.js"></script>
<script src="/home/themeFive//js/bootstrap.min.js"></script>
<script src="/home/themeFive//js/owl.carousel.min.js"></script>
<script src="/home/themeFive//js/isotope.pkgd.min.js"></script>
<script src="/home/themeFive//js/ajax-form.js"></script>
<script src="/home/themeFive//js/waypoints.min.js"></script>
<script src="/home/themeFive//js/jquery.counterup.min.js"></script>
<script src="/home/themeFive//js/imagesloaded.pkgd.min.js"></script>
<script src="/home/themeFive//js/scrollIt.js"></script>
<script src="/home/themeFive//js/jquery.scrollUp.min.js"></script>
<script src="/home/themeFive//js/wow.min.js"></script>
<script src="/home/themeFive//js/nice-select.min.js"></script>
<script src="/home/themeFive//js/jquery.slicknav.min.js"></script>
<script src="/home/themeFive//js/jquery.magnific-popup.min.js"></script>
<script src="/home/themeFive//js/plugins.js"></script>
<script src="/home/themeFive//js/gijgo.min.js"></script>


<script src="/home/themeFive//js/main.js"></script>

<!--====== Main js ======-->
<script src="/home/themeTwo/js/dopeNav.js"></script>
<script src="/home/themeTwo/js/owl.carousel.min.js"></script>
<script src="/home/themeTwo/js/jquery.counterup.min.js"></script>
<script src="/home/themeTwo/js/main.js"></script>

</body>

</html>
