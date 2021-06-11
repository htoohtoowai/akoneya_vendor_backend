<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('login', 'API\Auth\LoginController@login');

Route::group(['middleware' => 'localization'], function () {
    Route::get('zones/{zoneId}/townships', 'API\TownshipController@getByZoneId');
    Route::get('zones', 'API\ZoneController@getZoneList');

    Route::middleware('jwt.verify')->group(function () {
        Route::post('changePassword', 'API\Auth\LoginController@changePassword');
        Route::post('deviceToken', 'API\Auth\LoginController@updateOrInsertDeviceToken');
        Route::get('profile', 'API\Auth\LoginController@getProfile');

        Route::get('serviceCategory', 'API\VendorService\ServiceController@getServiceCategoryList');

        Route::get('serviceCategory/{id}/subCategory', 'API\VendorService\ServiceController@getSubCategoryListByCategoryId');

        Route::get('serviceCategory/{id}/serviceType', 'API\VendorService\ServiceController@getServiceTypeList');

        Route::get('services/{serviceId}/prices', 'API\VendorService\PriceController@getAllServicePrice');
        Route::post('services/{serviceId}/prices', 'API\VendorService\PriceController@create');
        Route::put('services/{serviceId}/prices/{id}', 'API\VendorService\PriceController@update');
        Route::delete('services/{serviceId}/prices/{id}', 'API\VendorService\PriceController@delete');
        
        Route::get('services/{serviceId}/areas', 'API\VendorService\AreaController@areaLists');
        Route::post('services/{serviceId}/areas', 'API\VendorService\AreaController@addArea');
        Route::put('services/{serviceId}/areas/{id}', 'API\VendorService\AreaController@updateArea');
        Route::delete('services/{serviceId}/areas/{id}', 'API\VendorService\AreaController@deleteArea');
        Route::get('services/{serviceId}/areas', 'API\VendorService\AreaController@areaListByServiceId');

        Route::post('orders/confirm', 'API\AirCon\OrderController@orderConfirm');
        Route::post('orders/updateTransaction', 'API\AirCon\OrderController@updateTransaction');

        Route::get('services/{serviceId}/orders/{orderId}/cancelOrder', 'API\AirCon\OrderController@cancelOrder');
        Route::get('services/{serviceId}/acceptedOrders', 'API\AirCon\AcceptedOrderController@getOrderListsByServiceCategoryId');

        Route::group(['prefix'=>'airConServices','namespace'=>'API\AirCon'], function () {
            Route::get('acceptedOrders/{orderId}', 'AcceptedOrderController@airConServiceOrderDetail');
            Route::group(['prefix'=>'orders'],function () {
                Route::post('/done', 'OrderController@doneOrder');
                Route::get('/', 'OrderController@getAirConServiceOrderLists');
                Route::get('/{id}', 'OrderController@airConServiceOrderDetail');
            });
        });

        Route::get('/housekeepingServices/acceptedOrders/{orderId}', 'API\AirCon\AcceptedOrderController@housekeepingServiceOrderDetail');
        Route::get('services/{serviceId}/checkSetup', 'API\VendorService\ServiceController@checkSetup');

        Route::get('serviceCategory/{id}/houseKeepingServiceType', 'API\VendorService\ServiceController@getHKServiceTypeList');


        Route::get('houseKeepingCompanyServiceCategory', 'API\HouseKeeping\CompanyServiceCategoryController@getHkCompanyServicesCategory');
        Route::get('houseKeepingCompanyServiceType', 'API\VendorService\ServiceController@getHKCompanyServiceTypeList');
        Route::post('houseKeepingCompanyServiceType', 'API\VendorService\ServiceController@createHKCompanyServiceType');
        Route::put('houseKeepingCompanyServiceType/{id}', 'API\VendorService\ServiceController@updateHKCompanyServiceType');
        Route::delete('houseKeepingCompanyServiceType/{id}', 'API\VendorService\ServiceController@deleteHKCompanyServiceType');

        Route::group(['prefix'=>'housekeeping','namespace'=>'API\HouseKeeping'],function () {
            Route::group(['prefix'=>'orders'],function () {
                Route::post('/done', 'OrderController@doneOrder');
                Route::get('/', 'OrderController@getHouseKeepingOrderList');
                Route::get('/{id}', 'OrderController@houseKeepingOrderDetail');
            });
        });
       
        Route::post('order/{id}/comment', 'API\Comment\CommentController@orderComment');
        Route::get('order/{id}/comments', 'API\Comment\CommentController@getCommentsByOrderId');
        Route::put('order/{id}/comments/{commentId}', 'API\Comment\CommentController@updateCommentsByOrderId');
        Route::delete('order/{id}/comments/{commentId}', 'API\Comment\CommentController@deleteCommentsByOrderId');

        Route::get('voucher/{voucherId}', 'API\Voucher\VoucherController@voucherDetail');
        Route::post('voucher', 'API\Voucher\VoucherController@vocherRecreate');
        Route::get('voucher/{id}/cancel', 'API\Voucher\VoucherController@vocherCancel');
    });
});
