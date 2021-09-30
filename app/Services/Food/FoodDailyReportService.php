<?php

namespace App\Services\Food;
use App\Repositories\Food\FoodDailyReportRepository;

class FoodDailyReportService {

    public function __construct(FoodDailyReportRepository $foodDailyReportRepo) {
        $this->foodDailyReportRepo = $foodDailyReportRepo;
    }

    public function getDailyReportMenu($request,$filter)
    {
        $resultData['infos'] = [];
        $totalOrderCount = 0 ;
        $foodMenu = $this->foodDailyReportRepo->getDailyReportMenu($request,$filter);
        // return $foodMenu;
    //    dd($foodMenu);
    // foreach ($menus as $indexOne => $menu) {
    //     foreach ($menu as $indexTwo => $res) {
    //         $resultData['infos'][$indexOne]['category'] = optional($this->foodShopCategoryService->getById($res->food_shop_category_id))->name;
    //         $resultData['infos'][$indexOne]['menu'] = $menu;
    //     }
    // }

        $menus = $foodMenu['result']->groupBy('food_shop_category_id');
        foreach($menus as $indexOne => $menu){
            foreach ($menu as $indexTwo => $res) {
                $totalOrderCount += $res->order_count;
                $resultData['infos']['category']['name'] = optional($this->foodDailyReportRepo->getFoodCategoryById($res->food_shop_category_id))->name;
                $resultData['infos']['category']['orderedQtyCount'] = $totalOrderCount;
                $resultData['infos']['menu'] = $menu;
            } 
        }
        // return $resultData;
        return ['result'=>$resultData,'nextId' => $foodMenu['nextId']];
    }
}