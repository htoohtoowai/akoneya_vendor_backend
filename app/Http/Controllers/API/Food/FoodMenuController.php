<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodMenuService;
use App\Http\Resources\HouseKeeping\HkCompanyServiceListResource;
use App\Http\Requests\Food\FoodMenuCreateRequest;
use App\Http\Requests\Food\FoodMenuUpdateRequest;
use App\Http\Resources\Food\FoodMenuResource;


class FoodMenuController extends Controller
{
    public function __construct(FoodMenuService $foodMenuService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodMenuService = $foodMenuService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;

    }

    public function create(FoodMenuCreateRequest $request)
    {
        $this->foodMenuService->createFoodMenu($request);
        return $this->httpResponseUtility->createResponse();
    }

    public function getAllFoodMenu(Request $request)
    {
        $data = $this->foodMenuService->getAllFoodMenu($request);
        return $this->httpResponseUtility->successResponse(FoodMenuResource::collection($data));
    }

    public function update(FoodMenuUpdateRequest $request, $id)
    {
        $this->foodMenuService->updateFoodMenu($request,$id);
        return $this->httpResponseUtility->updateResponse();
    }

    public function delete(Request $request,$id)
    {
        $this->foodMenuService->deleteFoodMenu($request,$id); 
        return $this->httpResponseUtility->deleteResponse();
    }

}
