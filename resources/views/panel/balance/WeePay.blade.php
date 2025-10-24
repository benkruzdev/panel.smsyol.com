@extends('panel.inc.layout')
@section('title')WeePay Ödeme Sayfası @endsection

@section('content')
    <h1 class="h3 mb-3">WeePay Ödeme Sayfası</h1>

    <div class="card">
        <div class="card-body">
            @if(isset($result) && $result['status'] == 'success')
                {!! $result['CheckoutFormData'] !!}
                <div id='weePay-checkout-form' class='responsive'>
            @else
                <div class="mb-3">
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="alert-message">
                            <h4 class="alert-heading">Ödeme Alınamadı! </h4>
                            <p>Hata Nedeni: Kod: {{$result['errorCode']}}{{ $result['message'] ?? 'Geçersiz kullanım.'}}</p>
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
