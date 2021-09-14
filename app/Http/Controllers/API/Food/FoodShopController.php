<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Requests\Food\FoodShopUpdateRequest;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodShopTimeSetupRequest;
use App\Services\Food\FoodShopService;
use Illuminate\Http\Request;

class FoodShopController extends Controller
{
    public function __construct(FoodShopService $foodShopService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodShopService = $foodShopService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function updateAvailabeTime(FoodShopUpdateRequest $request, $id)
    {
        $this->foodShopService->updateAvailabeTime($request, $id);
        return $this->httpResponseUtility->updateResponse();
    }

    public function updateTimeSetup(FoodShopTimeSetupRequest $request,$id)
    {
        $this->foodShopService->updateTimeSetup($request, $id);
        return $this->httpResponseUtility->updateResponse();
    }
}
