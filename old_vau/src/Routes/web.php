<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

use NINACORE\Core\Routing\NINARouter;

NINARouter::group(['namespace' => 'Web', 'prefix' => config('app.web_prefix')], function () {

    NINARouter::group(['middleware' => [\NINACORE\Middlewares\TrackingAPI::class]], function () {
        NINARouter::post('/tracking/{idbill}', 'TrackingController@index')->name('tracking');
    });

    NINARouter::group(['middleware' => [\NINACORE\Middlewares\NotLogin::class]], function () {
        NINARouter::get('/login', 'UserController@login')->name('login');
        NINARouter::post('/login-submit', 'UserController@loginsubmit')->name('login.submit');
    });
    NINARouter::group(['middleware' => [\NINACORE\Middlewares\Login::class]], function () {
        NINARouter::all('/ckfinder/connector', '\NINACORE\Helpers\Ckfinder\Controller\CKFinderController@requestAction')
        ->name('ckfinder_connector');

        NINARouter::all('/ckfinder/browser', '\NINACORE\Helpers\Ckfinder\Controller\CKFinderController@browserAction')
            ->name('ckfinder_browser');
            
        NINARouter::match(['get', 'post'], '/api/{method?}', 'ApiController@index')->name('api');
        NINARouter::match(['get', 'post'], '/api-order/{method?}', 'ApiOrder@index')->name('api.order');

        NINARouter::match(['get', 'post'], '/cong-no-dai-ly/{method?}', 'CongNoDaiLyController@api')->name('api.congnodaily');
        NINARouter::match(['get', 'post'], '/cong-no/{method?}', 'CongNoController@api')->name('api.congno');
        NINARouter::match(['get', 'post'], '/tai-hang/{method?}', 'PackagesController@api')->name('api.packages');
        
        NINARouter::group(['middleware' => [\NINACORE\Middlewares\Pickup::class]], function () {
            NINARouter::post('/pickup/{method?}', 'PickupController@api')->name('api.pickup');
            NINARouter::get('/pickup', 'PickupController@index')->name('pickup.index');
            NINARouter::get('/danh-sach-pickup', 'PickupController@shipper')->name('pickup.shipper');
        });

        NINARouter::get('/', function () {response()->redirect(url('manager'));});
        NINARouter::get('/index', function () {response()->redirect(url('manager'));});

        NINARouter::group(['middleware' => [\NINACORE\Middlewares\CongNo::class]], function () {
            NINARouter::get('/quan-ly-cong-no', 'CongNoController@index')->name('congno.index');
            NINARouter::get('/quan-ly-cong-no/{id}', 'CongNoController@detail')->where(['id' => '[0-9]+'])->name('congno.detail');
        });
        NINARouter::group(['middleware' => [\NINACORE\Middlewares\CongNoDaiLy::class]], function () {
            NINARouter::get('/quan-ly-cong-no-dai-ly', 'CongNoDaiLyController@index')->name('congnodaily.index');
            NINARouter::get('/quan-ly-cong-no-dai-ly/{id}', 'CongNoDaiLyController@detail')->where(['id' => '[0-9]+'])->name('congnodaily.detail');
        });
        
        NINARouter::get('/print/bill/{idbill?}', 'PrintController@bill')->name('print.bill');
        NINARouter::get('/print/label/{idbill?}', 'PrintController@label')->name('print.label');
        NINARouter::get('/logout', 'UserController@logout')->name('logout');
        
        NINARouter::get('/scan', 'ScanController@index')->name('scan');
        NINARouter::group(['middleware' => [\NINACORE\Middlewares\KiemHang::class]], function () {
            NINARouter::get('/kiem-hang/{idbill}', 'KiemHangController@index')->name('kiemhang');
        });
        NINARouter::post('/kiem-hang/{method}', 'KiemHangController@api')->name('api.kiemhang');

        NINARouter::post('/scan/{handle}', 'ScanController@handle')->name('scan.handle');
        NINARouter::get('/quan-ly-tai-hang', 'PackagesController@index')->name('taihang.index');
        NINARouter::get('/quan-ly-tai-hang/{id}', 'PackagesController@detail')->where(['id' => '[0-9]+'])->name('taihang.detail');
        NINARouter::get('/manager', 'ManagerController@index')->name('manager');
        
        NINARouter::match(['get', 'post'],'/company/cau-hinh-chung', 'SettingController@index')->name('company');
        NINARouter::match(['get', 'post'], '/chinh-sach/{type}', 'StaticController@index')->name('chinhsach');
        NINARouter::match(['get', 'post'], '/photo/{type}', 'PhotoController@index')->name('photo');
        NINARouter::group(['middleware' => [\NINACORE\Middlewares\CreateOrder::class]], function () {
            NINARouter::get('/create-order', 'OrderController@index')->name('order.create');
            NINARouter::post('/submit-order', 'OrderController@submit')->name('order.submit');
        });
        NINARouter::get('/view-order/{id}', 'OrderController@view')->where(['id' => '[0-9]+'])->name('order.view');
        NINARouter::get('/view-order/tracking/{id}', 'OrderController@tracking')->where(['id' => '[0-9]+'])->name('order.tracking');
        NINARouter::get('/view-order/payment/{id}', 'OrderController@payment')->where(['id' => '[0-9]+'])->name('order.payment');
        NINARouter::get('/thong-ke', 'ThongKeController@index')->name('thongke');
        NINARouter::get('/manager', 'ManagerController@index')->name('manager');
        NINARouter::get('/cap-nhat-thong-tin-ca-nhan', 'AccountController@info')->name('user.info');
        NINARouter::post('/cap-nhat-thong-tin-ca-nhan', 'AccountController@updateinfo')->name('user.info.submit');
        NINARouter::get('/du-lieu/thong-bao/xem-thong-bao', 'DuLieuController@viewNotification')->name('viewNotification');
        NINARouter::match(['get', 'post'], '/place/{place}/{method?}', 'PlaceController@index')->name('place');
        NINARouter::match(['get', 'post'], '/du-lieu/{type}/{method?}', 'DuLieuController@index')->name('dulieu');
        NINARouter::match(['get', 'post'], '/nhan-su/{type}/{method?}', 'NhanSuController@index')->name('nhansu');
        NINARouter::match(['get', 'post'], '/khach-hang/ctv/{method?}', 'CTVController@index')->name('khachhang');
        NINARouter::match(['get', 'post'], '/khach-hang/{type}/{method?}', 'CustomerController@index')->name('customer');
    });
});
