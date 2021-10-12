<?php

namespace App\Filters\Food;

use App\Filters\BaseFilter;

class FoodMonthlyReportFilter extends BaseFilter
{
    protected $filters = ['name', 'date', 'orderListType'];

    public function name($value)
    {
        return $this->builder->where('food_menus.name', 'LIKE', "%$value%");
    }

    public function orderListType($value)
    {
        if ($value == config('enums.foodShop.orderListType.success')) {
            return $this->builder->where(function ($q) {
                $q->where('order_status', config('enums.orderStatus.done'))
                        ->orwhere('order_status', config('enums.orderStatus.completeDelivered'))
                        ->orwhere('order_status', config('enums.orderStatus.close'));
            });
        }
        if ($value == config('enums.foodShop.orderListType.cancel')) {
            return $this->builder->where('order_status', config('enums.orderStatus.cancelled'));
        }
    }
}
