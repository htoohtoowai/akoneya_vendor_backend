<?php

namespace App\Http\Controllers\API\AirCon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\VendorServices\ChangeOrderStatusRequest;

use App\Http\Utilities\HttpResponseUtility;
use App\Services\Aircon\OrderService;
use App\Http\Resources\AirCon\AirConServiceOrderResource;
use App\Http\Resources\AirCon\OrderAcceptResource;
use App\Http\Resources\AirCon\OrderListResourceCollection;
use App\Filters\AirCon\DateFilter;
use App\Http\Requests\VendorServices\OrderConfirmRequest;

class OrderController extends Controller
{
    public function __construct(OrderService $orderService, HttpResponseUtility $httpResponseUtility,  DateFilter $dateFilter)
    {
        $this->orderService = $orderService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
        $this->dateFilter = $dateFilter;

    }

    public function getOrderListsByServiceCategoryId(Request $request, $serviceCategoryId)
    {

    	$orders = $this->orderService->getOrderLists($this->dateFilter, $request, $serviceCategoryId);

        return $this->httpResponseUtility->successResponse(new OrderListResourceCollection($orders['result'],$orders['nextId']));
    }

    public function airConServiceOrderDetail($id)
    {
        $data = $this->orderService->orderDetail($id);
        return $this->httpResponseUtility->successResponse(new AirConServiceOrderResource($data));
    }

    public function orderDetailAccept($id, Request $request)
    {
        $data = $this->orderService->orderDetailAccept($id, $request);
        return $this->httpResponseUtility->successResponse(new OrderAcceptResource($data));
    } 

    public function orderConfirm(OrderConfirmRequest $request)
    {
        $servicePrice = $this->orderService->orderConfirm($request);
        return $this->httpResponseUtility->createResponse();
    }
    
    public function changeOrderStatus($serviceCategoryId, $orderId, ChangeOrderStatusRequest $request)
    {
    	$this->orderService->changeOrderStatus($serviceCategoryId, $orderId, $request->orderStatus);

        return $this->httpResponseUtility->successResponse();
    } 

}
