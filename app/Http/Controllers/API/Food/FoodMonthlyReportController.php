<?php

namespace App\Http\Controllers\API\Food;

use App\Filters\Food\FoodMonthlyReportFilter;
use App\Filters\Food\FoodMonthlyReportMenuFilter;
use App\Filters\Food\FoodMonthlyReportOrderFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodMonthlyOrderRequest;
use App\Http\Requests\Food\FoodMonthlyReportRequest;
use App\Http\Requests\Food\MonthlyReportRequest;
use App\Http\Resources\Food\FoodMonthlyMenuReportListResourceCollection;
use App\Http\Resources\Food\FoodMonthlyReportListResourceCollection;
use App\Http\Resources\Food\FoodMonthlyReportOrderListResourceCollection;
use App\Http\Resources\Food\FoodReportAllMenuResourceCollection;
use App\Http\Resources\Food\MonthlyReportResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodMonthlyReportService;
use Carbon\Carbon;
use App\Http\Requests\Food\MonthlyExcelRequest;
use App\Http\Resources\Food\FoodReportExcelResource;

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

    public function getMonthlyReportMenu(FoodMonthlyReportRequest $request, FoodMonthlyReportFilter $filter)
    {
        $data = $this->foodReportService->getMonthlyReportMenu($request, $filter);
        $date = Carbon::today()->format('Y-m');
        if ($request->date) {
            $date = $request->date;
        }
        if (empty($data)) {
            $report = new FoodMonthlyMenuReportListResourceCollection($data, 0, 0, $date);
        } else {
            $report = new FoodMonthlyMenuReportListResourceCollection($data, 0, 0, $date);
        }

        return $this->httpResponseUtility->successResponse($report);
    }

    public function getMonthlyReportByMenuId($menuId, FoodMonthlyReportRequest $request, FoodMonthlyReportMenuFilter $filter)
    {
        $date = Carbon::today()->format('Y-m');
        if ($request->date) {
            $date = $request->date;
        }
        $data = $this->foodReportService->getMonthlyReportByMenuId($menuId, $request, $filter);

        return $this->httpResponseUtility->successResponse(new FoodMonthlyReportListResourceCollection($data['orderDetails'], $date, $data['menu'], $data['dataWithPaginate']));
    }

    public function getMonthlyOrderListByMenuId($menuId, FoodMonthlyOrderRequest $request, FoodMonthlyReportOrderFilter $filter)
    {
        $date = Carbon::today()->format('Y-m');
        if ($request->date) {
            $date = $request->date;
        }
        $data = $this->foodReportService->getMonthlyOrderListByMenuId($menuId, $request, $date, $filter);

        return $this->httpResponseUtility->successResponse(new FoodMonthlyReportOrderListResourceCollection($data));
    }

    public function getMonthlyReport(MonthlyReportRequest $request, FoodMonthlyReportOrderFilter $filter)
    {
        return $this->httpResponseUtility->successResponse(new MonthlyReportResourceCollection($this->foodReportService->getMonthlyReport($request, $filter)['order'], $this->foodReportService->getMonthlyReport($request, $filter)['allOrder'], $this->foodReportService->getMonthlyReport($request, $filter)['successOrder'], $this->foodReportService->getMonthlyReport($request, $filter)['cancelOrder']));
    }

    public function getAllMenuByCategoryId($categoryId, FoodMonthlyReportRequest $request, FoodMonthlyReportFilter $filter)
    {
        $data = $this->foodReportService->getAllMenuByCategoryId($categoryId, $request, $filter);

        return $this->httpResponseUtility->successResponse(new FoodReportAllMenuResourceCollection($data));
    }

    public function getMonthlyExportExcel(MonthlyExcelRequest $request)
    {
        $data = $this->foodReportService->getMonthlyExportExcel($request);
        return $this->httpResponseUtility->successResponse(new FoodReportExcelResource($data));
    }
}
