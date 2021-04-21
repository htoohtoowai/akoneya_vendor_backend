<?php

namespace App\Filters\VendorServices;

use App\Filters\BaseFilter;

class PriceFilter extends BaseFilter
{
    protected $filters = ['serviceCategory'];

    public function serviceCategory($value)
    {
        return $this->builder->where('service_category_id', $value);
    }

}
