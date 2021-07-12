<?php

namespace App\Http\Controllers\API\ElectricalService;

use App\Http\Controllers\Controller;
use App\Http\Requests\ElectricalService\OrderConfirmRequest;
use App\Http\Utilities\HttpResponseUtility;
use Illuminate\Http\Request;
use App\Services\ElectricalService\OrderService;
use App\Http\Resources\ElectricalService\OrderResource;

class ElectricalServiceOrderController extends Controller
{
    protected $orderService;
    protected $httpResponseUtility;

    public function __construct(OrderService $orderService, HttpResponseUtility $httpResponseUtility)
    {
        $this->orderService = $orderService;
        $this->httpResponseUtility = $httpResponseUtility;
    }
   
    public function getOrderDetails(Request $request, $id)
    {
        return $this->httpResponseUtility->successResponse(new OrderResource($this->orderService->getOrderDetails($id, $request->auth_user_id)));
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
}
