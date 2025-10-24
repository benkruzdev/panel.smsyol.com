@extends('admin.inc.layout')
@section('title')Anasayfa @endsection

@section('content')
    <style>
        .sortable{
            cursor:move;
        }
    </style>
    <div id="appCty">
    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="card-header">
                    <div class="float-right">
                        <button class="btn btn-success" data-toggle="modal" data-target="#centeredModalSuccess">
                            <i class="fas fa-plus-circle"></i> Yeni Kategori
                        </button>
                    </div>
                    <h1 class="h4 mb-2">Kategori Yönetimi</h1>
                </div>
                <div class="card-body" style='overflow-x:auto'>
                    <table border="0" class="table table-striped " id="tablo" style="width:100%">
                        <thead>
                        <tr>
                            <th>Sıra</th>
                            <th>Başlık</th>
                            <th>Simge</th>
                            <th>Durum</th>
                            <th>İşlem</th>
                        </tr>
                        </thead>
                        <tbody id="sortable">
                            @foreach($data as $value)
                                <tr id="item-{{$value->id}}">
                                    <td class="sortable">{{ $value->must }}</td>
                                    <td class="sortable">{{ $value->title }}</td>
                                    <td>
                                        <i class="align-middle mr-2 fab fa-fw fa-{{ $value->logo }} fa-3x"></i>
                                    </td>
                                    <td>{!! $value->status ? '<span class="badge badge-success"> Aktif </span>' : '<span class="badge badge-danger"> Pasif</span>' !!}</td>
                                    <td class="table-action">
                                        <a class="sil-bunu" id="{{ $value->id }}">Sil </a>/
                                        <a v-on:click="edit('{{ $value->id }}')" id="{{ $value->id }}"> Görüntüle</a>
                                    </td>
                                </tr>
                            @endforeach
                                <tr v-for="item in data">
                                    <td>1</td>
                                    <td>@{{ item.title }}</td>
                                    <td>@{{ item.logo }}</td>
                                    <td v-if="item.status == 1"><span class="badge badge-success"> Aktif </span></td>
                                    <td v-else><span class="badge badge-danger"> Pasif </span></td>
                                    <td class="table-action">
                                        <a class="sil-bunu" :id="item.id"><i class="align-middle"
                                                                                     data-feather="trash"></i></a>
                                        <a v-on:click="edit(item.id)" :id="item.id"><i class="align-middle"
                                                                                                          data-feather="edit"></i></a>
                                    </td>
                                </tr>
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
                    <h5 class="modal-title">Kategori Ekle!</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body m-3">
                    <div class="alert alert-danger alert-dismissible" role="alert" v-if="category.error">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <div class="alert-message">
                            <strong>Hata</strong> @{{ category.error }}
                        </div>
                    </div>
                    <div class="alert alert-success alert-dismissible" role="alert" v-if="category.success">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <div class="alert-message">
                            <strong>Başarılı!</strong> @{{ category.success }}
                        </div>
                    </div>
                    <form>
                        @csrf
                        <div class="form-group">
                            <label class="control-label">Başlık</label>
                            <input v-model="category.title" type="text" name="title" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Simge<small>  İkon listesi için: <a href="{{ route('admin.home.icon') }}" target="_blank">Tıkla!</a></small></label>
                            <input v-model="category.logo" type="text" name="logo" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="control-label">Renk</label>
                            <input v-model="category.color" type="color" name="color" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="control-label">Durum</label>
                            <select v-model="category.status" type="color" name="status" class="form-control">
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
                    <h5 class="modal-title">Kategori Düzenle - @{{ editCty.title }}</h5>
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
                            <label class="control-label">Simge<small>  İkon listesi için: <a href="{{ route('admin.home.icon') }}" target="_blank">Tıkla!</a></small></label>
                            <input v-model="editCty.logo" type="text" name="logo" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="control-label">Renk</label>
                            <input v-model="editCty.color" type="color" name="color" class="form-control">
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
                category: {
                    title: null,
                    logo: null,
                    color: null,
                    status: 1,
                    error: false,
                    success: false
                },
                data: [],
                editCty: [],
                error: false,
                success: false,
            },
            methods: {
                submit() {
                    this.category.error = false;
                    this.category.success = false;
                    axios.post('{{route('admin.categories.insert')}}', this.category)
                        .then(function (response) {
                            if (!Number.isInteger(response.data)) {
                                cty.category.error = response.data;
                            } else {
                                cty.category.success = 'Kategori başarıyla eklendi!'
                                var my_object = {
                                    id: response.data,
                                    title:cty.category.title,
                                    logo:cty.category.logo,
                                    color:cty.category.color,
                                    status: cty.category.status
                                };
                                cty.data.push(my_object)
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
                    axios.post('{{route('admin.categories.update')}}', this.editCty)
                        .then(function (response) {
                            if (response.data != 'Kategori başarıyla güncellendi!') {
                                cty.error = response.data;
                            } else {
                                cty.success = response.data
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
                    axios.post('{{route('admin.categories.get')}}', {
                        id: id
                    })
                        .then(function (response) {
                            var sendData = {
                                id: response.data.id,
                                title: response.data.title,
                                logo: response.data.logo,
                                color: response.data.color,
                                status: response.data.status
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
                    location.href = "/admin/kategori/sil/" + id;
                },
                function () {
                    alertify.error('Silme işlemi iptal edildi!');
                }
            ).set('labels', {ok: 'Onayla', cancel: 'İptal Et'});
        })


                $(function(){

                    $.ajaxSetup({
                        headers:{
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $('#sortable').sortable({
                        revert: true,
                        handle: ".sortable",
                        stop: function (event, ui) {
                            var data = $(this).sortable('serialize');
                            $.ajax({
                                type: "POST",
                                data: data,
                                url: "{{route('admin.categories.sortable')}}",
                                success: function (msg) {
                                    if (msg) {
                                        iziToast.success({
                                            title: 'Başarılı!',
                                            message: 'Yeniden sıralandırıldı.',
                                            position: 'topRight'
                                        });
                                    } else {
                                        iziToast.error({
                                            title: 'Hata!',
                                            message: 'Bir sorun oluştu.',
                                            position: 'topRight'
                                        });
                                    }
                                }
                            });

                        }
                    });
                    $('#sortable').disableSelection();

                });
    </script>
@endsection
