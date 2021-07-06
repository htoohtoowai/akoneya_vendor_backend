<?php

namespace App\Http\Controllers\API\AirCon;

use App\Filters\AirCon\DateFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\DoneOrderRequest;
use App\Http\Requests\VendorServices\OrderConfirmRequest;
use App\Http\Requests\VendorServices\UpdateTransactionRequest;
use App\Http\Resources\AirCon\AirConServiceOrderResource;
use App\Http\Resources\AirCon\OrderListResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\AirCon\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(OrderService $orderService, HttpResponseUtility $httpResponseUtility, DateFilter $dateFilter)
    {
        $this->orderService = $orderService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
        $this->dateFilter = $dateFilter;
        $this->serviceCategoryId = config('enums.serviceCategory.aircon');
    }

    public function getAirConServiceOrderLists(Request $request)
    {
        $orders = $this->orderService->getAirConOrderLists($this->dateFilter, $request);

        return $this->httpResponseUtility->successResponse(new OrderListResourceCollection($orders['result'], $orders['nextId']));
    }

    public function airConServiceOrderDetail($id, Request $request)
    {
        $data = $this->orderService->orderDetail($id, $request->auth_user_id);

        return $this->httpResponseUtility->successResponse(new AirConServiceOrderResource($data));
    }

    public function orderConfirm(OrderConfirmRequest $request)
    {
        $servicePrice = $this->orderService->orderConfirm($request);

        return $this->httpResponseUtility->createResponse();
    }

    public function airConServiceOrderDone(DoneOrderRequest $request)
    {
        $this->orderService->airConServiceOrderDone($this->serviceCategoryId, $request);

        return $this->httpResponseUtility->successResponse();
    }

    public function doneOrder($serviceCategoryId, $orderId, Request $request)
    {
        $this->orderService->doneOrder($serviceCategoryId, $orderId, $request);

        return $this->httpResponseUtility->successResponse();
    }

    public function cancelOrder($serviceCategoryId, $orderId, Request $request)
    {
        $this->orderService->cancelOrder($serviceCategoryId, $orderId, $request);

        return $this->httpResponseUtility->successResponse();
    }

    public function updateTransaction(UpdateTransactionRequest $request)
    {
        $transaction = $this->orderService->updateTransaction($request);

        return $this->httpResponseUtility->updateResponse();
    }
}
