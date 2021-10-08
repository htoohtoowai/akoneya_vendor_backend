<?php

namespace App\Filters\Food;

use App\Filters\BaseFilter;

class FoodCategoryFilter extends BaseFilter
{
    protected $filters = ['foodCategoryId','keyWord'];

    public function foodCategoryId($value)
    {
        return $this->builder->where('food_shop_category_id', $value);
    }

    public function keyWord($value)
    {
        return $this->builder->where('name', 'LIKE', "%{$value}%");
    }
}
