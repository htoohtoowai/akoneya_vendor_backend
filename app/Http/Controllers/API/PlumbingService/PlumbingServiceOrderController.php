<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\PlumbingService\OrderService;
use Illuminate\Http\Request;

class PlumbingServiceOrderController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, OrderService $orderService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->orderService     = $orderService;
        $this->plumbingCatId    = config('enums.serviceCategory.plumbing');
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
}
