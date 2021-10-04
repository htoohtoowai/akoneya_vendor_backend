<?php

namespace App\Repositories\Food;

use App\Models\Order;
use App\Models\Foods\FoodShopCategory;
use App\Repositories\BaseRepository;
use App\User;
use Carbon\Carbon;
use DB;
class FoodMonthlyReportRepository extends BaseRepository
{
    public function __construct(FoodShopCategory $foodCategoryModel,Order $orderModel)
    {
        $this->foodCategoryModel = $foodCategoryModel;
        $this->orderModel = $orderModel;
        $this->nextId = 0;
        $this->perPage = config('enums.perPage');
    }

    public function getMonthlyReportMenu($request,$filter)
    {
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->select('food_menus.*',DB::raw('SUM(qty) as order_count'))
                ->groupBy('food_menu_id')
                ->filter($filter);
        if(!$request->date){
            $query->whereMonth('created_at',Carbon::now()->month);
        }else{
            $getMonth = Carbon::createFromFormat('Y-m',$request->date);
            $query->whereMonth('created_at',$getMonth->month);
            $query->whereYear('created_at',$getMonth->year);
        }
        return $query->orderBy('order_count','desc')->get();
    }

    public function getFoodCategoryById($id)
    {
        return $this->foodCategoryModel->find($id);
    }

    public function getMonthlyReportByMenuId($menuId,$request,$filter)
    {
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->where('food_menus.id','=',$menuId)
                ->select('food_order_details.*',DB::raw('DATE(created_at) as date'))
                ->filter($filter);
                if(!$request->date){
                    $query->whereMonth('created_at',Carbon::now()->month);
                }else{
                    $getMonth = Carbon::createFromFormat('Y-m',$request->date);
                    $query->whereMonth('created_at',$getMonth->month);
                    $query->whereYear('created_at',$getMonth->year);
                }
        $getAll = $query->orderBy('date')->groupBy('date')->get();

        // dd($getAll);
        return $getAll;
    }
}
