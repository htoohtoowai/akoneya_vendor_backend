<?php

namespace App\Http\Controllers\API\Food;

use App\Filters\Food\FoodCategoryFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodMenuCreateRequest;
use App\Http\Requests\Food\FoodMenuUpdateRequest;
use App\Http\Resources\Food\FoodMenuResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodMenuService;
use Illuminate\Http\Request;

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

    public function getAllFoodMenu(FoodCategoryFilter $filter, Request $request)
    {
        $data = $this->foodMenuService->getAllFoodMenu($filter, $request);
        dd($data);
        return $this->httpResponseUtility->successResponse(new FoodMenuResourceCollection($data['result'], $data['nextId']));
    }

    public function update(FoodMenuUpdateRequest $request, $id)
    {
        $this->foodMenuService->updateFoodMenu($request, $id);

        return $this->httpResponseUtility->updateResponse();
    }

    public function delete(Request $request, $id)
    {
        $this->foodMenuService->deleteFoodMenu($request, $id);

        return $this->httpResponseUtility->deleteResponse();
    }

    public function checkFoodMenu(Request $request, $id)
    {
        $this->foodMenuService->checkFoodMenu($request, $id);

        return $this->httpResponseUtility->successResponse();
    }
}
