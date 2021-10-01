<?php

namespace App\Repositories\Food;

use App\Repositories\BaseRepository;
use App\Models\Foods\FoodShopCategory;
use App\Models\Order;
use Carbon\Carbon;
use DB;

class FoodDailyReportRepository extends BaseRepository {

    public function __construct(FoodShopCategory $foodCategoryModel,Order $orderModel)
    {
        $this->foodCategoryModel = $foodCategoryModel;
        $this->orderModel = $orderModel;
        $this->nextId = 0;
        $this->perPage = config('enums.perPage');
    }

    public function getDailyReportMenu($request,$filter)
    {
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->select('food_menus.*',DB::raw('SUM(qty) as order_count'))
                ->groupBy('food_menu_id')
                ->filter($filter);
        if(!$request->date){
            $query->whereDate('created_at',Carbon::today());
        }else{
            $query->whereDate('created_at',$request->date);
        }
        return $query->orderBy('order_count','desc')->get();
    }

    public function getFoodCategoryById($id)
    {
        return $this->foodCategoryModel->find($id);
    }

    public function getDailyReportByMenuId($menuId,$request,$filter)
    {
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->where('food_menus.id','=',$menuId)
                ->select('food_order_details.*','orders.created_at')
                ->filter($filter);
                if(!$request->date){
                    $query->whereDate('created_at',Carbon::today());
                }else{
                    $query->whereDate('created_at',$request->date);
                }
        $getAll = $query->orderBy('created_at')->get();
        return $getAll;
    }

}