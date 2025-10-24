@extends('panel.inc.layout')
@section('title')Anasayfa @endsection

@section('content')
    <style>
        .breaking-news {
            background-color: #33A3F1;
            color: #ffffff;
            border-radius: 10px 10px 10px 10px;
            padding: 5px;
        }

        .media-content {
            padding: 5px;
        }

        .media-content {
            padding: 5px;
        }

        .time {
            color: #33A3F1;
        }

        .news {
            color: #666666;
        }

        .fade-enter-active, .fade-leave-active {
            transition: opacity 1s
        }

        .fade-enter, .fade-leave-to {
            opacity: 0
        }

    </style>
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3><strong>Kullanıcı</strong> Paneli</h3>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div id="appw" class="ticker box">
                    <article class="media">
                        <span class="breaking-news media-left">DUYURU</span>
                        <div class="media-content">
                            <transition name="fade" tag="div" mode="out-in">
                                @foreach($data['announcement'] as $k => $ann)
                                    <a class="news" href="javascript:void(0)" v-if="news[{{$k}}]"
                                       key="{{$k}}">{{ $ann->content }}</a>
                                @endforeach
                            </transition>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Numaralarım</h5>
                        </div>

                        <div class="col-auto">
                            <div class="avatar">
                                <div class="avatar-title rounded-circle bg-primary-light">
                                    <i class="align-middle" data-feather="smartphone"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ $data['number'] }}</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Bakiye</h5>
                        </div>

                        <div class="col-auto">
                            <div class="avatar">
                                <div class="avatar-title rounded-circle bg-primary-light">
                                    <i class="align-middle" data-feather="credit-card"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ Auth::user()->balance }}₺</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Yatırılan Tutar</h5>
                        </div>

                        <div class="col-auto">
                            <div class="avatar">
                                <div class="avatar-title rounded-circle bg-primary-light">
                                    <i class="align-middle" data-feather="mail"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h1 class="display-5 mt-1 mb-3">{{ $data['amount'] }}₺</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">{{ Auth::user()->root ? 'Admin' : 'Kullanıcı' }}</h5>
                        </div>

                        <div class="col-auto">
                            <div class="avatar">
                                <div class="avatar-title rounded-circle bg-primary-light">
                                    <i class="align-middle" data-feather="users"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h1 class="display-5 mt-1 mb-3">{{ Auth::user()->name }}</h1>
                </div>
            </div>
        </div>
    </div>
    <style>
        .hizmet {
            font-size: 20px;
            height: 50px;
            width: 250px;
        }
    </style>
    <div id="appNumber">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3><strong>Numara</strong> Satın Al</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            @foreach($data['categories'] as $val)
                                <button v-on:click="open('{{ $val->id }}')"
                                        style="background-color: {{ $val->color }}; color: #FFFFFF !important; margin-top: 5px; !important;"
                                        class="btn mb-1 hizmet">
                                    <i class="align-middle fab fa-fw fa-{{ $val->logo }}"></i> <span
                                        style="color: #FFFFFF">{{ $val->title }}</span>
                                </button>
                            @endforeach
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <div class="modal fade" id="numberModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Numara Al - @{{ category.title }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body m-3">
                        <div class="form-group">
                            <label class="control-label">Servis</label>
                            <select v-model="service" type="color" name="status" class="form-control">
                                <option value="zero">Lütfen servis seçin!</option>
                                <option v-for="item in data" :value="item.id">@{{ item.title }}</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label">Stok Sayısı</label>
                                <input readonly v-model="stock" type="text" name="stock" class="form-control">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label">Ücret</label>
                                <span v-for="items in data">
                                        <input readonly v-if="items.id == service" :value="items.amount + 'TL'"
                                               type="text" name="stock" class="form-control">
                                </span>
                                <input readonly v-if="service == 'zero'" type="text" value="Lütfen servis seçin."
                                       name="stock" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kapat</button>
                        <button v-on:click="getNumber()" type="button" class="btn btn-primary">Satın Al</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        var appNumber = new Vue({
            el: '#appNumber',
            data: {
                data: [],
                category: [],
                stock: null,
                service: 'zero'
            },
            methods: {
                open(id) {
                    Swal.fire({
                        title: 'Yükleniyor..',
                        allowOutsideClick: false,
                        closeClick: false
                    })
                    Swal.showLoading()
                    this.data = []
                    this.category = []
                    this.stock = 'Lütfen servis seçin.'
                    this.service = 'zero'
                    axios.post('{{route('number.getInfo')}}', {id: id})
                        .then(function (response) {
                            appNumber.data = response.data.service;
                            appNumber.category = response.data.category;
                        })
                        .finally(() => {
                            Swal.close()
                            $("#numberModal").modal()
                        });
                },
                getNumber() {
                    Swal.fire({
                        title: 'Yükleniyor..',
                        allowOutsideClick: false,
                        closeClick: false
                    })
                    Swal.showLoading()

                    axios.post('{{route('number.getNumber')}}', {val: this.service})
                        .then(function (response) {
                            if (response.data != 'Bir sorun oluştu, lütfen başka servis deneyin.') {
                                iziToast.success({
                                    title: 'Sonuç:',
                                    message: response.data,
                                    position: 'topRight'
                                });
                                setInterval(function(){ location.replace("{{ route('number.myNumber') }}") }, 1000);
                            } else {
                                iziToast.error({
                                    title: 'Hata!',
                                    message: response.data,
                                    position: 'topRight'
                                });
                            }
                        })
                        .finally(() => {
                            Swal.close()
                        });
                }
            },
            watch: {
                service: function (val) {
                    if (val != 'zero') {
                        this.stock = 'Yükleniyor..'
                        axios.post('{{route('number.getStock')}}', {val: val})
                            .then(function (response) {
                                appNumber.stock = response.data
                            })
                            .finally(() => {
                                Swal.close()
                                $("#numberModal").modal()
                            });
                    }
                }
            }
        })
    </script>
    <script>
        const apps = new Vue({
            el: '#appw',
            data: {
                tickerLocation: 0,
                news: [
                    @foreach($data['announcement'] as $ann) {{ $loop->first ? 'true,' : 'false,'}} @endforeach
                ]
            },
            created: function () {
                setInterval(this.updateTicker, 5000);
            },
            methods: {
                updateTicker: function () {
                    var removed = this.news.pop();
                    this.news.unshift(removed);
                }
            }
        });
    </script>
@endsection
