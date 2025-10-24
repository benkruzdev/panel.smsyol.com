@extends('admin.inc.layout')
@section('title')Bakiye Hareketleri @endsection
@section('content')
    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="card-header">
                    <h1 class="h4 mb-2">Bakiye Hareketleri</h1>
                </div>
                <div class="card-body"  style='overflow-x:auto'>
                    <table class="table table-striped " id="tablo" style="width:100%">
                        <thead>
                        <tr>
                            <th>Sipariş Numarası</th>
                            <th>Üye</th>
                            <th>Üye E-Posta</th>
                            <th>Ödeme Türü</th>
                            <th>Telefon Numarası</th>
                            <th>Ödenen Tutar</th>
                            <th>Tarih</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data as $pay)
                            <tr>
                                <td>#{{ $pay->payment_id }}</td>
                                <td>{{ $pay->userName }} (ID:{{ $pay->userID }})</td>
                                <td>{{ $pay->email }}</td>
                                <td>{{ $pay->type }}</td>
                                <td>{{ $pay->phone }}</td>
                                <td>{{ $pay->amount }}TL</td>
                                <td>{{ date('d.m.Y H:i', strtotime($pay->created_at)) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

@endsection
