<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Requests\Food\FoodShopCategoryRequest;
use App\Http\Resources\Food\FoodShopCategoryListResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Controllers\Controller;
use App\Services\Food\FoodShopCategoryService;
use Illuminate\Http\Request;

class FoodShopCategoryController extends Controller
{
    public function __construct(FoodShopCategoryService $foodShopCategoryService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodShopCategoryService = $foodShopCategoryService;
        $this->httpResponseUtility = $httpResponseUtility;
        $this->serviceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getAllFoodShopCategory(Request $request)
    {
        $foodcategories = $this->foodShopCategoryService->getAllFoodShopCategory($request->auth_user_id, $this->serviceCategoryId);
		return  $this->httpResponseUtility->successResponse(FoodShopCategoryListResource::collection($foodcategories));
    }

    public function createFoodShopCategory(FoodShopCategoryRequest $request)
    {
        $this->foodShopCategoryService->createFoodShopCategory($request, $this->serviceCategoryId);
        return $this->httpResponseUtility->createResponse();
    }

    public function updateFoodShopCategory(FoodShopCategoryRequest $request, $categoryId)
    {
        $this->foodShopCategoryService->updateFoodShopCategory($request, $categoryId);
        return $this->httpResponseUtility->updateResponse();
    }

    public function deleteFoodShopCategory(Request $request,$categoryId)
    {
        $this->foodShopCategoryService->deleteFoodShopCategory($request->auth_user_id, $categoryId);
        return $this->httpResponseUtility->deleteResponse();
    }
}
