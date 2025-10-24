@extends('panel.inc.layout')
@section('title')Ödeme Bildirimlerim @endsection

@section('content')
    <h1 class="h3 mb-3">Ödeme Bildirimlerim</h1>

    <div class="card">

        <div class="card-body">
            <div class="row">

                <div class="table-responsive">
                    <table class="table table-striped" id="tablo" style="width:100%">
                        <thead>
                        <tr>
                            <th scope="col">İsim Soyisim</th>
                            <th scope="col">Banka</th>
                            <th scope="col">Gönderilen Tutar</th>
                            <th scope="col">Ödeme Türü</th>
                            <th scope="col">Tarih</th>
                            <th scope="col">Durum</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $v)
                                <tr>
                                    <td>{{ $v->name }}</td>
                                    <td>{{ $v->bankTitle }}</td>
                                    <td>{{ $v->amount }}TL</td>
                                    <td>{{ $v->type }}</td>
                                    <td>{{ date('d.m.Y H:i', strtotime($v->created_at)) }}</td>
                                    <td>
                                        {!! !$v->status ? '<span class="badge badge-info">İnceleniyor</span>'  : null !!}
                                        {!! $v->status == 1 ? '<span class="badge badge-pill badge-success">Onaylandı</span>'  : null !!}
                                        {!! $v->status == 2 ? '<span class="badge badge-danger">Reddedildi</span>'  : null !!}
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

@endsection
