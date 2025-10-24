@extends('admin.inc.layout')
@section('title')Anasayfa @endsection

@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.58.2/codemirror.min.js" integrity="sha512-UxcTlYsLkcuGZL9JNnMsfo3p7VFSmcgBjH1VUSM82Okk5ni52bk7vz9f2p+D1VnMcNUmMzbzgWqWcdJ2j8Svow==" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.58.2/codemirror.min.css" integrity="sha512-xIf9AdJauwKIVtrVRZ0i4nHP61Ogx9fSRAkCLecmE2dL/U8ioWpDvFCAy4dcfecN72HHB9+7FfQj3aiO68aaaw==" crossorigin="anonymous" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.58.2/mode/javascript/javascript.min.js" integrity="sha512-LQqQqrlbxr5f0zVBIhGD9h6+0NpZH2OL9tH3yhD6NDpdI+amJYnnftmD/ulW1Wk55YEE76lvFEs6+XTvtSQj+A==" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.58.2/theme/material.min.css" integrity="sha512-t93jzyjNejvKJ0LbK+VuLVp89Y8olz3sMmGPhKXYsTjSLuu3a3dVaZljCK6g04ShmsANEM8xe/OB+IaBE2LRBA==" crossorigin="anonymous" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.58.2/addon/edit/matchbrackets.min.js" integrity="sha512-zgTUY40c9HFb3Kr25lTW3gpnSt+xVc0yWPYwa6Yu7kChiaOHfNlyA4bM8Y3YLzjeQfrNFy40UcbOE/Cmmb29nQ==" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.58.2/mode/php/php.min.js" integrity="sha512-m8sosGXUwyH6Ppzoy+CoQ/r5zAwZRGdNFUgGH81E3RDQkFnAsE4cP1I3tokvZwgMsDZB5mHxs+7egAgvhaCcMw==" crossorigin="anonymous"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.58.2/mode/htmlmixed/htmlmixed.min.js" integrity="sha512-p15qsXPrhaUkH+/RPE6QzCmxUAPkCRw89ityx+tWC1lAYI6Et2L0UpN+iqifxUdt+ss1FQ+9CuzxpBeT9mR3/w==" crossorigin="anonymous"></script>

    <h1 class="h3 mb-3">Sistem Ayarları</h1>


    <div class="col-12 ">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs pull-right" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab-1">Genel Ayarlar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab-2">API Ayarları</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab-3">Ödeme Yöntemleri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab-4">Banka Hesap Numaraları</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab-5">Otomatik Servis ve Ücret Ayarları</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab-6">Extra Ayarlar</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">

                    <div class="tab-pane fade show active" id="tab-1" role="tabpanel">
                        <form action="{{ route('admin.settings.generalSetting') }}" method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label">Site Başlığı</label>
                                    <input class="form-control" type="text" name="title" value="{{ $settings->title }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Site Açıklaması</label>
                                    <input class="form-control" type="text" name="description"
                                           value="{{ $settings->description }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label">Site Logo</label>
                                    <input class="form-control-file" type="file" name="logo">
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="control-label">Güncel Logo</label><br>
                                    <img width="200" src="{{ $settings->logo }}"/>
                                </div>

                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label">Site Favicon</label>
                                    <input class="form-control-file" type="file" name="favicon">
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="control-label">Güncel Favicon</label><br>
                                    <img width="100" height="100" src="{{ $settings->favicon }}"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label">Minimum Ödeme Tutarı</label>
                                <input class="form-control" type="number" step="any" name="min_pay"
                                       value="{{ $settings->min_pay }}">
                            </div>
                            <div class="form-group">
                                <label class="control-label">Tema</label>

                                <select name="theme" id="inputState" class="form-control">
                                    <option value="1" {{ $settings->theme ? 'selected' : null }}>Sassy Blue</option>
                                    <option value="2" {{ $settings->theme == 2 ? 'selected' : null }}>Dope
                                        Multipurpose
                                    </option>
                                    <option value="3" {{ $settings->theme == 3 ? 'selected' : null }}>Uideck Orange
                                    </option>
                                    <option value="4" {{ $settings->theme == 4 ? 'selected' : null }}>Imageine</option>
                                    <option value="5" {{ $settings->theme == 5 ? 'selected' : null }}>Seogo Master
                                    </option>
                                    <option value="6" {{ $settings->theme == 6 ? 'selected' : null }}>App Lab</option>
                                </select>
                            </div>
                            <hr>
                            <div class="form-group">
                                <label class="control-label">Telefon Numarası</label>
                                <input class="form-control" type="text" name="phone"
                                       value="{{ $settings->phone }}">
                            </div>
                            <div class="form-group">
                                <label class="control-label">E-Posta Adresi</label>
                                <input class="form-control" type="email" name="email"
                                       value="{{ $settings->email }}">
                            </div>
                            <div class="form-group">
                                <label class="control-label">Adres</label>
                                <input class="form-control" type="text" name="address"
                                       value="{{ $settings->address }}">
                            </div>

                            <button type="submit" class="btn btn-primary">Güncelle</button>
                            &nbsp;&nbsp;&nbsp;
                        </form>
                    </div>

                    <div class="tab-pane fade" id="tab-2" role="tabpanel">
                        <form action="{{ route('admin.settings.apiSettings') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label class="control-label">5sim.net API Anahtarı</label>
                                <input class="form-control" type="password" name="fivesim" value="{{ $api->fivesim }}">
                            </div>

                            <div class="form-group">
                                <label class="control-label">Sms-Acktiwator.ru API Anahtarı</label>
                                <input class="form-control" type="password" name="sms_acktiwator"
                                       value="{{ $api->sms_acktiwator }}">
                            </div>

                            <div class="form-group">
                                <label class="control-label">Sms-Activate.ru API Anahtarı</label>
                                <input class="form-control" type="password" name="sms_activate"
                                       value="{{ $api->sms_activate }}">
                            </div>

                            <div class="form-group">
                                <label class="control-label">Smspva.com API Anahtarı</label>
                                <input class="form-control" type="password" name="smspva" value="{{ $api->smspva }}">
                            </div>

                            <div class="form-group">
                                <label class="control-label">Pvapins.com API Anahtarı</label>
                                <input class="form-control" type="password" name="pvapins" value="{{ $api->pvapins }}">
                            </div>

                            <div class="form-group">
                                <label class="control-label">Onlinesim.ru API Anahtarı</label>
                                <input class="form-control" type="password" name="onlinesim" value="{{ $api->onlinesim }}">
                            </div>


                            <button type="submit" class="btn btn-primary">Güncelle</button>
                            &nbsp;&nbsp;&nbsp;
                        </form>
                    </div>

                    <div class="tab-pane fade" id="tab-3" role="tabpanel">
                        <form action="{{ route('admin.settings.paymentMethod') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="control-label">Ödeme Yöntemi</label>
                                <select v-model="payment" name="payment_type" class="form-control">
                                    <option value="1">Shopier</option>
                                    <option value="2">PayTR</option>
                                    <option value="3">Shipy</option>
                                    <option value="4">WeePay</option>
                                    <option value="5">İyzico</option>
                                </select>
                            </div>
                            <div v-if="payment == 1">
                                <div class="form-group">
                                    <label class="control-label">Shopier API Anahtarı</label>
                                    <input class="form-control" type="password" name="shopier_api_key"
                                           value="{{ $payment->shopier_api_key }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Shopier API Gizli Anahtarı</label>
                                    <input class="form-control" type="password" name="shopier_api_secret"
                                           value="{{ $payment->shopier_api_secret }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Shopier Site Sırası</label>
                                    <input class="form-control" type="password" name="shopier_site_index"
                                           value="{{ $payment->shopier_site_index }}">
                                </div>
                                <small>Shopier Callback URL(Geri dönüş adresi):
                                    <b>{{ route('balance.callback') }}</b></small>
                            </div>
                            <div v-if="payment == 2">
                                <div class="form-group">
                                    <label class="control-label">PayTR Mağaza Numarası (Merchant ID)</label>
                                    <input class="form-control" type="password" name="paytr_merchant_id"
                                           value="{{ $payment->paytr_merchant_id }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label">PayTR Mağaza Anahtarı</label>
                                    <input class="form-control" type="password" name="paytr_merchant_key"
                                           value="{{ $payment->paytr_merchant_key }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label">PayTR Mağaza Gizli Anahtarı</label>
                                    <input class="form-control" type="password" name="paytr_merchant_salt"
                                           value="{{ $payment->paytr_merchant_salt }}">
                                </div>
                                <small>PayTR Callback URL(Geri dönüş adresi):
                                    <b>{{ route('balance.callback') }}</b></small><br>
                                <small>PayTR Başarılı URL:
                                    <b>{{ route('balance.callback.shipy', ['paytr', 'tamamlandi']) }}</b></small><br>
                                <small>PayTR Başarısız URL:
                                    <b>{{ route('balance.callback.shipy', ['paytr', 'basarisiz']) }}</b></small>
                            </div>
                            <div v-if="payment == 3">
                                <div class="form-group">
                                    <label class="control-label">Shipy API Anahtarı</label>
                                    <input class="form-control" type="password" name="shipy_api_key"
                                           value="{{ $payment->shipy_api_key }}">
                                </div>
                                <small>Shipy Callback URL(Geri dönüş adresi):
                                    <b>{{ route('balance.callback') }}</b></small><br>
                                <small>Shipy Başarılı URL:
                                    <b>{{ route('balance.callback.shipy', ['shipy', 'tamamlandi']) }}</b></small><br>
                                <small>Shipy Başarısız URL:
                                    <b>{{ route('balance.callback.shipy', ['shipy', 'basarisiz']) }}</b></small>
                            </div>
                            <div v-if="payment == 4">
                                <div class="form-group">
                                    <label class="control-label">Weepay Bayi Numarası</label>
                                    <input class="form-control" type="password" name="weepay_dealer_id"
                                           value="{{ $payment->weepay_dealer_id }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Weepay API Anahtarı</label>
                                    <input class="form-control" type="password" name="weepay_api_key"
                                           value="{{ $payment->weepay_api_key }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Weepay Gizli API Anahtarı</label>
                                    <input class="form-control" type="password" name="weepay_secret_key"
                                           value="{{ $payment->weepay_secret_key }}">
                                </div>
                            </div>
                            <div v-if="payment == 5">
                                <div class="form-group">
                                    <label class="control-label">İyzico API Anahtarı</label>
                                    <input class="form-control" type="password" name="iyzico_api_key"
                                           value="{{ $payment->iyzico_api_key }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label">İyzico Gizli API Anahtarı</label>
                                    <input class="form-control" type="password" name="iyzico_secret_key"
                                           value="{{ $payment->iyzico_secret_key }}">
                                </div>
                            </div>
                            <hr>
                            <h5>Bitcoin ile Ödeme - Payiyo -</h5><br>
                            <div class="form-group">
                                <div class="form-group">
                                    <label class="control-label">Payiyo Merchant ID</label>
                                    <input class="form-control" type="password" name="payiyo_merchant_id"
                                           value="{{ $payment->payiyo_merchant_id }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Payiyo Public Key</label>
                                    <input class="form-control" type="password" name="payiyo_public_key"
                                           value="{{ $payment->payiyo_public_key }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Payiyo Secret Key</label>
                                    <input class="form-control" type="password" name="payiyo_secret_key"
                                           value="{{ $payment->payiyo_secret_key }}">
                                </div>
                                <small>Payiyo Callback URL(Geri dönüş adresi):
                                    <b>{{ route('balance.CompletedPayiyo') }}</b></small>

                            </div>

                            <button type="submit" class="btn btn-primary">Güncelle</button>
                            &nbsp;&nbsp;&nbsp;
                        </form>
                    </div>

                    <div class="tab-pane fade" id="tab-4" role="tabpanel">
                        <div class="col-12 ">
                            <div class="card-header">
                                <h6 class="card-subtitle text-muted">Hesap numarası ekleyebilir veya silebilirsiniz</h6>
                                <br>
                                <button class="btn btn-success" data-toggle="modal" data-target="#centeredModalSuccess">
                                    <i class="fas fa-plus-circle"></i> Yeni Kayıt
                                </button>
                            </div>
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Banka</th>
                                    <th style="width:35%">IBAN Numarası</th>
                                    <th class="d-none d-md-table-cell">Hesap Numarası</th>
                                    <th class="d-none d-md-table-cell">Hesap Sahibi</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($bank as $value)
                                    <tr>
                                        <td>{{ $value->title }}</td>
                                        <td>{{ $value->iban }}</td>
                                        <td>{{ $value->account_no }}</td>
                                        <td>{{ $value->name }}</td>
                                        <td class="table-action">
                                            <a class="sil-bunu" id="{{ $value->id }}"><i class="align-middle"
                                                                                         data-feather="trash"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-5" role="tabpanel">
                        <form action="{{ route('admin.settings.cronSettings') }}" method="POST">
                            @csrf
                            <h4>Otomatik Servis ve Ücret Ayarları</h4>
                            <ul>
                                <li><b>Fiyatların otomatik olarak ayarlanmasını istediğiniz servisleri</b> lütfen servis <b>ekleme/düzenleme</b> ekranında <b>aktif</b> olarak işaretleyin.</li>
                                <li>Cron Çalışma Adresi:</b> {{ route('cron.run', [$cron->pass]) }}</li>
                            </ul>
                            <hr>

                            <div class="form-group">
                                <label class="control-label">Cron İle Otomatik Fiyatlandırma </label>
                                <select name="status" class="form-control">
                                    <option {{ $cron->status ? 'selected' : null }} value="1">AKTİF</option>
                                    <option {{ !$cron->status ? 'selected' : null }} value="0">PASİF</option>
                                </select>
                            </div>
                            <small>Her gece saat 04:00'da servis fiyatı, belirlenen kâr marjına göre(%) otomatik güncellenir. Ayrıca servis ekleme bölümünde de buradaki kâr marjına göre işlem yapılır.</small>
                            <hr>
                            <div class="form-group">
                                <label class="control-label">Kâr Oranı (%)</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text">%</span>
                                    <input name="snow" type="number" class="form-control" value="{{ $cron->snow }}">
                                </div>
                                <small> Örn: Eklenilen servis sağlayıcı tarafında 10 Ruble(1,07TL) ise hesap: (1.07 TL * Girilen Kâr Oranı) / 100 şeklinde çalışmaktadır. </small>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Cron Şifreniz</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text">Şifre</span>
                                    <input name="pass" type="text" class="form-control" value="{{ $cron->pass }}">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Kaydet</button>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="tab-6" role="tabpanel">
                        <form action="{{ route('admin.settings.extraSettings') }}" method="POST">
                            @csrf
                            <h4>Extra Ayarlar</h4><hr>
                            <div class="form-group">
                                <label class="control-label">Extra Header Kodu</label>
                                <textarea id="header" class="form-control" name="header">{{ old('header') ?? $extra->header }}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Extra Footer Kodu</label>
                                <textarea id="footer" class="form-control" name="footer">{{ old('footer') ?? $extra->footer }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Kaydet</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="centeredModalSuccess" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hesap Ekle!</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body m-3">
                    <div class="alert alert-danger alert-dismissible" role="alert" v-if="new_bank.error">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <div class="alert-message">
                            <strong>Hata</strong> @{{ new_bank.error }}
                        </div>
                    </div>
                    <div class="alert alert-success alert-dismissible" role="alert" v-if="new_bank.success">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <div class="alert-message">
                            <strong>Başarılı!</strong> @{{ new_bank.success }}
                        </div>
                    </div>
                    <form>
                        @csrf
                        <div class="form-group">
                            <label class="control-label">Banka</label>
                            <select v-model="new_bank.title" class="form-control" name="title">
                                <option value="0">Lütfen banka seçiniz!</option>
                                <option>Papara</option>
                                <option>Pep</option>
                                <option>İninal</option>
                                <option>Enpara</option>
                                <option>PTT</option>
                                <option>Halkbank</option>
                                <option>VakıfBank</option>
                                <option>Ziraat Bankası</option>
                                <option>Akbank</option>
                                <option>Anadolubank</option>
                                <option>Fibabanka</option>
                                <option>Şekerbank</option>
                                <option>Turkish Bank</option>
                                <option>Türkiye Ekonomi Bankası (TEB)</option>
                                <option>Türkiye İŞ Bankası</option>
                                <option>Yapı Kredi Bankası</option>
                                <option>Adabank</option>
                                <option>Birleşik Fon Bankası</option>
                                <option>Altarnetif Bank</option>
                                <option>DenizBank</option>
                                <option>Garanti BBVA</option>
                                <option>HSBC</option>
                                <option>ICBC Turkey Bank</option>
                                <option>ING Bank</option>
                                <option>Odeabank</option>
                                <option>QNB Finansbank</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Hesap Sahibi</label>
                            <input v-model="new_bank.name" type="text" name="name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="control-label">IBAN Numarası</label>
                            <input v-model="new_bank.iban" type="text" name="iban" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Hesap Numarası</label>
                            <input v-model="new_bank.account_no" type="text" name="account_no" class="form-control">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kapat</button>
                    <button v-on:click="submit()" type="button" class="btn btn-success">Kaydet</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        var payment = new Vue({
            el: '#tab-3',
            data: {
                payment: '{{ $settings->payment_method }}',
            }
        });
        var bank = new Vue({
            el: '#centeredModalSuccess',
            data: {
                new_bank: {
                    account_no: null,
                    title: 0,
                    iban: null,
                    name: null,
                    error: false,
                    success: false
                }
            },
            methods: {
                submit() {
                    this.error = false;
                    this.success = false;
                    axios.post('{{route('admin.settings.newBank')}}', this.new_bank)
                        .then(function (response) {
                            if (response.data != 'Banka başarıyla eklendi!') {
                                bank.new_bank.success = false;
                                bank.new_bank.error = response.data;
                            } else {
                                bank.new_bank.error = false;
                                bank.new_bank.success = response.data
                            }
                        })
                        .catch(function (error) {
                            bank.error = 'Bir sorun oluştu.'
                        })
                }
            }
        });
        $(".sil-bunu").click(function () {
            id = $(this).attr('id');
            alertify.confirm('Silme işlemini onaylıyor musunuz?', 'Bu işlem geri alınamaz!',
                function () {
                    location.href = "/admin/ayarlar/sil/banka/" + id;
                },
                function () {
                    alertify.error('Silme işlemi iptal edildi!');
                }
            ).set('labels', {ok: 'Onayla', cancel: 'İptal Et'});
        })
    </script>
    <script>
        (function($) {
                var editableCodeMirror = CodeMirror.fromTextArea(document.getElementById('footer'), {
                    lineNumbers: true,
                    matchBrackets: true,
                    mode: "text/x-php",
                    indentUnit: 4,
                    indentWithTabs: true,
                    lineWrapping: true,
                    theme : "material"
                }).setSize(null,165);
                var editableCodeMirrors = CodeMirror.fromTextArea(document.getElementById('header'), {
                    lineNumbers: true,
                    matchBrackets: true,
                    mode: "text/x-php",
                    indentUnit: 4,
                    indentWithTabs: true,
                    lineWrapping: true,
                    theme : "material"
                }).setSize(null,165);
        })(jQuery);
    </script>
@endsection
