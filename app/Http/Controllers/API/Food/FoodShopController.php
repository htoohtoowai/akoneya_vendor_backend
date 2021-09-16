<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Requests\Food\FoodShopUpdateRequest;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodShopTimeSetupRequest;
use App\Http\Requests\Food\FoodShopTimeStatusRequest;
use App\Services\Food\FoodShopService;
use Illuminate\Http\Request;

class FoodShopController extends Controller
{
    public function __construct(FoodShopService $foodShopService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodShopService = $foodShopService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function updateTimeSetup(FoodShopTimeSetupRequest $request)
    {
        $this->foodShopService->updateTimeSetup($request);
        return $this->httpResponseUtility->updateResponse();
    }

    public function changeTimeSetupStatus(FoodShopTimeStatusRequest $request)
    {   
        $this->foodShopService->changeTimeStatus($request);
        return $this->httpResponseUtility->updateResponse();
    }
}
