<?php

namespace App\Services\Food;

use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodDailyReportRepository;
use App\Repositories\Food\FoodMenuRepository;
use App\Repositories\Food\FoodOrderDetailRepository;

class FoodDailyReportService
{
    public function __construct(FoodDailyReportRepository $foodDailyReportRepo, FoodMenuRepository $foodMenuRepo, FoodOrderDetailRepository $foodOrderDetailRepo)
    {
        $this->foodDailyReportRepo = $foodDailyReportRepo;
        $this->foodMenuRepo = $foodMenuRepo;
        $this->foodOrderDetailRepo = $foodOrderDetailRepo;
    }

    public function getDailyReportMenu($request, $filter)
    {
        $resultData = [];
        $totalOrderCount = 0;
        $foodMenu = $this->foodDailyReportRepo->getDailyReportMenu($request, $filter);
        $menus = $foodMenu->groupBy('food_shop_category_id');
        foreach ($menus as $indexOne => $menu) {
            foreach ($menu as $indexTwo => $res) {
                $resultData[$indexOne]['category']['id'] = $res->food_shop_category_id;
                $resultData[$indexOne]['category']['name'] = optional($this->foodDailyReportRepo->getFoodCategoryById($res->food_shop_category_id))->name;
                $resultData[$indexOne]['menu'] = $menu;
            }
            $resultData[$indexOne]['category']['menuCount'] = $menu->count();
        }

        return $resultData;
    }

    public function getDailyReportByMenuId($menuId, $request, $filter)
    {
        $menu = $this->foodMenuRepo->getById($menuId);
        if (!$menu) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $orderDetails = $this->foodDailyReportRepo->getDailyReportByMenuId($menuId, $request, $filter);

        $menu->orderedQtyCount = $orderDetails['getAll']->sum('qty');

        return ['menu' => $menu, 'orderDetails' => $orderDetails['resultData'], 'dataWithPaginate' => $orderDetails['dataWithPaginate']];
    }

    public function getDailyOrderListByMenuId($menuId, $request, $date, $filter)
    {
        $menu = $this->foodMenuRepo->getById($menuId);
        if (!$menu) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->foodDailyReportRepo->getDailyOrderListByMenuId($menuId, $request, $date, $filter);
    }

    public function getDailyReport($request, $date, $filter)
    {
        return $this->foodDailyReportRepo->getDailyReport($request, $date, $filter);
    }

    public function getDailyExportExcel($request)
    {
        return $this->foodDailyReportRepo->getDailyExportExcel($request);
    }

    public function getAllMenuByCategoryId($categoryId, $request, $filter)
    {
        return $this->foodDailyReportRepo->getAllMenuByCategoryId($categoryId, $request, $filter);
    }

    public function deleteExportExcel($request)
    {
        return $this->foodDailyReportRepo->deleteExportExcel($request);
    }

    public function downloadExportExcel($request)
    {
        return $this->foodDailyReportRepo->downloadExportExcel($request);
    }
}
