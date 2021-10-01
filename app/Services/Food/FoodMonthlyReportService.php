<?php

namespace App\Services\Food;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodMonthlyReportRepository;

class FoodMonthlyReportService
{
    public function __construct(FoodMonthlyReportRepository $foodMonthlyReportRepo)
    {
        $this->foodMonthlyReportRepo = $foodMonthlyReportRepo;
        $this->foodShopServiceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getMonthlyReportMenu($request,$filter)
    {
        $result = [];
        $totalOrderCount = 0 ;
        $resultMenus = $this->foodMonthlyReportRepo->getMonthlyReportMenu($request,$filter);
       
        // $menus = $resultMenu['result']->groupBy('food_shop_category_id');
        foreach($resultMenus as $indexOne => $menu){
            foreach ($menu as $indexTwo => $res) {
                $totalOrderCount += $res->order_count;
                $result[$indexOne]['category']['name'] = optional($this->foodDailyReportRepo->getFoodCategoryById($res->food_shop_category_id))->name;
                $result[$indexOne]['category']['orderedQtyCount'] = $totalOrderCount;
                $result[$indexOne]['menu'] = $menu;
            } 
        } 
        return ['result'=>$result,'nextId' => $resultMenus['nextId']];
    }

}
