<?php

namespace App\Http\Controllers\API\Food;

use App\Filters\Food\FoodMonthlyReportFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodMenuCreateRequest;
use App\Http\Requests\Food\FoodMenuUpdateRequest;
use App\Http\Resources\Food\FoodMonthlyReportResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodMonthlyReportService;
use Illuminate\Http\Request;

class FoodMonthlyReportController extends Controller
{
    public function __construct(FoodMonthlyReportService $foodReportService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodReportService = $foodReportService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function getFoodMenu(FoodMonthlyReportFilter $filter, Request $request)
    {
        $data = $this->foodReportService->getFoodMenu($filter, $request);

        return $this->httpResponseUtility->successResponse(new FoodMonthlyReportResourceCollection($data['result'], $data['nextId']));
    }


    public function getMonthlyReportMenu(FoodDailyReportRequest $request,FoodDailyReportFilter $filter)
    {
        $data = $this->foodDailyReportService->getDailyReportMenu($request,$filter);
        
        if (empty($data)) {
            $report = new FoodDailyMenuReportListResourceCollection($data, $this->nextId);
        } else {
           
            $report =  new FoodDailyMenuReportListResourceCollection($data['result'], $data['nextId'],0,$date);
        }
        return $this->httpResponseUtility->successResponse($report);
    }
}
