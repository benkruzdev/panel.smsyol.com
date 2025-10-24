@extends('admin.inc.layout')
@section('title')Anasayfa @endsection

@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.22.2/apexcharts.min.js"
            integrity="sha512-MaTc94UwSWnpm+S76wtgEHwUsQa3P8ed8iqgCmVHJMxfrDdF0/+2Ji/T7wAE4UZqIEapiG+g9kPaKZ6bMJtuPg=="
            crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.22.2/apexcharts.min.css"
          integrity="sha512-H6KANMpZQKsK9c09UqdcQv02JTiZ/hMVwxkcbDLrp125CR884wwEdnWDm+Yuo6tihuC/cizLYWAjMZi0xAfGig=="
          crossorigin="anonymous"/>
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3><strong>Admin</strong> Paneli</h3>
        </div>
    </div><hr>
    <div class="row">
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Alınan Numara Sayısı</h5>
                        </div>

                        <div class="col-auto">
                            <div class="avatar">
                                <div class="avatar-title rounded-circle bg-primary-light">
                                    <i class="align-middle" data-feather="smartphone"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ $data['numbers'] }}</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Toplam Kullanıcı Bakiyesi</h5>
                        </div>

                        <div class="col-auto">
                            <div class="avatar">
                                <div class="avatar-title rounded-circle bg-primary-light">
                                    <i class="align-middle" data-feather="credit-card"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ $data['balanceUser'] }}₺</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Toplam Kazanç</h5>
                        </div>

                        <div class="col-auto">
                            <div class="avatar">
                                <div class="avatar-title rounded-circle bg-primary-light">
                                    <i class="align-middle" data-feather="plus-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ $data['sumPayment'] }}₺</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Toplam Kullanıcı Sayısı</h5>
                        </div>

                        <div class="col-auto">
                            <div class="avatar">
                                <div class="avatar-title rounded-circle bg-primary-light">
                                    <i class="align-middle" data-feather="users"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ $data['user'] }}</h1>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2 col-xl-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">5sim.net</h5>
                        </div>

                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ number_format($data['fivesim'], 1) }}₽</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-2 col-xl-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Sms-Acktiwator.ru</h5>
                        </div>

                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ number_format($data['smsacktiwator'], 1) }}₽</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-2 col-xl-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Sms-Activate.ru</h5>
                        </div>

                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ $data['smsactivate'] }}₽</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-2 col-xl-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Smspva.com</h5>
                        </div>

                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ number_format($data['smspva'], 1) }}$</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-2 col-xl-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Pvapins.com</h5>
                        </div>

                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ number_format($data['pvapins'], 1) }}$</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-2 col-xl-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Onlinesim.ru</h5>
                        </div>
                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ number_format($data['onlinesim'], 1) }}₽</h1>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Haftalık Kazanç İstatistiği</h5>
                    <h6 class="card-subtitle text-muted">Bu bölümden bulunuduğumuz haftaya ait kazanç istatistiğini
                        detaylı bir şekilde inceleyebilirsiniz.</h6>
                </div>
                <div class="card-body">
                    <div class="chart w-100">
                        <div id="weekly"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Haftalık Numara İstatistiği</h5>
                    <h6 class="card-subtitle text-muted">Bu bölümden bulunuduğumuz haftaya ait satın alınan numara
                        istatistiğini detaylı bir şekilde inceleyebilirsiniz.</h6>
                </div>
                <div class="card-body">
                    <div class="chart w-100">
                        <div id="numberStat"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Aylık Kazanç İstatistiği</h5>
                    <h6 class="card-subtitle text-muted">Bu bölümden bulunduğumuz yıla ait kazanç istatistiğini detaylı
                        bir şekilde inceleyebilirsiniz.</h6>
                </div>
                <div class="card-body">
                    <div class="chart w-100">
                        <div id="monthly"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Aylık Numara İstatistiği</h5>
                    <h6 class="card-subtitle text-muted">Bu bölümden bulunduğumuz yıla ait satın alınan numara
                        istatistiğini detaylı bir şekilde inceleyebilirsiniz.</h6>
                </div>
                <div class="card-body">
                    <div class="chart w-100">
                        <div id="monthlyStat"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card flex-fill">
                <div class="card-header">
                    <h5 class="card-title mb-0">Üye Olan Son Kullanıcılar</h5>
                </div>
                <table class="table table-hover my-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>İsim Soyisim</th>
                        <th>E-Posta</th>
                        <th>Bakiye</th>
                        <th>Üyelik Tarihi</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data['users'] as $k => $v)
                        <tr>
                            <td> {{ $k + 1 }} </td>
                            <td> {{ $v->name }} (ID: {{$v->id}}) </td>
                            <td> {{ $v->email }} </td>
                            <td> {{ $v->balance }}TL </td>
                            <td> {{ date('d.m.Y H:i', strtotime($v->created_at))  }} </td>
                            <td class="table-action">
                                <a href="{{ route('admin.user.detail', [\Illuminate\Support\Str::slug($v->name, '-'), $v->id]) }}">
                                    <i class="align-middle" data-feather="eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Column chart
            var options = {
                chart: {
                    height: 350,
                    type: "bar",
                    fontFamily: 'Inter',
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: "30%",
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ["transparent"]
                },
                series: [{
                    name: "Kazanç",
                    data: [@foreach($data['weekly'] as $weekly) {{ $weekly }} {{ !$loop->last ? ',' : null }} @endforeach ]
                }],
                xaxis: {
                    categories: ["Pazartesi", "Salı", "Çarşamba", "Perşembe", "Cuma", "Cumartesi", "Pazar"],
                },
                fill: {
                    colors: ["#00ff6c"],
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return " " + val + " TL"
                        }
                    }
                }
            }
            var chart = new ApexCharts(
                document.querySelector("#weekly"),
                options
            );
            chart.render();
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Column chart
            var options = {
                chart: {
                    height: 350,
                    type: "bar",
                    fontFamily: 'Inter'
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: "30%",
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ["transparent"]
                },
                series: [{
                    name: "Alınan Numara",
                    data: [@foreach($data['weeklyNumber'] as $weeklyNumber) {{ $weeklyNumber }} {{ !$loop->last ? ',' : null }} @endforeach]
                }],
                xaxis: {
                    categories: ["Pazartesi", "Salı", "Çarşamba", "Perşembe", "Cuma", "Cumartesi", "Pazar"],
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return " " + val + " ADET"
                        }
                    }
                }
            }
            var chartTwo = new ApexCharts(
                document.querySelector("#numberStat"),
                options
            );
            chartTwo.render();
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Column chart
            var options = {
                chart: {
                    height: 350,
                    type: "bar",
                    fontFamily: 'Inter'
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: "30%",
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ["transparent"]
                },
                series: [{
                    name: "Kazanç",
                    data: [@foreach($data['monthly'] as $monthly) {{ $monthly }} {{ !$loop->last ? ',' : null }} @endforeach ]
                }],
                xaxis: {
                    categories: ["Ocak", "Şubat", "Mart", "Nisan", "Mayıs", "Haziran", "Temmuz", "Ağustos", "Eylül", "Ekim", "Kasım", "Aralık"],
                },
                fill: {
                    colors: ["#00ff6c"],
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return " " + val + " TL"
                        }
                    }
                }
            }
            var chart = new ApexCharts(
                document.querySelector("#monthly"),
                options
            );
            chart.render();
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Column chart
            var options = {
                chart: {
                    height: 350,
                    type: "bar",
                    fontFamily: 'Inter'
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: "30%",
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ["transparent"]
                },
                series: [{
                    name: "Alınan Numara",
                    data: [@foreach($data['monthlyNumber'] as $monthlyNumber) {{ $monthlyNumber }} {{ !$loop->last ? ',' : null }} @endforeach]
                }],
                xaxis: {
                    categories: ["Ocak", "Şubat", "Mart", "Nisan", "Mayıs", "Haziran", "Temmuz", "Ağustos", "Eylül", "Ekim", "Kasım", "Aralık"],
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return " " + val + " ADET"
                        }
                    }
                }
            }
            var chartTwo = new ApexCharts(
                document.querySelector("#monthlyStat"),
                options
            );
            chartTwo.render();
        });
    </script>
@endsection
