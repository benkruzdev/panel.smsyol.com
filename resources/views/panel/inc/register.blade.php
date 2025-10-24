<!DOCTYPE html>
<html lang="tr">

<head>
    <title>{{$settings->title}} - Üye Ol</title>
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
                    Üye Ol
                </span>

                <div class="wrap-input100 validate-input">
                    <input v-model="form.name" class="input100" type="text" name="name" placeholder="İsim Soyisim" autofocus required>
                    <span class="focus-input100-1"></span>
                    <span class="focus-input100-2"></span>
                </div>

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

                <div class="wrap-input100 rs1 validate-input" data-validate="Tekrar Şifre giriniz.">
                    <input v-model="form.password_again" class="input100" type="password" name="password_again" placeholder="Tekrar Şifre" required>
                    <span class="focus-input100-1"></span>
                    <span class="focus-input100-2"></span>
                </div>

                <div class="wrap-input100">
                    <input type="checkbox" id="acceptTerms" v-model="form.acceptTerms" required>
                    <label for="acceptTerms" class="txt1">Sözleşmeyi okudum ve kabul ediyorum</label>
                </div>

                <div class="text-center">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Modal Styles */
        .modal-body ol {
            overflow-wrap: break-word;
            margin-bottom: 1rem;
            list-style: decimal;
            color: rgb(122, 122, 122);
            font-family: Roboto, sans-serif;
            letter-spacing: -0.16px;
            margin-left: 20px;
        }
    </style>
</head>
<body>

<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#termsModal">
    Sözleşmeyi İncele
</button>

<!-- Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Kullanım Şartları</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ol>
                     <!-- wp:heading -->
<h2 class="wp-block-heading">Kullanım Şartları</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Lütfen sitemizi kullanmadan önce Kullanım Koşullarını dikkatlice okuyunuz. Sitemizi kullanan ve alışveriş yapan her kullanıcı aşağıdaki şartları okumuş ve kabul etmiş sayılır. Sizler (Kullanıcı) olarak anılmakta olup sitede sunulan tüm hizmetleri kullanırken aşağıdaki şartlara tabi olduğunuzu, sitemize üye olduğunuz, sitemizden hizmet aldığınız, sitemize bakiye yüklediğiniz anda; bağlı olduğunuz yasalara göre sözleşme imzalama hakkına, yetkisine ve hukuki ehliyetine sahip olduğunuzu, 18 yaşın üzerinde olduğunuzu, bu sözleşmeyi okuduğunuzu, anladığınızı ve sözleşmede yazan şartlarla bağlı olduğunuzu kabul etmiş sayılırsınız.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Kullanım Koşulları sitemizin ana sayfasında en üstte yer alan menüde bulunmakla beraber bakiye yükleme sayfasında da yer almaktadır. Bu yüzden sitemizin ana sayfasını ziyaret etmeniz, bakiye yükleme eylemlerini gerçekleştirmeniz durumunda Kullanım Koşullarını kabul etmiş sayılırsınız.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>SmsOnays.Com, dilediği zaman sitede sunulan hizmetleri ve işbu sözleşme şartlarını kısmen veya tamamen değiştirebilir. Değişiklikler sitede yayınlandığı tarihten itibaren geçerli olacaktır. Değişiklikleri takip etmek kullanıcının sorumluluğundadır. Kullanıcı, sunulan hizmetlerden yararlanmaya devam etmekle bu değişiklikleri de kabul etmiş sayılır.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>SmsOnays.Com, "Kullanım Koşulları" maddelerini her zaman değiştirme hakkına sahiptir. İşbu Kullanım Koşullarının değişen hükümleri, bu sayfada ilan edildikleri tarihte geçerlilik kazanmaktadır. Bu değişikliklerden haberdar olabilmek için lütfen her sipariş ve bakiye yükleme işleminiz öncesinde mutlaka Kullanım Koşulları sayfasını okuyunuz.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Kullanıcı, Üyelik ve Kullanım Şartları</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol><!-- wp:list-item -->
<li>Fiyatlar, sunulan ürün ve hizmetler üzerinde değişiklik yapma hakkımız her zaman saklıdır.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sitemize erişim sağladığınız anda tersine mühendislik yapmayacağınızı, kaynak kodunu bulmak veya elde etmek amacına yönelik herhangi bir başka işlemde bulunmayacağınızı taahhüt edersiniz. Belirtilen türde herhangi bir girişimde bulunmanız durumunda doğacak zararlardan sorumlu olacağınızı, hakkınızda hukuki ve cezai işlem yapılacağını peşinen kabul edersiniz.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sitemize erişim sağladığınızda anda site içindeki faaliyetlerinizde, sitenin herhangi bir bölümünde, iletişimlerinde (WhatsApp, Mail vb.) genel ahlaka ve adaba aykırı, kanuna aykırı, 3. kişilerin haklarını zedeleyen, yanıltıcı, saldırgan, müstehcen, pornografik, kişilik haklarını zedeleyen, telif haklarına aykırı, yasa dışı faaliyetleri teşvik eden içerikler üretmeyeceğinizi, paylaşmayacağınızı ve hizmetlerimizi bu tarz davranışlar için kullanmayacağınızı kabul edersiniz. Aksi halde oluşacak zarardan ve yasal süreçten tamamen kendiniz sorumlusunuzdur ve bu davranışların tespit edilmesi durumunda ‘SmsOnays.Com’ yetkilileri, bu tür üyelerin hesaplarını askıya alabilir, sona erdirebilir ve yasal süreç başlatma hakkını saklı tutar. Bu sebeple yargı mercilerinden etkinlik veya kullanıcı hesapları ile ilgili bilgi talepleri gelirse paylaşma hakkını saklı tutar.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sitenin üyelerinin birbirleri veya üçüncü şahıslarla olan ilişkileri kendi sorumluluğundadır.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sitemize üye olduğunuz anda; sadece tanıtım, reklam, kampanya, promosyon, duyuru vb. pazarlama faaliyetleri kapsamında kullanılması ile sınırlı olmak üzere, SmsOnays.Com’un sahibi olan firmanın kendisine ait iletişim, portföy durumu ve demografik bilgilerini iştirakleri ya da bağlı bulunduğu grup şirketleri ile üyeye ait olan adı-soyadı, adresi, telefon numarası, cep telefonu, e-posta adresi gibi bilgilerin paylaşılmasına muvafakat ettiğinizi kabul ve beyan edersiniz. Bu kişisel bilgiler firma bünyesinde müşteri profili belirlemek, müşteri profiline uygun promosyon ve kampanyalar sunmak ve istatistiksel çalışmalar yapmak amacıyla kullanılabilecektir.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Bir önceki maddede (5.) belirtilen bilgiler; ancak resmi makamlarca usulü dairesinde bu bilgilerin talep edilmesi halinde ve yürürlükteki emredici mevzuat hükümleri gereğince resmi makamlara açıklama yapılmasının zorunlu olduğu durumlarda resmi makamlara açıklanabilecektir.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>SmsOnays.Com üzerinde üyelik oluşturan, ödeme yapan herkes doğru, eksiksiz ve güncel kayıt bilgilerini vermek zorundadır. Aksi halde kullanım sözleşmesi ihlal edilmiş sayılacak ve Kullanıcı bilgilendirilmeksizin hesap kapatılabilecektir.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Kullanıcı, SmsOnays.Com ve üçüncü taraf sitelerdeki şifre ve hesap güvenliğinden kendisi sorumludur. Aksi halde oluşacak veri kayıplarından ve güvenlik ihlallerinden veya donanım ve cihazların zarar görmesinden SmsOnays.Com sorumlu tutulamaz.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>SmsOnays.Com ürünlerinden herhangi birini satın alan "kullanıcı", almış olduğu ürünü "Türk Ceza Kanunu" maddelerine aykırı hiçbir işlemde kullanamaz, sitemizde bulunan herhangi bir kategoride yer alan herhangi bir ürünü satın alan "kullanıcı" ilgili ürünü TCK'a göre suç/illegal/yasadışı sayılan hiçbir işlemde kullanmayacağını kabul ve taahhüt etmiş sayılır. Alınan ürünün suç unsuru barındıran işlemlerde kullanılması halinde resmi makamlarca usulü dairesinde bu bilgilerin talep edilmesi ve yürürlükteki emredici mevzuat hükümleri gereğince resmi makamlara açıklama yapılmasının zorunlu olduğu durumlarda "kullanıcı" ile alakalı resmi kurum tarafından talep edilen tüm bilgiler resmi makam ve kurumlar ile paylaşılacaktır.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Ödeme ve Sipariş Şartları</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"start":10} -->
<ol start="10"><!-- wp:list-item -->
<li>Web ödeme sistemi aracılığıyla ödeme yapıldıktan sonra iade yapılmamaktadır, SmsOnays.Com bakiye mantığı ile çalıştığı için başarısız işlemlerde sizden bir ücret alınmaz ve paranız SmsOnays.Com bakiyesi olarak SmsOnays.Com hesabınıza iade edilir. Bakiyenizi aynı servise ait farklı bir ülke için veya farklı bir servis için kullanabilirsiniz, iade işlemi sadece Smsonay bakiyesi olarak yapılmaktadır.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>SMS aldığınız platformların yapacağı politika değişikliklerine bağlı olarak iade talep edemezsiniz. SmsOnays.Com seçilen "x" platformda hesap oluşturma veya oturum açma ve benzeri aksiyonlar için tek kullanımlık SMS hizmeti sunar. Taahhüt ettiğimiz ekstra bir işlem veya verdiğimiz başka herhangi bir garanti yoktur.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>SmsOnays.Com hiçbir zaman kredi kartı bilgilerinizi veya üyelik şifrenizi doğrulamanızı isteyen e-postalar yollamaz.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Minimum ödeme tutarı "10₺" olarak belirlenmiş olup herhangi bir üst limit yoktur, 10₺ taban fiyat olmakla beraber dilediğiniz miktarda bakiye yükleyebilirsiniz.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Kartınızın bakiyesinin yetersiz olması gibi kart ve banka hesabından kaynaklanan veya işlem sırasında meydana gelebilecek herhangi bir teknik nedenden dolayı ödeme işleminin gerçekleşmemesi durumunda SmsOnays.Com sorumlu olmayacaktır.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Ödeme işlemi sırasında yönlendirme sayfasını kapatmanız, cihazınızın internet ile bağlantısını kesmeniz veya istemsiz olarak bağlantının gitmesi durumunda yüklediğiniz bakiye hesabınıza eklenmeyebilir. Lütfen bu gibi durumlarda site üzerinden destek bileti oluşturun.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Bakiye yükleme işlemi tek bir kredi veya banka kartından tek seferde yapılması gerekmektedir, parçalı ödeme yapılması mümkün değildir.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Yüklediğiniz tutar 7/24 otomatik olarak hesabınıza bakiye olarak eklenir.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Yeterli miktarda SmsOnays.Com bakiyeniz bulunması durumunda dilediğiniz servisten dilediğiniz ülkeye ait tek kullanımlık SMS/mobil onay hizmeti satın alabilirsiniz.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sipariş vermeden önce seçmiş olduğunuz servisin ve ülkenin istediğiniz servis ve ülke ile aynı olduğunu kontrol etmek sizin sorumluluğunuzdadır. Sipariş verildikten sonra size verilen numarayı seçmiş olduğunuz platformda numara bölümüne girip numaraya SMS kodu yönlendirmesi yapmadan siparişinizin doğrulunu kontrol edin, eğer hatalı bir sipariş yaptıysanız "siparişlerim" sayfasında ilgili numaranın satırında en sağda bulunan "vazgeç" butonu aracılığı ile iptal edebilirsiniz. Vazgeç butonuna tıklayarak siparişi iptal ederseniz bakiyeniz hiçbir kesinti olmadan SmsOnays.Com hesabınıza otomatik olarak iade edilmektedir.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sipariş verdikten sonra size verilen numarayı seçmiş olduğunuz platformda numara bölümüne girip numaraya SMS kodu yönlendirmesi yaparsanız ve yaptığımı SMS yönlendirmesi sonucunda numara kod gelirse bu işlem "başarılı" olarak sonuçlanmış sayılır ve hiçbir durumda başarılı işlemler için ücret iadesi yapılmaz.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Siparişler bölümünde ki "kod" sütunu 3 saniyede bir güncellenmektedir. Bu yüzden vazgeçtiğiniz işlemlerde onay işlemi yaptığınız site veya uygulamada gelen kodu girmeniz gereken pencereyi kapatmadan siparişlerim sayfasında ki ilgili sütunun tekrar güncelleneceği ana kadar kodun gelmiş olma ihtimaline karşılık bir süre beklemeniz gerekmektedir.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sipariş verildikten sonra kod geldiğinde, kodu ilgili platforma kod geçerliliğini yitirmeden girmek üyenin sorumluluğundadır. Kodu zamanında girmediğiniz için başarısız olan işlemlerde geri iade yapılmamaktadır.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sipariş verildikten sonra kod gelene kadar veya işleminiz iptal olana kadar SmsOnays.Com panelinizden ayrılmayın. Kod gelmiyor diye işlem tamamen iptal olmadan panelden çıkış yaparsanız ve kod gelirse bu işlem için para iadesi yapılmamaktadır.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>SmsOnays.Com sizlere daha fazla ülke ve daha fazla servisi daha uygun fiyatlara sunabilmek için farklı tedarikçiler ile çalışmaktadır. Dilediğiniz servisten dilediğiniz siparişi verebilirsiniz. SMS veya numara gelmemesi durumunda hizmet bedeli SmsOnays.Com hesabınıza Smsonay bakiyesi olarak iade edilir.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Numaralarımız seçtiğiniz platformda ilk defa ve tek bir sefer kullanılacak şekilde oluşturulan sanal ve servise göre sanal olmayan numaralardır. Sipariş verdiğiniz anda numara sadece tek bir sefer SMS alabilmeniz için aktif edilir, işlem tamamlandıktan sonra iptal edilir ve silinir. Aynı numaraya 2. kez SMS alamazsınız. Bu yüzden numaralar ile sıfır hesaplar oluşturmanız önerilmez, numaralar ile oluşturulan sıfır hesaplar ile tekrar giriş yaptığınızda SMS onayına düşebilirsiniz. Bu durumda aynı numara ile 2. kez SMS alamayacağınız için hesap kilitlenebilir. Bu yüzden hesaba erişebileceğiniz tek noktayı alacağınız numara üzerine kurgulamamanız tavsiye edilir. Bu durumda SmsOnays.Com herhangi bir sorumluluk kabul etmemektedir, atacağınız her adımı ve yapacağınız her işlemi numaraların tek kullanımlık olduğunu bilerek yapmak kendi sorumluluğunuzdadır. SmsOnays.Com olarak tek kullanımlık SMS hizmeti veriyoruz.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>SmsOnays.Com sadece SMS'in size ulaşmasını sağlar, SMS iletildiği an bu işlem için ücret alınır. SMS'i teslim aldıktan sonra oluşabilecek tüm olumsuz durumlar (spam yaptığınız için ilgili platformun kabul etmemesi, kodu yanlış girip deneme hakkınızı kaybetmeniz, kodun girileceği süreyi geçirmeniz vb.) tamamen kendi sorumluluğunuzdadır. Bu tarz durumlarda iade alamazsınız, aynı numaraya 2. kez SMS alamazsınız. Bu durumda yeni onay almak için yeni bir sipariş vermeniz gerekir.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>SmsOnays.Com sadece numaraya gönderilen ilk SMS'i alır. Aldığınız numaraya aktif olduğu süre boyunca kod gelmezse lütfen aynı numaraya ikinci kez kod istemek yerine yeni bir numara sipariş edin ve yeni numaranıza yeni bir SMS alın.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>İptal ve İade Şartları</p>
<!-- /wp:paragraph -->

<!-- wp:list {"ordered":true,"start":28} -->
<ol start="28"><!-- wp:list-item -->
<li>SmsOnays.Com ödemelerini sadece Shopier, WeePay üzerinden almaktadır. Bu yüzden iade yapılması gereken durumlarda sadece Shopier, WeePay üzerinden iade işlemi yapılmaktadır.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Vazgeçme işlemi SMS gelmemesi durumunda işlemin ilk 10 dakikası siparişler sayfasından manuel olarak yapılabilir. 10 dakikanın sonunda SMS hala gelmemiş olursa sistem işlemi iptal eder ve bakiyenizi iade eder.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Alınan numaralar kullanımdan sonra başka birisine iletilebilir. Bu durumda iade yapılmamaktadır.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Numarayı kullanacağınız platformda girmek suretiyle SMS gönderildikten sonra siparişler sayfasında durum sütunu "başarılı" olduğu yani doğrulama kodu geldiği andan itibaren hiçbir nedenle işlem iptal edilemez, bakiye iade edilemez.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>"Başarısız" işlemler ile alakalı verdiğimiz tek garanti SMS kodunun gelmemesi durumunda ilgili sipariş için SmsOnays.Com hesabınızdan çekilen hizmet bedelinin SmsOnays.Com hesabınıza Smsonay bakiyesi olarak iade edileceğidir. 32. Herhangi bir zamanda herhangi bir tedarikçiye ait numaralar kullanım dışı olabilir. SmsOnays.Com ana dağıtımcı değildir, ana dağıtımcı kaynaklı sorunlara müdahale etme şansımız yoktur. Bu durumda iade talep edilemez. Mevcut bakiyeniz ile aynı tedarikçinin farklı ülkelere ait numaralarını veya direk farklı bir tedarikçimize ait numaraları deneyebilirsiniz.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Tedarikçi ve Stok Şartları</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"start":33} -->
<ol start="33"><!-- wp:list-item -->
<li>Onay işlemi yapmak için seçilen servis, servisin/uygulamanın/sitenin (WhatsApp, Facebook, Instagram vb.) kendi sistemlerinde yaptığı bir güncelleme veya herhangi bir değişiklikten dolayı kullanılmaz hale gelmesi durumunda SmsOnays.Com herhangi bir sorumluluk kabul etmemektedir. Bu durumda tedarikçi sitelerin ilgili güncelleme veya değişiklik ile alakalı aksiyon alıp servisi tekrar aktif hale getirmesi beklenmek zorundadır.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Önemli</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Sistemiz üzerinde bulunan ve hizmet listemizde yer alan platformlardan herhangi biri için SMS onayı alan "kullanıcı" ilgili platformda oluşturmuş olduğunu üyeliğin kullanımı ile alakalı legal/illegal tüm işlemlerden üyelik sahibi olarak kendisi sorumludur. SmsOnays.Com internet erişimi olan her bireyin basit bir şekilde hesap oluşturabileceği platformlar için platformların izin verdiği limitlerde hesap oluşturulması için ücretli çözüm ortaklığı sunmaktadır. SmsOnays.Com kesinlikle numaralar üzerinden yapılan işlemler ile alakalı sorumluluk kabul etmemektedir, hizmetlerimizden satın alan "kullanıcı" almış olduğu ürünü hizmetin bağlı olduğu platformun limitlerine ve ülkelerin yasalarına uygun şekilde kullanacağını kabul ve taahhüt eder.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>SmsOnays.Com olarak hizmet verdiğimiz tüm platformlarda üyelik oluşturmak için üyelik oluşturan/oluşturmak isteyen kişinin internetten ücretsiz olarak temin edebileceği herhangi bir mail (Yandex, Google vb.) ve ilgili platformun yazılımsal olarak doğrulama kodunu göndermek için izin verdiği ülkelere ait bir telefon numarasına sahip olması yeterlidir. Bu platformlarda üyelik oluşturmak isteyen bir kişi çok rahatlıkla dünya üzerinde ki herhangi bir mail platformundan mail alarak ve herhangi bir GSM operatöründen bir fiziksel kart temin etmek suretiyle sahip olduğu mail ve telefon numarası kadar üyeliğe sahip olabilmektedir. İlgili platformların bununla alakalı bir sınırlaması yoktur. Herhangi bir mail ve SMS alabileceği herhangi bir numaraya sahip olan kişilerin kim olduklarına bakmaksızın platform sahibi kuruluş kişinin platformlarında üyelik oluşturmasına izin vermektedir. Bu yüzden herhangi bir GSM operatörü veya Gmail, Yandex gibi mail sağlayıcıları nasıl hat/numara/mail almak isteyen kişinin o hat/numara/mail ile yapacakları işlemden sorumlu olmayacaklarsa SmsOnays.Com’da aynı işlevi gören ve haliz hazırda platformların izin verdikleri kriterlere göre sanal numaralar ile SMS alma olanağı sağladığı hizmet ile hizmeti alan kullanıcının legal/illegal eylemlerinden sorumlu olmayacaktır.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>SmsOnays.Com SMS işlemlerinde kullanılan numaraların hiçbirinin ana dağıtımcısı/ana tedarikçisi değildir, sadece yurtdışından tedarik edilen numaraların kâr koymak suretiyle satışını yapar.</p>
<!-- /wp:paragraph -->

    <p><strong>Önemli:</strong> Bu bölümde belirtilen tüm şartlar ve koşulların dikkatlice okunması önemlidir.</p>
                </ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Kabul Et</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</body>
</html>




                <div class="container-login100-form-btn m-t-20">
                    <button v-on:click="submit()" class="login100-form-btn">
                        Üye Ol
                    </button>
                </div>

                <div class="text-center">
                    <span class="txt1"></span>
                    <a href="{{ route('loginHome') }}" class="txt2 hov1">
                        <br>Giriş Yap
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var login = new Vue({
        el: '#login',
        data: {
            form: {
                email: null,
                password: null,
                password_again: null,
                name: null
            }
        },
        methods: {
            submit(){

                axios.post('{{route('registerPost')}}', this.form)
                    .then(function (response) {
                        if(response.data != 'Başarılı bir şekilde üye oldunuz!'){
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
