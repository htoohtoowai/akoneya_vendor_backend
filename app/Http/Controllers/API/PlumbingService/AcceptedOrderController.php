<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\PlumbingService\AcceptedOrderService;
use App\Filters\PlumbingService\AcceptedOrderFilter;
use App\Http\Resources\PlumbingService\AcceptedOrderListResourceCollection;
use App\Http\Resources\PlumbingService\AcceptedOrderResource;
use Illuminate\Http\Request;

class AcceptedOrderController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, AcceptedOrderService $acceptedOrderService, AcceptedOrderFilter $acceptedOrderFilter)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->acceptedOrderService     = $acceptedOrderService;
        $this->plumbingCatId    = config('enums.serviceCategory.plumbing');
        $this->acceptedOrderFilter = $acceptedOrderFilter;
    }

    public function getOrderListsByServiceCategoryId(Request $request)
    {
        $acceptedOrders =  $this->acceptedOrderService->getAcceptedOrderLists($this->acceptedOrderFilter, $request, $this->plumbingCatId);

        return $this->httpResponseUtility->successResponse(new AcceptedOrderListResourceCollection($acceptedOrders['result'], $acceptedOrders['nextId']));
    }

    public function orderDetails(Request $request)
    {
        $data = $this->acceptedOrderService->getOrderDetails($request, $this->plumbingCatId);
        return $this->httpResponseUtility->successResponse(new AcceptedOrderResource($data['order']));
    }
}
