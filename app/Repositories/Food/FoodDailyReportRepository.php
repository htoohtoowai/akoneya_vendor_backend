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

    public function getTotalOrderedCategoryCount($request,$filter)
    {
            $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
            ->join('food_order_details','food_order_details.order_id','=','orders.id')
            ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
            ->select(DB::raw('SUM(qty) as order_count'))
            ->groupBy('food_shop_category_id')
            ->filter($filter);
        if(!$request->date){
            $query->whereDate('created_at',Carbon::today());
        }else{
            $query->whereDate('created_at',$request->date);
        }
        return $getAll = $query->get();

    }

    public function getDailyReportMenu($request,$filter)
    {
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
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
        if(!$request->date){
            $query->whereDate('created_at',Carbon::today());
        }else{
            $query->whereDate('created_at',$request->date);
        }
        $getAll = $query->orderBy('order_count','desc')->limit($this->perPage + 1)->get();

        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    public function getFoodCategoryById($id)
    {
        return $this->foodCategoryModel->find($id);
    }

}