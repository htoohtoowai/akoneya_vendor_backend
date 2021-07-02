<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodOrderService;
use App\Http\Resources\HouseKeeping\HkCompanyServiceListResource;
use App\Http\Resources\Food\FoodOrderListResourceCollection;


class FoodOrderController extends Controller
{
    public function __construct(FoodOrderService $foodOrderService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodOrderService = $foodOrderService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;

    }

    public function getAllFoodOrder(Request $request)
    {
        $data = $this->foodOrderService->getAllFoodOrder($request, $request->nextId);
        if (empty($data)) {
            $foodOrder = new FoodOrderListResourceCollection($data, $this->nextId);
        } else {
            $foodOrder = new FoodOrderListResourceCollection($data['result'], $data['nextId']);
        }
        return $this->httpResponseUtility->successResponse($foodOrder);
    }
}
