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
// Route::group(['middleware' => 'localization'], function () {
//         Route::group(['middleware' => 'authenticate.to.uaa','namespace'=>'API'], function () {
           
//         });
// });

Route::post('login', 'API\Auth\LoginController@login');
Route::get('zones/{zoneId}/townships', 'API\TownshipController@getByZoneId');
Route::get('zones', 'API\ZoneController@getZoneList');

Route::group(['middleware' => 'localization'], function () {
    Route::middleware('jwt.verify')->group(function () {
       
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
        Route::get('orders/{id}/accept', 'API\AirCon\OrderController@orderDetailAccept');
        Route::post('orders/confirm', 'API\AirCon\OrderController@orderConfirm');
        
        Route::get('services/{serviceId}/orders', 'API\AirCon\OrderController@getOrderListsByServiceCategoryId');
        Route::get('services/{serviceId}/orders/{orderId}/changeOrderStatus', 'API\AirCon\OrderController@changeOrderStatus');
        Route::get('services/{serviceId}/acceptedOrders', 'API\AirCon\AcceptedOrderController@getOrderListsByServiceCategoryId');
        Route::get('services/{serviceId}/acceptedOrders/{orderId}', 'API\AirCon\AcceptedOrderController@orderDetail');
        Route::get('services/{serviceId}/checkSetup', 'API\VendorService\ServiceController@checkSetup');

    });
});




Route::get('categories','API\Samples\CategoryController@getAll');
Route::post('categories','API\Samples\CategoryController@create');
Route::put('categories/{id}','API\Samples\CategoryController@update');
Route::delete('categories/{id}','API\Samples\CategoryController@destroy');

Route::get('categories/{id}/posts','API\Samples\PostController@getPostByCategoryId');
Route::get('posts','API\Samples\PostController@getAll');
Route::post('posts','API\Samples\PostController@create');
Route::put('posts/{id}','API\Samples\PostController@update');
Route::delete('posts/{id}','API\Samples\PostController@destroy');


