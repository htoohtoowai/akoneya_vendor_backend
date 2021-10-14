<?php

namespace App\Services\Food;

use App\Exceptions\BadRequestException;
use App\Repositories\Food\FoodMenuRepository;
use App\Repositories\Food\FoodOrderDetailRepository;
use App\Repositories\Food\FoodReportRepository;
use Carbon\Carbon;

class FoodReportService
{
    public function __construct(FoodReportRepository $foodReportRepo, FoodMenuRepository $foodMenuRepo, FoodOrderDetailRepository $foodOrderDetailRepo)
    {
        $this->foodReportRepo = $foodReportRepo;
        $this->foodMenuRepo = $foodMenuRepo;
        $this->foodOrderDetailRepo = $foodOrderDetailRepo;
    }

    public function getReportByDateRange($request, $filter)
    {
        $startDate = Carbon::createFromFormat('Y-m-d', $request->startDate);
        $endDate = Carbon::createFromFormat('Y-m-d', $request->endDate);
        $this->dateValidation($startDate, $endDate);

        return $this->foodReportRepo->getReportByDateRange($request, $startDate, $endDate, $filter);
    }

    public function dateValidation($startDate, $endDate)
    {
        if ($startDate->format('Y-m-d') == $endDate->format('Y-m-d')) {
            throw new BadRequestException(trans('message.dateInvalid'));
        }
        $diff_in_months = $endDate->diffInMonths($startDate);
        if ($diff_in_months > config('enums.foodShop.reportMonthLimit')) {
            throw new BadRequestException(trans('message.overMonth'));
        }
    }

    public function getReportMenu($request, $filter)
    {
        $foodMenu = $this->foodReportRepo->getReportMenu($request, $filter);
        $menus = $foodMenu->groupBy('food_shop_category_id');
        $resultData = [];
        foreach ($menus as $indexOne => $menu) {
            foreach ($menu as $indexTwo => $res) {
                $resultData[$indexOne]['category']['id'] = $res->food_shop_category_id;
                $resultData[$indexOne]['category']['name'] = optional($this->foodReportRepo->getFoodCategoryById($res->food_shop_category_id))->name;
                $resultData[$indexOne]['menu'] = $menu;
            }
            $resultData[$indexOne]['category']['menuCount'] = $menu->count();
        }

        return $resultData;
    }

    public function getReportByMenuId($menuId, $request, $filter)
    {
        $menu = $this->foodMenuRepo->getById($menuId);
        if (!$menu) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $orderDetails = $this->foodReportRepo->getReportByMenuId($menuId, $request, $filter);
        $menu->orderedQtyCount = $orderDetails['getAll']->sum('qty');

        return ['menu' => $menu, 'orderDetails' => $orderDetails['resultData'], 'dataWithPaginate' => $orderDetails['dataWithPaginate']];
    }

    public function getOrderListByMenuId($menuId, $request, $filter)
    {
        $menu = $this->foodMenuRepo->getById($menuId);
        if (!$menu) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->foodReportRepo->getOrderListByMenuId($menuId, $request, $filter);
    }

    public function getAllMenuByCategoryId($categoryId, $request, $filter)
    {
        return $this->foodReportRepo->getAllMenuByCategoryId($categoryId, $request, $filter);
    }

    public function getDateRangeExportExcel($request)
    {
        $startDate = Carbon::createFromFormat('Y-m-d', $request->startDate);
        $endDate = Carbon::createFromFormat('Y-m-d', $request->endDate);
        $this->dateValidation($startDate, $endDate);
        return $this->foodReportRepo->getDateRangeExportExcel($request);
    }
}
