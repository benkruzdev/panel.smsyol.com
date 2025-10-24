@extends('panel.inc.layout')
@section('title')Bitcoin Ödeme Sayfası @endsection

@section('content')
    <h1 class="h3 mb-3">Bitcoin Ödeme Sayfası</h1>

    <div class="card">

            <div class="alert alert-success alert-dismissible" role="alert">
                <div class="alert-message">
                    <h4 class="alert-heading"><img width="20" src="/panel/images/bitcoin.svg"/> Ödenmesi Gereken: {{ $result['amount'] }} BTC </h4>
                    <h4 class="alert-heading">Bitcoin Adresi: {{ $result['btc_address'] }}</h4>
                    <hr>
                    <div class="btn-list text-center">
                        <img style="width:200px" class="text-center" src="data:image/jpeg;base64, {{ $result['base64'] }}">
                    </div>
                </div>
            </div>
    </div>
@endsection
