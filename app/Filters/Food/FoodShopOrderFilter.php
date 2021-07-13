<?php

namespace App\Filters\Food;

use App\Filters\BaseFilter;

class FoodShopOrderFilter extends BaseFilter
{
    protected $filters = ['orderStatus', 'keyword', 'fromDate', 'toDate'];

    public function orderStatus($value)
    {
        return $this->builder->where('order_status', $value);
    }

    public function fromDate($value)
    {
        return $this->builder->whereDate('desire_date', '>=', $value);
    }

    public function toDate($value)
    {
        return $this->builder->whereDate('desire_date', '<=', $value);
    }

    public function keyword($value)
    {
        return $this->builder->select('orders.*')
                            ->join('personal_information', 'personal_information.client_user_id', '=', 'orders.customer_id')
                            ->where(function ($query) use ($value) {
                                $query->where('order_code', $value);
                                $query->orwhere('personal_information.name', 'LIKE', "%$value%");
                            });
    }
}
