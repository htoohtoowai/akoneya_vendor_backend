<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use App\Http\Resources\Food\FoodOrderListResourceCollection;
use App\Http\Resources\Food\FoodOrderResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodOrderService;
use Illuminate\Http\Request;
use App\Filters\Food\FoodShopOrderFilter;

class FoodOrderController extends Controller
{
    public function __construct(FoodOrderService $foodOrderService, HttpResponseUtility $httpResponseUtility, FoodShopOrderFilter $foodShopOrderFilter)
    {
        $this->foodOrderService = $foodOrderService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
        $this->foodShopOrderFilter = $foodShopOrderFilter;
    }

    public function getAllFoodOrder(Request $request)
    {
        $data = $this->foodOrderService->getAllFoodOrder($this->foodShopOrderFilter, $request, $request->nextId);
        if (empty($data)) {
            $foodOrder = new FoodOrderListResourceCollection($data, $this->nextId);
        } else {
            $foodOrder = new FoodOrderListResourceCollection($data['result'], $data['nextId']);
        }

        return $this->httpResponseUtility->successResponse($foodOrder);
    }

    public function getOrderDeatil(Request $request, $id)
    {
        return $this->httpResponseUtility->successResponse(new FoodOrderResource($this->foodOrderService->getOrderDeatil($id, $request->auth_user_id)));
    }
}
