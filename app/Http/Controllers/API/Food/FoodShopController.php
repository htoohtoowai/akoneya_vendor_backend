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

    public function changeTimeSetupStatus(FoodShopTimeStatusRequest $request,$id)
    {   
        $this->foodShopService->changeTimeStatus($request,$id);
        return $this->httpResponseUtility->updateResponse();

        // //! close date by range
        // // status 3
        // // if status 3,
        // // update foodShop status to 3
        // // update foodShop close start/end date

        // //! close for today
        // // status 1
        // // update foodShop status to 1
        // // make cron job to change status 0 when tomorrow

        // //! temp close
        // // status 2
        // // update foodShop status to 2

        // //! open from temp close
        // // status 0
        // // update foodShop status to 0
    }
}
