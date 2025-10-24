@extends('panel.inc.layout')
@section('title')Başarılı Ödeme! @endsection

@section('content')
    <h1 class="h3 mb-3">Başarılı Ödeme!</h1>

    <div class="card">
        <div class="card-body">
            @if($status == 'success')
                <div class="mb-3">
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="alert-message">
                            <h4 class="alert-heading">Ödeme Başarıyla Onaylandı! </h4>
                            <p>Sayın, {{ $name }} Ödeme başarıyla onaylandı! Hesabınıza yansıyan tutar: {{ $amount }}TL</p>
                            <hr>
                            <div class="btn-list">
                                <a href="{{ route('balance.home') }}" class="btn btn-success" type="button">Geri Dön</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <img src="/panel/images/onaylandivx.gif" />
                </div>

            @else
                <div class="mb-3">
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="alert-message">
                            <h4 class="alert-heading">Ödeme Sonuçlandırılamadı! </h4>
                            <p>Ödeme sonuçlandırılamadı. Bu konuda ileteişime geçebilirsiniz.</p>
                            <hr>
                            <div class="btn-list">
                                <a href="{{ route('balance.home') }}" class="btn btn-light" type="button">Geri Dön</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
@endsection
