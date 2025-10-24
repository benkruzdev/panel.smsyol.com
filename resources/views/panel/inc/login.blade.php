<!DOCTYPE html>
<html lang="tr">

<head>
    <title>{{$settings->title}} - Giriş Yap</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--===============================================================================================-->
    <link rel="shortcut icon" href="{{ $settings->favicon }}" type="image/png">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/panel/vendor/bootstrap/css/bootstrap.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/panel/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/panel/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/panel/vendor/animate/animate.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/panel/vendor/css-hamburgers/hamburgers.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/panel/vendor/animsition/css/animsition.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/panel/vendor/select2/select2.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/panel/vendor/daterangepicker/daterangepicker.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="/panel/css/util.css">
    <link rel="stylesheet" type="text/css" href="/panel/css/main.css">
    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.css"
          integrity="sha512-DIW4FkYTOxjCqRt7oS9BFO+nVOwDL4bzukDyDtMO7crjUZhwpyrWBFroq+IqRe6VnJkTpRAS6nhDvf0w+wHmxg=="
          crossorigin="anonymous"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"
            integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA=="
            crossorigin="anonymous"></script>
    <!--===============================================================================================-->
    @if($settings->recaptcha_key && $settings->recaptcha_secret_key)
        <script>
            var guvenlik1;
            var onloadCallback = function () {
                guvenlik1 = grecaptcha.render('guvenlik1', {
                    'sitekey': '{{ $settings->recaptcha_key }}',
                    'theme': 'light'
                });
            };
        </script>
        <script src='https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit&hl=tr' async
                defer></script>
    @endif
</head>

<body>

<div class="limiter" id="login">
    <div class="container-login100">
        <div class="wrap-login100 p-l-55 p-r-55 p-t-65 p-b-50">
            <form class="login100-form validate-form" action="javascript:void(0)" method="">
					<span class="login100-form-title p-b-33">
						Giriş Yap
					</span>

                <div class="wrap-input100 validate-input" data-validate="E-Posta adresini giriniz.">
                    <input v-model="form.email" class="input100" type="text" name="email" placeholder="E-Posta" autofocus required>
                    <span class="focus-input100-1"></span>
                    <span class="focus-input100-2"></span>
                </div>

                <div class="wrap-input100 rs1 validate-input" data-validate="Şifre giriniz.">
                    <input v-model="form.password" class="input100" type="password" name="password" placeholder="Şifre" required>
                    <span class="focus-input100-1"></span>
                    <span class="focus-input100-2"></span>
                </div>
                <br>
                @if($settings->recaptcha_key && $settings->recaptcha_secret_key)
                    <div class="text-center" id="guvenlik1"></div><br>
                @endif
                <div class="container-login100-form-btn m-t-20">
                    <button v-on:click="submit()" class="login100-form-btn">
                        Giriş Yap
                    </button>
                </div>

                <div class="text-center">
						<span class="txt1">

						</span>

                    <a href="{{ route('registerHome') }}" class="txt2 hov1">
                        <br>Üye Ol
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@if(session('error'))
    <script>
        iziToast.error({
            title: 'Hata!',
            message: '{{session('error')}}',
            position: 'topRight'
        });
    </script>
@elseif(session('success'))
    <script>
        iziToast.success({
            title: 'Başarılı!',
            message: '{{session('success')}}',
            position: 'topRight'
        });
    </script>
@endif
@if($errors->any())
    <script>
        iziToast.error({
            title: 'Hata!',
            message: '{{$errors->first()}}',
            position: 'topRight'
        });
    </script>
@endif
<script>
    var login = new Vue({
        el: '#login',
        data: {
            form: {
                email: null,
                password: null
            }
        },
        methods: {
            submit(){

                axios.post('{{route('loginPost')}}', this.form)
                    .then(function (response) {
                        if(response.data != 'Başarılı bir şekilde giriş yapıldı!'){
                            Swal.fire({
                                icon: 'error',
                                title: 'Hata...',
                                text: response.data,
                            })
                        }else{
                            Swal.fire({
                                icon: 'success',
                                title: 'Başarılı...',
                                text: response.data,
                            })
                            setInterval(function(){
                                window.location.reload(false);
                            },1200);
                        }
                    })
            }
        }
    });
</script>

<!--===============================================================================================-->
<script src="/panel/vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
<script src="/panel/vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
<script src="/panel/vendor/bootstrap/js/popper.js"></script>
<script src="/panel/vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
<script src="/panel/vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
<script src="/panel/vendor/daterangepicker/moment.min.js"></script>
<script src="/panel/vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
<script src="/panel/vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
<script src="js/main.js"></script>

</body>

</html>
