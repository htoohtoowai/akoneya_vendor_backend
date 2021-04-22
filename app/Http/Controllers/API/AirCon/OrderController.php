<?php

namespace App\Http\Controllers\API\AirCon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Aircon\OrderService;
use App\Http\Resources\AirCon\AirConServiceOrderResource;

class OrderController extends Controller
{
    public function __construct(OrderService $orderService, HttpResponseUtility $httpResponseUtility)
    {
        $this->orderService = $orderService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function airConServiceOrderDetail($id)
    {
        $data = $this->orderService->orderDetail($id);
        return $this->httpResponseUtility->successResponse(new AirConServiceOrderResource($data));
    }

    public function orderDetailAccept($id, Request $request)
    {
        $this->orderService->orderDetailAccept($id, $request);
        return $this->httpResponseUtility->successResponse();
    } 

}
