<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Food\FoodDailyReportService;
use App\Http\Requests\Food\FoodDailyReportRequest;
use App\Http\Requests\Food\FoodDailyOrderRequest;
use App\Http\Requests\Food\DailyReportRequest;
use App\Http\Requests\Food\DailyExcelRequest;
use App\Filters\Food\FoodDailyReportFilter;
use App\Filters\Food\FoodDailyReportMenuFilter;
use App\Filters\Food\FoodDailyReportOrderFilter;
use App\Http\Resources\Food\DailyReportResourceCollection;
use App\Http\Resources\Food\FoodDailyMenuReportListResourceCollection;
use App\Http\Resources\Food\FoodDailyReportListResourceCollection;
use App\Http\Resources\Food\FoodDailyReportOrderListResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use Carbon\Carbon;


class FoodDailyReportController extends Controller
{
    public function __construct(FoodDailyReportService $foodDailyReportService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodDailyReportService = $foodDailyReportService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function getDailyReportMenu(FoodDailyReportRequest $request, FoodDailyReportFilter $filter)
    {
        $data = $this->foodDailyReportService->getDailyReportMenu($request, $filter);
        $date = Carbon::today()->format('Y-m-d');
        if ($request->date) {
            $date = $request->date;
        }
        if (empty($data)) {
            $report = new FoodDailyMenuReportListResourceCollection($data, 0, 0, $date);
        } else {
            $report = new FoodDailyMenuReportListResourceCollection($data, 0, 0, $date);
        }

        return $this->httpResponseUtility->successResponse($report);
    }

    public function getDailyReportByMenuId($menuId, FoodDailyReportRequest $request, FoodDailyReportMenuFilter $filter)
    {
        $date = Carbon::today()->format('Y-m-d');
        if ($request->date) {
            $date = $request->date;
        }
        $data = $this->foodDailyReportService->getDailyReportByMenuId($menuId, $request, $filter);

        return $this->httpResponseUtility->successResponse(new FoodDailyReportListResourceCollection($data['orderDetails'], 0, 0, $date, $data['menu']));
    }

    public function getDailyOrderListByMenuId($menuId, FoodDailyOrderRequest $request, FoodDailyReportOrderFilter $filter)
    {
        $date = Carbon::today()->format('Y-m-d');
        if ($request->date) {
            $date = $request->date;
        }
        $data = $this->foodDailyReportService->getDailyOrderListByMenuId($menuId, $request, $date, $filter);

        return $this->httpResponseUtility->successResponse(new FoodDailyReportOrderListResourceCollection($data));
    }

    public function getDailyReport(DailyReportRequest $request, FoodDailyReportOrderFilter $filter)
    {
        $date = Carbon::today()->format('Y-m-d');
        if ($request->date) {
            $date = $request->date;
        }
        return $this->httpResponseUtility->successResponse(new DailyReportResourceCollection($this->foodDailyReportService->getDailyReport($request, $date, $filter)['order'], $this->foodDailyReportService->getDailyReport($request, $date, $filter)['allOrder'], $this->foodDailyReportService->getDailyReport($request, $date, $filter)['successOrder'], $this->foodDailyReportService->getDailyReport($request, $date, $filter)['cancelOrder']));
    }

    public function getDailyExportExcel(DailyExcelRequest $request)
    {
        $this->foodDailyReportService->getDailyExportExcel($request);
        return $this->httpResponseUtility->successResponse();
    }
}
