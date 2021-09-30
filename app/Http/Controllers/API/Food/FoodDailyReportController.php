<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Food\FoodDailyReportService;
use App\Http\Requests\Food\FoodDailyReportRequest;
use App\Filters\Food\FoodDailyReportFilter;
use App\Http\Resources\Food\FoodDailyMenuReportListResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use Carbon\Carbon;

class FoodDailyReportController extends Controller
{
    public function __construct(FoodDailyReportService $foodDailyReportService,HttpResponseUtility $httpResponseUtility){
        $this->foodDailyReportService = $foodDailyReportService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function getDailyReportMenu(FoodDailyReportRequest $request,FoodDailyReportFilter $filter)
    {
        $data = $this->foodDailyReportService->getDailyReportMenu($request,$filter);
        if($request->date){
            $date = $request->date;
        }else{
            $date = Carbon::today()->format('Y-m-d');
        }
        if (empty($data)) {
            $report = new FoodDailyMenuReportListResourceCollection($data, $this->nextId);
        } else {
           
            $report =  new FoodDailyMenuReportListResourceCollection($data['result'], $data['nextId'],0,$date);
        }
        return $this->httpResponseUtility->successResponse($report);
    }
}
