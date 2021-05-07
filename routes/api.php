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
Route::get('zones/{zoneId}/townships', 'API\TownshipController@getByZoneId');
Route::get('zones', 'API\ZoneController@getZoneList');

Route::group(['middleware' => 'localization'], function () {
    Route::middleware('jwt.verify')->group(function () {
        Route::post('changePassword', 'API\Auth\LoginController@changePassword');
        Route::post('deviceToken', 'API\Auth\LoginController@updateOrInsertDeviceToken');
        Route::get('profile', 'API\Auth\LoginController@getProfile');

        Route::get('serviceCategory', 'API\VendorService\ServiceController@getServiceCategoryList');
        Route::get('serviceCategory/{id}/serviceType', 'API\VendorService\ServiceController@getServiceTypeList');
        Route::get('serviceCategory/{id}/prices', 'API\VendorService\PriceController@getAllServicePrice');
        Route::post('prices','API\VendorService\PriceController@create');
        Route::post('prices/{id}','API\VendorService\PriceController@update');
        Route::delete('prices/{id}', 'API\VendorService\PriceController@delete');
        
        Route::get('areas', 'API\VendorService\AreaController@areaLists');
        Route::post('areas', 'API\VendorService\AreaController@addArea');
        Route::put('areas/{id}', 'API\VendorService\AreaController@updateArea');
        Route::delete('areas/{id}', 'API\VendorService\AreaController@deleteArea');
        Route::get('services/{serviceId}/areas', 'API\VendorService\AreaController@areaListByServiceId');

        Route::get('orders/{id}', 'API\AirCon\OrderController@airConServiceOrderDetail');
        Route::post('orders/confirm', 'API\AirCon\OrderController@orderConfirm');
        Route::post('orders/updateTransaction', 'API\AirCon\OrderController@updateTransaction');
        
        Route::get('services/{serviceId}/orders', 'API\AirCon\OrderController@getOrderListsByServiceCategoryId');
        Route::get('services/{serviceId}/orders/{orderId}/doneOrder', 'API\AirCon\OrderController@doneOrder');
        Route::get('services/{serviceId}/orders/{orderId}/cancelOrder', 'API\AirCon\OrderController@cancelOrder');
        Route::get('services/{serviceId}/acceptedOrders', 'API\AirCon\AcceptedOrderController@getOrderListsByServiceCategoryId');
        Route::get('airConServices/acceptedOrders/{orderId}', 'API\AirCon\AcceptedOrderController@airConServiceOrderDetail');
        Route::get('/housekeepingServices/acceptedOrders/{orderId}', 'API\AirCon\AcceptedOrderController@housekeepingServiceOrderDetail');
        Route::get('services/{serviceId}/checkSetup', 'API\VendorService\ServiceController@checkSetup');

        Route::get('serviceCategory/{id}/houseKeepingServiceType', 'API\VendorService\ServiceController@getHKServiceTypeList');
        Route::get('housekeeping/orders/{id}', 'API\HouseKeeping\OrderController@houseKeepingOrderDetail');

    });
});


