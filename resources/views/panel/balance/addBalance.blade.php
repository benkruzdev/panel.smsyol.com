@extends('panel.inc.layout')
@section('title')Bakiye Yükle @endsection

@section('content')
    <h1 class="h3 mb-3">Bakiye Yükle</h1>

    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs pull-left" role="tablist">

                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#tab-1">{{ $selectPayment }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#tab-2">Havale-EFT</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $payiyo ? null : 'disabled' }}" data-toggle="tab" href="#tab-4">Bitcoin</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#tab-3">Kupon Kodu</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-1" role="tabpanel">
                    <form class="" action="{{ route('balance.addBalance') }}" method="POST">
                        <label class="sr-only" for="inlineFormInputGroupUsername2">Bakiye</label>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <div class="input-group mb-2 mr-sm-2">
                                    <input type="number" step="any" name="amount" class="form-control"
                                           id="inlineFormInputGroupUsername2"
                                           placeholder="Bakiye Miktarı">
                                    <div class="input-group-append">
                                        <span class="input-group-text">₺</span>
                                    </div>
                                </div>
                            </div>
                            @csrf
                            <div class="form-group col-md-6">
                                <label class="sr-only" for="inlineFormInputGroupUsername2">Telefon Numarası</label>
                                <div class="input-group mb-2 mr-sm-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">+90</div>
                                    </div>
                                    <input type="number" name="phone" class="form-control"
                                           id="inlineFormInputGroupUsername2"
                                           placeholder="Telefon Numarası">
                                </div>
                            </div>
                        </div>
                        @if($selectPayment == 'Shipy')
                            <div class="text-left">
                                <label class="form-check">
                                    <input class="form-check-input" checked type="radio" value="0" name="type">
                                    <span class="form-check-label">Kredi/Banka Kartı</span>
                                </label>
                                <label class="form-check">
                                    <input class="form-check-input" type="radio" value="1" name="type">
                                    <span class="form-check-label">Mobil Ödeme</span>
                                </label>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-primary mb-2">Bakiye Ekle</button>
                    </form>
                </div>
                <div class="tab-pane fade " id="tab-2" role="tabpanel">
                    @if($controller['bank'] > 0)
                        <div class="col-md-12">
                            <div class="card-header">
                                <h5 class="card-title">Havale/EFT Ödeme Bildirimi</h5>
                                <h6 class="card-subtitle text-muted">Lütfen ödeme yapmadan bildirim göndermeyiniz. Banka
                                    hesap numaralarına sayanın alt kısmından ulaşabilirsiniz.</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('balance.bankSave') }}" method="POST">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="inputEmail4">Ödemeyi Gönderen Kişi</label>
                                            <input type="text" name="name" class="form-control" id="inputEmail4"
                                                   placeholder="İsim Soyisim" value="{{ Auth::user()->name }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputPassword4">Gönderilen Toplam Tutar</label>
                                            <input type="number" name="amount" class="form-control" id="inputPassword4"
                                                   placeholder="Tutar">
                                        </div>
                                    </div>
                                    @csrf
                                    <div class="form-group ">
                                        <label for="inputState">Ödeme Yapılan Hesap</label>
                                        <select name="bank_id" id="inputState" class="form-control">
                                            @foreach($banks as $v)
                                                <option value="{{ $v->id }}">{{ $v->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputAddress2">Yapılan Ödeme Türü</label>
                                        <select name="type" id="inputState" class="form-control">
                                            <option value="Havale">HAVALE</option>
                                            <option value="EFT">EFT</option>
                                            <option value="Diğer">DİĞER</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Gönder</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="col-md-12">
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                <div class="alert-message">
                                    <h4 class="alert-heading">Kayıtlı hesap bulunamadı! </h4>
                                    <hr>
                                    <p>Hesap bulunamadı lütfen daha sonra tekrar deneyin.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="tab-pane fade " id="tab-3" role="tabpanel">
                    <form class="form-inline" id="coupon">
                        <label class="sr-only" for="inlineFormInputGroupUsername2">Kupon Kodu</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text">Kupon Kodu</div>
                            </div>
                            <input type="text" name="code" v-model="code" class="form-control" id="inlineFormInputGroupUsername2">
                        </div>
                        <button type="button" v-on:click="run()" class="btn btn-primary mb-2">Kuponu Kullan</button>
                    </form>
                </div>

                @if($payiyo)
                    <div class="tab-pane fade  " id="tab-4" role="tabpanel">
                        <form class="" action="{{ route('balance.addBalance') }}" method="POST">
                            <label class="sr-only" for="inlineFormInputGroupUsername2">Bakiye</label>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <div class="input-group mb-2 mr-sm-2">
                                        <input type="number" step="any" name="amount" class="form-control"
                                               id="inlineFormInputGroupUsername2"
                                               placeholder="Bakiye Miktarı">
                                        <div class="input-group-append">
                                            <span class="input-group-text">₺</span>
                                        </div>
                                    </div>
                                </div>
                                @csrf
                                <input type="hidden" name="btc" value="1">
                                <div class="form-group col-md-6">
                                    <label class="sr-only" for="inlineFormInputGroupUsername2">Telefon Numarası</label>
                                    <div class="input-group mb-2 mr-sm-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">+90</div>
                                        </div>
                                        <input type="number" name="phone" class="form-control"
                                               id="inlineFormInputGroupUsername2"
                                               placeholder="Telefon Numarası">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mb-2">Bakiye Ekle</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
        <script>
            var coupon = new Vue({
                el: '#coupon',
                data: {
                    error: false,
                    code: null,
                    success: false,
                },
                methods: {
                    run() {
                        this.error = false;
                        this.success = false;
                        axios.post('{{route('balance.coupon')}}', {code: coupon.code})
                            .then(function (response) {
                                if (response.data != 'Kupon kodu başarıyla uygulandı!') {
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
                                cty.error = 'Bir sorun oluştu.'
                            })
                    }
                }
            });
            $(".sil-bunu").click(function () {
                id = $(this).attr('id');
                alertify.confirm('Silme işlemini onaylıyor musunuz?', 'Bu işlem geri alınamaz!',
                    function () {
                        location.href = "/admin/kupon-yonetimi/sil/" + id;
                    },
                    function () {
                        alertify.error('Silme işlemi iptal edildi!');
                    }
                ).set('labels', {ok: 'Onayla', cancel: 'İptal Et'});
            })


            $(function () {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('#sortable').sortable({
                    revert: true,
                    handle: ".sortable",
                    stop: function (event, ui) {
                        var data = $(this).sortable('serialize');
                        $.ajax({
                            type: "POST",
                            data: data,
                            url: "{{route('admin.categories.sortable')}}",
                            success: function (msg) {
                                if (msg) {
                                    iziToast.success({
                                        title: 'Başarılı!',
                                        message: 'Yeniden sıralandırıldı.',
                                        position: 'topRight'
                                    });
                                } else {
                                    iziToast.error({
                                        title: 'Hata!',
                                        message: 'Bir sorun oluştu.',
                                        position: 'topRight'
                                    });
                                }
                            }
                        });

                    }
                });
                $('#sortable').disableSelection();

            });
        </script>

@endsection
