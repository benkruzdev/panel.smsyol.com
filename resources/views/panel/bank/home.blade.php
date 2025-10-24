@extends('panel.inc.layout')
@section('title')Hesap Numaraları @endsection

@section('content')
    <h1 class="h3 mb-3">Hesap Numaraları</h1>

    <div class="card">

        <div class="card-body">
            <div class="row">
                @forelse($data as $v)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="text-center" style="color: green">{{ $v->title }}</h3>
                            </div>
                            <div class="card-body text-center">
                                @if($v->iban)<p class="card-text"><b>IBAN:</b> {{ $v->iban }}</p>@endif
                                @if($v->account_no)<p class="card-text"><b>Hesap Numarası:</b> {{ $v->account_no }}</p>@endif
                                @if($v->name)<p class="card-text"><b>Hesap Sahibi: </b>{{ $v->name }}</p>@endif
                                <a href="{{ route('balance.home') }}" class="btn btn-primary text-center">Bakiye Yükle</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <div class="alert alert-danger alert-dismissible" role="alert">
                            <div class="alert-message">
                                <h4 class="alert-heading">Kayıtlı hesap bulunamadı! </h4>
                                <p>Hesap bulunamadı lütfen daha sonra tekrar deneyin.</p>
                                <hr>
                                <div class="btn-list">
                                    <a href="{{ back()->getTargetUrl() ?? route('balance.home') }}" class="btn btn-light" type="button">Geri Dön</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse

            </div>
        </div>

    </div>
@endsection
