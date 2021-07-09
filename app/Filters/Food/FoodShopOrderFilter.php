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

    public function keyword($value)
    {
        return $this->builder->where('order_code', $value)
                ->join('client_users', 'client_users.id', '=', 'orders.customer_id')
                ->join('personal_information', 'personal_information.client_user_id', '=', 'client_users.id')
                ->orwhere('personal_information.name', 'LIKE', "%$value%")
                ->select('orders.*');
    }

    public function fromDate($value)
    {
        return $this->builder->whereDate('desire_date', '>=', $value);
    }

    public function toDate($value)
    {
        return $this->builder->whereDate('desire_date', '<=', $value);
    }
}
