<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\PlumbingService\OrderService;
use App\Filters\PlumbingService\DateFilter;
use Illuminate\Http\Request;
// use App\Http\Resources\PlumbingService\OrderResource;
use App\Http\Resources\PlumbingService\OrderListResourceCollection;

class PlumbingServiceOrderController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, OrderService $orderService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->orderService = $orderService;
    }

    public function getOrderList(Request $request, DateFilter $filter) 
    {
        $orders = $this->orderService->getOrderList($filter, $request);
        return $this->httpResponseUtility->successResponse(new OrderListResourceCollection($orders['result'], $orders['nextId']));
    }

    public function getOrderDetails(Request $request, $id)
    {
        $order =$this->orderService->getOrderDetails($id, $request->auth_user_id);
        return $order;
        return $this->httpResponseUtility->successResponse(new OrderResource($order));
    }

    public function orderConfirm(Request $request)
    {
        $this->orderService->confirmOrder($request);
        return $this->httpResponseUtility->createResponse();
    }
}
