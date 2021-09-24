<?php

namespace App\Http\Controllers\API\Food;

use App\Filters\Food\FoodShopOrderFilter;
use App\Http\Controllers\Controller;
use App\Http\Resources\Food\FoodOrderListResourceCollection;
use App\Http\Resources\Food\FoodOrderResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodOrderService;
use App\Http\Resources\Food\TopSellingDishResourceCollection;
use  App\Http\Requests\Food\TopSellingDishRequest;
use Illuminate\Http\Request;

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

    public function getAllFoodOrder(FoodShopOrderFilter $filter, Request $request)
    {
        $data = $this->foodOrderService->getAllFoodOrder($filter, $request, $request->nextId);

        return $this->httpResponseUtility->successResponse(new FoodOrderListResourceCollection($data['result'], $data['nextId']));
    }

    public function getOrderDeatil(Request $request, $id)
    {
        return $this->httpResponseUtility->successResponse(new FoodOrderResource($this->foodOrderService->getOrderDeatil($id, $request->auth_user_id)));
    }

    public function confirmOrder(Request $request, $id)
    {

        $data = $this->foodOrderService->confirmOrder($id, $request->auth_user_id, $request);
        if($data==1){
            return $this->httpResponseUtility->successResponse(null, trans('message.riderNotArriveMsg'));       
        }else{
            return $this->httpResponseUtility->successResponse();
        }
        
    }

    public function doneOrder(Request $request, $id)
    {
        $this->foodOrderService->doneOrder($id, $request->auth_user_id);

        return $this->httpResponseUtility->successResponse();
    }

    public function finishCookOrder(Request $request, $id)
    {
        $this->foodOrderService->finishCookOrder($id, $request->auth_user_id);

        return $this->httpResponseUtility->successResponse();
    }

    public function getTopSellingDish(TopSellingDishRequest $request)
    {
    
        $this->nextId = null;
        $data = $this->foodOrderService->getdoneOrderByDate($request);
        
        return $this->httpResponseUtility->successResponse(new TopSellingDishResourceCollection($data['result'], $data['nextId']));

    }
}
