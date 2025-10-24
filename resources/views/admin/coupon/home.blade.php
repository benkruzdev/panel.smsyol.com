@extends('admin.inc.layout')
@section('title')Kupon Yönetimi @endsection

@section('content')
    <div class="col-12">
        <div class="float-right">
            <button class="btn btn-success" data-toggle="modal" data-target="#centeredModalSuccess">
                <i class="fas fa-plus-circle"></i> Yeni Kupon
            </button>
        </div>
        <h1 class="h3 mb-3">Kupon Yönetimi</h1>
    </div>
    <div id="coupon">
        <div class="col-12 ">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs pull-right" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tab-1">Kuponlar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-2">Kupon Kullanım Geçmişi</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-1" role="tabpanel">

                            <table border="0" class="table table-striped" id="tablo" style="width:100%">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Kupon Kodu</th>
                                    <th>Stok</th>
                                    <th>Bakiye</th>
                                    <th>Oluşturma Tarihi</th>
                                    <th>Bitiş Tarihi</th>
                                    <th>İşlemler</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($data['coupons'] as $k => $v)
                                    <tr>
                                        <td>{{ $k +1 }}</td>
                                        <td>{{ $v->code }}</td>
                                        <td>{{ $v->stock === null ? 'Sınırsız' : $v->stock }}</td>
                                        <td>{{ $v->amount }}TL</td>
                                        <td>{{ date('d.m.Y H:i:s', strtotime($v->created_at)) }}</td>
                                        <td>{{ $v->expire ? date('d.m.Y H:i:s', strtotime($v->expire)) : 'Süresiz' }}</td>
                                        <td class="table-action">
                                            <a v-on:click="edit({{$v->id}})"><img src="/panel/images/islemler/edit.svg" width="14"></a>
                                            <a id="{{ $v->id }}" class="delete-row"><img src="/panel/images/islemler/trash.svg"
                                                                                  width="14"></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </div>
                        <div class="tab-pane fade" id="tab-2" role="tabpanel" style='overflow-x:auto'>
                            <h5 class="card-title">Kullanılan kuponların geçmişini detaylı bir şekilde
                                görebilirsiniz..</h5>
                            <table border="0" class="table table-striped" id="tablo1" style="width:100%">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Üye</th>
                                    <th>E-Posta</th>
                                    <th>Kupon Kodu</th>
                                    <th>Kupon Tutarı</th>
                                    <th>Kullanım Tarihi</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['logs'] as $k => $v)
                                        <tr>
                                            <td>{{ $k +1 }}</td>
                                            <td>{{ $v->name }} (ID:{{ $v->userID }})</td>
                                            <td>{{ $v->email }}</td>
                                            <td>{{ $v->code }}</td>
                                            <td>{{ $v->amount }}TL</td>
                                            <td>{{ date('d.m.Y H:i', strtotime($v->created_at)) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Kupon Düzenle - @{{ editCty.code }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body m-3">
                        <form>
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
                            <div class="form-group">
                                <label class="control-label">Kupon Kodu</label>
                                <input type="text" name="code" class="form-control" v-model="editCty.code">
                            </div>
                            <div class="form-group">
                                <label class="control-label">Stok - Boş Bırakılırsa Stoksuz -</label>
                                <input type="number" name="stock" class="form-control"
                                       v-model="editCty.stock">
                            </div>

                            <div class="form-group">
                                <label class="control-label">Bakiye Miktarı</label>
                                <input type="number" min="1" name="amount" class="form-control"
                                       v-model="editCty.amount">
                            </div>
                            <div class="form-group">
                                <label class="control-label">Kupon Bitiş Tarihi - Boş Bırakılırsa Süresiz -</label>
                                <input type="datetime-local" name="expire" class="form-control"
                                       v-model="editCty.expire">
                            </div>

                            <div class="form-group">
                                <label class="control-label">Durum</label>
                                <select name="status" v-model="editCty.status" class="form-control">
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
    <div class="modal fade" id="centeredModalSuccess" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kupon Ekle!</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body m-3">
                    <form action="{{ route('admin.coupon.save') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="control-label">Kupon Kodu</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code') ?? null }}">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Stok - Boş Bırakılırsa Stoksuz -</label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock') ?? null }}">
                        </div>

                        <div class="form-group">
                            <label class="control-label">Bakiye Miktarı</label>
                            <input type="number" min="1" name="amount" class="form-control"
                                   value="{{ old('amount') ?? null }}">
                        </div>

                        <div class="form-group">
                            <label class="control-label">Kupon Bitiş Tarihi - Boş Bırakılırsa Süresiz -</label>
                            <input type="date" name="expire" class="form-control" value="{{ old('expire') ?? null }}">
                        </div>

                        <div class="form-group">
                            <label class="control-label">Durum</label>
                            <select name="status" class="form-control">
                                <option value="1">Aktif</option>
                                <option value="0">Pasif</option>
                            </select>
                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kapat</button>
                    <button type="submit" class="btn btn-success">Kaydet</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        var cty = new Vue({
            el: '#coupon',
            data: {
                editCty: [],
                error: false,
                success: false,
            },
            methods: {
                update() {
                    this.error = false;
                    this.success = false;
                    axios.post('{{route('admin.coupon.update')}}', this.editCty)
                        .then(function (response) {
                            if (response.data != 'Kupon kodu başarıyla güncellendi!') {
                                cty.error = response.data;
                            } else {
                                cty.success = response.data
                                setInterval(function () {
                                    window.location.reload(false);
                                }, 1200);
                            }
                        })
                        .catch(function (error) {
                            cty.error = 'Bir sorun oluştu.'
                        })
                },
                edit(id) {
                    this.editCty = []
                    axios.post('{{route('admin.coupon.get')}}', {
                        id: id
                    })
                        .then(function (response) {
                            var sendData = {
                                id: response.data.id,
                                code: response.data.code,
                                stock: response.data.stock,
                                amount: response.data.amount,
                                expire: response.data.expire,
                                status: response.data.status
                            };
                            cty.editCty = sendData
                            $('#editModal').modal('show');
                        })
                }
            }
        });
        $('#tablo1').DataTable({
            "language": {
                "sDecimal": ",",
                "sEmptyTable": "Veri bulunamadı!",
                "sInfo": "_TOTAL_ kayıttan _START_ - _END_ arasındaki kayıtlar gösteriliyor",
                "sInfoEmpty": "Kayıt yok",
                "sInfoFiltered": "(_MAX_ kayıt içerisinden bulunan)",
                "sInfoPostFix": "",
                "sInfoThousands": ".",
                "sLengthMenu": "Sayfada _MENU_ kayıt göster",
                "sLoadingRecords": "Yükleniyor...",
                "sProcessing": "İşleniyor...",
                "sSearch": "Ara:",
                "sZeroRecords": "Eşleşen kayıt bulunamadı",
                "oPaginate": {
                    "sFirst": "İlk",
                    "sLast": "Son",
                    "sNext": "Sonraki",
                    "sPrevious": "Önceki"
                },
                "oAria": {
                    "sSortAscending": ": artan sütun sıralamasını aktifleştir",
                    "sSortDescending": ": azalan sütun sıralamasını aktifleştir"
                },
                "select": {
                    "rows": {
                        "_": "%d kayıt seçildi",
                        "0": "",
                        "1": "1 kayıt seçildi"
                    }
                }
            }
        });

    </script>
<script>
    $(".delete-row").click(function () {
        id = $(this).attr('id');
        alertify.confirm('Silme işlemini onaylıyor musunuz?', 'Bu işlem geri alınamaz!',
            function () {
                location.href = "/admin/kupon-yonetimi/sil/" + id;
            },
            function () {
                alertify.error('Silme işlemi iptal edildi!');
            }
        ).set('labels', {ok: 'Onayla', cancel: 'İptal Et'});
    })
</script>
@endsection
