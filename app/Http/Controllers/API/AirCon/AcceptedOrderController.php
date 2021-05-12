<?php

namespace App\Http\Controllers\API\AirCon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Resources\AirCon\AccptedOrderListResourceCollection;
use App\Http\Resources\AirCon\AcceptedOrderDetailResource;
use App\Http\Resources\HouseKeeping\AcceptedOrderResource;
use App\Http\Resources\AirCon\AcceptedOrderServiceDetailResource;

use App\Filters\AirCon\AcceptedOrderFilter;
use App\Services\AirCon\AcceptedOrderService;

class AcceptedOrderController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, AcceptedOrderService $acceptedOrderService, AcceptedOrderFilter $acceptedOrderFilter)
    {
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
        $this->acceptedOrderFilter = $acceptedOrderFilter;
        $this->acceptedOrderService = $acceptedOrderService;
        $this->airConServiceCategoryId = config('enums.serviceCategory.aircon');
        $this->houseKeepingServiceCategoryId = config('enums.serviceCategory.housekeeping');
    }

    public function getOrderListsByServiceCategoryId(Request $request, $serviceCategoryId)
    {
        $acceptedOrders =  $this->acceptedOrderService->getAcceptedOrderLists($this->acceptedOrderFilter, $request, $serviceCategoryId);

        return $this->httpResponseUtility->successResponse(new AccptedOrderListResourceCollection($acceptedOrders['result'], $acceptedOrders['nextId']));
    }

    public function airConServiceOrderDetail(Request $request)
    {
        $order =  $this->acceptedOrderService->airConServiceOrderDetail($request, $this->airConServiceCategoryId);

        return $this->httpResponseUtility->successResponse(new AcceptedOrderDetailResource($order['order']));
    }

    public function housekeepingServiceOrderDetail(Request $request)
    {
        $order =  $this->acceptedOrderService->houseKeepingServiceOrderDetail($request, $this->houseKeepingServiceCategoryId);
       
        return $this->httpResponseUtility->successResponse(new AcceptedOrderResource($order));

    }
}
