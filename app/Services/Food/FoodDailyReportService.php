<?php

namespace App\Services\Food;
use App\Repositories\Food\FoodDailyReportRepository;

class FoodDailyReportService {

    public function __construct(FoodDailyReportRepository $foodDailyReportRepo) {
        $this->foodDailyReportRepo = $foodDailyReportRepo;
    }

    public function getDailyReportMenu($request,$filter)
    {
        $resultData = [];
        $totalOrderCount = 0 ;
        $foodMenu = $this->foodDailyReportRepo->getDailyReportMenu($request,$filter);
       
        $menus = $foodMenu['result']->groupBy('food_shop_category_id');
        foreach($menus as $menu){
            foreach ($menu as $indexTwo => $res) {
                $totalOrderCount += $res->order_count;
                $resultData['category']['name'] = optional($this->foodDailyReportRepo->getFoodCategoryById($res->food_shop_category_id))->name;
                $resultData['category']['orderedQtyCount'] = $totalOrderCount;
                $resultData['menu'] = $menu;
            } 
        }
        return ['result'=>$resultData,'nextId' => $foodMenu['nextId']];
    }
}