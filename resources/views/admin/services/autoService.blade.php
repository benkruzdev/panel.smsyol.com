@extends('admin.inc.layout')
@section('title')Otomatik Servis Ekle @endsection
@section('content')
    <h1 class="h3 mb-3">Otomatik Servis Ekle</h1>
    <h6 class="h6 mb-3">Ekleyeceğiniz servisin fiyatı site ayarlarında bulunan kâr marjına göre ayarlanmaktadır, servisin ismi ise ülke ismine göre otomatik ayarlanmaktadır.</h6>

    <div class="card">
        <div class="card-body">
            <form id="app">
                @csrf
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
                            <option value="000">Lütfen ülke seçin.</option>
                            <option value="all_country">Tüm Ülkeler</option>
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
                        <label class="form-label" for="inputAddress">Kategori</label>
                        <select v-model="category_id" class="form-control" name="category_id">
                            <option value="000">Lütfen kategori seçin.</option>
                            @foreach($category as $val)
                                <option value="{{ $val->id }}">{{ $val->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="inputAddress">Cron Bazlı Otomatik Fiyatlandırma <small>Her gece saat
                            04:00'da servis fiyatı, belirlenen kâr marjına göre(%) otomatik güncellenir. Kâr marjı ayarları: <a href="{{ route('admin.settings.home') }}" target="_blank">Tıkla!</a> </small></label>
                    <select v-model="auto_price" class="form-control" name="auto_price">
                        <option value="1">Aktif</option>
                        <option value="0">Pasif</option>
                    </select>
                </div>

                <button v-on:click="submit()" type="button" class="btn btn-primary">Kaydet</button>
            </form>
        </div>
    </div>
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                provider_country: [],
                providers: [],

                category_id: '000',
                title: null,
                provider: null,
                auto_price: 0,
                country: '000',
                service: '000',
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
                    axios.post('{{route('admin.services.getCountry')}}', {provider: app.provider})
                        .then(function (response) {
                            app.provider_country = response.data;
                        })
                        .catch(function (error) {
                            cty.error = 'Bir sorun oluştu.'
                        }).finally(() => {
                        this.country = '000';
                        this.service = '000';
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
                    if(this.country == 'all_country')
                        var url = "{{ route('admin.services.getServicesAll') }}"
                    else
                        var url = "{{route('admin.services.getServices')}}"
                    axios.post(url, {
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
                    axios.post('{{route('admin.services.autoService')}}', {
                        category_id: app.category_id,
                        provider: app.provider,
                        country: app.country,
                        auto_price: app.auto_price,
                        provider_service: app.service
                    })
                        .then(function (response) {
                            if (response.data.error) {
                                iziToast.error({
                                    title: 'Hata!',
                                    message: response.data.error,
                                    position: 'topRight'
                                });
                            } else {
                                iziToast.success({
                                    title: 'Başarılı!',
                                    message: response.data.success,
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
        app.provider = "smsactivate"
    </script>
@endsection
