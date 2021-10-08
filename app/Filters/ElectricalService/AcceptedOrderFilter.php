<?php

namespace App\Filters\ElectricalService;

use App\Filters\BaseFilter;

class AcceptedOrderFilter extends BaseFilter
{
    protected $filters = ['orderStatus','name','fromDate','toDate'];

    public function orderStatus($value)
    {
        return $this->builder->where('order_status',$value);
    }

    public function name($value)
    {
        return $this->builder->where('name', 'LIKE', "%{$value}%");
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
