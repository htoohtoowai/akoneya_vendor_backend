<?php

namespace App\Http\Controllers\API\ElectricalService;

use App\Http\Controllers\Controller;
use App\Http\Requests\ElectricalService\OrderConfirmRequest;
use App\Http\Requests\ElectricalService\DoneOrderRequest;
use App\Http\Utilities\HttpResponseUtility;
use Illuminate\Http\Request;
use App\Services\ElectricalService\OrderService;
use App\Http\Resources\ElectricalService\ElectricalOrderResource;
use App\Filters\ElectricalService\DateFilter;
use App\Http\Resources\ElectricalService\ElectricalOrderListResourceCollection;

class ElectricalServiceOrderController extends Controller
{
    protected $orderService;
    protected $httpResponseUtility;

    public function __construct(OrderService $orderService, HttpResponseUtility $httpResponseUtility, DateFilter $filter)
    {
        $this->orderService = $orderService;
        $this->httpResponseUtility = $httpResponseUtility;
        $this->filter = $filter;
    }

    public function getOrderList(Request $request)
    {
        $orders = $this->orderService->getOrderList($this->filter, $request);
        return $this->httpResponseUtility->successResponse(new ElectricalOrderListResourceCollection($orders['result'], $orders['nextId']));
    }
   
    public function getOrderDetails(Request $request, $id)
    {
        return $this->httpResponseUtility->successResponse(new ElectricalOrderResource($this->orderService->getOrderDetails($id, $request->auth_user_id)));
    }

    public function orderConfirm(OrderConfirmRequest $request)
    {
        $this->orderService->confirmOrder($request);
        return $this->httpResponseUtility->createResponse();
    }

    public function cancelOrder($orderId, Request $request)
    {
        $this->orderService->cancelOrder($orderId, $request);
        return $this->httpResponseUtility->successResponse();
    }

    public function doneOrder(DoneOrderRequest $request)
    {
        $this->orderService->doneOrder($request);

        return $this->httpResponseUtility->successResponse();
    }
}
