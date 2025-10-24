@extends('admin.inc.layout')
@section('title')Numaralar @endsection

@section('content')
        <div class="card">
            <div class="row">
                <div class="col-12">
                    <div class="card-header">
                        <h1 class="h4 mb-2">Numaralar</h1>
                        <small>Satın alınan numara ilk 10 dakika içerisinde iptal edilebilir.</small>
                    </div>
                    <div class="card-body" style='overflow-x:auto'>
                        <table class="table table-striped" id="tablo" style="width:100%">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Üye</th>
                                <th>Kategori</th>
                                <th>Servis</th>
                                <th>Ücret</th>
                                <th>Numara</th>
                                <th>Mesaj</th>
                                <th>Tarih</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $k => $v)
                                <tr>
                                    <td>{{ $k + 1 }}</td>
                                    <td>{{ $v->name }}</td>
                                    <td>{{ $v->categoryTitle }}</td>
                                    <td>{{ $v->serviceTitle }}</td>
                                    <td>{{ $v->price }}TL</td>
                                    <td>{{ $v->number }}</td>
                                    @if($v->status == 'WAIT')
                                        <td>
                                            <span class="badge badge-warning">Mesaj bekleniyor..</span>
                                            <div class="spinner-border spinner-border-sm text-warning mr-2"
                                                 role="status">
                                                <span class="sr-only">Yükleniyor...</span>
                                            </div>
                                                <a href="{{ route('admin.number.cancelNumber', [$v->id]) }}" class="btn btn-light">İptal Et</a>
                                        </td>
                                    @elseif($v->status == 'CANCEL')
                                        <td><span class="badge badge-danger">Numara İptal Edildi</span></td>
                                    @else
                                        <td><span
                                                class="badge badge-pill badge-success">Onay Kodu: {{ $v->message }}</span>
                                        </td>
                                    @endif
                                    <td>{{ date('d.m.Y H:i', strtotime($v->created_at)) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
@endsection
