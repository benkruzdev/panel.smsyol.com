@extends('admin.inc.layout')
@section('title')Kullanıcı Yönetimi @endsection
@section('content')
    <h1 class="h3 mb-3">Kullanıcı Yönetimi - {{ $data->name }}</h1>

    <div class="row">
        <div class="col-md-3 col-xl-2">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Profil Ayarları</h5>
                </div>

                <div class="list-group list-group-flush" role="tablist">
                    <a class="list-group-item list-group-item-action active" data-toggle="list" href="#account"
                       role="tab">
                        Kullanıcı Bilgileri
                    </a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#password" role="tab">
                        Şifre Bilgileri
                    </a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#number" role="tab">
                        Numara Bilgileri
                    </a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#payment" role="tab">
                        Bakiye Hareketleri
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-9 col-xl-10">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="account" role="tabpanel">

                    <div class="card">
                        <div class="card-header">

                            <h5 class="card-title mb-0">Kullanıcı Bilgileri</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.user.generalSave', [$data->id]) }}" method="POST">
                                <div class="mb-3">
                                    <label class="form-label" for="inputFirstName">İsim Soyisim</label>
                                    <input type="text" class="form-control" id="inputFirstName"
                                           placeholder="İsim Soyisim" value="{{ old('name') ?? $data->name }}"
                                           name="name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="inputEmail4">E-Posta Adresi</label>
                                    <input type="email" class="form-control" id="inputEmail4"
                                           placeholder="E-Posta Adresi" name="email"
                                           value="{{ old('email') ?? $data->email }}">
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">

                                        <label class="form-label" for="inputAddress2">Üye Durumu</label>
                                        <select class="form-control" name="root">
                                            <option {{ $data->root ? 'selected' : null }} value="1">ADMIN</option>
                                            <option {{ !$data->root ? 'selected' : null }} value="0">KULLANICI</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="inputAddress">Bakiye</label>

                                        <div class="input-group mb-3">
                                            <input type="number" step="any" class="form-control" id="inputAddress"
                                                   placeholder="Bakiye" name="balance"
                                                   value="{{ old('balance') ?? $data->balance }}">
                                            <span class="input-group-text">TL</span>
                                        </div>

                                    </div>
                                </div>
                                @csrf
                                <div class="mb-3">
                                    <label class="form-check m-0">
                                        <input {{ $data->status == 0 ? 'checked' : null }} type="checkbox" name="status"
                                               class="form-check-input">
                                        <span class="form-check-label">Yasaklı Kullanıcı</span>
                                    </label>
                                </div>
                                <button type="submit" class="btn btn-primary">Kaydet</button>
                            </form>

                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="password" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Şifre Bilgileri</h5>
                            <form action="{{ route('admin.user.passwordSave', [$data->id]) }}" method="POST">
                                <div class="mb-3">
                                    <label class="form-label" for="inputPasswordNew">Yeni Şifre</label>
                                    <input type="password" name="password" class="form-control" id="inputPasswordNew">
                                </div>
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label" for="inputPasswordNew2">Şifre Tekrar</label>
                                    <input type="password" name="password_confirm" class="form-control"
                                           id="inputPasswordNew2">
                                </div>
                                <button type="submit" class="btn btn-primary">Kaydet</button>
                            </form>

                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="number" role="tabpanel">
                    <div class="card">
                        <div class="card-body"  style='overflow-x:auto'>
                            <h5 class="card-title">Numara Bilgileri</h5>
                            <table border="0" class="table table-striped " id="tablo" style="width:100%">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Kategori</th>
                                    <th>Servis</th>
                                    <th>Ücret</th>
                                    <th>Numara</th>
                                    <th>Mesaj</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($number as $key => $val)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $val->categoryTitle }}</td>
                                        <td>{{ $val->serviceTitle }}</td>
                                        <td>{{ $val->price }}TL</td>
                                        <td>{{ $val->number }}</td>
                                        @if($val->status == 'WAIT')
                                            <td>
                                                <span class="badge badge-warning">Mesaj bekleniyor..</span>
                                                <div class="spinner-border spinner-border-sm text-warning mr-2"
                                                     role="status">
                                                    <span class="sr-only">Yükleniyor...</span>
                                                </div>
                                            </td>
                                            <a href="{{ route('admin.number.cancelNumber', [$val->id]) }}"
                                               class="btn btn-light">İptal Et</a>
                                        @elseif($val->status == 'CANCEL')
                                            <td><span class="badge badge-danger">Numara İptal Edildi</span></td>
                                        @else
                                            <td><span
                                                    class="badge badge-pill badge-success">Onay Kodu: {{ $val->message }}</span>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="payment" role="tabpanel">
                    <div class="card">
                        <div class="card-body"  style='overflow-x:auto'>
                            <h5 class="card-title">Genel Bakiye Hareketleri</h5>
                            <table class="table table-striped " id="tblee" style="width:100%">
                                <thead>
                                <tr>
                                    <th>Sipariş Numarası</th>
                                    <th>Ödeme Türü</th>
                                    <th>Telefon Numarası</th>
                                    <th>Ödenen Tutar</th>
                                    <th>Tarih</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($payment['payment'] as $pay)
                                    <tr>
                                        <td>#{{ $pay->payment_id }}</td>
                                        <td>{{ $pay->type }}</td>
                                        <td>{{ $pay->phone }}</td>
                                        <td>{{ $pay->amount }}TL</td>
                                        <td>{{ date('d.m.Y H:i', strtotime($pay->created_at)) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <hr>
                            <h5 class="card-title">Havale/EFT Hareketleri</h5>
                            <table class="table table-striped " id="tabloTwo" style="width:100%">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Banka</th>
                                    <th>Ödemeyi Yapan</th>
                                    <th>Ödenen Tutar</th>
                                    <th>Ödeme Tipi</th>
                                    <th>Durum</th>
                                    <th>Tarih</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($payment['bank'] as $key => $val)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $val->title }}</td>
                                        <td>{{ $val->name }}</td>
                                        <td>{{ $val->amount }}TL</td>
                                        <td>{{ $val->type }}</td>
                                        <td>
                                            {!! !$val->status ? '<span class="badge badge-info">İşlem Bekliyor</span>'  : null !!}
                                            {!! $val->status == 1 ? '<span class="badge badge-pill badge-success">Onaylandı</span>'  : null !!}
                                            {!! $val->status == 2 ? '<span class="badge badge-danger">Reddedildi</span>'  : null !!}
                                        </td>
                                        <td>{{ date('d.m.Y H:i', strtotime($val->created_at)) }}</td>
                                        <td>
                                            @if(!$val->status)
                                                <button id="{{ $val->id }}" class="btn btn-success btn-sm"><i class="fas fa-check"></i></button>
                                                <button id="{{ $val->id }}" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(".btn-success").click(function () {
            id = $(this).attr('id');
            alertify.confirm('Bu işlem geri alınamaz!', 'Ödemeyi onaylıyor musunuz ? Onayladığınız takdirde kullanıcıya ödenen miktar yatırılacaktır.',
                function () {
                    location.href = "/admin/odeme-hareketleri/banka/onayla/" + id;
                },
                function () {
                    alertify.error('İşlem iptal edildi!');
                }
            ).set('labels', {ok: 'Onayla', cancel: 'İptal Et'});
        })
        $(".btn-danger").click(function () {
            id = $(this).attr('id');
            alertify.confirm('Bu işlem geri alınamaz!', 'Ödemeyi reddetmek istediğinize emin misiniz?',
                function () {
                    location.href = "/admin/odeme-hareketleri/banka/reddet/" + id;
                },
                function () {
                    alertify.error('İşlem iptal edildi!');
                }
            ).set('labels', {ok: 'Onayla', cancel: 'İptal Et'});
        })
        $('#tabloTwo').DataTable({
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
        $('#tblee').DataTable({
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

@endsection
