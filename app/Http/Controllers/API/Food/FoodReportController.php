<?php

namespace App\Http\Controllers\API\Food;

use App\Filters\Food\FoodReportFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodReportByDateRangeRequest;
use App\Http\Resources\Food\FoodReportResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodReportService;

class FoodReportController extends Controller
{
    public function __construct(FoodReportService $foodReportService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodReportService = $foodReportService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function getReportByDateRange(FoodReportByDateRangeRequest $request, FoodReportFilter $filter)
    {
        return $this->httpResponseUtility->successResponse(new FoodReportResourceCollection($this->foodReportService->getReportByDateRange($request, $filter)['order'], $this->foodReportService->getReportByDateRange($request, $filter)['allOrder'], $this->foodReportService->getReportByDateRange($request, $filter)['successOrder'], $this->foodReportService->getReportByDateRange($request, $filter)['cancelOrder']));
    }
}
