<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Homepage;
use App\Http\Controllers\Admin\Settings;
use App\Http\Controllers\Admin\Categories;
use App\Http\Controllers\Admin\Notification;
use App\Http\Controllers\Admin\Services;
use App\Http\Controllers\Admin\Pages;
use App\Http\Controllers\Admin\Coupon;
use App\Http\Controllers\Admin\User;
use App\Http\Controllers\Admin\Number as Num;
use App\Http\Controllers\Panel\Home;
use App\Http\Controllers\Panel\Number;
use App\Http\Controllers\Panel\Auth;
use App\Http\Controllers\Panel\Balance;
use App\Http\Controllers\Panel\Bank;
use App\Http\Controllers\Panel\Cron;
use App\Http\Controllers\Home\Home as HPage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('', [HPage::class, 'home'])->name('mainHome');

Route::get('giris-yap', [Auth::class, 'loginHome'])->name('loginHome');
Route::get('cikis-yap', [Auth::class, 'logout'])->name('logout');
Route::post('giris-yap', [Auth::class, 'login'])->name('loginPost');

Route::get('uye-ol', [Auth::class, 'registerHome'])->name('registerHome');
Route::post('uye-ol', [Auth::class, 'registerPost'])->name('registerPost');

Route::get('cron-job/auto-price/pass/{pass}', [Cron::class, 'run'])->name('cron.run');

Route::namespace('Back')->group(function () {
    Route::middleware('RootCheck')->group(function () {
        Route::prefix('admin')->group(function () {
            Route::get('', [Homepage::class, 'home'])->name('admin.home');

            Route::get('ayarlar', [Settings::class, 'home'])->name('admin.settings.home');
            Route::post('ayarlar/kaydet/genel-ayarlar', [Settings::class, 'generalSetting'])->name('admin.settings.generalSetting');
            Route::post('ayarlar/kaydet/api-ayarlari', [Settings::class, 'apiSettings'])->name('admin.settings.apiSettings');
            Route::post('ayarlar/kaydet/odeme-ayarlari', [Settings::class, 'paymentMethod'])->name('admin.settings.paymentMethod');
            Route::post('ayarlar/kaydet/cron-ayarlari', [Settings::class, 'cronSettings'])->name('admin.settings.cronSettings');
            Route::post('ayarlar/kaydet/extra-ayarlar', [Settings::class, 'extraSettings'])->name('admin.settings.extraSettings');
            Route::post('ayarlar/ekle/banka', [Settings::class, 'newBank'])->name('admin.settings.newBank');
            Route::get('ayarlar/sil/banka/{id}', [Settings::class, 'deleteBank'])->name('admin.settings.deleteBank');

            Route::get('uyeler', [User::class, 'home'])->name('admin.user.home');
			Route::get('uyeler/sil/{id}', [User::class, 'destroy'])->name('admin.user.destroy');
            Route::get('uyeler/{name}/{id}', [User::class, 'detail'])->name('admin.user.detail');
            Route::post('uyeler/{id}', [User::class, 'generalSave'])->name('admin.user.generalSave');
            Route::post('uyeler/password/{id}', [User::class, 'passwordSave'])->name('admin.user.passwordSave');

            Route::get('kupon-yonetimi', [Coupon::class, 'home'])->name('admin.coupon.home');
            Route::post('kupon-yonetimi/kaydet', [Coupon::class, 'save'])->name('admin.coupon.save');
            Route::post('kupon-yonetimi/get', [Coupon::class, 'get'])->name('admin.coupon.get');
            Route::post('kupon-yonetimi/guncelle', [Coupon::class, 'update'])->name('admin.coupon.update');
            Route::get('kupon-yonetimi/sil/{id}', [Coupon::class, 'delete'])->name('admin.coupon.delete');

            Route::get('odeme-hareketleri/banka', [Pages::class, 'bankNotification'])->name('admin.page.bank');
            Route::get('odeme-hareketleri/banka/onayla/{id}', [Pages::class, 'acceptBank'])->name('admin.page.acceptBank');
            Route::get('odeme-hareketleri/banka/reddet/{id}', [Pages::class, 'rejectBank'])->name('admin.page.rejectBank');
            Route::get('odeme-hareketleri/other', [Pages::class, 'paymentDetail'])->name('admin.page.other');

            Route::get('numaralar', [Num::class, 'home'])->name('admin.number.home');
            Route::get('cancel-number/{val}', [Num::class, 'cancelNumber'])->name('admin.number.cancelNumber');

            Route::get('kategoriler', [Categories::class, 'home'])->name('admin.categories.home');
            Route::post('kategori/ekle', [Categories::class, 'insert'])->name('admin.categories.insert');
            Route::post('kategori/guncelle', [Categories::class, 'update'])->name('admin.categories.update');
            Route::post('kategori/getir', [Categories::class, 'get'])->name('admin.categories.get');
            Route::get('kategori/sil/{id}', [Categories::class, 'delete'])->name('admin.categories.delete');
            Route::post('kategori/sirala', [Categories::class, 'sortable'])->name('admin.categories.sortable');

            Route::get('servisler', [Services::class, 'home'])->name('admin.services.home');
            Route::get('servisler/yeni-servis', [Services::class, 'insertHome'])->name('admin.services.insertHome');
            Route::post('servisler/get-country', [Services::class, 'getCountry'])->name('admin.services.getCountry');
            Route::post('servisler/get-services', [Services::class, 'getServices'])->name('admin.services.getServices');
            Route::post('servisler/get-services/all', [Services::class, 'getServicesAll'])->name('admin.services.getServicesAll');
            Route::post('servisler/get-price', [Services::class, 'getPrice'])->name('admin.services.getPrice');
            Route::post('servisler/kaydet', [Services::class, 'insert'])->name('admin.services.insert');
            Route::post('servisler/guncelle', [Services::class, 'update'])->name('admin.services.update');
            Route::get('servisler/sil/{id}', [Services::class, 'delete'])->name('admin.services.delete');
            Route::get('servisler/guncelle/{id}', [Services::class, 'updateHome'])->name('admin.services.updateHome');
            Route::get('servisler/otomatik-servis', [Services::class, 'autoServiceHome'])->name('admin.services.autoServiceHome');
            Route::post('servisler/otomatik-servis/ekle', [Services::class, 'autoService'])->name('admin.services.autoService');

            Route::get('duyurular', [Notification::class, 'announcementHome'])->name('admin.announcement.home');
            Route::post('duyuru/ekle', [Notification::class, 'announcementInsert'])->name('admin.announcement.announcementInsert');
            Route::post('duyuru/getir', [Notification::class, 'announcementGet'])->name('admin.announcement.announcementGet');
            Route::post('duyuru/guncelle', [Notification::class, 'announcementUpdate'])->name('admin.announcement.announcementUpdate');
            Route::get('duyuru/sil/{id}', [Notification::class, 'announcementDelete'])->name('admin.announcement.announcementDelete');

            Route::get('bildirimler', [Notification::class, 'bellHome'])->name('admin.announcement.bellHome');
            Route::post('bildirim/ekle', [Notification::class, 'bellInsert'])->name('admin.announcement.bellInsert');
            Route::post('bildirim/getir', [Notification::class, 'bellGet'])->name('admin.announcement.bellGet');
            Route::post('bildirim/guncelle', [Notification::class, 'bellUpdate'])->name('admin.announcement.bellUpdate');
            Route::get('bildirim/sil/{id}', [Notification::class, 'bellDelete'])->name('admin.announcement.bellDelete');

            Route::get('sss', [Notification::class, 'faqHome'])->name('admin.faq.faqHome');
            Route::post('sss/ekle', [Notification::class, 'faqInsert'])->name('admin.faq.faqInsert');
            Route::post('sss/getir', [Notification::class, 'faqGet'])->name('admin.faq.faqGet');
            Route::post('sss/guncelle', [Notification::class, 'faqUpdate'])->name('admin.faq.faqUpdate');
            Route::get('sss/sil/{id}', [Notification::class, 'faqDelete'])->name('admin.faq.faqDelete');

            Route::get('mesajlar', [Notification::class, 'contactHome'])->name('admin.announcement.contactHome');
            Route::post('mesaj/getir', [Notification::class, 'contactGet'])->name('admin.announcement.contactGet');

            Route::get('icon-list', [Homepage::class, 'icon'])->name('admin.home.icon');

        });
    });
});

Route::namespace('Panel')->group(function () {
    Route::prefix('yonetim')->group(function () {
        Route::post('callback', [Balance::class, 'Completed'])->name('balance.callback');
        Route::post('callback/payiyo', [Balance::class, 'CompletedPayiyo'])->name('balance.CompletedPayiyo');

        Route::middleware('UserCheck')->group(function () {
            Route::get('', [Home::class, 'home'])->name('home');
            Route::get('odeme-durumu/{id}', [Balance::class, 'status'])->name('balance.callback.status');
            Route::get('odeme/{shipy}/{status}', [Balance::class, 'shipy'])->name('balance.callback.shipy');

            Route::get('numara-al', [Number::class, 'home'])->name('number.home');
            Route::post('get-info', [Number::class, 'getInfo'])->name('number.getInfo');
            Route::post('get-stock', [Number::class, 'getStock'])->name('number.getStock');
            Route::post('get-number', [Number::class, 'getNumber'])->name('number.getNumber');
            Route::post('cancel-number', [Number::class, 'cancelNumber'])->name('number.cancelNumber');

            Route::get('numaralarim', [Number::class, 'myNumber'])->name('number.myNumber');
            Route::post('get-myNumber', [Number::class, 'getMyNumber'])->name('number.getMyNumber');

            Route::get('hesap-numaralari', [Bank::class, 'home'])->name('bank.home');
            Route::get('odeme-bildirimlerim', [Bank::class, 'notification'])->name('bank.notification');

            Route::get('bakiye-yukle', [Balance::class, 'home'])->name('balance.home');
            Route::post('bakiye-yukle', [Balance::class, 'addBalance'])->name('balance.addBalance');
            Route::post('bakiye-yukle/havale-eft', [Balance::class, 'bankSave'])->name('balance.bankSave');

            Route::get('iletisim', [Home::class, 'contactHome'])->name('home.contactHome');
            Route::post('iletisim/gonder', [Home::class, 'contactPost'])->name('home.contactPost');

            Route::post('kupon-kullan', [Balance::class, 'coupon'])->name('balance.coupon');

            Route::get('profil', [Auth::class, 'profile'])->name('auth.profile');
            Route::post('profil', [Auth::class, 'profilePost'])->name('auth.profilePost');

        });
    });
});
