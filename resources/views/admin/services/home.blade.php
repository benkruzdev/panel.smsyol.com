@extends('admin.inc.layout')
@section('title')Servis Yönetimi @endsection
@section('content')
    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="card-header">
                    <div class="float-right">

                        <div class="btn-group">
                            <button type="button" class="btn btn-success dropdown-toggle show" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                Yeni Servis
                            </button>
                            <div class="dropdown-menu " x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 30px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a class="dropdown-item" href="{{ route('admin.services.autoServiceHome') }}">Otomatik Ekleme</a>
                                <a class="dropdown-item" href="{{ route('admin.services.insertHome') }}">Manuel Ekleme</a>
                            </div>
                        </div>
                    </div>
                    <h1 class="h4 mb-2">Servis Yönetimi</h1>
                </div>
                <div class="card-body" style='overflow-x:auto'>
                    <table border="0" class="table table-striped " id="tablo" style="width:100%">
                        <thead>
                        <tr>
                            <th>Servis</th>
                            <th>Sağlayıcı</th>
                            <th>Kategori</th>
                            <th>Ücret</th>
                            <th>İşlem</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data as $value)
                            <tr>
                                <td>{{ $value->title }}</td>
                                <td>@if($value->provider == 'smsactivate') Sms-Activate.ru
                                    @elseif($value->provider == 'pvapins') PVapins.com
                                    @elseif($value->provider == 'fivesim') 5sim.net
                                    @elseif($value->provider == 'onlinesim') OnlineSim.ru
                                    @elseif($value->provider == 'smsacktiwator') SMS-Acktiwator.ru
                                    @elseif($value->provider == 'smspva') Smspva.com
                                    @endif
                                </td>
                                <td>{{ $value->ctitle }}</td>
                                <td>{{ $value->amount }}TL</td>
                                <td class="table-action">
                                    <a class="sil-bunu" id="{{ $value->id }}"><i style="display: none" class="align-middle"
                                                                                 data-feather="trash"></i>Sil</a> /
                                    <a href="{{ route('admin.services.updateHome', [$value->id]) }}"><i style="display: none" class="align-middle"
                                                                                                      data-feather="edit"></i>Görüntüle</a>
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
        $(".sil-bunu").click(function () {
            id = $(this).attr('id');
            alertify.confirm('Silme işlemini onaylıyor musunuz?', 'Bu işlem geri alınamaz!',
                function () {
                    location.href = "/admin/servisler/sil/" + id;
                },
                function () {
                    alertify.error('Silme işlemi iptal edildi!');
                }
            ).set('labels', {ok: 'Onayla', cancel: 'İptal Et'});
        })
    </script>
@endsection
