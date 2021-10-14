<?php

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
Route::get('checkServiceStatus', function () {
    return response()->json([
        'result' => '',
        'statusCode' => 200,
        'message' => 'success',
    ], 200);
});

Route::group(['prefix' => 'v1.0'], function () {
    Route::get('checkServiceStatus', function () {
        return response()->json([
            'result' => '',
            'statusCode' => 200,
            'message' => 'success',
        ], 200);
    });
});

Route::get('/download-report','API\Food\FoodDailyReportController@downloadExportExcel');

Route::post('login', 'API\Auth\LoginController@login');

Route::get('search-rider', 'API\RiderQueue\RiderQueueController@searchRider');
Route::get('order/{id}/rider-order', 'API\RiderQueue\RiderQueueController@acceptRider');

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

        Route::get('services/{serviceId}/orders/{orderId}/doneOrder', 'API\AirCon\OrderController@doneOrder');
        Route::get('services/{serviceId}/orders/{orderId}/cancelOrder', 'API\AirCon\OrderController@cancelOrder');
        Route::get('services/{serviceId}/acceptedOrders', 'API\AirCon\AcceptedOrderController@getOrderListsByServiceCategoryId');

        Route::get('airConServices/acceptedOrders/{orderId}', 'API\AirCon\AcceptedOrderController@airConServiceOrderDetail');
        Route::get('airConServices/orders', 'API\AirCon\OrderController@getAirConServiceOrderLists');
        Route::get('airconServices/orders/{id}', 'API\AirCon\OrderController@airConServiceOrderDetail');

        Route::group(['prefix' => 'aircon-services'], function () {
            Route::post('orders/{id}/quotations/create', 'API\AirCon\QuotationController@create');
            Route::get('orders/{id}/quotations', 'API\AirCon\QuotationController@getQuotationListByOrderId');
            Route::get('orders/{id}/survey-informations', 'API\AirCon\QuotationController@surveyInformations');
            Route::get('survey-list', 'API\AirCon\QuotationController@surveyList');
            Route::put('orders/{id}/quotations/{quotationId}/accept', 'API\AirCon\QuotationController@accept');
            Route::post('orders/confirm', 'API\AirCon\QuotationController@confirm');
            Route::get('quotations/{id}', 'API\AirCon\QuotationController@show');
            Route::get('quotations', 'API\AirCon\QuotationController@index');
        });

        Route::get('/housekeepingServices/acceptedOrders/{orderId}', 'API\AirCon\AcceptedOrderController@housekeepingServiceOrderDetail');
        Route::get('services/{serviceId}/checkSetup', 'API\VendorService\ServiceController@checkSetup');

        Route::get('serviceCategory/{id}/houseKeepingServiceType', 'API\VendorService\ServiceController@getHKServiceTypeList');

        Route::get('houseKeepingCompanyServiceCategory', 'API\HouseKeeping\CompanyServiceCategoryController@getHkCompanyServicesCategory');
        Route::get('houseKeepingCompanyServiceType', 'API\VendorService\ServiceController@getHKCompanyServiceTypeList');
        Route::post('houseKeepingCompanyServiceType', 'API\VendorService\ServiceController@createHKCompanyServiceType');
        Route::put('houseKeepingCompanyServiceType/{id}', 'API\VendorService\ServiceController@updateHKCompanyServiceType');
        Route::delete('houseKeepingCompanyServiceType/{id}', 'API\VendorService\ServiceController@deleteHKCompanyServiceType');

        Route::get('housekeeping/orders/{id}', 'API\HouseKeeping\OrderController@houseKeepingOrderDetail');
        Route::get('services/{serviceId}/orders/{orderId}/doneHousekeepingOrder', 'API\HouseKeeping\OrderController@doneOrder');
        Route::get('housekeeping/orders', 'API\HouseKeeping\OrderController@getHouseKeepingOrderList');

        Route::group(['prefix' => 'housekeeping'], function () {
            Route::get('quotations/list', 'API\HouseKeeping\QuotationController@index');
            Route::get('orders/{id}/quotation-history', 'API\HouseKeeping\QuotationController@getQuotationListByOrderId');
            Route::get('quotations/{id}', 'API\HouseKeeping\QuotationController@show');
            Route::post('orders/{id}/quotations/create', 'API\HouseKeeping\QuotationController@create');
            Route::put('orders/{id}/quotations/{quotationId}/accept', 'API\HouseKeeping\QuotationController@accept');
            Route::post('orders/confirm', 'API\HouseKeeping\QuotationController@confirm');
            Route::get('survey-list', 'API\HouseKeeping\QuotationController@surveyList');
            Route::get('orders/{id}/survey-informations', 'API\HouseKeeping\QuotationController@surveyInformations');
        });
        
        Route::post('order/{id}/comment', 'API\Comment\CommentController@orderComment');
        Route::get('order/{id}/comments', 'API\Comment\CommentController@getCommentsByOrderId');
        Route::put('order/{id}/comments/{commentId}', 'API\Comment\CommentController@updateCommentsByOrderId');
        Route::delete('order/{id}/comments/{commentId}', 'API\Comment\CommentController@deleteCommentsByOrderId');

        Route::get('voucher/{voucherId}', 'API\Voucher\VoucherController@voucherDetail');
        Route::post('voucher', 'API\Voucher\VoucherController@vocherRecreate');

        Route::group(['prefix' => 'food-shops', 'namespace' => 'API\Food'], function () {
            Route::post('/time-setup', 'FoodShopController@updateTimeSetup');
            Route::post('/time-setup/change-status', 'FoodShopController@changeTimeSetupStatus');
            Route::get('/top-selling-dish', 'FoodOrderController@getTopSellingDish');

            
            Route::get('check-setup', 'FoodShopServiceController@checkSetup');
            Route::group(['prefix' => 'food-menu'], function () {
                Route::get('/', 'FoodMenuController@getAllFoodMenu');
                Route::post('/', 'FoodMenuController@create');
                Route::post('/{id}', 'FoodMenuController@update');
                Route::delete('/{id}', 'FoodMenuController@delete');
                Route::get('/{id}/check-food-menu', 'FoodMenuController@checkFoodMenu');
            });
            Route::group(['prefix' => 'food-categories'], function () {
                Route::get('/', 'FoodShopCategoryController@getAllFoodShopCategory');
                Route::post('/', 'FoodShopCategoryController@createFoodShopCategory');
                Route::put('{categoryId}', 'FoodShopCategoryController@updateFoodShopCategory');
                Route::delete('{categoryId}', 'FoodShopCategoryController@deleteFoodShopCategory');
            });
            Route::group(['prefix' => 'food-posts'], function () {
                Route::get('/', 'FoodShopPostController@getAllPostsWithPagination');
                Route::get('/{id}', 'FoodShopPostController@show');
                Route::post('/', 'FoodShopPostController@create');
                Route::post('/{id}', 'FoodShopPostController@update');
                Route::delete('/{id}', 'FoodShopPostController@delete');

                Route::group(['prefix' => '/{id}/comments'], function () {
                    Route::post('/', 'FoodShopPostCommentController@createComment');
                    Route::post('/{commentId}/reply', 'FoodShopPostCommentController@createCommentReply');
                    Route::put('/{commentId}', 'FoodShopPostCommentController@updateComment');
                    Route::delete('/{commentId}', 'FoodShopPostCommentController@deleteComment');
                    Route::get('/', 'FoodShopPostCommentController@getCommentList');
                    Route::get('/{commentId}/reply', 'FoodShopPostCommentController@getReplyList');
                });

                Route::get('/{id}/likes', 'FoodShopPostLikeController@getLikeList');
            });
            Route::group(['prefix' => 'orders'], function () {
                Route::get('/', 'FoodOrderController@getAllFoodOrder');
                Route::get('/{id}', 'FoodOrderController@getOrderDeatil');
                Route::post('/{id}/confirm', 'FoodOrderController@confirmOrder');
                Route::post('/{id}/done', 'FoodOrderController@doneOrder');
                Route::get('/{id}/finishCook', 'FoodOrderController@finishCookOrder');
            });

            Route::group(['prefix' => 'monthly-report/menus'], function () {
                Route::get('/', 'FoodMonthlyReportController@getMonthlyReportMenu');
                Route::get('/{id}', 'FoodMonthlyReportController@getMonthlyReportByMenuId');
                Route::get('/{menuId}/orders', 'FoodMonthlyReportController@getMonthlyOrderListByMenuId');
            });
            Route::get('/monthly-report', 'FoodMonthlyReportController@getMonthlyReport');
            Route::get('/monthly-report/category/{catId}', 'FoodMonthlyReportController@getAllMenuByCategoryId');

            Route::group(['prefix' => 'daily-report/menus'], function () {
                Route::get('/', 'FoodDailyReportController@getDailyReportMenu');
                Route::get('/{id}', 'FoodDailyReportController@getDailyReportByMenuId');
                Route::get('/{menuId}/orders', 'FoodDailyReportController@getDailyOrderListByMenuId');
            });
            
            Route::get('/daily-report/export-excel','FoodDailyReportController@getDailyExportExcel');
            Route::get('/monthly-report/export-excel','FoodMonthlyReportController@getMonthlyExportExcel');
            Route::get('/date-range-report/export-excel','FoodReportController@getDateRangeExportExcel');
            Route::post('/report/delete-excel','FoodDailyReportController@deleteExportExcel');
            
            Route::get('/daily-report', 'FoodDailyReportController@getDailyReport');
            Route::get('/daily-report/category/{catId}', 'FoodDailyReportController@getAllMenuByCategoryId');

            Route::group(['prefix' => 'date-range-report/menus'], function () {
                Route::get('/', 'FoodReportController@getReportMenu');
                Route::get('/{id}', 'FoodReportController@getReportByMenuId');
                Route::get('/{menuId}/orders', 'FoodReportController@getOrderListByMenuId');
            });
            Route::get('/date-range-report/category/{catId}', 'FoodReportController@getAllMenuByCategoryId');
            Route::get('/date-range-report', 'FoodReportController@getReportByDateRange');
        });

        Route::group(['prefix' => 'electrical-services', 'namespace' => 'API\ElectricalService'], function () {
            Route::get('/accepted-orders', 'AcceptedOrderController@orderListsByServiceCategoryId');
            Route::get('/accepted-orders/{orderId}', 'AcceptedOrderController@orderDetails');
            Route::get('/sub-service-categories', 'ElectricalServiceController@getSubserviceCategory');
            Route::get('/sub-service-categories/{id}/service-types', 'ElectricalServiceController@getServiceType');
            Route::get('/accepted-orders', 'AcceptedOrderController@getAcceptedOrdersList');
            Route::get('/accepted-orders/{orderId}', 'AcceptedOrderController@getAcceptedOrderDetails');

            Route::group(['prefix' => 'areas'], function () {
                Route::get('/', 'ServiceAreaController@getAllArea');
                Route::post('/', 'ServiceAreaController@addArea');
                Route::put('/{id}', 'ServiceAreaController@updateArea');
                Route::delete('/{id}', 'ServiceAreaController@deleteArea');
            });

            Route::get('/service-types', 'ElectricalServiceController@getServiceTypes');

            Route::group(['prefix' => 'orders'], function () {
                Route::get('/', 'ElectricalServiceOrderController@getOrderList');
                Route::get('/{id}', 'ElectricalServiceOrderController@getOrderDetails');
                Route::get('/{id}/cancelOrder', 'ElectricalServiceOrderController@cancelOrder');
                Route::post('/done', 'ElectricalServiceOrderController@doneOrder');

                Route::get('/{id}/survey-informations', 'QuotationController@surveyInformations');
                Route::post('/{id}/quotations/create', 'QuotationController@create');
                Route::get('/{id}/quotations', 'QuotationController@getQuotationListByOrderId');
                Route::put('/{id}/quotations/{quotationId}/accept', 'QuotationController@accept');
                Route::post('/confirm', 'QuotationController@confirm');
            });
            Route::get('/survey-list', 'QuotationController@surveyList');
            Route::get('/quotations/{id}', 'QuotationController@details');
            Route::get('/quotations', 'QuotationController@index');

            Route::group(['prefix' => 'prices'], function () {
                Route::get('/', 'ElectricalServicePriceController@getAllServicePrice');
                Route::post('/', 'ElectricalServicePriceController@create');
                Route::put('/{id}', 'ElectricalServicePriceController@update');
                Route::delete('/{id}', 'ElectricalServicePriceController@delete');
            });
        });

        Route::group(['prefix' => 'water-and-plumbing', 'namespace' => 'API\PlumbingService'], function () {
            Route::get('/accepted-orders', 'AcceptedOrderController@getOrderListsByServiceCategoryId');
            Route::get('/accepted-orders/{orderId}', 'AcceptedOrderController@orderDetails');
            Route::get('/service-types', 'WaterPlumbingController@getSubServiceCategoryWithServiceTypeAndPrice');
            Route::post('/service-price', 'WaterPlumbingController@createServicePrice');
            Route::get('/service-price', 'WaterPlumbingController@getServicePrice');
            Route::put('service-price/{id}', 'WaterPlumbingController@updateServicePrice');
            Route::delete('service-price/{id}', 'WaterPlumbingController@deleteServicePrice');

            Route::group(['prefix' => 'orders'], function () {
                Route::get('/', 'PlumbingServiceOrderController@getOrderList');
                Route::get('/{id}', 'PlumbingServiceOrderController@getOrderDetails');
                Route::post('/confirm', 'QuotationController@confirm');
                Route::post('/done', 'PlumbingServiceOrderController@orderDone');
                Route::get('/{id}/cancelOrder', 'PlumbingServiceOrderController@cancelOrder');
                Route::get('/{id}/survey-informations', 'QuotationController@surveyInformations');
                Route::get('/{id}/quotation-history', 'QuotationController@quotationHistory');
            });

            Route::group(['prefix' => 'quotations'], function () {
                Route::post('orders/{id}/create', 'QuotationController@create');
                Route::put('orders/{id}/{quotationId}/accept', 'QuotationController@accept');
                Route::get('/list', 'QuotationController@quotationList');
                Route::get('/{id}', 'QuotationController@getQuotation');
            });

            Route::get('survey-list', 'QuotationController@surveyList');
        });

        Route::group(['prefix' => 'v1.1'], function () {
            Route::post('airconServices/orders/done', 'API\AirCon\OrderController@airConServiceOrderDone');
            Route::post('housekeeping/orders/done', 'API\HouseKeeping\OrderController@houseKeepingOrderDone');
        });
    });
});
