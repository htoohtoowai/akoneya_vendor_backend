<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodShopPostCreateRequest;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodShopPostService;

class FoodShopPostController extends Controller
{
    public function __construct(FoodShopPostService $foodShopPostService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodShopPostService = $foodShopPostService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function create(FoodShopPostCreateRequest $request)
    {
        $this->foodShopPostService->create($request);

        return $this->httpResponseUtility->createResponse();
    }
}
