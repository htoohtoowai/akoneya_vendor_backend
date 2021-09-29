<?php

namespace App\Filters\Food;

use App\Filters\BaseFilter;

class FoodMonthlyReportFilter extends BaseFilter
{
    protected $filters = ['keyWord'];

    public function keyWord($value)
    {
        return $this->builder->where('name', 'LIKE', "%{$value}%");
    }
}
