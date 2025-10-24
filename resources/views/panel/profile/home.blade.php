@extends('panel.inc.layout')
@section('title')Profil @endsection

@section('content')
    <h1 class="h3 mb-3">Profil</h1>

    <div class="row">
        <div class="col-md-12">


            <div class="card">
                <div class="card-header">

                    <h5 class="card-title mb-0">Profil Bilgileri</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('auth.profilePost') }}">
                        <div class="form-group">
                            <label for="inputFirstName">İsim Soyisim</label>
                            <input type="text" class="form-control" id="inputFirstName"
                                   value="{{ old('name') ?? Auth::user()->name }}"  name="name">
                        </div>
                        @csrf
                        <div class="form-group">
                            <label for="inputEmail4">E-Posta</label>
                            <input type="email" class="form-control" id="inputEmail4"
                                   value="{{ old('email') ?? Auth::user()->email }}"  name="email">
                        </div>
                        <div class="form-group">
                            <label for="inputEmail4">Şifre</label>
                            <input type="password" class="form-control" id="inputEmail4"
                                   value=""  name="password">
                        </div>

                        <div class="form-group">
                            <label for="inputEmail4">Tekrar Şifre</label>
                            <input type="password" class="form-control" id="inputEmail4"
                                   value=""  name="password_confirm">
                        </div>


                        <button type="submit" class="btn btn-primary">Değişiklikleri Kaydet</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
@endsection
