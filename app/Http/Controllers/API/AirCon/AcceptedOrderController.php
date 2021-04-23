<?php

namespace App\Http\Controllers\API\AirCon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Resources\AirCon\AccptedOrderListResourceCollection;
use App\Filters\AirCon\AcceptedOrderFilter;

class AcceptedOrderController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility,  AcceptedOrderFilter $acceptedOrderFilter)
    {
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
        $this->acceptedOrderFilter = $acceptedOrderFilter;
    }

    public function getOrderListsByServiceCategoryId(Request $request, $serviceCategoryId)
    {

    	$acceptedOrders = $this->orderService->getAcceptedOrderLists($this->acceptedOrderFilter, $request, $serviceCategoryId);

        return $this->httpResponseUtility->successResponse(new AccptedOrderListResourceCollection($acceptedOrders['result'],$acceptedOrders['nextId']));
    }
}
