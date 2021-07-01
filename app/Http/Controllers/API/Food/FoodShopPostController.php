<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodShopPostCreateRequest;
use App\Services\Food\FoodShopPostService;

class FoodShopPostController extends Controller
{
    public function __construct(FoodShopPostService $foodShopPostService)
    {
        $this->foodShopPostService = $foodShopPostService;
    }

    public function create(FoodShopPostCreateRequest $request)
    {
        $this->foodShopPostService->create($request);
    }
}
