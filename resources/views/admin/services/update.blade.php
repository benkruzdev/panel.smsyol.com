@extends('admin.inc.layout')
@section('title')Servis Düzenle | {{ $service->title }} @endsection
@section('content')
    <h1 class="h3 mb-3">Servis Düzenle | {{ $service->title }}</h1>

    <div class="card">
        <div class="card-body">
            <form id="app">
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="inputEmail4">Servis Başlığı</label>
                        <input type="text" class="form-control" id="inputEmail4" name="title"
                               placeholder="Servis Başlığı" v-model="title">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="inputPassword4">Servis Ücreti</label>
                        <input type="number" step="any" class="form-control" id="inputPassword4" name="pamount"
                               placeholder="Servis Ücreti" v-model="pamount">
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="inputAddress">Kategori</label>
                        <select v-model="category_id" class="form-control" name="category_id">
                            <option value="000">Lütfen kategori seçin.</option>
                            @foreach($category as $val)
                                <option value="{{ $val->id }}">{{ $val->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="inputAddress">Cron Bazlı Otomatik Fiyatlandırma </label>
                        <select v-model="auto_price" class="form-control" name="category_id">
                            <option value="1">Aktif</option>
                            <option value="0">Pasif</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="inputAddress2">Sağlayıcı</label>
                        <select v-model="provider" class="form-control" name="provider">
                            <option value="smsactivate">SMS-Activate.ru</option>
                            <option value="pvapins">Pvapins.com</option>
                            <option value="fivesim">5sim.net</option>
                            <option value="onlinesim">Onlinesim.ru</option>
                            <option value="smsacktiwator">SMS-Acktiwator.ru</option>
                            <option value="smspva">Smspva.com</option>
                        </select>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="inputAddress2">Ülke</label>
                        <select v-model="country" class="form-control" name="country">
                            <option value="000">Lütfen ülke seçin!</option>
                            <option v-for="item in provider_country" :value="item.id">@{{ item.country }}</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="inputAddress2">Servis</label>
                        <select v-model="service" class="form-control" name="provider_service">
                            <option value="000">Lütfen servis seçin!</option>
                            <option v-for="items in providers" :value="items.id">@{{ items.name }}</option>
                        </select>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="inputAddress2">Servis Sağlayıcı Fiyatı</label>
                        <input class="form-control" type="text" v-model="amount" readonly>
                    </div>
                </div>

                <button v-on:click="submit()" type="button" class="btn btn-primary">Güncelle</button>
            </form>
        </div>
    </div>
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                provider_country: [],
                providers: [],
                amount: null,

                category_id: '{{$service->category_id}}',
                title: '{{$service->title}}',
                pamount: '{{$service->amount}}',
                provider: null,
                country: '000',
                auto_price:  '{{$service->auto_price}}',
                service: '000',
                id: '{{ $service->id }}',
            },
            watch: {
                provider: function () {
                    Swal.fire({
                        title: 'Yükleniyor..',
                        allowOutsideClick: false,
                        closeClick: false
                    })
                    Swal.showLoading()
                    this.provider_country = [];
                    this.amount = 'Lütfen ülke ve servis seçin.'
                    axios.post('{{route('admin.services.getCountry')}}', {provider: app.provider})
                        .then(function (response) {
                            app.provider_country = response.data;
                        })
                        .catch(function (error) {
                            cty.error = 'Bir sorun oluştu.'
                        }).finally(() => {
                        Swal.close();
                    });
                },
                country: function () {
                    Swal.fire({
                        title: 'Yükleniyor..',
                        allowOutsideClick: false,
                        closeClick: false
                    })
                    Swal.showLoading()
                    this.providers = [];
                    this.amount = 'Lütfen servis seçin...'
                    axios.post('{{route('admin.services.getServices')}}', {
                        provider: this.provider,
                        country: this.country
                    })
                        .then(function (response) {
                            app.providers = response.data;
                        })
                        .catch(function (error) {
                            cty.error = 'Bir sorun oluştu.'
                        }).finally(() => {
                        Swal.close();
                    });
                },
                service: function () {
                    this.amount = 'Yükleniyor...'
                    axios.post('{{route('admin.services.getPrice')}}', {
                        provider: this.provider,
                        country: this.country,
                        service: this.service
                    })
                        .then(function (response) {
                            app.amount = response.data.response
                            app.pamount = response.data.price
                        })
                        .catch(function (error) {
                            cty.error = 'Bir sorun oluştu.'
                        })
                }
            },
            methods: {
                submit() {
                    Swal.fire({
                        title: 'Yükleniyor..',
                        allowOutsideClick: false,
                        closeClick: false
                    })
                    Swal.showLoading()
                    axios.post('{{route('admin.services.update')}}', {
                        category_id: app.category_id,
                        title: app.title,
                        amount: app.pamount,
                        provider: app.provider,
                        country: app.country,
                        auto_price: app.auto_price,
                        provider_service: app.service,
                        id: app.id
                    })
                        .then(function (response) {
                            if (response.data != 'Servis başarıyla güncellendi!') {
                                iziToast.error({
                                    title: 'Hata!',
                                    message: response.data,
                                    position: 'topRight'
                                });
                            } else {
                                iziToast.success({
                                    title: 'Başarılı!',
                                    message: response.data,
                                    position: 'topRight'
                                });
                            }
                        })
                        .catch(function (error) {
                            iziToast.error({
                                title: 'Hata!',
                                message: 'Bir sorun oluştu!',
                                position: 'topRight'
                            });
                        }).finally(() => {
                        Swal.close();
                    });
                }
            }
        })
        app.provider = "{{$service->provider}}"
        app.country = "{{$service->country}}"
        app.service = "{{$service->provider_service}}"
    </script>
@endsection
