@extends('admin.inc.layout')
@section('title')Mesaj Yönetimi @endsection

@section('content')
    <div id="appCty">
    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="card-header">
                    <h1 class="h4 mb-2">Mesaj Yönetimi</h1>
                </div>
                <div class="card-body" style='overflow-x:auto'>
                    <table border="0" class="table table-striped " id="tablo" style="width:100%">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Üye</th>
                            <th>E-Posta</th>
                            <th>Konu</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody id="sortable">
                        @foreach($data as $k => $value)
                            <tr>
                                <td>{{ $k + 1 }}</td>
                                <td>{{ $value->userName }} (ID: {{$value->user_id}})</td>
                                <td>{{ $value->userEmail }}</td>
                                <td>{{ $value->subject }}</td>
                                <td>{!! $value->status ? '<span class="badge badge-success"> Okundu </span>' : '<span class="badge badge-danger"> Okunmadı</span>' !!}</td>
                                <td>{{ date('d.m.Y H:i', strtotime($value->created_at)) }}</td>
                                <td class="table-action">
                                    <a v-on:click="get('{{ $value->id }}')" id="{{ $value->id }}"><i
                                            class="align-middle"
                                            data-feather="eye"></i></a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
        <div class="modal fade" id="show" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Mesaj Görüntüle - @{{ data.subject }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body m-3">
                        <b>İsim Soyisim: </b> @{{ data.userName }} - (ID: @{{ data.userID }})<br>
                        <b>E-Posta Adresi: </b> @{{ data.userEmail }}<br>
                        <b>Konu: </b> @{{ data.subject }}<br>
                        <b>Mesaj: </b> @{{ data.message }}<br>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kapat</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        var cty = new Vue({
            el: '#appCty',
            data: {
                data: []
            },
            methods: {
                get(id) {
                    this.editCty = []
                    axios.post('{{route('admin.announcement.contactGet')}}', {
                        id: id
                    })
                        .then(function (response) {
                            var sendData = {
                                userName: response.data.userName,
                                userEmail: response.data.userEmail,
                                userID: response.data.user_id,
                                subject: response.data.subject,
                                message: response.data.message,
                                status: response.data.status,
                                created_at: response.data.created_at,
                            };
                            cty.data = sendData
                            $('#show').modal('show');
                        })
                        .catch(function (error) {
                        })
                }
            }
        });
        $(".sil-bunu").click(function () {
            id = $(this).attr('id');
            alertify.confirm('Silme işlemini onaylıyor musunuz?', 'Bu işlem geri alınamaz!',
                function () {
                    location.href = "/admin/bildirim/sil/" + id;
                },
                function () {
                    alertify.error('Silme işlemi iptal edildi!');
                }
            ).set('labels', {ok: 'Onayla', cancel: 'İptal Et'});
        })

    </script>
@endsection
