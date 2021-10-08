<?php

namespace App\Filters\ElectricalService;

use App\Filters\BaseFilter;

class DateFilter extends BaseFilter
{
    protected $filters = ['fromDate','toDate'];

    public function fromDate($value)
    {
        return $this->builder->whereDate('desire_date','>=', $value);
    }

    public function toDate($value)
    {
        return $this->builder->whereDate('desire_date','<=', $value);
    }
}
