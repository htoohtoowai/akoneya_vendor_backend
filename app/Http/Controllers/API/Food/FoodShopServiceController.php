<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodShopService;
use Illuminate\Http\Request;

class FoodShopServiceController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, FoodShopService $foodShopService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->foodShopService = $foodShopService;
    }

    public function checkSetup(Request $request)
    {
       
        return $this->httpResponseUtility->successResponse(['hasSetup' =>$this->foodShopService->checkSetup($request)]);
       
    }
}
