<?php

namespace App\Http\Controllers\API\AirCon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Resources\AirCon\AccptedOrderListResourceCollection;
use App\Http\Resources\AirCon\AcceptedOrderDetailResource;
use App\Http\Resources\AirCon\AcceptedOrderServiceDetailResource;

use App\Filters\AirCon\AcceptedOrderFilter;
use App\Services\AirCon\AcceptedOrderService;

class AcceptedOrderController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, AcceptedOrderService $acceptedOrderService,  AcceptedOrderFilter $acceptedOrderFilter)
    {
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
        $this->acceptedOrderFilter = $acceptedOrderFilter;
        $this->acceptedOrderService = $acceptedOrderService;
    }

    public function getOrderListsByServiceCategoryId(Request $request, $serviceCategoryId)
    {
    	$acceptedOrders =  $this->acceptedOrderService->getAcceptedOrderLists($this->acceptedOrderFilter, $request, $serviceCategoryId);

        return $this->httpResponseUtility->successResponse(new AccptedOrderListResourceCollection($acceptedOrders['result'],$acceptedOrders['nextId']));
    }

    public function orderDetail(Request $request, $serviceCategoryId)
    {
    	$order =  $this->acceptedOrderService->getOrderDetail($request, $serviceCategoryId);

        return $this->httpResponseUtility->successResponse( new AcceptedOrderDetailResource($order['order']));

    }
}
