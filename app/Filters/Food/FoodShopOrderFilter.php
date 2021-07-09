<?php

namespace App\Filters\Food;

use App\Filters\BaseFilter;

class FoodShopOrderFilter extends BaseFilter
{
    protected $filters = ['orderStatus','keyWord','fromDate','toDate'];

    public function orderStatus($value)
    {
        return $this->builder->where('order_status',$value);
    }

    public function keyWord($value)
    {
        return $this->builder->Where('order_code', $value);
    }

    public function fromDate($value)
    {
        return $this->builder->whereDate('desire_date','>=', $value);
    }

    public function toDate($value)
    {
        return $this->builder->whereDate('desire_date','<=', $value);
    }
}
