@extends('admin.inc.layout')
@section('title')Bildirim Yönetimi @endsection

@section('content')
    <div id="appCty">
    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="card-header">
                    <div class="float-right">
                        <button class="btn btn-success" data-toggle="modal" data-target="#centeredModalSuccess">
                            <i class="fas fa-plus-circle"></i> Yeni Bildirim
                        </button>
                    </div>
                    <h1 class="h4 mb-2">Bildirim Yönetimi</h1>
                </div>
                <div class="card-body" style='overflow-x:auto'>
                    <table border="0" class="table table-striped " id="tablo" style="width:100%">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Başlık</th>
                            <th>İçerik</th>
                            <th>Durum</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody id="sortable">
                            @foreach($data as $k => $value)
                                <tr>
                                    <td>{{ $k + 1 }}</td>
                                    <td>{{ $value->title }}</td>
                                    <td>{{ $value->content }}</td>
                                    <td>{!! $value->status ? '<span class="badge badge-success"> Aktif </span>' : '<span class="badge badge-danger"> Pasif</span>' !!}</td>
                                    <td class="table-action">
                                        <a class="sil-bunu" id="{{ $value->id }}"><i class="align-middle"
                                                                                     data-feather="trash"></i></a>
                                        <a v-on:click="edit('{{ $value->id }}')" id="{{ $value->id }}"><i class="align-middle"
                                                                                     data-feather="edit"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="centeredModalSuccess" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bildirim Ekle!</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body m-3">
                    <div class="alert alert-danger alert-dismissible" role="alert" v-if="bell.error">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <div class="alert-message">
                            <strong>Hata</strong> @{{ bell.error }}
                        </div>
                    </div>
                    <div class="alert alert-success alert-dismissible" role="alert" v-if="bell.success">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <div class="alert-message">
                            <strong>Başarılı!</strong> @{{ bell.success }}
                        </div>
                    </div>
                    <form>
                        @csrf
                        <div class="form-group">
                            <label class="control-label">Başlık</label>
                            <input v-model="bell.title" type="text" name="title" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Bildirim İçeriği</label>
                            <input v-model="bell.content" type="text" name="title" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="control-label">Durum</label>
                            <select v-model="bell.status" type="color" name="status" class="form-control">
                                <option value="1">Aktif</option>
                                <option value="0">Pasif</option>
                            </select>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kapat</button>
                    <button v-on:click="submit()" type="button" class="btn btn-success">Kaydet</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bildirim Düzenle - @{{ editCty.title }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body m-3">
                    <div class="alert alert-danger alert-dismissible" role="alert" v-if="error">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <div class="alert-message">
                            <strong>Hata</strong> @{{ error }}
                        </div>
                    </div>
                    <div class="alert alert-success alert-dismissible" role="alert" v-if="success">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <div class="alert-message">
                            <strong>Başarılı!</strong> @{{ success }}
                        </div>
                    </div>
                    <form>
                        @csrf
                        <div class="form-group">
                            <label class="control-label">Başlık</label>
                            <input v-model="editCty.title" type="text" name="title" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Bildirim İçeriği</label>
                            <input v-model="editCty.content" type="text" name="title" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="control-label">Durum</label>
                            <select v-model="editCty.status" name="status" class="form-control">
                                <option value="1">Aktif</option>
                                <option value="0">Pasif</option>
                            </select>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kapat</button>
                    <button v-on:click="update()" type="button" class="btn btn-success">Güncelle</button>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script>
        var cty = new Vue({
            el: '#appCty',
            data: {
                bell: {
                    content: null,
                    error: false,
                    success: false,
                    status: 1,
                },
                editAnn: [],
                editCty: [],
                error: false,
                success: false,
            },
            methods: {
                submit() {
                    this.bell.error = false;
                    this.bell.success = false;
                    axios.post('{{route('admin.announcement.bellInsert')}}', this.bell)
                        .then(function (response) {
                            if (!Number.isInteger(response.data)) {
                                cty.bell.error = response.data;
                            } else {
                                cty.bell.success = 'Bildirim başarıyla eklendi!'
                                setInterval(function(){
                                    window.location.reload(false);
                                },1200);
                            }
                        })
                        .catch(function (error) {
                            cty.error = 'Bir sorun oluştu.'
                        })
                },
                update() {
                    this.error = false;
                    this.success = false;
                    axios.post('{{route('admin.announcement.bellUpdate')}}', this.editCty)
                        .then(function (response) {
                            if (response.data != 1) {
                                cty.error = response.data;
                            } else {
                                cty.success = 'Bildirim başarıyla güncellendi!'
                                setInterval(function(){
                                    window.location.reload(false);
                                },1200);
                            }
                        })
                        .catch(function (error) {
                            cty.error = 'Bir sorun oluştu.'
                        })
                },
                edit(id){
                    this.editCty = []
                    axios.post('{{route('admin.announcement.bellGet')}}', {
                        id: id
                    })
                        .then(function (response) {
                            var sendData = {
                                id: response.data.id,
                                title: response.data.title,
                                content: response.data.content,
                                status: response.data.status,
                            };
                            cty.editCty = sendData
                            $('#editModal').modal('show');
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
