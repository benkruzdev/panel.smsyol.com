@extends('panel.inc.layout')
@section('title')PayTR Ödeme Sayfası @endsection

@section('content')
    <h1 class="h3 mb-3">PayTR Ödeme Sayfası</h1>

    <div class="card">
        <div class="card-header">

        </div>
        <div class="card-body">
            @if(isset($result) && $result['status'] == 'success')

                <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>
                <iframe src="https://www.paytr.com/odeme/guvenli/{{$result["token"]}}" id="paytriframe"
                        frameborder="0"
                        scrolling="no" style="width: 100%;height:100%;"></iframe>
                <script>
                    iFrameResize({}, '#paytriframe');
                </script>
            @else

                <div class="mb-3">
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="alert-message">
                            <h4 class="alert-heading">Ödeme Alınamadı! </h4>
                            <p>Hata Nedeni: {{ $result['reason'] ?? 'Geçersiz kullanım.'}}</p>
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
