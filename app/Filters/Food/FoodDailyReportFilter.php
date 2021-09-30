<?php

namespace App\Filters\Food;
use App\Filters\BaseFilter;
use Carbon\Carbon;
use App\Models\Order;

class FoodDailyReportFilter extends BaseFilter
{
    protected $filters = ['name','date','orderListType'];
    
    public function name($value)
    {
        return $this->builder->where('food_menus.name','LIKE', "%$value%");

    }

    public function orderListType($value)
    {
        if($value == config('enums.foodShop.orderListType.success')){
            return $this->builder->where('order_status',2)
                        ->orwhere('order_status',10)
                        ->orwhere('order_status',11);
        }
        if($value == config('enums.foodShop.orderListType.cancel')){
            return $this->builder->where('order_status',4);
        }
    }
}
