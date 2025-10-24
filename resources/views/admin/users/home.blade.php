@extends('admin.inc.layout')
@section('title')Kullanıcı Yönetimi @endsection
@section('content')
    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="card-header">
                    <h1 class="h4 mb-2">Kullanıcı Yönetimi</h1>
                </div>
                <div class="card-body"  style='overflow-x:auto'>
                    <table border="0" class="table table-striped " id="tablo" style="width:100%">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>İsim Soyisim</th>
                            <th>E-Posta</th>
                            <th>Bakiye</th>
                            <th>Üye Durumu</th>
                            <th>İşlem</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data as $value)
                            <tr>
                                <td>{{ $value->id }}</td>
                                <td>{{ $value->name }}</td>
                                <td>{{ $value->email }}</td>
                                <td>{{ $value->balance }}₺</td>
                                <td>
                                    {!! $value->status && $value->root ? '<span class="badge badge-pill badge-warning">ADMIN</span>' : null !!}
                                    {!! $value->status && !$value->root ? '<span class="badge badge-pill badge-success">KULLANICI</span>' : null  !!}
                                    {!! !$value->status ? '<span class="badge badge-danger">YASAKLI</span>' : null !!}
                                </td>
                                <td class="table-action">
                                    <a href="{{ route('admin.user.detail', [\Illuminate\Support\Str::slug($value->name, '-'), $value->id]) }}">
                                        Görüntüle
                                    </a> /
                                    <a class="sil-bunu" id="{{ $value->id }}">
                                        Sil
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<script>
    $(".sil-bunu").click(function () {
        id = $(this).attr('id');
        alertify.confirm('Silme işlemini onaylıyor musunuz?', 'Bu işlem geri alınamaz!',
            function () {
                location.href = "/admin/uyeler/sil/" + id;
            },
            function () {
                alertify.error('Silme işlemi iptal edildi!');
            }
        ).set('labels', {ok: 'Onayla', cancel: 'İptal Et'});
    })
</script>
@endsection
