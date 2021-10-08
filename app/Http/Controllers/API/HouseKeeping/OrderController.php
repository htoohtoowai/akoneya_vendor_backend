<?php

namespace App\Http\Controllers\API\HouseKeeping;

use App\Filters\HouseKeeping\DateFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Housekeeping\DoneOrderRequest as HousekeepingDoneOrderRequest;
use App\Http\Requests\Order\DoneOrderRequest;
use App\Http\Resources\HouseKeeping\HouseKeepingOrderResource;
use App\Http\Resources\HouseKeeping\OrderListResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\HouseKeeping\OrderService;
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
        $this->serviceCategoryId = config('enums.serviceCategory.housekeeping');
    }

    public function houseKeepingOrderDetail($id, Request $request)
    {
        $data = $this->orderService->houseKeepingorderDetail($id, $request->auth_user_id);

        return $this->httpResponseUtility->successResponse(new HouseKeepingOrderResource($data['result']));
    }

    public function houseKeepingOrderDone(HousekeepingDoneOrderRequest $request)
    {
        $this->orderService->houseKeepingOrderDone($this->serviceCategoryId, $request);

        return $this->httpResponseUtility->successResponse();
    }

    public function doneOrder($serviceCategoryId, $orderId, Request $request)
    {
        $this->orderService->doneOrder($serviceCategoryId, $orderId, $request);

        return $this->httpResponseUtility->successResponse();
    }

    public function getHouseKeepingOrderList(Request $request)
    {
        $orders = $this->orderService->getHouseKeepingOrderList($this->dateFilter, $request);

        return $this->httpResponseUtility->successResponse(new OrderListResourceCollection($orders['result'], $orders['nextId']));
    }
}
