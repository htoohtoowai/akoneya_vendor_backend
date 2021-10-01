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
        $foodCategories =  $this->foodDailyReportRepo->getTotalOrderedCategoryCount($request,$filter);
        $menus = $foodMenu['result']->groupBy('food_shop_category_id');
        foreach($menus as $indexOne => $menu){
            foreach ($menu as $indexTwo => $res) {
                // $totalOrderCount += $res->order_count;
                $resultData[$indexOne]['category']['name'] = optional($this->foodDailyReportRepo->getFoodCategoryById($res->food_shop_category_id))->name;
                
                // $resultData[$indexOne]['category']['orderedQtyCount'] = $totalOrderCount;
                $resultData[$indexOne]['menu'] = $menu;
            } 
        } 
        foreach ($foodCategories as $foodCategory) {
            $resultData[$indexOne]['category']['orderedQtyCount'] = $foodCategory->order_count;
        }
        return ['result'=>$resultData,'nextId' => $foodMenu['nextId']];
    }
}