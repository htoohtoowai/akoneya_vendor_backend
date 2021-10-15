<?php

namespace App\Http\Controllers\API\Food;

use App\Filters\Food\DateRangeReportWithMenuFilter;
use App\Filters\Food\FoodReportFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Food\DateRangeOrderRequest;
use App\Http\Requests\Food\DateRangeWithMenuRequest;
use App\Http\Requests\Food\FoodReportByDateRangeRequest;
use App\Http\Resources\Food\DateRangeMenuReportCollection;
use App\Http\Resources\Food\DateRangeOrderListResourceCollection;
use App\Http\Resources\Food\DateRangeWithMenuResourceCollection;
use App\Http\Resources\Food\FoodReportAllMenuResourceCollection;
use App\Http\Resources\Food\FoodReportResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodReportService;
use App\Http\Requests\Food\DateRangeExcelRequest;
use App\Http\Resources\Food\FoodReportExcelResource;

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

    public function getReportMenu(DateRangeWithMenuRequest $request, DateRangeReportWithMenuFilter $filter)
    {
        $data = $this->foodReportService->getReportMenu($request, $filter);

        return $this->httpResponseUtility->successResponse(new DateRangeWithMenuResourceCollection($data, 0, 0));
    }

    public function getReportByMenuId($menuId, DateRangeWithMenuRequest $request, FoodReportFilter $filter)
    {
        $data = $this->foodReportService->getReportByMenuId($menuId, $request, $filter);

        return $this->httpResponseUtility->successResponse(new DateRangeMenuReportCollection($data['orderDetails'], $data['menu'], $data['dataWithPaginate']));
    }

    public function getOrderListByMenuId($menuId, DateRangeOrderRequest $request, FoodReportFilter $filter)
    {
        $data = $this->foodReportService->getOrderListByMenuId($menuId, $request, $filter);

        return $this->httpResponseUtility->successResponse(new DateRangeOrderListResourceCollection($data));
    }

    public function getAllMenuByCategoryId($categoryId, DateRangeWithMenuRequest $request, DateRangeReportWithMenuFilter $filter)
    {
        $data = $this->foodReportService->getAllMenuByCategoryId($categoryId, $request, $filter);

        return $this->httpResponseUtility->successResponse(new FoodReportAllMenuResourceCollection($data));
    }

    public function getDateRangeExportExcel(DateRangeExcelRequest $request)
    {
        $data = $this->foodReportService->getDateRangeExportExcel($request);
        return $this->httpResponseUtility->successResponse(new FoodReportExcelResource($data));
    }
}
