@extends('panel.inc.layout')
@section('title')Numaralarım @endsection

@section('content')
    <div id="myNumbers">
        <div class="card">
            <div class="row">
                <div class="col-12">
                    <div class="card-header">
                        <div class="float-right">
                            <a href="{{ route('home') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle"></i> Numara Al
                            </a>
                        </div>
                        <h1 class="h4 mb-2">Numaralarım</h1>
                        <small>Satın aldığınız numarayı ilk 10 dakika içerisinde iptal edebilirsiniz.</small>
                    </div>
                    <div class="card-body" style='overflow-x:auto'>
                        <table border="0" class="table table-striped " id="" style="width:100%">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Kategori</th>
                                <th>Servis</th>
                                <th>Ücret</th>
                                <th>Numara</th>
                                <th>Mesaj</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in numberData">
                                    <td>@{{ index+1 }}</td>
                                    <td>@{{ item.categoryTitle }}</td>
                                    <td>@{{ item.serviceTitle }}</td>
                                    <td>@{{ item.price }}TL</td>
                                    <td>@{{ item.number }}</td>
                                    <td v-if="item.status === 'WAIT'">
                                        <span class="badge badge-warning">Mesaj bekleniyor..</span>
                                        <div class="spinner-border spinner-border-sm text-warning mr-2" role="status">
                                            <span class="sr-only">Yükleniyor...</span>
                                        </div>
                                        <button v-on:click="cancel(item.id)" v-if="item.timer" type="submit" class="btn btn-light">İptal Et</button>
                                       <span v-if="item.timer" class="badge badge-pill badge-success">@{{ item.time }} / 10:00</span>
                                    </td>
                                    <td v-else-if="item.status == 'CANCEL'"><span class="badge badge-danger">Numara İptal Edildi</span></td>
                                    <td v-else><span class="badge badge-pill badge-success">Onay Kodu: @{{ item.message }}</span></td>
                                </tr>
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        var myNumbers = new Vue({
            el: '#myNumbers',
            data: {
                numberData: {},
                now: null
            },
            methods: {
                getMyNumber() {
                    axios.post('{{route('number.getMyNumber')}}')
                        .then(function (response) {
                            myNumbers.numberData = response.data;
                        })
                },
                cancel(val) {
                    Swal.fire({
                        title: 'Yükleniyor..',
                        allowOutsideClick: false,
                        closeClick: false
                    })
                    Swal.showLoading()
                    axios.post('{{route('number.cancelNumber')}}', {val: val})
                        .then(function (response) {
                            if(response.data == 1){
                                iziToast.success({
                                    title: 'Başarılı!',
                                    message: 'Numara başarıyla iptal edildi. Bakiyeniz iade edilmiştir.',
                                    position: 'topRight'
                                });
                            }else{
                                iziToast.error({
                                    title: 'Hata!',
                                    message: 'Numara iptal edilemedi. Lütfen bir süre sonra tekrar deneyin.',
                                    position: 'topRight'
                                });
                            }
                        })
                        .finally(() => {
                            Swal.close()
                            myNumbers.getMyNumber()
                        });
                }
            }
        });
        myNumbers.getMyNumber();
        setInterval(function(){ myNumbers.getMyNumber() }, 3000);

    </script>
@endsection
