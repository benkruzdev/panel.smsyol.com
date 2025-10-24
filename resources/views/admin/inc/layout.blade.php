<!DOCTYPE html>
<html lang="tr">
@php $bell = \Illuminate\Support\Facades\DB::table('bells')->where('status', true)->get();         $extra = \Illuminate\Support\Facades\DB::table('extras')->first();
@endphp
<head>
    {!! $extra->header !!}
    <title>@yield('title') - {{ $settings->title }}</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="AdminKit & ZeynelKayhan">
    <script src="/panel/css/scss/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" integrity="sha512-+4zCK9k+qNFUR5X+cKL9EIR+ZOhtIloNl9GIKS57V1MyNsYpYcUrUeQc9vNfzsWfV28IaLL3i96P9sdNyeRssA==" crossorigin="anonymous" />

    <link rel="shortcut icon" href="{{ $settings->favicon }}" type="image/x-icon">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="/panel/js/plugins/dataTables.bootstrap4.min.css" rel="stylesheet">

    <link href="/panel/css/app.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.css"
          integrity="sha512-DIW4FkYTOxjCqRt7oS9BFO+nVOwDL4bzukDyDtMO7crjUZhwpyrWBFroq+IqRe6VnJkTpRAS6nhDvf0w+wHmxg=="
          crossorigin="anonymous"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"
            integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA=="
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <!-- Default theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>
    <!-- Semantic UI theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/semantic.min.css"/>
    <!-- Bootstrap theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/bootstrap.min.css"/>
</head>
<body>
<div class="wrapper">
    <nav id="sidebar" class="sidebar">
        <div class="sidebar-content js-simplebar">
            <a class="sidebar-brand" href="{{ route('admin.home') }}">
                <span class="align-middle"><img src="{{ $settings->logo }}" width="208"/></span>
            </a>

            <ul class="sidebar-nav">
                <li class="sidebar-header">
                    Menü
                </li>

               <li class="sidebar-item {{ is_active('admin.home') }}">
                    <a class="sidebar-link" href="{{ route('admin.home') }}">
                        <i class="align-middle" data-feather="home"></i> <span class="align-middle">Anasayfa</span>
                    </a>
                </li>

                <li class="sidebar-header">
                    Satış Yönetim
                </li>
               <li class="sidebar-item {{ is_active('admin.categories.home') }}">
                    <a class="sidebar-link" href="{{ route('admin.categories.home') }}">
                        <i class="align-middle" data-feather="columns"></i> <span class="align-middle">Kategoriler</span>
                    </a>
                </li>
               <li class="sidebar-item {{ is_active('admin.services.home') }}">
                    <a class="sidebar-link" href="{{ route('admin.services.home') }}">
                        <i class="align-middle" data-feather="plus-circle"></i> <span class="align-middle">Servisler</span>
                    </a>
                </li>

                <li class="sidebar-header">
                    Kullanıcı Yönetim
                </li>
               <li class="sidebar-item {{ is_active('admin.number.home') }}">
                    <a class="sidebar-link" href="{{ route('admin.number.home') }}">
                        <i class="align-middle" data-feather="smartphone"></i> <span
                            class="align-middle">Numaralar</span>
                    </a>
                </li>

                <li class="sidebar-item {{ is_active('admin.user.home') }}">
                    <a class="sidebar-link" href="{{ route('admin.user.home') }}">
                        <i class="align-middle" data-feather="users"></i> <span
                            class="align-middle">Kullanıcı Yönetimi</span>
                    </a>
                </li>

                <li class="sidebar-item {{ is_active('admin.page.other') }}">
                    <a class="sidebar-link" href="{{ route('admin.page.other') }}">
                        <i class="align-middle" data-feather="dollar-sign"></i> <span
                            class="align-middle">Bakiye Hareketleri</span>
                    </a>
                </li>
               <li class="sidebar-item {{ is_active('admin.page.bank') }}">
                    <a class="sidebar-link" href="{{ route('admin.page.bank') }}">
                        <i class="align-middle" data-feather="navigation"></i> <span
                            class="align-middle">Havale/EFT Bildirimleri</span>
                    </a>
                </li>
                <li class="sidebar-header">
                    Duyuru ve Bildirim
                </li>
               <li class="sidebar-item {{ is_active('admin.announcement.home') }}">
                    <a class="sidebar-link" href="{{ route('admin.announcement.home') }}">
                        <i class="align-middle" data-feather="volume-2"></i> <span
                            class="align-middle">Duyuru Yönetimi</span>
                    </a>
                </li>
               <li class="sidebar-item {{ is_active('admin.announcement.bellHome') }}">
                    <a class="sidebar-link" href="{{ route('admin.announcement.bellHome') }}">
                        <i class="align-middle" data-feather="bell"></i> <span
                            class="align-middle">Bildirim Yönetimi</span>
                    </a>
                </li>
               <li class="sidebar-item {{ is_active('admin.announcement.contactHome') }}">
                    <a class="sidebar-link" href="{{ route('admin.announcement.contactHome') }}">
                        <i class="align-middle" data-feather="mail"></i> <span
                            class="align-middle">Mesajlar</span>
                    </a>
                </li>
                <li class="sidebar-item {{ is_active('admin.faq.faqHome') }}">
                    <a class="sidebar-link" href="{{ route('admin.faq.faqHome') }}">
                        <i class="align-middle" data-feather="help-circle"></i> <span class="align-middle">S.S.S</span>
                    </a>
                </li>
                <li class="sidebar-header">
                    Ayarlar
                </li>
               <li class="sidebar-item {{ is_active('admin.settings.home') }}">
                    <a class="sidebar-link" href="{{ route('admin.settings.home') }}">
                        <i class="align-middle" data-feather="sliders"></i> <span
                            class="align-middle">Site Ayarları</span>
                    </a>
                </li>
               <li class="sidebar-item {{ is_active('admin.coupon.home') }}">
                    <a class="sidebar-link" href="{{ route('admin.coupon.home') }}">
                        <i class="align-middle" data-feather="code"></i> <span
                            class="align-middle">Kupon Yönetimi</span>
                    </a>
                </li>
                <li class="sidebar-header">
                    Diğer
                </li>
               <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('home') }}">
                        <i class="align-middle" data-feather="arrow-left"></i> <span class="align-middle">Kullanıcı Paneli</span>
                    </a>
                </li>
               <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('logout') }}">
                        <i class="align-middle" data-feather="log-out"></i> <span class="align-middle">Çıkış Yap</span>
                    </a>
                </li>

            </ul>
        </div>
    </nav>

    <div class="main">
        <nav class="navbar navbar-expand navbar-light navbar-bg">
            <a class="sidebar-toggle d-flex">
                <i class="hamburger align-self-center"></i>
            </a>
            <div class="navbar-collapse collapse">
                <ul class="navbar-nav navbar-align">
                    <li class="nav-item dropdown">
                        <a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-toggle="dropdown">
                            <div class="position-relative">
                                <i class="align-middle" data-feather="bell"></i>

                                <span class="indicator">{{ $bell->count() }}</span>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right py-0" aria-labelledby="alertsDropdown">
                            <div class="dropdown-menu-header">
                                {{ $bell->count() }} Bildirim
                            </div>
                            <div class="list-group">
                            </div>
                            @foreach($bell as $k => $v)
                                <a class="list-group-item">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-2">
                                            <i class="text-danger" data-feather="bell"></i>
                                        </div>
                                        <div class="col-10">
                                            <div class="text-dark">{{ $v->title }}</div>
                                            <div class="text-muted small mt-1">{{ $v->content }}</div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </li>
                    <li class="nav-item dropdown">


                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-toggle="dropdown">
                            <i class="align-middle" data-feather="settings"></i>
                        </a>

                        <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-toggle="dropdown">
                            <img src="/panel/images/user.png" class="avatar img-fluid rounded mr-1" /> <span class="text-dark">{{ Auth::user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="{{ route('home') }}"><i class="align-middle mr-1" data-feather="home"></i> Kullanıcı Paneli</a>
                            <a class="dropdown-item" href="{{ route('auth.profile') }}"><i class="align-middle mr-1" data-feather="user"></i> Profil</a>
                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="{{ route('logout') }}">Çıkış Yap</a>
                        </div>
                    </li>
                </ul>
            </div>

        </nav>

        <main class="content">
            <div class="container-fluid p-0">

                @yield('content')

            </div>
        </main>
        @if(session('error'))
            <script>
                iziToast.error({
                    title: 'Hata!',
                    message: '{{session('error')}}',
                    position: 'topRight'
                });
            </script>
        @elseif(session('success'))
            <script>
                iziToast.success({
                    title: 'Başarılı!',
                    message: '{{session('success')}}',
                    position: 'topRight'
                });
            </script>
        @endif
        @if($errors->any())
            <script>
                iziToast.error({
                    title: 'Hata!',
                    message: '{{$errors->first()}}',
                    position: 'topRight'
                });
            </script>
        @endif
        <script src="/panel/js/plugins/jquery.dataTables.min.js"></script>
        <script src="/panel/js/plugins/dataTables.bootstrap4.min.js"></script>
        <script src="/panel/js/plugins/buttons.bootstrap4.min.js"></script>

        <script>
            $('#tablo').DataTable({
                "language": {
                    "sDecimal": ",",
                    "sEmptyTable": "Veri bulunamadı!",
                    "sInfo": "_TOTAL_ kayıttan _START_ - _END_ arasındaki kayıtlar gösteriliyor",
                    "sInfoEmpty": "Kayıt yok",
                    "sInfoFiltered": "(_MAX_ kayıt içerisinden bulunan)",
                    "sInfoPostFix": "",
                    "sInfoThousands": ".",
                    "sLengthMenu": "Sayfada _MENU_ kayıt göster",
                    "sLoadingRecords": "Yükleniyor...",
                    "sProcessing": "İşleniyor...",
                    "sSearch": "Ara:",
                    "sZeroRecords": "Eşleşen kayıt bulunamadı",
                    "oPaginate": {
                        "sFirst": "İlk",
                        "sLast": "Son",
                        "sNext": "Sonraki",
                        "sPrevious": "Önceki"
                    },
                    "oAria": {
                        "sSortAscending": ": artan sütun sıralamasını aktifleştir",
                        "sSortDescending": ": azalan sütun sıralamasını aktifleştir"
                    },
                    "select": {
                        "rows": {
                            "_": "%d kayıt seçildi",
                            "0": "",
                            "1": "1 kayıt seçildi"
                        }
                    }
                }
            });
        </script>
        <script src="/panel/js/app.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" integrity="sha256-T0Vest3yCU7pafRw9r+settMBX6JkKN06dqBnpQ8d30=" crossorigin="anonymous"></script>


        <footer class="footer">
            {!! $extra->footer !!}
            <div class="container-fluid">
                <div class="row text-muted">
                    <div class="col-6 text-left">
                        <p class="mb-0">
                            <a href="{{ route('admin.home') }}"
                               class="text-muted"><strong>{{ $settings->title }}</strong></a>
                            &copy;
                        </p>
                    </div>
                    <div class="col-6 text-right">
                        <ul class="list-inline">
                            <li class="list-inline-item">
                                <span>SMS PRO <a href="https://wa.me/905399145518" target="_blank">Muhammet Kılıçoğlu Ve MAXKREATİF</a> işbirliği ile geliştirilmiştir.</span>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>
</body>

</html>
