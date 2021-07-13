<?php

namespace App\Filters\Food;

use App\Filters\BaseFilter;

class FoodCategoryFilter extends BaseFilter
{
    protected $filters = ['foodCategoryId'];

    public function foodCategoryId($value)
    {
        return $this->builder->where('food_shop_category_id', $value);
    }
}
