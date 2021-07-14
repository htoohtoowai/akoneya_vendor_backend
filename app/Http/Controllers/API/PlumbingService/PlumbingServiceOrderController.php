<?php

namespace App\Http\Controllers\API\PlumbingService;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\PlumbingService\OrderService;
use App\Filters\PlumbingService\DateFilter;
use App\Http\Resources\PlumbingService\PlumbingOrderResource;
use App\Http\Resources\PlumbingService\PlumbingOrderListResourceCollection;

class PlumbingServiceOrderController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, OrderService $orderService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->orderService     = $orderService;
        $this->plumbingCatId    = config('enums.serviceCategory.plumbing');
    }

    public function getOrderList(Request $request, DateFilter $filter) 
    {
        $orders = $this->orderService->getOrderList($filter, $request);
        return $this->httpResponseUtility->successResponse(new PlumbingOrderListResourceCollection($orders['result'], $orders['nextId']));
    }

    public function getOrderDetails(Request $request, $id)
    {
        $order =$this->orderService->getOrderDetails($id, $request->auth_user_id);
        return $this->httpResponseUtility->successResponse(new PlumbingOrderResource($order));
    }

    public function orderConfirm(Request $request)
    {
        $this->orderService->confirmOrder($request);
        return $this->httpResponseUtility->createResponse();
    }
    
    
    public function orderDone(Request $request)
    {
        $this->orderService->plumbingServiceOrderDone($this->plumbingCatId, $request);
        return $this->httpResponseUtility->createResponse();
    }

    public function cancelOrder($orderId, Request $request)
    {
        $this->orderService->cancelOrder($orderId, $request);
        return $this->httpResponseUtility->successResponse();
    }
}
