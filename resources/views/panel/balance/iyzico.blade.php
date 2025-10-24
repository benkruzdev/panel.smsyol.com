@extends('panel.inc.layout')
@section('title')İyzico Ödeme Sayfası @endsection

@section('content')
    <h1 class="h3 mb-3">İyzico Ödeme Sayfası</h1>

    <div class="card">
        <div class="card-header">

        </div>
        <div class="card-body">
            @if($checkoutFormInitialize->getStatus() == 'success')
                <div id="iyzipay-checkout-form" class="responsive"></div>
                @php print_r($checkoutFormInitialize->getCheckoutFormContent()) @endphp
            @else

                <div class="mb-3">
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="alert-message">
                            <h4 class="alert-heading">Ödeme Alınamadı! </h4>
                            <p>Hata Kodu: {{ $checkoutFormInitialize->getErrorCode() ?? 0 }} Hata: {{ $checkoutFormInitialize->getErrorMessage() ?? 'Geçersiz kullanım.'}}</p>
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
