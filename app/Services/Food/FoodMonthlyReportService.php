<?php

namespace App\Services\Food;

use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodMenuRepository;
use App\Repositories\Food\FoodMonthlyReportRepository;

class FoodMonthlyReportService
{
    public function __construct(FoodMonthlyReportRepository $foodMonthlyReportRepo, FoodMenuRepository $foodMenuRepo)
    {
        $this->foodMonthlyReportRepo = $foodMonthlyReportRepo;
        $this->foodMenuRepo = $foodMenuRepo;
        $this->foodShopServiceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getMonthlyReportMenu($request, $filter)
    {
        $resultData = [];
        $totalOrderCount = 0;
        $foodMenu = $this->foodMonthlyReportRepo->getMonthlyReportMenu($request, $filter);
        $menus = $foodMenu->groupBy('food_shop_category_id');
        foreach ($menus as $indexOne => $menu) {
            foreach ($menu as $indexTwo => $res) {
                $resultData[$indexOne]['category']['id'] = $res->food_shop_category_id;
                $resultData[$indexOne]['category']['name'] = optional($this->foodMonthlyReportRepo->getFoodCategoryById($res->food_shop_category_id))->name;
                $resultData[$indexOne]['menu'] = $menu;
            }
            $resultData[$indexOne]['category']['menuCount'] = $menu->count();
        }

        return $resultData;
    }

    public function getMonthlyReportByMenuId($menuId, $request, $filter)
    {
        $menu = $this->foodMenuRepo->getById($menuId);
        if (!$menu) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $orderDetails = $this->foodMonthlyReportRepo->getMonthlyReportByMenuId($menuId, $request, $filter);

        $menu->orderedQtyCount = $orderDetails['getAll']->sum('qty');

        return ['menu' => $menu, 'orderDetails' => $orderDetails['resultData'], 'dataWithPaginate' => $orderDetails['dataWithPaginate']];
    }

    public function getMonthlyOrderListByMenuId($menuId, $request, $date, $filter)
    {
        $menu = $this->foodMenuRepo->getById($menuId);
        if (!$menu) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->foodMonthlyReportRepo->getMonthlyOrderListByMenuId($menuId, $request, $date, $filter);
    }

    public function getMonthlyReport($request, $filter)
    {
        return $this->foodMonthlyReportRepo->getMonthlyReport($request, $filter);
    }

    public function getAllMenuByCategoryId($categoryId, $request, $filter)
    {
        return $this->foodMonthlyReportRepo->getAllMenuByCategoryId($categoryId, $request, $filter);
    }

    public function getMonthlyExportExcel($request)
    {
        return $this->foodMonthlyReportRepo->getMonthlyExportExcel($request);
    }

}
