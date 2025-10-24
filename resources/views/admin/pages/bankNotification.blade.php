@extends('admin.inc.layout')
@section('title')Ödeme Hareketleri - Havele/EFT @endsection
@section('content')
    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="card-header">
                    <h1 class="h4 mb-2">Ödeme Hareketleri - Havele/EFT</h1>
                </div>
                <div class="card-body" style='overflow-x:auto'>
                    <table border="0" class="table table-striped " id="tablo" style="width:100%">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Üye</th>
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
                        @foreach($data as $key => $val)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $val->userName . ' ID: ' . $val->userID }}</td>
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
<script>
    $(".btn-success").click(function () {
        id = $(this).attr('id');
        alertify.confirm('Bu işlem geri alınamaz!', 'Ödemeyi onaylıyor musunuz? Onayladığınız takdirde kullanıcıya ödenen miktar yatırılacaktır.',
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
</script>
@endsection
