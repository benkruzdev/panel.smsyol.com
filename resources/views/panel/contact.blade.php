@extends('panel.inc.layout')
@section('title')Anasayfa @endsection

@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3><strong>İletişim</strong> Formu</h3>
            <h6 class="card-subtitle text-muted mt-2">İstek/Öneri/Şikayet ve diğer konular hakkında iletişim formunu kullanarak bizimle iletişime geçebilirsiniz.</h6>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    @if($settings->address)<h5 class="card-title text-center"><i class="fas fa-home"></i> <b>Adres:</b> {{ $settings->address }}</h5>@endif
                    @if($settings->phone)<h5 class="card-title text-center"><i class="fas fa-phone"></i> <b>Telefon:</b> {{ $settings->phone }}</h5>@endif
                    @if($settings->email)<h5 class="card-title text-center"><i class="fas fa-comments"></i> <b>E-Posta:</b> {{ $settings->email }}</h5>@endif
                    <hr>
                </div>
                <div class="card-body">
                    <form action="{{ route('home.contactPost') }}" method="POST">
                        <div class="mb-3 row">
                            <label class="col-form-label col-sm-2 text-sm-right">İsim Soyisim</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" readonly placeholder="İsim Soyisim" value="{{ Auth::user()->name }}">
                            </div>
                        </div>
                        @csrf
                        <div class="mb-3 row">
                            <label class="col-form-label col-sm-2 text-sm-right">E-Posta Adresiniz</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="E-Posta Adresiniz" readonly value="{{Auth::user()->email }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-form-label col-sm-2 text-sm-right">Konu</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="Konu" name="subject" value="{{ old('subject') ?? null }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-form-label col-sm-2 text-sm-right">Mesajınız</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" name="message">{{ old('message') ?? null }}</textarea>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <div class="col-sm-10 ml-sm-auto">
                                <button type="submit" class="btn btn-primary">Gönder</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
