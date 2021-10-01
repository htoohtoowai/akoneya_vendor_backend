<?php

namespace App\Repositories\Food;

use App\Models\Order;
use App\Models\Foods\FoodShopCategory;
use App\Repositories\BaseRepository;
use App\User;
use Carbon\Carbon;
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
        
        $getResult = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->select('food_menus.*','orders.id as orderId','created_at',DB::raw('SUM(qty) as order_count'))
                ->where(function ($query) use ($request){
                    if ($request->nextId != 0) {
                        $query->where('food_menus.id', '<=', $request->nextId);
                    }
                })
                ->groupBy('food_menu_id')
                ->filter($filter);
        if(!$request->month){
            $getResult->whereMonth('created_at',Carbon::now()->month);
        }else{
            $getResult->whereMonth('created_at',$request->month);
        }
        $getAll = $getResult->orderBy('order_count','desc')->groupBy('food_shop_category_id')->limit($this->perPage + 1)->get();

        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }
}
