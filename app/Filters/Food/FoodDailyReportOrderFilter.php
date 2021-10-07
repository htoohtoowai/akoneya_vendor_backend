<?php

namespace App\Filters\Food;

use App\Filters\BaseFilter;

class FoodDailyReportOrderFilter extends BaseFilter
{
    protected $filters = ['date', 'orderListType', 'time'];

    public function orderListType($value)
    {
        if ($value == config('enums.foodShop.orderListType.success')) {
            return $this->builder->where('order_status', config('enums.orderStatus.done'))
                        ->orwhere('order_status', config('enums.orderStatus.completeDelivered'))
                        ->orwhere('order_status', config('enums.orderStatus.close'));
        }
        if ($value == config('enums.foodShop.orderListType.cancel')) {
            return $this->builder->where('order_status', config('enums.orderStatus.cancelled'));
        }
    }
}
