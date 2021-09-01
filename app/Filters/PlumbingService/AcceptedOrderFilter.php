<?php

namespace App\Filters\PlumbingService;

use App\Filters\BaseFilter;

class AcceptedOrderFilter extends BaseFilter
{
    protected $filters = ['orderStatus','customer','fromDate','toDate'];

    public function orderStatus($value)
    {
        return $this->builder->where('order_status',$value);
    }

    public function personalInfo($value)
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
