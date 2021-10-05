<?php

namespace App\Filters\Food;
use App\Filters\BaseFilter;
use Carbon\Carbon;

class FoodMonthlyReportOrderFilter extends BaseFilter
{
    protected $filters = ['date','orderListType','time'];
    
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
